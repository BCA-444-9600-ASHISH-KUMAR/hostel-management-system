<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Hostel Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { font-family: 'Poppins', sans-serif; }
.navbar { padding: 15px 40px; }
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
<div class="container">
    <a class="navbar-brand fw-bold text-primary" href="/hostel/index.php">HostelMS</a>

    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">

            <li class="nav-item">
                <a class="nav-link" href="/hostel/index.php">Home</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/hostel/student/dashboard.php">Student</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="/hostel/admin/dashboard.php">Admin</a>
            </li>
            <li class="nav-item me-3">
    <button class="btn btn-light" onclick="toggleDarkMode()">🌙</button>
</li>

<li class="nav-item me-3">
<!--  <span style="font-size:20px;">🔔</span>  -->
</li>

            <?php if(isset($_SESSION['admin']) || isset($_SESSION['student'])) { ?>
                <li class="nav-item">
                    <a class="btn btn-danger ms-3" href="/hostel/logout.php">Logout</a>
                </li>
            <?php } else { ?>
                <li class="nav-item">
                    <a class="btn btn-primary ms-3" href="/hostel/login.php">Login</a>
                </li>
            <?php } ?>

        </ul>
    </div>
</div>
</nav>
<script>
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");
}
</script>

<style>
.dark-mode {
    background: #121212 !important;
    color: white !important;
}
.dark-mode .dashboard-card {
    color: white;
}
</style>