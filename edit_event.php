<?php
session_start();
include("config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM events WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $event_name = $_POST['event_name'];
    $event_date = $_POST['event_date'];
    $venue_id = $_POST['venue_id'];

$update = "UPDATE events 
           SET event_name='$event_name', event_date='$event_date', venue_id='$venue_id'
           WHERE id='$id'";

    mysqli_query($conn, $update);

    header("Location: my_events.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Event</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h2>Edit Event</h2>

<form method="POST">
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="event_name" class="form-control"
               value="<?php echo $row['event_name']; ?>">
    </div>

    <div class="mb-3">
        <label>Date</label>
        <input type="date" name="event_date" class="form-control"
               value="<?php echo $row['event_date']; ?>">
    </div>

    <div class="mb-3">
        <label>Venue</label>
        <select name="venue_id" class="form-control">
<?php
$venues = mysqli_query($conn,"SELECT * FROM venues");

while($v = mysqli_fetch_assoc($venues)){

$selected = ($v['id'] == $row['venue_id']) ? "selected" : "";

echo "<option value='".$v['id']."' $selected>".$v['venue_name']."</option>";
}
?>
</select>

    <button type="submit" name="update" class="btn btn-success">
        Update Event
    </button>
</form>

</div>
</body>
</html>