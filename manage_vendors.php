<?php
session_start();
include("config.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$query = "SELECT event_vendors.id, users.name, users.email, event_vendors.service_type 
FROM event_vendors 
JOIN users ON event_vendors.vendor_id = users.id";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Vendors - EVENTO</title>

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
}

.title{
color:white;
text-align:center;
margin-bottom:30px;
font-weight:bold;
text-shadow:2px 2px 10px black;
}

.table-card{
background:white;
border-radius:15px;
padding:25px;
box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

.table th{
background:#343a40;
color:white;
}

.table tr:hover{
background:#f2f2f2;
transition:0.2s;
}

</style>

</head>

<body>

<div class="container mt-5">

<h2 class="title">Manage Vendors 👨‍💼</h2>

<a href="admin_dashboard.php" class="btn btn-dark mb-4">
⬅ Back to Dashboard
</a>

<div class="table-card">

<table class="table table-bordered table-hover">

<tr>
<th>ID</th>
<th>Vendor Name</th>
<th>Email</th>
<th>Service</th>
<th>Action</th>
</tr>

<?php
if(mysqli_num_rows($result) > 0){
while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td>
<span class="badge bg-primary">
<?php echo $row['service_type']; ?>
</span>
</td>

<td>

<a href="delete_vendor.php?id=<?php echo $row['id']; ?>" 
class="btn btn-danger btn-sm">
<i class="bi bi-trash"></i> Delete
</a>

</td>

</tr>

<?php
}
}else{
echo "<tr><td colspan='5' class='text-center'>No vendors found</td></tr>";
}
?>

</table>

</div>

</div>

</body>
</html>