<?php
include "../connect.php";

$id = $_GET['primary_id'];

$result = mysqli_query($conn, "SELECT disciples FROM primary_users WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (!$row || empty($row['disciples'])) {
    echo "<p class='text-danger'>No disciples found</p>";
    exit;
}

// split by new line
$disciples = explode("\n", trim($row['disciples']));

echo "<div class='list-group'>";

foreach ($disciples as $d) {
    $name = htmlspecialchars(trim($d));
    if ($name != "") {
        echo "<div class='list-group-item'>👤 $name</div>";
    }
}

echo "</div>";
?>