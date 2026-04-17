<?php
session_start();
if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}

include('../includes/db.php');

$student_email = $_SESSION['student'];

/* Fetch student */
$result = mysqli_query($conn,
"SELECT * FROM students WHERE email='$student_email' LIMIT 1");

if (!$result || mysqli_num_rows($result) == 0) {
    die("Student record not found.");
}

$student = mysqli_fetch_assoc($result);
?>

<?php include('../includes/student_header.php'); ?>

<?php include('../includes/student_sidebar.php'); ?>

<style>
/* CARD */
.profile-card {
    border-radius: 15px;
    padding: 30px;
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* TABLE */
.profile-table th {
    width: 200px;
    color: #6c757d;
}

.profile-table td {
    font-weight: 500;
}

/* AVATAR */
.avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0d6efd, #00c6ff);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 30px;
    margin-bottom: 15px;
}
</style>

<div class="main-content">

<div class="container-fluid">

<h2 class="fw-bold mb-4">👤 My Profile</h2>

<div class="profile-card">

<!-- PROFILE HEADER -->

<div class="d-flex align-items-center mb-4">

<div class="avatar">
<?php echo strtoupper(substr($student['name'],0,1)); ?>
</div>

<div class="ms-3">
<h5 class="mb-0"><?php echo $student['name']; ?></h5>
<small class="text-muted"><?php echo $student['email']; ?></small>
</div>

</div>

<!-- DETAILS -->

<h6 class="fw-bold mb-3">Student Details</h6>

<table class="table profile-table">

<tr>
<th>Phone</th>
<td><?php echo $student['phone']; ?></td>
</tr>

<tr>
<th>Course</th>
<td><?php echo $student['course']; ?></td>
</tr>

<tr>
<th>Year</th>
<td><?php echo $student['year']; ?></td>
</tr>

</table>

</div>

</div>

</div>

</body>
</html>
