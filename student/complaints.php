<?php
session_start();
if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}

include('../includes/db.php');

$student_email = $_SESSION['student'];
$success = "";
$error = "";

/* Get student ID */
$student_result = mysqli_query($conn,
"SELECT id FROM students WHERE email='$student_email' LIMIT 1");

if (mysqli_num_rows($student_result) == 0) {
    die("Student record not found.");
}

$student = mysqli_fetch_assoc($student_result);
$student_id = $student['id'];

/* Submit complaint */
if (isset($_POST['submit_complaint'])) {
    $complaint = $_POST['complaint'];

    if ($complaint == "") {
        $error = "Complaint cannot be empty.";
    } else {
        mysqli_query($conn,
        "INSERT INTO complaints (student_id, complaint, status)
         VALUES ('$student_id', '$complaint', 'Pending')");
        $success = "Complaint submitted successfully.";
    }
}

/* Fetch complaints */
$complaints_result = mysqli_query($conn,
"SELECT * FROM complaints WHERE student_id='$student_id' ORDER BY id DESC");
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
.table thead {
    background: linear-gradient(90deg, #0d6efd, #00c6ff);
    color: white;
}

.table tbody tr:hover {
    background: #f1f7ff;
}

/* TEXTAREA */
textarea {
    border-radius: 10px;
}
</style>

<div class="main-content">

<div class="container-fluid">

<h2 class="fw-bold mb-4">📢 Complaints</h2>

<?php if ($success): ?>

<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($error): ?>

<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<!-- FORM -->

<div class="box mb-4">

<h5 class="mb-3">➕ Submit Complaint</h5>

<form method="post">

<div class="mb-3">
<textarea name="complaint" rows="4" class="form-control"
placeholder="Write your complaint..." required></textarea>
</div>

<button type="submit" name="submit_complaint" class="btn btn-primary">
<i class="fas fa-paper-plane me-1"></i> Submit
</button>

</form>

</div>

<!-- TABLE -->

<div class="box">

<h5 class="mb-3">📋 My Complaints</h5>

<?php if (mysqli_num_rows($complaints_result) > 0): ?>

<table class="table table-hover">
<thead>
<tr>
<th>ID</th>
<th>📝 Complaint</th>
<th>📌 Status</th>
</tr>
</thead>

<tbody>

<?php while ($row = mysqli_fetch_assoc($complaints_result)): ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['complaint']; ?></td>

<td>
<?php if ($row['status'] == 'Pending'): ?>
<span class="badge bg-warning text-dark">Pending</span>
<?php else: ?>
<span class="badge bg-success">Resolved</span>
<?php endif; ?>
</td>

</tr>
<?php endwhile; ?>

</tbody>
</table>

<?php else: ?>

<p class="text-muted">No complaints submitted yet.</p>
<?php endif; ?>

</div>

</div>

</div>

</body>
</html>
