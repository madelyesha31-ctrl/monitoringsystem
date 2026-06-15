<?php
include "../connect.php";

if(isset($_POST['update_primary'])){

    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);

    // Only full_name and gender are being updated here
    mysqli_query($conn, "
        UPDATE primary_users SET
        full_name='$full_name',
        gender='$gender'
        WHERE id='$id'
    ");

    header("Location: primary.php");
    exit();
}
?>