<?php
session_start();
include "../connect.php";

if (isset($_POST['update_ledger_payment'])) {
    $payment_id = mysqli_real_escape_string($conn, $_POST['payment_id']);
    $is_paid = mysqli_real_escape_string($conn, $_POST['is_paid']);
    $amount_paid = mysqli_real_escape_string($conn, $_POST['amount_paid']);
    $paid_at = ($is_paid == '1') ? "'" . date('Y-m-d H:i:s') . "'" : "NULL";

    $update_query = "UPDATE pledge_payments SET 
                     is_paid = '$is_paid', 
                     amount_paid = '$amount_paid', 
                     paid_at = $paid_at 
                     WHERE id = '$payment_id'";

    if (mysqli_query($conn, $update_query)) {
        header("Location: pledges.php?success=1");
    } else {
        header("Location: pledges.php?error=1");
    }
    exit();
}
?>