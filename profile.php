<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>

<title>My Profile - EVENTO</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background: linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)),
url("images/event-bg.jpg");
background-size: cover;
background-position: center;
background-attachment: fixed;
min-height:100vh;
}

.title{
color:white;
text-align:center;
margin-bottom:40px;
font-weight:bold;
text-shadow:2px 2px 10px black;
}

.profile-card{
background:white;
border-radius:15px;
padding:30px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="title">My Profile 👤</h2>

<div class="row justify-content-center">

<div class="col-md-5">

<div class="profile-card text-center">

<img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
width="120" class="mb-3">

<h4><?php echo $user['name']; ?></h4>

<p class="text-muted"><?php echo $user['email']; ?></p>

<hr>

<div class="d-grid gap-2">

<a href="edit_profile.php" class="btn btn-primary">
Edit Profile
</a>

<a href="user_dashboard.php" class="btn btn-dark">
⬅ Back to Dashboard
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>