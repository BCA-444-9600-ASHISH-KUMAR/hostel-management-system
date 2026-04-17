<?php
session_start();
if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}

include('../includes/db.php');

/* Fetch available rooms */
$result = mysqli_query($conn,
"SELECT * FROM rooms WHERE status='Available' ORDER BY room_number");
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

/* TABLE STYLE */
.table thead {
    background: linear-gradient(90deg, #0d6efd, #00c6ff);
    color: white;
}

.table tbody tr:hover {
    background: #f1f7ff;
}

/* BADGE */
.badge {
    padding: 6px 10px;
}
</style>

<div class="main-content">

<div class="container-fluid">

<h2 class="fw-bold mb-4">🏠 Available Rooms</h2>

<div class="box">

<?php if (mysqli_num_rows($result) > 0): ?>

<table class="table table-hover">
<thead>
<tr>
<th>🏷 Room Number</th>
<th>👥 Capacity</th>
<th>📌 Status</th>
<th>💰 Price</th>
</tr>
</thead>

<tbody>

<?php while ($room = mysqli_fetch_assoc($result)): ?>

<tr>

<td><?php echo $room['room_number']; ?></td>
<td><?php echo $room['capacity']; ?></td>

<td>
<span class="badge bg-success">
<?php echo $room['status']; ?>
</span>
</td>

<td>₹<?php echo $room['price']; ?></td>

</tr>
<?php endwhile; ?>

</tbody>
</table>

<?php else: ?>

<p class="text-muted mb-0">No rooms are currently available.</p>
<?php endif; ?>

</div>

</div>

</div>

</body>
</html>
