<?php
session_start();
include "../connect.php";

// Check Admin Access
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['initialize_month'])) {
    $target_year = mysqli_real_escape_string($conn, $_POST['target_year']);
    $target_month = mysqli_real_escape_string($conn, $_POST['target_month']);
    
    // Read user checked weeks array, default to all weeks 1 to 4 if left empty
    $target_weeks = isset($_POST['weeks']) && is_array($_POST['weeks']) ? $_POST['weeks'] : [1, 2, 3, 4];

    // Grab all profiles that require weekly generation rows
    $profiles_query = mysqli_query($conn, "SELECT id FROM updates_profiles");

    if (mysqli_num_rows($profiles_query) > 0) {
        $inserted_count = 0;
        
        while ($profile = mysqli_fetch_assoc($profiles_query)) {
            $profile_id = $profile['id'];
            
            // Generate entries for each chosen week loop
            foreach ($target_weeks as $week) {
                $week_num = mysqli_real_escape_string($conn, $week);
                
                // INSERT IGNORE prevents duplicate data injection if row exists
                $init_sql = "INSERT IGNORE INTO weekly_updates (profile_id, update_year, update_month, week_number, meeting_status, updates) 
                             VALUES ('$profile_id', '$target_year', '$target_month', '$week_num', 'Not Met', '')";
                
                if (mysqli_query($conn, $init_sql)) {
                    if (mysqli_affected_rows($conn) > 0) {
                        $inserted_count++;
                    }
                }
            }
        }
        header("Location: updates.php?status=success&count=" . $inserted_count);
    } else {
        header("Location: updates.php?status=error&msg=no_profiles");
    }
    exit();
} else {
    header("Location: updates.php");
    exit();
}
?>