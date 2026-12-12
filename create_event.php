<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$user_id = $_SESSION['user_id'];

/* Fetch Vendors by Type */

$catering_vendors = mysqli_query($conn,
"SELECT * FROM vendor_services WHERE service_type='Catering'");

$decoration_vendors = mysqli_query($conn,
"SELECT * FROM vendor_services WHERE service_type='Decoration'");

$photography_vendors = mysqli_query($conn,
"SELECT * FROM vendor_services WHERE service_type='Photography'");

/* Fetch venues */

$venues = mysqli_query($conn,
"SELECT * FROM venues WHERE status='available'");

if(isset($_POST['create_event'])){

$event_name = $_POST['event_name'];
$event_type = $_POST['event_type'];
$event_date = $_POST['event_date'];
$venue_id = $_POST['venue_id'];
$budget = $_POST['budget'];

$catering_vendor = $_POST['catering_vendor'];
$decoration_vendor = $_POST['decoration_vendor'];
$photography_vendor = $_POST['photography_vendor'];

/* STEP 1 : Get Venue Price */

$venue_query = mysqli_query($conn,
"SELECT price_per_day FROM venues WHERE id='$venue_id'");

$venue_data = mysqli_fetch_assoc($venue_query);
$venue_price = $venue_data['price_per_day'];


/* STEP 2 : Budget Validation */

if($venue_price > $budget){

echo "<script>alert('Selected venue exceeds your budget!');</script>";

}else{

/* STEP 3 : Prevent Double Booking */

$check = mysqli_query($conn,
"SELECT * FROM events
WHERE venue_id='$venue_id'
AND event_date='$event_date'");

if(mysqli_num_rows($check) > 0){

echo "<script>alert('Venue already booked on this date!');</script>";

}else{

/* STEP 4 : Insert Event */

$insert = mysqli_query($conn,
"INSERT INTO events
(event_name,event_type,event_date,budget,venue_id,user_id,catering_vendor,decoration_vendor,photography_vendor)
VALUES
('$event_name','$event_type','$event_date','$budget','$venue_id','$user_id','$catering_vendor','$decoration_vendor','$photography_vendor')");

if($insert){

echo "<script>alert('Event Created Successfully!');</script>";
echo "<script>window.location='my_events.php';</script>";

}else{

echo "Database Error: " . mysqli_error($conn);

}

}

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Event - EVENTO</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
background: linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)),
url("images/event-bg.jpg");
background-size:cover;
background-position:center;
background-attachment:fixed;
min-height:100vh;
}

.form-card{
background:rgba(255,255,255,0.15);
backdrop-filter:blur(12px);
border-radius:15px;
padding:40px;
box-shadow:0 8px 25px rgba(0,0,0,0.4);
}

label{
color:white;
font-weight:500;
}

h2{
color:white;
font-weight:bold;
}

.form-control{
border-radius:8px;
}

.btn-primary{
background:#ff9800;
border:none;
font-weight:bold;
}

.btn-primary:hover{
background:#e68900;
}

</style>

</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
<div class="form-card col-md-8">

<h2 class="text-center mb-4">Create New Event 🎉</h2>

<form method="POST">

<div class="mb-3">
<label class="form-label"><i class="fa fa-calendar"></i> Event Name</label>
<input type="text" name="event_name" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label"><i class="fa fa-list"></i> Event Type</label>

<select name="event_type" class="form-control" required>

<option value="">Select Type</option>
<option>Wedding</option>
<option>Birthday</option>
<option>Corporate</option>
<option>Engagement</option>
<option>Gathering</option>

</select>

</div>

<div class="mb-3">
<label class="form-label"><i class="fa fa-clock"></i> Event Date</label>
<input type="date" name="event_date" class="form-control" required>
</div>

<!-- Venue -->

<div class="mb-3">

<label class="form-label"><i class="fa fa-building"></i> Select Venue</label>

<select name="venue_id" class="form-control" required>

<option value="">Select Venue</option>

<?php while($v = mysqli_fetch_assoc($venues)){ ?>

<option value="<?php echo $v['id']; ?>">

<?php echo $v['venue_name']; ?> - ₹<?php echo $v['price_per_day']; ?>

</option>

<?php } ?>

</select>

</div>

<!-- Catering Vendor -->

<div class="mb-3">

<label class="form-label">
<i class="fa fa-utensils"></i> Catering Vendor
</label>

<select name="catering_vendor" class="form-control">

<option value="">Select Catering Vendor</option>

<?php while($v = mysqli_fetch_assoc($catering_vendors)){ ?>

<option value="<?php echo $v['vendor_id']; ?>">

<?php echo $v['service_name']; ?>

</option>

<?php } ?>

</select>

</div>

<!-- Decoration Vendor -->

<div class="mb-3">

<label class="form-label">
<i class="fa fa-paint-brush"></i> Decoration Vendor
</label>

<select name="decoration_vendor" class="form-control">

<option value="">Select Decoration Vendor</option>

<?php while($v = mysqli_fetch_assoc($decoration_vendors)){ ?>

<option value="<?php echo $v['vendor_id']; ?>">

<?php echo $v['service_name']; ?>

</option>

<?php } ?>

</select>

</div>

<!-- Photography Vendor -->

<div class="mb-3">

<label class="form-label">
<i class="fa fa-camera"></i> Photography Vendor
</label>

<select name="photography_vendor" class="form-control">

<option value="">Select Photographer</option>

<?php while($v = mysqli_fetch_assoc($photography_vendors)){ ?>

<option value="<?php echo $v['vendor_id']; ?>">

<?php echo $v['service_name']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="form-label"><i class="fa fa-money-bill"></i> Budget</label>

<input type="number" name="budget" class="form-control" required>

</div>

<button type="submit" name="create_event" class="btn btn-primary w-100">

Create Event

</button>

</form>

</div>
</div>

</body>
</html>