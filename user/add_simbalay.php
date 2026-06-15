<?php
session_start();
include "../connect.php";

// Enable full PHP error tracking
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Security Check
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

// 2. Check if data is actually arriving via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Error: Form submission method must be POST. Current method is: " . $_SERVER['REQUEST_METHOD']);
}

if (isset($_POST['cell_leader_name'], $_POST['family_name'])) {
    
    $leader = trim($_POST['cell_leader_name']);
    $family = trim($_POST['family_name']);

    if (empty($leader) || empty($family)) {
        die("Validation Error: One or more fields were submitted blank.");
    }

    // 3. Database Execution
    $query = "INSERT INTO simbalay_profile (cell_leader_name, family_name) VALUES (?, ?)";
    
    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, "ss", $leader, $family);
        
        if (mysqli_stmt_execute($stmt)) {
            // Success! Logic flows seamlessly down to the automatic redirect block below
        } else {
            die("Database Execute Error: " . mysqli_stmt_error($stmt));
        }
        mysqli_stmt_close($stmt);
    } else {
        die("Database Prepare Statement Error: " . mysqli_error($conn));
    }
} else {
    die("Error: Missing expected POST fields 'cell_leader_name' or 'family_name'.");
}

// 4. Default Automatic Redirect
header("Location: simbalay.php");
exit();
?>