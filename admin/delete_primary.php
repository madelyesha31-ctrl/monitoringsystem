<?php
include "../connect.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM primary_users WHERE id='$id'");

    header("Location: primary.php");
    exit();
}
?>