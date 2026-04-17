<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student | Hostel Management</title>

<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    background: #f4f7fb;
    overflow-x: hidden;
}

/* NAVBAR */
.navbar {
    height: 70px;
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 1000;
}

/* BRAND */
.navbar-brand {
    font-weight: bold;
    font-size: 18px;
}

/* LOGOUT BUTTON */
.btn-logout {
    border-radius: 8px;
}
</style>

</head>

<body>

<nav class="navbar navbar-light bg-white shadow-sm px-4">

<span class="navbar-brand">🏨 Hostel Management System</span>

<div>
<a href="../logout.php" class="btn btn-outline-danger btn-sm btn-logout">
<i class="fas fa-sign-out-alt"></i> Logout
</a>
</div>

</nav>
