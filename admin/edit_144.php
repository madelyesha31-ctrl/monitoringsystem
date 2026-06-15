<?php
include "../connect.php";

if(isset($_POST['update_144'])){

    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $primary_id = mysqli_real_escape_string($conn, $_POST['primary_id']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);

    // Only updating primary_id, full_name, and gender
    mysqli_query($conn, "
        UPDATE 144_leaders SET
        primary_id='$primary_id',
        full_name='$full_name',
        gender='$gender'
        WHERE id='$id'
    ");

    header("Location: 144.php");
    exit();
}
?>