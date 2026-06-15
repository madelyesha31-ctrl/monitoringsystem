<?php
session_start();
include "../connect.php";

// Check Admin Access
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $update_id = mysqli_real_escape_string($conn, $_POST['id']);
    $meeting_status = mysqli_real_escape_string($conn, $_POST['meeting_status']);
    $updates = mysqli_real_escape_string($conn, $_POST['updates']);

    // Update meeting status details for that specific week
    $query = "UPDATE weekly_updates 
              SET meeting_status = '$meeting_status', updates = '$updates', updated_at = NOW() 
              WHERE id = '$update_id'";

    if (mysqli_query($conn, $query)) {
        header("Location: updates.php?status=success");
    } else {
        header("Location: updates.php?status=error");
    }
    exit();
} else {
    header("Location: updates.php");
    exit();
}
?>