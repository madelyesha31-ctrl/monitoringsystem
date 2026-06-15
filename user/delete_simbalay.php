<?php
session_start();
include "../connect.php";

// 1. Security Check: Ensure only authenticated Admins can process a deletion
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

// 2. Validate that an explicit 'id' parameter is provided in the URL query string
if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    // Clean and cast the ID input to an integer to secure against SQL injection attacks
    $id = (int)$_GET['id'];

    // 3. Database Execution: Run a prepared statement to securely remove the profile record
    $query = "DELETE FROM simbalay_profile WHERE id = ?";
    
    if ($stmt = mysqli_prepare($conn, $query)) {
        // "i" means the bound parameter is an integer type
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        // Execute the safe deletion statement
        if (mysqli_stmt_execute($stmt)) {
            // Success! Logic flows down safely to the final redirect
            mysqli_stmt_close($stmt);
        } else {
            // Halt and print query level errors if execution crashes
            die("Database Execute Error: " . mysqli_stmt_error($stmt));
        }
    } else {
        // Halt and print compilation level errors if table structure names mismatch
        die("Database Prepare Statement Error: " . mysqli_error($conn));
    }
} else {
    // Halt execution if someone accesses the script without passing a target ID parameter
    die("Error: No valid ID profile target specified for deletion.");
}

// 4. Default Automatic Redirect back to the beautiful Simbalay dashboard grid
header("Location: simbalay.php");
exit();
?>