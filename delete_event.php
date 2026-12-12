<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$sql = "DELETE FROM events WHERE id='$id' AND user_id='".$_SESSION['user_id']."'";
mysqli_query($conn, $sql);

header("Location: view_events.php");
exit();
?>