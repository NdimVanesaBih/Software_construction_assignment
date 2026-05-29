<?php
session_start();
include_once("include/db.php");

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$error = "";
$success = "";

// Handle login
if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['pwd']);

    $stmt = $conn->prepare("SELECT id, name, pwd FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $users = $result->fetch_assoc();
        if(password_verify($password, $users['pwd'])){
            $_SESSION['user_id'] = $users['id'];
            $_SESSION['name'] = $users['name'];
            header("Location: index.php?page=dashboard");
            exit();
        } else {
            $error = "❌ Incorrect password";
        }
    } else {
        $error = "❌ User not found";
    }
}

// Handle registration
if(isset($_POST['registration'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['pwd'], PASSWORD_DEFAULT);

    $result = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $result->bind_param("s", $email);
    $result->execute();
    $result->store_result();

    if($result->num_rows > 0){
        $error = "❌ Email already exists";
    } else {
        $stmt = $conn->prepare("INSERT INTO users(name, email, pwd) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);

        if($stmt->execute()){
            $success = "✅ Account created! Please login.";
            $page = 'login';
        } else {
            $error = "❌ Registration failed: " . $stmt->error;
        }
    }
}

// Check authentication for dashboard pages
if(in_array($page, ['dashboard', 'create', 'edit', 'delete']) && !isset($_SESSION['user_id'])){
    header("Location: index.php?page=login");
    exit();
}

// Handle logout
if($page === 'logout'){
    session_destroy();
    header("Location: index.php?page=login");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            max-width: 1000px;
            width: 100%;
            min-height: 500px;
            display: flex;
        }

        /* Sidebar Navigation */
        .sidebar {
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            width: 250px;
            border-radius: 15px 0 0 15px;
            display: flex;
            flex-direction: column;
        }

        .sidebar h2 {
            margin-bottom: 30px;
            font-size: 24px;
            text-align: center;
            border-bottom: 2px solid rgba(255,255,255,0.3);
            padding-bottom: 15px;
        }

        .nav-links {
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 1;
        }

        .nav-links a {
            padding: 12px 15px;
            text-decoration: none;
            color: white;
            border-radius: 8px;
            transition: all 0.3s;
            background: rgba(255,255,255,0.1);
            border: 2px solid transparent;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: rgba(255,255,255,0.3);
            border-color: white;
        }

        .logout-btn {
            margin-top: auto;
            padding: 12px 15px;
            background: #ff6b6b;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #ff5252;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        .form-container {
            max-width: 400px;
            margin: 0 auto;
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            justify-content: center;
        }

        .tab-btn {
            padding: 10px 20px;
            border: 2px solid #667eea;
            background: white;
            color: #667eea;
            cursor: pointer;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .tab-btn.active {
            background: #667eea;
            color: white;
        }

        .tab-btn:hover {
            background: #667eea;
            color: white;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }

        button {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .toggle-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #666;
        }

        .toggle-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }

        .toggle-link a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: bold;
        }

        .alert-error {
            background: #ffe0e0;
            color: #d32f2f;
            border-left: 4px solid #d32f2f;
        }

        .alert-success {
            background: #e0ffe0;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }

        .welcome {
            color: #667eea;
            margin-bottom: 30px;
            text-align: center;
            font-size: 18px;
        }

        /* Task Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        table th {
            background: #667eea;
            color: white;
            font-weight: bold;
        }

        table tr:hover {
            background: #f5f5f5;
        }

        .action-links {
            display: flex;
            gap: 10px;
        }

        .action-links a {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            font-size: 12px;
            transition: 0.3s;
        }

        .edit-link {
            background: #667eea;
            color: white;
        }

        .edit-link:hover {
            background: #764ba2;
        }

        .delete-link {
            background: #ff6b6b;
            color: white;
        }

        .delete-link:hover {
            background: #ff5252;
        }

        .countdown {
            font-weight: bold;
            color: #667eea;
        }

        .countdown.expired {
            color: #ff6b6b;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-radius: 15px 15px 0 0;
                flex-direction: row;
                padding: 20px;
            }

            .nav-links {
                flex-direction: row;
                margin-bottom: 0;
            }

            .main-content {
                border-radius: 0 0 15px 15px;
                padding: 20px;
            }

            .logout-btn {
                margin-top: 0;
                margin-left: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <h2>📋 Task Manager</h2>
            <div class="nav-links">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="index.php?page=dashboard" class="<?php echo $page === 'dashboard' ? 'active' : ''; ?>">📊 Dashboard</a>
                    <a href="index.php?page=create" class="<?php echo $page === 'create' ? 'active' : ''; ?>">➕ Create Task</a>
                    <a href="index.php?page=logout" class="logout-btn">🚪 Logout</a>
                <?php else: ?>
                    <a href="index.php?page=login" class="<?php echo $page === 'login' || $page === 'home' ? 'active' : ''; ?>">🔑 Login</a>
                    <a href="index.php?page=register" class="<?php echo $page === 'register' ? 'active' : ''; ?>">📝 Register</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <?php if($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>

            <!-- LOGIN PAGE -->
            <?php if($page === 'login' || $page === 'home'): ?>
                <div class="form-container">
                    <h2>🔐 Login</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label for="pwd">Password:</label>
                            <input type="password" name="pwd" placeholder="Enter your password" required>
                        </div>
                        <button type="submit" name="login">Login</button>
                    </form>
                    <div class="toggle-link">
                        Don't have an account? <a href="index.php?page=register">Register here</a>
                    </div>
                </div>

            <!-- REGISTER PAGE -->
            <?php elseif($page === 'register'): ?>
                <div class="form-container">
                    <h2>📝 Register</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label for="name">Full Name:</label>
                            <input type="text" name="name" placeholder="Enter your full name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label for="pwd">Password:</label>
                            <input type="password" name="pwd" placeholder="Enter your password" required>
                        </div>
                        <button type="submit" name="registration">Register</button>
                    </form>
                    <div class="toggle-link">
                        Already have an account? <a href="index.php?page=login">Login here</a>
                    </div>
                </div>

            <!-- DASHBOARD PAGE -->
            <?php elseif($page === 'dashboard'): ?>
                <div class="welcome">👋 Welcome, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>!</div>

                <h2>📅 Your Tasks</h2>

                <?php
                $user_id = $_SESSION['user_id'];
                $stmt = $conn->prepare("SELECT id, title, description, deadline, status FROM tasks WHERE user_id = ? ORDER BY deadline ASC");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $tasks = $stmt->get_result();

                if($tasks->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Countdown</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $tasks->fetch_assoc()): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                    <td><?php echo htmlspecialchars($row['deadline']); ?></td>
                                    <td>
                                        <strong style="color: <?php echo $row['status'] === 'Completed' ? 'green' : 'orange'; ?>">
                                            <?php echo htmlspecialchars($row['status'] ?? 'Pending'); ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <div class="countdown" data-deadline="<?php echo htmlspecialchars($row['deadline']); ?>">Loading...</div>
                                    </td>
                                    <td>
                                        <div class="action-links">
                                            <a href="index.php?page=edit&id=<?php echo $row['id']; ?>" class="edit-link">✏️ Edit</a>
                                            <a href="index.php?page=delete&id=<?php echo $row['id']; ?>" class="delete-link" onclick="return confirm('Delete this task?')">🗑️ Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #999; margin-top: 40px;">No tasks yet. <a href="index.php?page=create">Create your first task!</a></p>
                <?php endif; ?>

            <!-- CREATE TASK PAGE -->
            <?php elseif($page === 'create'): ?>
                <div class="form-container">
                    <h2>➕ Create New Task</h2>

                    <?php
                    if(isset($_POST['create'])){
                        $user_id = $_SESSION['user_id'];
                        $title = trim($_POST['title'] ?? '');
                        $description = trim($_POST['description'] ?? '');
                        $deadline = trim($_POST['deadline'] ?? '');

                        if(empty($title) || empty($deadline)){
                            $error = "Title and deadline are required.";
                        } else {
                            $stmt = $conn->prepare("INSERT INTO tasks(user_id, title, description, deadline, status) VALUES (?, ?, ?, ?, 'Pending')");
                            if($stmt){
                                $stmt->bind_param("isss", $user_id, $title, $description, $deadline);
                                if($stmt->execute()){
                                    $success = "✅ Task created successfully!";
                                    // Redirect after 1 second
                                    echo "<script>setTimeout(function(){ window.location.href='index.php?page=dashboard'; }, 1000);</script>";
                                } else {
                                    $error = "Failed to create task: " . $stmt->error;
                                }
                            }
                        }
                    }
                    ?>

                    <?php if($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-group">
                            <label for="title">Task Title:</label>
                            <input type="text" name="title" placeholder="Enter task title" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description:</label>
                            <textarea name="description" placeholder="Enter task description" rows="4"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="deadline">Deadline:</label>
                            <input type="datetime-local" name="deadline" required>
                        </div>
                        <button type="submit" name="create">Create Task</button>
                    </form>
                </div>

            <!-- EDIT TASK PAGE -->
            <?php elseif($page === 'edit'): ?>
                <div class="form-container">
                    <h2>✏️ Edit Task</h2>

                    <?php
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
                            if($updateStmt){
                                $updateStmt->bind_param("ssssii", $title, $description, $deadline, $status, $id, $user_id);
                                if($updateStmt->execute()){
                                    $success = "✅ Task updated successfully!";
                                    echo "<script>setTimeout(function(){ window.location.href='index.php?page=dashboard'; }, 1000);</script>";
                                } else {
                                    $error = "Failed to update task: " . $updateStmt->error;
                                }
                            }
                        }
                    }
                    ?>

                    <?php if($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-group">
                            <label for="title">Task Title:</label>
                            <input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description:</label>
                            <textarea name="description" rows="4"><?php echo htmlspecialchars($row['description']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="deadline">Deadline:</label>
                            <input type="datetime-local" name="deadline" value="<?php echo date('Y-m-d\TH:i', strtotime($row['deadline'])); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select name="status">
                                <option value="Pending" <?php echo $row['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="Completed" <?php echo $row['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                            </select>
                        </div>
                        <button type="submit" name="update">Update Task</button>
                    </form>
                </div>

            <!-- DELETE TASK -->
            <?php elseif($page === 'delete'): ?>
                <?php
                $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

                if($id <= 0){
                    header("Location: index.php?page=dashboard");
                    exit();
                }

                $user_id = $_SESSION['user_id'];
                $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
                $stmt->bind_param("ii", $id, $user_id);
                $stmt->execute();

                header("Location: index.php?page=dashboard");
                exit();
                ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="Alarm_countdown/assets/script.js"></script>
</body>
</html>
