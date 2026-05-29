<?php
session_start();
include("../include/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../authentification/login.php");
    exit();
}

$error = "";
$success = "";

if(isset($_POST['create'])){
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $deadline = trim($_POST['deadline'] ?? '');

    if(empty($title) || empty($deadline)){
        $error = "Title and deadline are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO tasks(user_id, title, description, deadline, status) VALUES (?, ?, ?, ?, 'Pending')");
        if(!$stmt){
            $error = "Prepare failed: " . $conn->error;
        } else {
            $stmt->bind_param("isss", $user_id, $title, $description, $deadline);
            if($stmt->execute()){
                header("Location: task.php");
                exit();
            } else {
                $error = "Failed to create task: " . $stmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Task</title>
</head>
<body>

<h2>Create Task</h2>

<?php if($error): ?>
    <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST">

    <input type="text" name="title"
           placeholder="Task Title" required><br><br>

    <textarea name="description"
              placeholder="Description"></textarea><br><br>

    <input type="datetime-local"
           name="deadline" required><br><br>

    <button type="submit" name="create">
        Create Task
    </button>

</form>

</body>
</html>