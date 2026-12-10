<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - EVENTO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Welcome, <?php echo $_SESSION['user_name']; ?> 🎉</h2>
    <p>This is your dashboard.</p>

    <a href="logout.php" class="btn btn-danger">Logout</a>
    <br><br>
    <a  href="create_event.php" class="btn btn-success">Create Event</a
    <br><br>
    <a href="my_events.php" class="btn btn-primary">View My Events</a>
    <a href="view_events.php" class="btn btn-info">View My Events</a>
</div>

</body>
</html>