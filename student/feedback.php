<?php
session_start();
if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}

include('../includes/db.php');

$email = $_SESSION['student'];

/* Get student ID */
$res = mysqli_query($conn,
"SELECT id FROM students WHERE email='$email'");
$student = mysqli_fetch_assoc($res);
$student_id = $student['id'];

$message = "";

/* Submit feedback */
if (isset($_POST['submit'])) {
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);

    if ($feedback == "") {
        $message = "Feedback cannot be empty.";
    } else {
        mysqli_query($conn,
        "INSERT INTO feedback (student_id, message)
         VALUES ('$student_id', '$feedback')");
        $message = "Feedback submitted successfully.";
    }
}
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

/* TEXTAREA */
textarea {
    border-radius: 10px;
}
</style>

<div class="main-content">

<div class="container-fluid">

<h2 class="fw-bold mb-4">💬 Submit Feedback</h2>

<!-- MESSAGE -->

<?php if ($message): ?>

<div class="alert alert-success"><?php echo $message; ?></div>
<?php endif; ?>

<div class="box">

<form method="post">

<div class="mb-3">
<label class="form-label">Your Feedback</label>
<textarea name="feedback" class="form-control" rows="5"
placeholder="Write your feedback here..." required></textarea>
</div>

<button type="submit" name="submit" class="btn btn-primary">
Submit Feedback
</button>

<a href="dashboard.php" class="btn btn-secondary ms-2">
Back
</a>

</form>

</div>

</div>

</div>

</body>
</html>
