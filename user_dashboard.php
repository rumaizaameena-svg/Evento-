<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user'){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
    <nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="#">EVENTO</a>

    <div>
        <span class="text-white me-3">Welcome <?php echo $_SESSION['user_name']; ?></span>
        <a href="logout.php" class="btn btn-warning btn-sm">Logout</a>
    </div>
</nav>
<div class="container mt-5">
   <h2 class="text-center mb-4 text-white">User Dashboard</h2>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<head>
    <title>User Dashboard - EVENTO</title>
    <div class="row text-center">
<style>

body{
background: linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)),
url("images/event-bg.jpg");
background-size: cover;
background-position: center;
background-attachment: fixed;
min-height:100vh;
}

</style>
<div class="col-md-4">
<div class="card shadow p-3">
<h4>Create Event</h4>
<p>Plan a new event easily.</p>
<a href="create_event.php" class="btn btn-primary">Create</a>
</div>
</div>

<div class="col-md-4">
<div class="card shadow p-3">
<h4>My Events</h4>
<p>View events you created.</p>
<a href="my_events.php" class="btn btn-success">View</a>
</div>
</div>

<div class="col-md-4">
<div class="card shadow p-3">
<h4>Profile</h4>
<p>Manage your account.</p>
<a href="profile.php" class="btn btn-info">Open</a>
</div>
</div>

</div>
</div>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    .card{
transition:0.3s;
border-radius:15px;
}

.card:hover{
transform:translateY(-10px);
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}
</style>
</head>
<body>



</body>
</html>