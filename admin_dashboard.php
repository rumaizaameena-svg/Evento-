<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard - EVENTO</title>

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
}

/* Navbar */

.navbar{
background:rgba(0,0,0,0.8);
}

/* Title */

.title{
color:white;
font-weight:bold;
text-align:center;
margin-bottom:40px;
text-shadow:2px 2px 10px black;
}

/* Cards */

.dashboard-card{
background:rgba(255,255,255,0.95);
border-radius:15px;
padding:30px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,0.4);
transition:0.3s;
}

.dashboard-card:hover{
transform:translateY(-8px) scale(1.05);
}

.dashboard-icon{
font-size:45px;
color:#ff9800;
margin-bottom:15px;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark">
  <div class="container-fluid">

    <span class="navbar-brand">EVENTO Admin Panel</span>

    <div>
      <span class="text-white me-3">
      Welcome Admin <?php echo $_SESSION['user_name']; ?>
      </span>

      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

  </div>
</nav>

<div class="container mt-5">

<h2 class="title">Admin Dashboard ⚙️</h2>

<div class="row g-4">

<!-- Manage Venues -->

<div class="col-md-3">
<div class="dashboard-card">

<i class="bi bi-building dashboard-icon"></i>

<h5>Manage Venues</h5>

<a href="manage_venues.php" class="btn btn-warning mt-2">
Open
</a>

</div>
</div>

<!-- Manage Vendors -->

<div class="col-md-3">
<div class="dashboard-card">

<i class="bi bi-person-workspace dashboard-icon"></i>

<h5>Manage Vendors</h5>

<a href="manage_vendors.php" class="btn btn-warning mt-2">
Open
</a>

</div>
</div>

<!-- View Events -->

<div class="col-md-3">
<div class="dashboard-card">

<i class="bi bi-calendar-event dashboard-icon"></i>

<h5>View Events</h5>

<a href="view_events.php" class="btn btn-warning mt-2">
Open
</a>

</div>
</div>

<!-- View Users -->

<div class="col-md-3">
<div class="dashboard-card">

<i class="bi bi-people dashboard-icon"></i>

<h5>View Users</h5>

<a href="view_users.php" class="btn btn-warning mt-2">
Open
</a>

</div>
</div>

</div>

</div>

</body>
</html>