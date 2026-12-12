<?php
$conn = mysqli_connect("localhost", "root", "", "evento_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>