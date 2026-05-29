<?php
session_start();
include("../include/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../authentification/login.php");
    exit();
}

$error = "";
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id <= 0){
    die("Invalid task ID.");
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, title, description, deadline, status FROM tasks WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Task not found or unauthorized.");
}

$row = $result->fetch_assoc();

if(isset($_POST['update'])){
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $deadline = trim($_POST['deadline'] ?? '');
    $status = trim($_POST['status'] ?? 'Pending');

    if(empty($title) || empty($deadline)){
        $error = "Title and deadline are required.";
    } else {
        $updateStmt = $conn->prepare("UPDATE tasks SET title = ?, description = ?, deadline = ?, status = ? WHERE id = ? AND user_id = ?");
        if(!$updateStmt){
            $error = "Prepare failed: " . $conn->error;
        } else {
            $updateStmt->bind_param("ssssii", $title, $description, $deadline, $status, $id, $user_id);
            if($updateStmt->execute()){
                header("Location: task.php");
                exit();
            } else {
                $error = "Failed to update task: " . $updateStmt->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
</head>
<body>

<h2>Edit Task</h2>

<?php if($error): ?>
    <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST">

    <input type="text"
           name="title"
           value="<?php echo htmlspecialchars($row['title']); ?>" required><br><br>

    <textarea name="description"><?php
        echo htmlspecialchars($row['description']);
    ?></textarea><br><br>

    <input type="datetime-local"
           name="deadline"
           value="<?php echo date('Y-m-d\TH:i',
           strtotime($row['deadline'])); ?>"><br><br>

    <select name="status">
        <option value="Pending" <?php echo $row['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
        <option value="Completed" <?php echo $row['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
    </select><br><br>

    <button type="submit" name="update">
        Update Task
    </button>

</form>

</body>
</html>