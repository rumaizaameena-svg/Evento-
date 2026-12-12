<?php
session_start();
include("config.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM vendor_services WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update_service'])){

$service_name = $_POST['service_name'];
$service_type = $_POST['service_type'];
$available_date = $_POST['available_date'];
$location = $_POST['location'];

mysqli_query($conn,"UPDATE vendor_services SET
service_name='$service_name',
service_type='$service_type',
available_date='$available_date',
location='$location'
WHERE id='$id'");

header("Location: update_availability.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Service</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow">

<h4>Edit Service</h4>

<form method="POST">

<div class="mb-3">
<label>Service Name</label>
<input type="text" name="service_name" class="form-control"
value="<?php echo $row['service_name']; ?>" required>
</div>

<div class="mb-3">
<label>Service Type</label>
<select name="service_type" class="form-control">

<option <?php if($row['service_type']=="Catering") echo "selected"; ?>>Catering</option>
<option <?php if($row['service_type']=="Decoration") echo "selected"; ?>>Decoration</option>
<option <?php if($row['service_type']=="Photography") echo "selected"; ?>>Photography</option>
<option <?php if($row['service_type']=="Travel Facility") echo "selected"; ?>>Travel Facility</option>
<option <?php if($row['service_type']=="Auditorium") echo "selected"; ?>>Auditorium</option>

</select>
</div>

<div class="mb-3">
<label>Available Date</label>
<input type="date" name="available_date" class="form-control"
value="<?php echo $row['available_date']; ?>">
</div>

<div class="mb-3">
<label>Location</label>
<input type="text" name="location" class="form-control"
value="<?php echo $row['location']; ?>">
</div>

<button type="submit" name="update_service" class="btn btn-success">
Update Service
</button>

<a href="update_availability.php" class="btn btn-secondary">
Cancel
</a>

</form>

</div>

</div>

</body>
</html>