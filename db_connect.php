<?php

$conn = mysqli_connect("localhost", "root", "", "evento_db");

if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>