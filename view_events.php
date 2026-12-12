<?php
session_start();
include("config.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$sql = "SELECT events.*, 
        venues.venue_name AS venue_name, 
        venues.location AS venue_location
        FROM events
        LEFT JOIN venues ON events.venue_id = venues.id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>

<title>View Events - EVENTO</title>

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

.title{
color:white;
text-align:center;
margin-bottom:30px;
font-weight:bold;
text-shadow:2px 2px 10px black;
}

.table-card{
background:white;
border-radius:15px;
padding:25px;
box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

.table th{
background:#343a40;
color:white;
}

.table tr:hover{
background:#f2f2f2;
transition:0.2s;
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="title">All Events 📅</h2>

<a href="admin_dashboard.php" class="btn btn-dark mb-4">
⬅ Back to Dashboard
</a>

<div class="table-card">

<table class="table table-bordered table-hover">

<tr>
<th>Event Name</th>
<th>Event Date</th>
<th>Venue</th>
<th>Location</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['event_name']; ?></td>

<td>
<span class="badge bg-success">
<?php echo $row['event_date']; ?>
</span>
</td>

<td><?php echo $row['venue_name']; ?></td>

<td><?php echo $row['venue_location']; ?></td>

<td>

<a href="edit_event.php?id=<?php echo $row['id']; ?>" 
class="btn btn-warning btn-sm">
<i class="bi bi-pencil"></i> Edit
</a>

<a href="delete_event.php?id=<?php echo $row['id']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure?')">
<i class="bi bi-trash"></i> Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>