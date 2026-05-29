<?php
session_start();
include_once("../include/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../authentification/login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, title, description, deadline, status FROM tasks WHERE user_id = ? ORDER BY deadline ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$tasks = $stmt->get_result();
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks</title>
</head>
<body>
    <h2>Welcome <?php echo $_SESSION['name']; ?></h2>
    <a href="create.php">Create Task</a>
    <a href="../authentification/logout.php">Logout</a>
    <hr>
    <table border="1" cellpadding="10">
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Countdown</th>
            <th>Action</th>
        </tr>
        <?php while($row = $tasks->fetch_assoc()){ ?>
        <tr>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['description']); ?></td>
            <td><?php echo htmlspecialchars($row['deadline']); ?></td>
            <td><?php echo htmlspecialchars($row['status'] ?? 'Pending'); ?></td>
            <td>
                <div class="countdown" data-deadline="<?php echo htmlspecialchars($row['deadline']); ?>"></div>
            </td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <script src="../Alarm_countdown/assets/script.js"></script>
</body>
</html>