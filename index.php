<?php
include('includes/main_header.php');
include('includes/db.php');

/* Live Stats */
$students = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM students"));
$rooms = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM rooms"));
$complaints = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM complaints"));
$leaves = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leave_requests"));
?>

<style>
body {
    background: #f4f7fb;
}

/* HERO */
.hero {
    background: url('https://dynamic-media-cdn.tripadvisor.com/media/photo-o/10/09/bc/a2/basti-backpackers-hostel.jpg?w=900&h=500&s=1') center/cover no-repeat;
    color: white;
    padding: 100px 0;
    border-radius: 0 0 40px 40px;
    position: relative;
}

/* Dark overlay for readability */
.hero::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    border-radius: 0 0 40px 40px;
}

/* Keep text above overlay */
.hero .container {
    position: relative;
    z-index: 2;
}
.hero h1 {
    font-weight: 700;
}

/* STATS */
.stat-card {
    border-radius: 15px;
    transition: 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

/* FACILITIES */
.card {
    border-radius: 15px;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* IMAGE GALLERY */
.gallery img {
    border-radius: 15px;
    height: 200px;
    object-fit: cover;
    width: 100%;
}
</style>

<!-- HERO -->

<section class="hero text-center">
<div class="container">
    <h1 class="display-5">🏨 Hostel Management System</h1>
    <p class="mt-3">
        Comfortable, secure and modern living for students
    </p>

```
<a href="login.php" class="btn btn-light mt-3 px-4 fw-bold">
    Get Started
</a>
```

</div>
</section>

<!-- STATS -->

<section class="py-5">
<div class="container text-center">

<h2 class="mb-4 fw-bold">📊 Hostel Overview</h2>

<div class="row g-4">

<div class="col-md-3">
    <div class="card stat-card p-3 shadow-sm">
        <h3><?php echo $students; ?></h3>
        <p>Students</p>
    </div>
</div>

<div class="col-md-3">
    <div class="card stat-card p-3 shadow-sm">
        <h3><?php echo $rooms; ?></h3>
        <p>Rooms</p>
    </div>
</div>

<div class="col-md-3">
    <div class="card stat-card p-3 shadow-sm">
        <h3><?php echo $complaints; ?></h3>
        <p>Complaints</p>
    </div>
</div>

<div class="col-md-3">
    <div class="card stat-card p-3 shadow-sm">
        <h3><?php echo $leaves; ?></h3>
        <p>Leaves</p>
    </div>
</div>

</div>
</div>
</section>

<!-- GALLERY -->

<section class="py-5 bg-light">
<div class="container">

<h2 class="text-center mb-5 fw-bold">📸 Hostel Gallery</h2>

<div class="row g-4 gallery">

<div class="col-md-4">
<img src="https://images.unsplash.com/photo-1560448075-bb485b067938" alt="">
</div>

<div class="col-md-4">
<img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7" alt="">
</div>

<div class="col-md-4">
<img src="https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf" alt="">
</div>

</div>

</div>
</section>

<!-- FACILITIES -->

<section class="py-5">
<div class="container">

<h2 class="text-center mb-5 fw-bold">🏨 Our Hostel Facilities</h2>

<div class="row g-4">

<div class="col-md-3">
<div class="card p-4 text-center shadow-sm h-100">
<i class="fas fa-bed fa-2x text-primary mb-3"></i>
<h6 class="fw-bold">Comfortable Rooms</h6>
<p class="small text-muted">Clean, ventilated rooms with good beds</p>
</div>
</div>

<div class="col-md-3">
<div class="card p-4 text-center shadow-sm h-100">
<i class="fas fa-lock fa-2x text-success mb-3"></i>
<h6 class="fw-bold">Personal Lockers</h6>
<p class="small text-muted">Safe storage for your belongings</p>
</div>
</div>

<div class="col-md-3">
<div class="card p-4 text-center shadow-sm h-100">
<i class="fas fa-wifi fa-2x text-info mb-3"></i>
<h6 class="fw-bold">High-Speed WiFi</h6>
<p class="small text-muted">Fast internet for study & fun</p>
</div>
</div>

<div class="col-md-3">
<div class="card p-4 text-center shadow-sm h-100">
<i class="fas fa-shower fa-2x text-primary mb-3"></i>
<h6 class="fw-bold">Clean Bathrooms</h6>
<p class="small text-muted">24/7 water with hygiene</p>
</div>
</div>

<div class="col-md-3">
<div class="card p-4 text-center shadow-sm h-100">
<i class="fas fa-video fa-2x text-danger mb-3"></i>
<h6 class="fw-bold">CCTV Security</h6>
<p class="small text-muted">Safe environment with monitoring</p>
</div>
</div>

<div class="col-md-3">
<div class="card p-4 text-center shadow-sm h-100">
<i class="fas fa-fire-extinguisher fa-2x text-warning mb-3"></i>
<h6 class="fw-bold">Fire Safety</h6>
<p class="small text-muted">Emergency safety equipment</p>
</div>
</div>

<div class="col-md-3">
<div class="card p-4 text-center shadow-sm h-100">
<i class="fas fa-book fa-2x text-success mb-3"></i>
<h6 class="fw-bold">Study Area</h6>
<p class="small text-muted">Quiet learning environment</p>
</div>
</div>

<div class="col-md-3">
<div class="card p-4 text-center shadow-sm h-100">
<i class="fas fa-user-shield fa-2x text-dark mb-3"></i>
<h6 class="fw-bold">24/7 Security</h6>
<p class="small text-muted">Staff & guards available</p>
</div>
</div>

</div>

</div>
</section>

<!-- FOOTER -->

<footer class="bg-dark text-white text-center p-3 mt-5">
    © 2026 Hostel Management System | All Rights Reserved
</footer>

</body>
</html>
