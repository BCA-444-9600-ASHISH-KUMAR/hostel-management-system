<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
/* RESET */
body {
    overflow-x: hidden;
    background: #f4f7fb;
}

/* SIDEBAR */
.sidebar {
    width: 230px;
    height: calc(100vh - 70px);
    position: fixed;
    top: 70px;
    left: 0;
    background: linear-gradient(180deg, #1e293b, #0f172a);
    color: white;
    padding: 20px 10px;
    overflow-y: auto;
}

/* TITLE */
.sidebar h6 {
    color: #94a3b8;
    font-size: 12px;
    letter-spacing: 1px;
    margin-bottom: 15px;
}

/* LINKS */
.sidebar .nav-link {
    color: #cbd5e1;
    padding: 10px 15px;
    border-radius: 8px;
    transition: 0.3s;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* HOVER */
.sidebar .nav-link:hover {
    background: rgba(255,255,255,0.1);
    color: white;
    transform: translateX(5px);
}

/* ACTIVE */
.sidebar .nav-link.active {
    background: linear-gradient(90deg, #0d6efd, #00c6ff);
    color: white;
}

/* ICON */
.sidebar i {
    width: 20px;
}

/* MAIN CONTENT */
.main-content {
    margin-left: 230px;
    margin-top: 70px;
    height: calc(100vh - 70px);
    overflow-y: auto;
    padding: 20px;
}
</style>

<div class="sidebar">

<h6>STUDENT PANEL</h6>

<ul class="nav flex-column gap-2">

<li>
<a class="nav-link <?php if($current_page == 'dashboard.php') echo 'active'; ?>" href="dashboard.php">
<i class="fas fa-home"></i> Dashboard
</a>
</li>

<li>
<a class="nav-link <?php if($current_page == 'profile.php') echo 'active'; ?>" href="profile.php">
<i class="fas fa-user"></i> My Profile
</a>
</li>

<li>
<a class="nav-link <?php if($current_page == 'my_room.php') echo 'active'; ?>" href="my_room.php">
<i class="fas fa-bed"></i> My Room
</a>
</li>

<li>
<a class="nav-link <?php if($current_page == 'available_rooms.php') echo 'active'; ?>" href="available_rooms.php">
<i class="fas fa-door-open"></i> Available Rooms
</a>
</li>

<li>
<a class="nav-link <?php if($current_page == 'complaints.php') echo 'active'; ?>" href="complaints.php">
<i class="fas fa-exclamation-circle"></i> Complaints
</a>
</li>

<li>
<a class="nav-link <?php if($current_page == 'leave.php') echo 'active'; ?>" href="leave.php">
<i class="fas fa-plane-departure"></i> Leave Request
</a>
</li>

<li>
<a class="nav-link <?php if($current_page == 'notices.php') echo 'active'; ?>" href="notices.php">
<i class="fas fa-bullhorn"></i> Notices
</a>
</li>

<li>
<a class="nav-link <?php if($current_page == 'feedback.php') echo 'active'; ?>" href="feedback.php">
<i class="fas fa-comment-dots"></i> Feedback
</a>
</li>

</ul>

</div>
