<?php
session_start();
include "../connect.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];

    mysqli_query($conn, "
        DELETE FROM 1728_leaders
        WHERE id='$id'
    ");

    header("Location: 1728.php");
}
?>