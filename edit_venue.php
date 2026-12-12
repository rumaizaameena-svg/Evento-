<?php
session_start();
include("config.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

// Fetch venue data
$result = mysqli_query($conn, "SELECT * FROM venues WHERE id=$id");
$venue = mysqli_fetch_assoc($result);

// Update venue
if(isset($_POST['update_venue'])){

    $venue_name = $_POST['venue_name'];
    $location = $_POST['location'];
    $capacity = $_POST['capacity'];
    $price = $_POST['price'];

    mysqli_query($conn, "UPDATE venues 
                         SET venue_name='$venue_name', 
                             location='$location', 
                             capacity='$capacity', 
                             price_per_day='$price'
                         WHERE id=$id");

    header("Location: manage_venues.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Venue - EVENTO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Edit Venue</h2>

    <form method="POST">
        <div class="mb-3">
            <label>Venue Name</label>
            <input type="text" name="venue_name" class="form-control"
                   value="<?php echo $venue['venue_name']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Location</label>
            <input type="text" name="location" class="form-control"
                   value="<?php echo $venue['location']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Capacity</label>
            <input type="number" name="capacity" class="form-control"
                   value="<?php echo $venue['capacity']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Price Per Day</label>
            <input type="number" name="price" class="form-control"
                   value="<?php echo $venue['price_per_day']; ?>" required>
        </div>

        <button type="submit" name="update_venue" class="btn btn-success">
            Update Venue
        </button>

        <a href="manage_venues.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>