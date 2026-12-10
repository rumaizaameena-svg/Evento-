<?php
session_start();
include("config.php");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == 'admin'){
    header("Location: admin_dashboard.php");
}
elseif($user['role'] == 'vendor'){
    header("Location: vendor_dashboard.php");
}
else{
    header("Location: user_dashboard.php");
}
            exit();

        } else {
            echo "<script>alert('Wrong Password');</script>";
        }

    } else {
        echo "<script>alert('User not found');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - EVENTO</title>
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
    color:dark;
}
</style>
</head>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
  <div class="card p-4 shadow-lg" style="width:400px;">  
    <h2 class="text-center text-dark">User login</h2>
    <form method="POST" class="mt-4">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" name="login" class="btn btn-success w-100">
            Login
        </button>

    </form>
</div>

</body>
</html>