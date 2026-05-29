<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration form</title>
</head>
<body>
    <div>
        <h2>Login</h2>
        <form action="login.php" method="post">
            <label for="username">Username:</label>
            <input type="text" name="name" placeholder="Enter fullname" required>
            <br>
            <label for="email">Email:</label>
            <input type="email"  name="email" placeholder="Enter E-mail" required>
            <br>
            <label for="password">Password:</label>
            <input type="password"  name="pwd" placeholder="Enter keyword" required>
            <br>
            <button type="submit" name="login">Login</button>
        </form>
        <a href="registration.php">Create Account?</a>
    </div>
</body>

<style>
    body{
        max-height: 100vh;
        justify-items: center;
        background-color: blue;
    }
    div{
        background-color: white;
        width: 500px;
        padding: 20px;
        margin-top: 80px;
        justify-items: center;
    }
    input{
        margin-top: 70px;
        padding: 12px;
        width: 200px;
    }
    button{
        padding: 20px;
        margin: 27px;
        margin-bottom: 5px;
        border-radius: 8px;
        background-color: greenyellow;
    }
    button:hover{
        background-color: blue;
    }
</style>
</html>
<?php 
session_start();
include_once("../include/db.php");

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = trim($_POST['pwd']);

    $stmt = $conn->prepare("SELECT id, name, pwd FROM users WHERE email=?");

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    if($result->num_rows >0){
        $users = $result->fetch_assoc();

        if(password_verify($password, $users['pwd'])){
            $_SESSION['user_id'] = $users['id'];
            $_SESSION['name'] = $users['name'];
            header("Location: ../Task_management/task.php");
            exit();
        }else{
            echo "Incorrect password";
        }
    }else{
        echo "user not found: ". $stmt->error;
    }
}
 ?>