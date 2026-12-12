<?php
session_start();
include("config.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($result);

if(isset($_POST['update_user'])){

$name = $_POST['name'];
$email = $_POST['email'];

mysqli_query($conn,"UPDATE users 
SET name='$name', email='$email' 
WHERE id=$id");

header("Location: view_users.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Edit User</h2>

<form method="POST">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control"
value="<?php echo $user['name']; ?>" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control"
value="<?php echo $user['email']; ?>" required>
</div>

<button type="submit" name="update_user" class="btn btn-success">
Update User
</button>

<a href="view_users.php" class="btn btn-secondary">Cancel</a>

</form>

</div>

</body>
</html>