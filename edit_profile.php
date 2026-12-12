<?php
session_start();
include "db_connect.php"; // your database connection file

// check if user logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// get user data
$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn,$sql);
$user = mysqli_fetch_assoc($result);

// update profile
if(isset($_POST['update_profile'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    // update without password change
    if(empty($_POST['password'])){
        $update = "UPDATE users SET name='$name', email='$email' WHERE id='$user_id'";
    }
    else{
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $update = "UPDATE users SET name='$name', email='$email', password='$password' WHERE id='$user_id'";
    }
if(mysqli_query($conn,$update)){
    $success = true;
}
else{
    echo "Error updating profile";
}
    
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background: linear-gradient(135deg,#6a11cb,#2575fc);
height:100vh;
display:flex;
align-items:center;
justify-content:center;
font-family: Arial;
}

.card{
border-radius:15px;
}
</style>

</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="card shadow-lg">
<div class="card-header text-center bg-primary text-white">
<h3>Edit Profile</h3>
</div>

<div class="card-body">
    <?php if(isset($success)){ ?>
<div class="alert alert-success alert-dismissible fade show text-center shadow" role="alert">
    ✅ <strong>Success!</strong> Your profile has been updated successfully.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Full Name</label>
<input type="text" name="name" class="form-control"
value="<?php echo $user['name']; ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control"
value="<?php echo $user['email']; ?>" required>
</div>

<div class="mb-3">
<label class="form-label">New Password</label>
<input type="password" name="password" class="form-control"
placeholder="Leave blank to keep old password">
</div>

<button type="submit" name="update_profile" class="btn btn-primary w-100">
Update Profile
</button>

</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>