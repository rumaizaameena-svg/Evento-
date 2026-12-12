<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

if(isset($_POST['add_service'])){

$vendor_id = $_SESSION['user_id'];
$service_name = $_POST['service_name'];
$service_type = $_POST['service_type'];
$available_date = $_POST['available_date'];
$location = $_POST['location'];

mysqli_query($conn,"INSERT INTO vendor_services
(vendor_id,service_name,service_type,available_date,location)
VALUES
('$vendor_id','$service_name','$service_type','$available_date','$location')");

$success = true;
}

$vendor_id = $_SESSION['user_id'];

$services = mysqli_query($conn,"SELECT * FROM vendor_services WHERE vendor_id='$vendor_id'");
?>

<!DOCTYPE html>
<html>
<head>

<title>Update Availability - EVENTO</title>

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
padding-top:40px;
}

.title{
color:white;
text-align:center;
font-weight:bold;
margin-bottom:30px;
text-shadow:2px 2px 10px black;
}

.form-card{
max-width:500px;
margin:auto;
}

.card{
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

.table-card{
margin-top:40px;
}

.table th{
background:#343a40;
color:white;
}

.table tr:hover{
background:#f2f2f2;
}

</style>

</head>

<body>

<div class="container">

<h2 class="title">Vendor Availability Management 🛠️</h2>

<!-- FORM CARD -->

<div class="card shadow-lg form-card mb-4">

<div class="card-header bg-dark text-white text-center">
<h4>Add Service Availability</h4>
</div>

<div class="card-body">

<?php if(isset($success)){ ?>
<div class="alert alert-success text-center">
Availability Updated Successfully 🎉
</div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Service Name</label>
<input type="text" name="service_name" class="form-control" placeholder="Enter service name" required>
</div>

<div class="mb-3">
<label class="form-label">Service Type</label>
<select name="service_type" class="form-select">
<option>Catering</option>
<option>Decoration</option>
<option>Photography</option>
<option>Travel Facility</option>
<option>Auditorium</option>
</select>
</div>

<div class="mb-3">
<label class="form-label">Available Date</label>
<input type="date" name="available_date" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Location</label>
<input type="text" name="location" class="form-control" placeholder="Enter location" required>
</div>

<button type="submit" name="add_service" class="btn btn-success w-100">
<i class="bi bi-plus-circle"></i> Add Availability
</button>

<a href="vendor_dashboard.php" class="btn btn-dark w-100 mt-2">
⬅ Back to Dashboard
</a>

</form>

</div>
</div>


<!-- SERVICES TABLE -->

<div class="card table-card">

<div class="card-header bg-primary text-white text-center">
<h5>Your Added Services</h5>
</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover text-center align-middle">

<thead>

<tr>
<th>Service</th>
<th>Type</th>
<th>Date</th>
<th>Location</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($services)) { ?>

<tr>

<td><?php echo $row['service_name']; ?></td>

<td>
<span class="badge bg-info text-dark">
<?php echo $row['service_type']; ?>
</span>
</td>

<td><?php echo $row['available_date']; ?></td>

<td><?php echo $row['location']; ?></td>

<td>

<a href="editv_services.php?id=<?php echo $row['id']; ?>" 
class="btn btn-warning btn-sm">
<i class="bi bi-pencil"></i> Edit
</a>

<a href="deletev_services.php?id=<?php echo $row['id']; ?>" 
class="btn btn-danger btn-sm">
<i class="bi bi-trash"></i> Delete
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>
</html>