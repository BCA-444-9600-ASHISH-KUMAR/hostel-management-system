<?php
session_start();
if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}

include('../includes/db.php');

$student_email = $_SESSION['student'];

/* Get student ID */
$res = mysqli_query($conn,
"SELECT id FROM students WHERE email='$student_email' LIMIT 1");

if (mysqli_num_rows($res) == 0) {
    die("Student record not found.");
}

$student = mysqli_fetch_assoc($res);
$student_id = $student['id'];

/* Get allocation */
$allocation_result = mysqli_query($conn,
"SELECT * FROM room_allocation WHERE student_id='$student_id' LIMIT 1");
?>

<?php include('../includes/student_header.php'); ?>

<?php include('../includes/student_sidebar.php'); ?>

<style>
.box {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* TABLE */
.table th {
    width: 200px;
    color: #6c757d;
}

.table td {
    font-weight: 500;
}
</style>

<div class="main-content">

<div class="container-fluid">

<h2 class="fw-bold mb-4">🏠 My Room</h2>

<?php
if (mysqli_num_rows($allocation_result) == 1):

$allocation = mysqli_fetch_assoc($allocation_result);
$room_id = $allocation['room_id'];

$room_result = mysqli_query($conn,
"SELECT * FROM rooms WHERE id='$room_id' LIMIT 1");

if (mysqli_num_rows($room_result) == 1):

$room = mysqli_fetch_assoc($room_result);
?>

<div class="box">

<h5 class="mb-3">Room Information</h5>

<table class="table">

<tr>
<th>Room Number</th>
<td><?php echo $room['room_number']; ?></td>
</tr>

<tr>
<th>Capacity</th>
<td><?php echo $room['capacity']; ?></td>
</tr>

<tr>
<th>Status</th>
<td>
<span class="badge bg-success">
<?php echo $room['status']; ?>
</span>
</td>
</tr>

<tr>
<th>Price</th>
<td>₹<?php echo $room['price']; ?></td>
</tr>

<tr>
<th>Allocated On</th>
<td><?php echo $allocation['allocation_date']; ?></td>
</tr>

</table>

</div>

<?php else: ?>

<div class="alert alert-danger">
Room details not found.
</div>

<?php endif; ?>

<?php else: ?>

<div class="alert alert-warning">
<i class="fas fa-info-circle me-1"></i>
No room has been allocated to you yet.
</div>

<?php endif; ?>

</div>

</div>

</body>
</html>
