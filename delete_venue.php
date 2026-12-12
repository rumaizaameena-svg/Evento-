<?php
session_start();
include("config.php");

if($_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM venues WHERE id=$id");

header("Location: manage_venues.php");
exit();
?>