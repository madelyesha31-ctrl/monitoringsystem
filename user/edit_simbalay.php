<?php
session_start();
include "../connect.php";

// 1. Security Check
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

// 2. Capture POST request fields securely
if (isset($_POST['update_simbalay'])) {
    $id = (int)$_POST['id'];
    $leader = trim($_POST['cell_leader_name']);
    $family = trim($_POST['family_name']);

    if (empty($leader) || empty($family) || empty($id)) {
        die("Validation Error: Blank values passed down or target record id missing.");
    }

    // 3. Database Execution
    $query = "UPDATE simbalay_profile SET cell_leader_name = ?, family_name = ? WHERE id = ?";
    
    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, "ssi", $leader, $family, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
        } else {
            die("Database Update Execution Error: " . mysqli_stmt_error($stmt));
        }
    } else {
        die("Database Prepare Statement Error: " . mysqli_error($conn));
    }
}

// 4. Clean instant page return
header("Location: simbalay.php");
exit();
?>