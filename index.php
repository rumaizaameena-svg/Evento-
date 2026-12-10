<!DOCTYPE html>
<html>
<head>
    <title>EVENTO - Smart Event Organizer</title>
<style>

.hero{
    height:100vh;
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
    url("images/event-bg.jpg");
    background-size:cover;
    background-position:center;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    color:white;
}

.hero h1{
    font-size:55px;
    font-weight:bold;
}

.hero p{
    font-size:20px;
    margin:15px 0;
}

.btn-start{
    background:#ff9800;
    padding:12px 30px;
    color:white;
    font-size:18px;
    border-radius:30px;
    text-decoration:none;
}

</style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid p-0">
        <a class="navbar-brand" href="#">EVENTO</a>
        <div>
            <a href="login.php" class="btn btn-outline-light">Login</a>
            <a href="register.php" class="btn btn-warning">Register</a>
        </div>
    </div>
</nav>

<div class="container text-center mt-5">
    <section class="hero">
    <div class="hero-content">
        <h1>Plan Your Event Smartly with Evento </h1>
        <p>All-in-one platform for Venue, Catering, Decoration & Transport</p>
        <a href="register.php" class="btn btn-warning btn-lg mt-3">Get Started</a>
    </div>
</section>
<!-- SERVICES SECTION -->
<section class="container text-center mt-5">
    <h2 class="mb-4">Our Services</h2>
    <div class="row">

        <div class="col-md-3">
            <h4>🏛 Venue Booking</h4>
            <p>Find the best venue for your event.</p>
        </div>

        <div class="col-md-3">
            <h4>🍽 Catering</h4>
            <p>Choose top catering vendors easily.</p>
        </div>

        <div class="col-md-3">
            <h4>🎀 Decoration</h4>
            <p>Beautiful decorations for your events.</p>
        </div>

        <div class="col-md-3">
            <h4>🚗 Transport</h4>
            <p>Arrange travel for guests smoothly.</p>
        </div>

    </div>
</section>
<footer class="bg-dark text-white text-center p-3 mt-5">
    <p>© 2026 EVENTO - Smart Event Organizer</p>
    <p>Email: support@evento.com</p>
</footer>
</div>
    
</div>

</body>
</html>