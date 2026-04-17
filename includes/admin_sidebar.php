<style>
.sidebar {
    width: 230px;
    height: 100vh;
    position: fixed;
    top: 70px;
    left: 0;
    background: linear-gradient(180deg, #1e293b, #0f172a);
    color: white;
    padding: 20px 10px;
    overflow-y: auto;
}

/* Title */
.sidebar h6 {
    color: #94a3b8;
    font-size: 12px;
    letter-spacing: 1px;
    margin-bottom: 15px;
}

/* Links */
.sidebar .nav-link {
    color: #cbd5e1;
    padding: 10px 15px;
    border-radius: 8px;
    transition: 0.3s;
    font-size: 14px;
}

/* Hover */
.sidebar .nav-link:hover {
    background: rgba(255,255,255,0.1);
    color: white;
    transform: translateX(5px);
}

/* Active */
.sidebar .nav-link.active {
    background: linear-gradient(90deg, #0d6efd, #00c6ff);
    color: white;
}

/* Icons */
.sidebar i {
    width: 20px;
}

/* CONTENT SHIFT */
.main-content {
    margin-left: 230px;
    padding: 20px;
}
</style>

<div class="sidebar">

<h6>ADMIN PANEL</h6>

<<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="col-md-2 sidebar p-3">
    <h6 class="text-muted mb-3">ADMIN PANEL</h6>


<ul class="nav flex-column gap-1">

    <li class="nav-item">
        <a class="nav-link <?php if($current_page=='dashboard.php') echo 'active'; ?>" href="dashboard.php">
            <i class="fas fa-chart-line me-2"></i> Dashboard
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?php if($current_page=='manage_students.php') echo 'active'; ?>" href="manage_students.php">
            <i class="fas fa-users me-2"></i> Students
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?php if($current_page=='manage_rooms.php') echo 'active'; ?>" href="manage_rooms.php">
            <i class="fas fa-bed me-2"></i> Rooms
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?php if($current_page=='allocate_room.php') echo 'active'; ?>" href="allocate_room.php">
            <i class="fas fa-door-open me-2"></i> Allocate Room
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?php if($current_page=='deallocate_room.php') echo 'active'; ?>" href="deallocate_room.php">
            <i class="fas fa-sign-out-alt me-2"></i> De-Allocate Room
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?php if($current_page=='view_bookings.php') echo 'active'; ?>" href="view_bookings.php">
            <i class="fas fa-book me-2"></i> Bookings
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?php if($current_page=='manage_complaints.php') echo 'active'; ?>" href="manage_complaints.php">
            <i class="fas fa-exclamation-circle me-2"></i> Complaints
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?php if($current_page=='manage_leave.php') echo 'active'; ?>" href="manage_leave.php">
            <i class="fas fa-plane-departure me-2"></i> Leave
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?php if($current_page=='notices.php') echo 'active'; ?>" href="notices.php">
            <i class="fas fa-bullhorn me-2"></i> Notices
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?php if($current_page=='view_feedback.php') echo 'active'; ?>" href="view_feedback.php">
            <i class="fas fa-comment-dots me-2"></i> Feedback
        </a>
    </li>

</ul>

</div>


</div>
