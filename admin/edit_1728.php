<?php
include "../connect.php";

if(isset($_POST['update_1728'])){

    $id = intval($_POST['id']);
    $primary_leader = mysqli_real_escape_string($conn, $_POST['primary_leader']);
    $leaders_144 = mysqli_real_escape_string($conn, $_POST['leaders_144']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);

    // Username and Password components have been completely removed

    mysqli_query($conn,"
        UPDATE leaders_1728 SET
        primary_leader = '$primary_leader',
        leaders_144 = '$leaders_144',
        full_name = '$full_name',
        gender = '$gender'
        WHERE leader_1728_id = '$id'
    ");

    header("Location: 1728.php");
    exit();
}
?>