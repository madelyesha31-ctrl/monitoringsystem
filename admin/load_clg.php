<?php
include '../connect.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM clg_sharing WHERE leader_id='$id'");

echo "<h6>CLG Schedule</h6>";

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<div style='border:1px solid #333;padding:10px;margin-bottom:5px'>";
        echo "<b>Date:</b> ".$row['schedule_date']."<br>";
        echo "<b>Person:</b> ".$row['person_name']."<br>";
        echo "<b>Location:</b> ".$row['location']."<br>";
        echo "<b>Notes:</b> ".$row['notes'];
        echo "</div>";
    }
} else {
    echo "No CLG record found.";
}
?>