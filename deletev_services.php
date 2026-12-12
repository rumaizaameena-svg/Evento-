<?php

include("config.php");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM vendor_services WHERE id='$id'");

header("Location: update_availability.php");

?>