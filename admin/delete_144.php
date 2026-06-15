<?php
include "../connect.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM leaders_144 WHERE id='$id'");

    header("Location: 144.php");
    exit();
}
?>