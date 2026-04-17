<?php
session_start();
if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}

include('../includes/student_header.php');
include('../includes/student_sidebar.php');
include('../includes/db.php');

$student_email = $_SESSION['student'];

/* Get student ID */
$student = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT id FROM students WHERE email='$student_email' LIMIT 1"));
$student_id = $student['id'];

/* Room */
$room = mysqli_query($conn,
"SELECT id FROM room_allocation WHERE student_id='$student_id'");
$is_allocated = mysqli_num_rows($room) > 0;
$room_status = $is_allocated ? "Allocated" : "Not Allocated";

/* Complaints */
$complaints = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM complaints WHERE student_id='$student_id'"))['total'];

/* Leave */
$leave_q = mysqli_query($conn,
"SELECT status FROM leave_requests WHERE student_id='$student_id' ORDER BY id DESC LIMIT 1");
$leave_status = (mysqli_num_rows($leave_q)>0)
? mysqli_fetch_assoc($leave_q)['status'] : "No Request";

/* Notices */
$notices = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM notices"))['total'];
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body { background:#f4f7fb; }

/* CARDS */
.card-box {
    border-radius:18px;
    padding:25px;
    color:white;
    transition:0.3s;
}

.card-box:hover {
    transform: translateY(-10px);
}

/* GRADIENTS */
.bg1 { background: linear-gradient(135deg,#4facfe,#00f2fe); }
.bg2 { background: linear-gradient(135deg,#43e97b,#38f9d7); }
.bg3 { background: linear-gradient(135deg,#fa709a,#fee140); }
.bg4 { background: linear-gradient(135deg,#30cfd0,#330867); }
.bg5 { background: linear-gradient(135deg,#f83600,#f9d423); }
.bg6 { background: linear-gradient(135deg,#667eea,#764ba2); }

.icon {
    font-size:22px;
    opacity:0.9;
}

.value {
    font-size:26px;
    font-weight:bold;
}
</style>

<div class="main-content">

<div class="container-fluid py-4">


<h2 class="fw-bold mb-4">🎓 Student Dashboard</h2>

<div class="row g-4">

<!-- ROOM -->

<div class="col-md-4">
<a href="my_room.php" class="text-decoration-none">
<div class="card-box bg1">
<i class="fas fa-bed icon"></i>
<div class="mt-2">My Room</div>
<div class="value"><?php echo $room_status; ?></div>
</div>
</a>
</div>

<!-- LEAVE -->

<div class="col-md-4">
<a href="leave.php" class="text-decoration-none">
<div class="card-box bg2">
<i class="fas fa-plane-departure icon"></i>
<div class="mt-2">Leave Status</div>
<div class="value"><?php echo $leave_status; ?></div>
</div>
</a>
</div>

<!-- COMPLAINTS -->

<div class="col-md-4">
<a href="complaints.php" class="text-decoration-none">
<div class="card-box bg3">
<i class="fas fa-exclamation-circle icon"></i>
<div class="mt-2">Complaints</div>
<div class="value"><?php echo $complaints; ?></div>
</div>
</a>
</div>

<!-- NOTICES -->

<div class="col-md-4">
<a href="notices.php" class="text-decoration-none">
<div class="card-box bg4">
<i class="fas fa-bullhorn icon"></i>
<div class="mt-2">Notices</div>
<div class="value"><?php echo $notices; ?></div>
</div>
</a>
</div>

<!-- BOOK ROOM -->

<?php if (!$is_allocated): ?>

<div class="col-md-4">
<a href="book_room.php" class="text-decoration-none">
<div class="card-box bg5">
<i class="fas fa-door-open icon"></i>
<div class="mt-2">Book Room</div>
<div class="value">Apply</div>
</div>
</a>
</div>
<?php endif; ?>

<!-- FEEDBACK -->

<div class="col-md-4">
<a href="feedback.php" class="text-decoration-none">
<div class="card-box bg6">
<i class="fas fa-comment-dots icon"></i>
<div class="mt-2">Feedback</div>
<div class="value">Give</div>
</div>
</a>
</div>

</div>

</div>
</div>

</body>
</html>
