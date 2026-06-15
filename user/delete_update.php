<?php
session_start();
include "../connect.php"; // Double check this path matches your file structure!

// 1. Guard check: Is the user logged in?
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

// 2. Validate that an ID was actually sent through the URL string
if(isset($_GET['id']) && !empty($_GET['id'])){
    
    // Cast to integer to prevent SQL injection vulnerabilities
    $update_id = (int)$_GET['id'];
    
    // 3. Run the deletion query using the correct table ('weekly_updates')
    $query = "DELETE FROM weekly_updates WHERE id = $update_id";
    
    if(mysqli_query($conn, $query)){
        // If successful, bounce right back to your main panel table view
        header("Location: updates.php?status=deleted");
        exit();
    } else {
        // ❌ IF IT FAILS IN THE DATABASE, STOP AND SHOW THE SQL ERROR
        die("MySQL Delete Operation Failed: " . mysqli_error($conn));
    }
    
} else {
    // If no ID parameters were passed in, silently return to table
    header("Location: updates.php");
    exit();
}
?>