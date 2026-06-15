<?php
include "../connect.php";

if (isset($_POST['add_144'])) {

    $primary_leader = $_POST['primary_leader']; // FIXED (was primary_id)
    $full_name      = $_POST['full_name'];
    $username       = $_POST['username'];
    $password       = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $gender         = $_POST['gender'];

    // FIXED: 1728 disciples textarea
    $disciples_1728 = $_POST['disciples_1728'];

    $sql = "
        INSERT INTO leaders_144
        (full_name, gender, username, password, primary_leader, disciples_1728)
        VALUES 
        ('$full_name', '$gender', '$username', '$password', '$primary_leader', '$disciples_1728')
    ";

    if (mysqli_query($conn, $sql)) {
        header("Location: 144.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>