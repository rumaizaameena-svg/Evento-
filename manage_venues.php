<?php
session_start();
include("config.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Venues - EVENTO</title>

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

/* Title */

.title{
color:white;
text-align:center;
margin-bottom:30px;
font-weight:bold;
text-shadow:2px 2px 10px black;
}

/* Form Card */

.form-card{
background:white;
border-radius:15px;
padding:25px;
box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

/* Table Card */

.table-card{
background:white;
border-radius:15px;
padding:25px;
margin-top:30px;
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

<h2 class="title">Manage Venues 🏢</h2>

<a href="admin_dashboard.php" class="btn btn-dark mb-4">⬅ Back to Dashboard</a>

<!-- ADD VENUE FORM -->

<div class="form-card">

<form method="POST" action="">

<div class="row g-3">

<div class="col-md-3">
<input type="text" name="venue_name" class="form-control" placeholder="Venue Name" required>
</div>

<div class="col-md-3">
<input type="text" name="location" class="form-control" placeholder="Location" required>
</div>

<div class="col-md-2">
<input type="number" name="capacity" class="form-control" placeholder="Capacity" required>
</div>

<div class="col-md-2">
<input type="number" name="price" class="form-control" placeholder="Price Per Day" required>
</div>

<div class="col-md-2">
<button type="submit" name="add_venue" class="btn btn-success w-100">
<i class="bi bi-plus-circle"></i> Add
</button>
</div>

</div>

</form>

</div>

<hr>

<?php
if(isset($_POST['add_venue'])){

$venue_name = $_POST['venue_name'];
$location = $_POST['location'];
$capacity = $_POST['capacity'];
$price = $_POST['price'];

$insert = "INSERT INTO venues (venue_name, location, capacity, price_per_day)
VALUES ('$venue_name', '$location', '$capacity', '$price')";

mysqli_query($conn, $insert);

echo "<script>window.location='manage_venues.php'</script>";
}
?>

<!-- VENUE TABLE -->

<div class="table-card">

<h4 class="mb-3">Venue List</h4>

<table class="table table-bordered table-hover">

<tr>
<th>ID</th>
<th>Name</th>
<th>Location</th>
<th>Capacity</th>
<th>Price</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM venues");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['venue_name']; ?></td>

<td><?php echo $row['location']; ?></td>

<td><?php echo $row['capacity']; ?></td>

<td>₹<?php echo $row['price_per_day']; ?></td>

<td>
<span class="badge bg-success">
<?php echo $row['status']; ?>
</span>
</td>

<td>

<a href="edit_venue.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_venue.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>