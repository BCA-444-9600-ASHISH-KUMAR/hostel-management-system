<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

include('../includes/main_header.php');
include('../includes/admin_sidebar.php');
include('../includes/db.php');

/* Counts */
$students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM students"))['total'];
$rooms = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM rooms"))['total'];
$allocations = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM room_allocation"))['total'];
$complaints = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM complaints"))['total'];
$feedback = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM feedback"))['total'];
$leave = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM leave_requests"))['total'];
$Notice = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM notices"))['total'];

?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body { background: #f4f7fb; }

/* Cards */
.dashboard-card {
    border-radius: 18px;
    padding: 25px;
    color: white;
    transition: 0.3s;
}

.dashboard-card:hover {
    transform: translateY(-10px);
}

.bg1 { background: linear-gradient(135deg, #4facfe, #00f2fe); }
.bg2 { background: linear-gradient(135deg, #43e97b, #38f9d7); }
.bg3 { background: linear-gradient(135deg, #fa709a, #fee140); }
.bg4 { background: linear-gradient(135deg, #30cfd0, #330867); }
.bg5 { background: linear-gradient(135deg, #f83600, #f9d423); }
.bg6 { background: linear-gradient(135deg, #667eea, #764ba2); }

/* Chart box */
.chart-box {
    background: white;
    padding: 20px;
    border-radius: 15px;
}
</style>

<div class="main-content">
<div class="container-fluid">

<h2 class="text-center fw-bold mb-4">Admin Dashboard</h2>

<div class="row g-4">

<div class="col-md-4">
<a href="manage_students.php" style="text-decoration:none;">
<div class="dashboard-card bg1">
<h6>Students</h6>
<h2><?php echo $students; ?></h2>
</div>
</a>
</div>

<div class="col-md-4">
<a href="manage_rooms.php" style="text-decoration:none;">    
<div class="dashboard-card bg2">
<h6>Rooms</h6>
<h2><?php echo $rooms; ?></h2>
</div>
</a>
</div>

<div class="col-md-4">
<a href="view_bookings.php" style="text-decoration:none;">
<div class="dashboard-card bg3">
<h6>Allocations</h6>
<h2><?php echo $allocations; ?></h2>
</div>
</a>
</div>

<div class="col-md-4">
<a href="manage_leave.php" style="text-decoration:none;">
<div class="dashboard-card bg4">
<h6>Leave</h6>
<h2><?php echo $leave; ?></h2>
</div>
</a>
</div>

<div class="col-md-4">
<a href="manage_complaints.php" style="text-decoration:none;">   
<div class="dashboard-card bg5">
<h6>Complaints</h6>
<h2><?php echo $complaints; ?></h2>
</div>
</a>
</div>

<div class="col-md-4">
<a href="view_feedback.php" style="text-decoration:none;">
<div class="dashboard-card bg6">
<h6>Feedback</h6>
<h2><?php echo $feedback; ?></h2>
</div>
</a>
</div>

<div class="col-md-4">
<a href="notices.php" style="text-decoration:none;">
<div class="dashboard-card bg6">
<h6>Notice</h6>
<h2><?php echo $Notice; ?></h2>
</div>
</a>
</div>

</div>

</div>

<!-- 📊 CHART -->

<div class="row mt-5">
<div class="col-md-12">
<div class="chart-box shadow-sm">
<h5 class="mb-3">System Analytics</h5>
<canvas id="myChart"></canvas>
</div>
</div>
</div>

</div>

<script>
const ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Students', 'Rooms', 'Allocations', 'Leave', 'Complaints', 'Feedback','Notice'],
        datasets: [{
            label: 'System Data',
            data: [<?php echo $students ?>, <?php echo $rooms ?>, <?php echo $allocations ?>, <?php echo $leave ?>, <?php echo $complaints ?>, <?php echo $feedback ?>, <?php echo $Notice ?>]
        }]
    }
});
</script>

</body>
</html>
