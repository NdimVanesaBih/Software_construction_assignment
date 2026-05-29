<?php 
session_start();
include_once("../include/db.php");

if(isset($_POST['registration'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['pwd'], PASSWORD_DEFAULT);

    $result = $conn->prepare("SELECT id FROM users WHERE email = ?");

    $result->bind_param("s", $email);
    $result->execute();
    $result->store_result();

    if($result->num_rows > 0){
        echo "Email already exist";
    }else{
        $stmt = $conn->prepare("INSERT INTO users(name, email, pwd) VALUES (?, ?, ?)");
        
        $stmt->bind_param("sss", $name, $email, $password);

        if($stmt->execute()){
            header("Location: login.php");
            exit();
        }else{
            echo "registration failed: " . $stmt->error;
        }
    }
}
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration form</title>
</head>
<body>
    <div>
        <h2>Register</h2>
        <form action="registration.php" method="post">
            <label for="username">Username:</label>
            <input type="text" name="name" placeholder="Enter fullname" required>
            <br>
            <label for="email">Email:</label>
            <input type="email"  name="email" placeholder="Enter E-mail" required>
            <br>
            <label for="password">Password:</label>
            <input type="password"  name="pwd" placeholder="Enter keyword" required>
            <br>
            <button type="submit" name="registration">Register</button>
        </form>
        <a href="login.php">Already have an account?</a>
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
