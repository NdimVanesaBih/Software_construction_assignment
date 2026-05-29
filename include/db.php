<?php
$conn = mysqli_connect("localhost", "root", "", "Task_manager");
if(!$conn){
    die("Connection failed: ". mysqli_connect_error());
}