<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

include('../includes/db.php');

/* Fetch feedback */
$result = mysqli_query($conn,
"SELECT 
    feedback.id,
    students.name,
    students.email,
    feedback.message,
    feedback.created_at
 FROM feedback
 JOIN students ON feedback.student_id = students.id
 ORDER BY feedback.id DESC");

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<?php include('../includes/admin_header.php'); ?>

<?php include('../includes/admin_sidebar.php'); ?>

<style>
.box {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* TABLE */
.table thead {
    background: linear-gradient(90deg, #0d6efd, #00c6ff);
    color: white;
}

.table tbody tr:hover {
    background: #f1f7ff;
}
</style>

<div class="main-content">

<div class="container-fluid">

<h2 class="fw-bold mb-4">💬 Student Feedback</h2>

<div class="box">

<?php if (mysqli_num_rows($result) > 0): ?>

<table class="table table-hover">

<thead>
<tr>
<th>ID</th>
<th>👤 Student</th>
<th>📧 Email</th>
<th>💬 Feedback</th>
<th>📅 Date</th>
</tr>
</thead>

<tbody>

<?php while ($row = mysqli_fetch_assoc($result)): ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['message']; ?></td>
<td><?php echo $row['created_at']; ?></td>

</tr>
<?php endwhile; ?>

</tbody>

</table>

<?php else: ?>

<p class="text-muted">No feedback submitted yet.</p>
<?php endif; ?>

</div>

</div>

</div>

</body>
</html>
