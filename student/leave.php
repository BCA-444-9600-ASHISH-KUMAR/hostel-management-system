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
$res = mysqli_query($conn,
"SELECT id FROM students WHERE email='$student_email' LIMIT 1");

if (!$res || mysqli_num_rows($res) == 0) {
    die("Student not found.");
}

$student = mysqli_fetch_assoc($res);
$student_id = $student['id'];

/* Apply leave */
if (isset($_POST['apply_leave'])) {
    $from_date = $_POST['from_date'];
    $to_date   = $_POST['to_date'];
    $reason    = $_POST['reason'];

    if ($from_date == "" || $to_date == "" || $reason == "") {
        $error = "All fields are required.";
    } else {
        mysqli_query($conn,
        "INSERT INTO leave_requests (student_id, from_date, to_date, reason, status)
         VALUES ('$student_id','$from_date','$to_date','$reason','Pending')");
        $success = "Leave request submitted successfully.";
    }
}

/* Fetch history */
$leave_result = mysqli_query($conn,
"SELECT * FROM leave_requests WHERE student_id='$student_id' ORDER BY id DESC");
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

/* INPUTS */
input, textarea {
    border-radius: 10px;
}
</style>

<div class="main-content">

<div class="container-fluid">

<h2 class="fw-bold mb-4">✈️ Leave Request</h2>

<?php if ($success): ?>

<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($error): ?>

<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<!-- APPLY FORM -->

<div class="box mb-4">

<h5 class="mb-3">➕ Apply for Leave</h5>

<form method="post">

<div class="row">

<div class="col-md-4 mb-3">
<label>From Date</label>
<input type="date" name="from_date" class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>To Date</label>
<input type="date" name="to_date" class="form-control" required>
</div>

</div>

<div class="mb-3">
<label>Reason</label>
<textarea name="reason" class="form-control" rows="3"
placeholder="Enter reason..." required></textarea>
</div>

<button type="submit" name="apply_leave" class="btn btn-primary">
<i class="fas fa-paper-plane me-1"></i> Submit
</button>

</form>

</div>

<!-- HISTORY -->

<div class="box">

<h5 class="mb-3">📋 My Leave Requests</h5>

<?php if (mysqli_num_rows($leave_result) > 0): ?>

<table class="table table-hover">
<thead>
<tr>
<th>ID</th>
<th>📅 From</th>
<th>📅 To</th>
<th>📌 Status</th>
</tr>
</thead>

<tbody>

<?php while ($row = mysqli_fetch_assoc($leave_result)): ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['from_date']; ?></td>
<td><?php echo $row['to_date']; ?></td>

<td>
<?php if ($row['status'] == 'Pending'): ?>
<span class="badge bg-warning text-dark">Pending</span>
<?php elseif ($row['status'] == 'Approved'): ?>
<span class="badge bg-success">Approved</span>
<?php else: ?>
<span class="badge bg-danger">Rejected</span>
<?php endif; ?>
</td>

</tr>
<?php endwhile; ?>

</tbody>
</table>

<?php else: ?>

<p class="text-muted">No leave requests yet.</p>
<?php endif; ?>

</div>

</div>

</div>

</body>
</html>
