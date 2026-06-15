<?php
include '../connect.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM leaders WHERE parent_id='$id' AND level='144'");

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<div style='padding:8px;border-bottom:1px solid #333'>";
        echo $row['full_name'];
        echo "</div>";
    }
} else {
    echo "No disciples found.";
}
?> 