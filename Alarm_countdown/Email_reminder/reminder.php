<?php

include_once("../../include/db.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../vendor/autoload.php';

$nextHour = date("Y-m-d H:i:s", strtotime("+1 hour"));

$stmt = $conn->prepare("
    SELECT tasks.id, tasks.title, tasks.deadline, users.email
    FROM tasks
    JOIN users ON tasks.user_id = users.id
    WHERE tasks.deadline <= ?
    AND tasks.reminder_sent = 0
");

if(!$stmt){
    error_log("Prepare failed: " . $conn->error);
    exit;
}

$stmt->bind_param("s", $nextHour);
$stmt->execute();
$result = $stmt->get_result();

$emailConfig = [
    'host' => getenv('MAIL_HOST') ?: 'smtp.gmail.com',
    'username' => getenv('MAIL_USERNAME'),
    'password' => getenv('MAIL_PASSWORD'),
    'from_email' => getenv('MAIL_FROM_EMAIL'),
];

if(!$emailConfig['username'] || !$emailConfig['password']){
    error_log("Email credentials not configured in environment variables");
    exit;
}

while($task = $result->fetch_assoc()){
    $mail = new PHPMailer(true);

    try{
        $mail->isSMTP();
        $mail->Host = $emailConfig['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $emailConfig['username'];
        $mail->Password = $emailConfig['password'];
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom($emailConfig['from_email']);
        $mail->addAddress($task['email']);
        $mail->Subject = "Task Reminder";
        $mail->Body = "Reminder: Your task '" . htmlspecialchars($task['title']) . "' is due at " . htmlspecialchars($task['deadline']);

        $mail->send();

        $updateStmt = $conn->prepare("UPDATE tasks SET reminder_sent = 1 WHERE id = ?");
        if($updateStmt){
            $updateStmt->bind_param("i", $task['id']);
            $updateStmt->execute();
        }

    }catch(Exception $e){
        error_log("Mail Error for task {$task['id']}: {$mail->ErrorInfo}");
    }
}
?>