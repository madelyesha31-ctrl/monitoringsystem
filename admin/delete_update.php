<?php
session_start();
include "../connect.php";

// Check if user is Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../login.php");
    exit();
}

// Check if ID exists
if (isset($_GET['id'])) {

    $update_id = intval($_GET['id']);

    // Delete record
    $query = "DELETE FROM weekly_updates WHERE id = ?";

    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {

        mysqli_stmt_bind_param($stmt, "i", $update_id);

        if (mysqli_stmt_execute($stmt)) {

            mysqli_stmt_close($stmt);

            header("Location: updates.php?msg=deleted");
            exit();

        } else {

            mysqli_stmt_close($stmt);

            echo "Error deleting record.";
        }

    } else {

        echo "Database query failed.";
    }

} else {

    header("Location: updates.php");
    exit();
}
?>
