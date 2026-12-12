<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_name'])){
    header("Location: login.php");
    exit();
}

// Total Events
$event_query = "SELECT COUNT(*) AS total_events FROM events";
$event_result = mysqli_query($conn,$event_query);
$event_row = mysqli_fetch_assoc($event_result);
$total_events = $event_row['total_events'];

// Upcoming Events
$today = date("Y-m-d");
$upcoming_query = "SELECT COUNT(*) AS upcoming_events FROM events WHERE event_date >= '$today'";
$upcoming_result = mysqli_query($conn,$upcoming_query);
$upcoming_row = mysqli_fetch_assoc($upcoming_result);
$upcoming_events = $upcoming_row['upcoming_events'];

// Vendor Services
$service_query = "SELECT COUNT(*) AS total_services FROM vendor_services";
$service_result = mysqli_query($conn,$service_query);
$service_row = mysqli_fetch_assoc($service_result);
$total_services = $service_row['total_services'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Vendor Dashboard - EVENTO</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>

body{
background: linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.7)),
url("images/event-bg.jpg");
background-size:cover;
background-position:center;
background-attachment:fixed;
min-height:100vh;
font-family:Arial;
}

/* Navbar */

.navbar{
background:rgba(0,0,0,0.85);
}

/* Title */

.title{
color:white;
font-weight:bold;
text-shadow:2px 2px 10px black;
}

/* Cards */

.dashboard-card{
background:white;
border-radius:15px;
padding:30px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,0.4);
transition:0.3s;
}

.dashboard-card:hover{
transform:translateY(-8px) scale(1.05);
}

.icon{
font-size:40px;
color:#ff9800;
margin-bottom:10px;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark px-4">

<span class="navbar-brand">EVENTO Vendor Panel</span>

<div>
<a href="update_availability.php" class="btn btn-warning btn-sm">
<i class="bi bi-check-circle"></i> Update Availability
</a>

<a href="logout.php" class="btn btn-danger btn-sm">
<i class="bi bi-box-arrow-right"></i> Logout
</a>
</div>

</nav>

<div class="container mt-5">

<h2 class="title mb-4">
Welcome Vendor <?php echo $_SESSION['user_name']; ?> 🎉
</h2>

<div class="row g-4">

<div class="col-md-4">

<div class="dashboard-card">

<i class="bi bi-calendar-event icon"></i>

<h5>Total Events</h5>

<h3><?php echo $total_events; ?></h3>

</div>

</div>

<div class="col-md-4">

<div class="dashboard-card">

<i class="bi bi-clock-history icon"></i>

<h5>Upcoming Events</h5>

<h3><?php echo $upcoming_events; ?></h3>

</div>

</div>

<div class="col-md-4">

<div class="dashboard-card">

<i class="bi bi-briefcase icon"></i>

<h5>Vendor Services</h5>

<h3><?php echo $total_services; ?></h3>

</div>

</div>

</div>

</div>

</body>
</html>