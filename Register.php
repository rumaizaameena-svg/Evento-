<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("config.php");

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password, role) 
        VALUES ('$name', '$email', '$hashed_password', '$role')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Registration Successful');</script>";
    } else {
        echo "<script>alert('Error: Email may already exist');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - EVENTO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
body{
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url("images/event-bg.jpg");
    background-size: cover;
    background-position: center;
    height:100vh;
}
h2{
    color:white;
}
label{
    color:white;
}
</style>

</head>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
  <div class="card p-4 shadow-lg" style="width:400px;">  
    <h2 class="text-center text-dark">User Registration</h2>
    <form method="POST" class="mt-4">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter your name">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password">
        </div>
        <div class="mb-3">
<label>Register As</label>
<select name="role" class="form-control">
<option value="user">User</option>
<option value="vendor">Vendor</option>
</select>
</div>

        <button type="submit" name="register" class="btn btn-primary w-100">
            Register
        </button>
        <p class="text-center mt-3">
Already have an account? <a href="login.php">Login</a>
</p>
    </form>
</div>

</body>
</html>