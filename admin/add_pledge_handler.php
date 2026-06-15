<?php
session_start();
include "../connect.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['add_profile'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $total_pledge_amount = mysqli_real_escape_string($conn, $_POST['total_pledge_amount']);
    $start_year = mysqli_real_escape_string($conn, $_POST['start_year']);
    $start_month = mysqli_real_escape_string($conn, $_POST['start_month']);

    // Step 1: Insert user profile details
    $profile_sql = "INSERT INTO pledges (full_name, total_pledge_amount) VALUES ('$full_name', '$total_pledge_amount')";
    
    if (mysqli_query($conn, $profile_sql)) {
        $new_pledge_id = mysqli_insert_id($conn);

        // Step 2: Initialize starting dynamic transaction tracking entry as unpaid
        $ledger_sql = "INSERT IGNORE INTO pledge_payments (pledge_id, payment_year, payment_month, is_paid, amount_paid, paid_at) 
                       VALUES ('$new_pledge_id', '$start_year', '$start_month', 0, 0.00, NULL)";
        
        mysqli_query($conn, $ledger_sql);
        header("Location: pledges.php?success=profile_created");
    } else {
        header("Location: pledges.php?error=db_failed");
    }
    exit();
}
?>