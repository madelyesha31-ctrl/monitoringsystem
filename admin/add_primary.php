<?php
include "../connect.php";

$full_name = $_POST['full_name'];
$username = $_POST['username'];
$password = $_POST['password'];
$gender = $_POST['gender'];
$disciples = $_POST['144_disciples']; // IMPORTANT

mysqli_query($conn, "
    INSERT INTO primary_users 
    (full_name, username, password, gender, 144_disciples)
    VALUES 
    ('$full_name', '$username', '$password', '$gender', '$disciples')
");

header("Location: primary.php");
?>