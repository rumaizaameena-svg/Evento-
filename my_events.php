<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT events.*, 
               venues.venue_name, 
               venues.location
        FROM events
        INNER JOIN venues ON events.venue_id = venues.id
        WHERE events.user_id='$user_id'";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>

<title>My Events - EVENTO</title>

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
color:white !important;
text-align:center;
margin-bottom:40px;
font-weight:bold;
text-shadow:2px 2px 10px black;
}

.event-table{
background: rgba(255,255,255,0.9);
border-radius:10px;
overflow:hidden;
}

.event-table th{
background:#343a40;
color:white;
text-align:center;
}

.event-table td{
text-align:center;
vertical-align:middle;
}

.event-table tr:hover{
background:#f2f2f2;
}

.btn-warning{
font-weight:bold;
}

.btn-danger{
font-weight:bold;
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="title">My Events 🎉</h2>

<table class="table table-bordered table-hover mt-4 event-table">

<tr>
<th>Event Name</th>
<th>Type</th>
<th>Date</th>
<th>Venue Location</th>
<th>Venue Name</th>
<th>Budget</th>
<th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['event_name']; ?></td>

<td><?php echo $row['event_type']; ?></td>

<td><?php echo $row['event_date']; ?></td>

<td><?php echo $row['location']; ?></td>

<td><?php echo $row['venue_name']; ?></td>

<td>
<span class="badge bg-success">₹ <?php echo $row['budget']; ?></span>
</td>

<td>

<a href="edit_event.php?id=<?php echo $row['id']; ?>" 
class="btn btn-warning btn-sm">✏ Edit</a>

<a href="delete_event.php?id=<?php echo $row['id']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this event?')">
🗑 Delete
</a>

</td>

</tr>

<?php } ?>

</table>

<a href="user_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>

</div>

</body>
</html>