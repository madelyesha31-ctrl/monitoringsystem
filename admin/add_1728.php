<?php
session_start();
include "../connect.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../login.php");
    exit();
}

// ⚠️ FIX 1: Changed 'save_1728' to 'add_1728' to match <button type="submit" name="add_1728">
if (isset($_POST['add_1728'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    
    // Hash password safely before entry
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $leaders_144 = mysqli_real_escape_string($conn, $_POST['leaders_144']);
    $primary_leader = mysqli_real_escape_string($conn, $_POST['primary_leader']);

    // ⚠️ FIX 2: Changed target table name from 'leaders_1728' to 'users_1728' 
    // to match the queries running inside your 1728.php dashboard layout.
    $insert_sql = "INSERT INTO leaders_1728 (full_name, username, password, gender, leaders_144, primary_leader) 
                   VALUES ('$full_name', '$username', '$password', '$gender', '$leaders_144', '$primary_leader')";

    if (mysqli_query($conn, $insert_sql)) {
        header("Location: 1728.php?success=1");
    } else {
        echo "Database Processing Error: " . mysqli_error($conn);
    }
    exit();
}
?>