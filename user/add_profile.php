<?php
session_start();
include "../connect.php";

// Check Admin Access
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cell_leader_name = mysqli_real_escape_string($conn, $_POST['cell_leader_name']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $contact_number = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $fb_account = mysqli_real_escape_string($conn, $_POST['fb_account']);

    // Insert new tracking profile
    $query = "INSERT INTO updates_profiles (cell_leader_name, full_name, contact_number, fb_account) 
              VALUES ('$cell_leader_name', '$full_name', '$contact_number', '$fb_account')";

    if (mysqli_query($conn, $query)) {
        header("Location: updates.php?status=success");
    } else {
        header("Location: updates.php?status=error");
    }
    exit();
}
?>