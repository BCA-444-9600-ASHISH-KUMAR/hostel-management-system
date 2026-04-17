<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

//include('../includes/main_header.php');
include('../includes/db.php');
include('../includes/admin_header.php'); 
include('../includes/admin_sidebar.php'); 
$success = "";
$error   = "";

$selected_student = null;

if (isset($_GET['student_id'])) {
    $selected_student = $_GET['student_id'];
}

/* ALLOCATE ROOM */
if (isset($_POST['allocate'])) {

    $student_id = $_POST['student_id'];
    $room_id    = $_POST['room_id'];
    $date       = date('Y-m-d');

    $check_student = mysqli_query($conn,
        "SELECT id FROM room_allocation WHERE student_id='$student_id'"
    );

    if (mysqli_num_rows($check_student) > 0) {
        $error = "This student already has a room.";
    } else {

        $check_room = mysqli_query($conn,
            "SELECT id FROM room_allocation WHERE room_id='$room_id'"
        );

        if (mysqli_num_rows($check_room) > 0) {
            $error = "Room already allocated.";
        } else {

            mysqli_query($conn,
                "INSERT INTO room_allocation (student_id, room_id, allocation_date)
                 VALUES ('$student_id','$room_id','$date')"
            );

            mysqli_query($conn,
                "UPDATE rooms SET status='Occupied' WHERE id='$room_id'"
            );

            $success = "Room allocated successfully.";
        }
    }
}
?>

<style>
body {
    background: #f4f7fb;
}

.box {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    animation: fadeIn 0.5s ease;
}

.form-control {
    border-radius: 10px;
    padding: 10px;
}

.btn {
    border-radius: 8px;
    padding: 8px 20px;
}

@keyframes fadeIn {
    from {opacity:0; transform: translateY(10px);}
    to {opacity:1; transform: translateY(0);}
}
</style>

<div class="main-content">
<div class="container-fluid">

<h2 class="fw-bold mb-4">🏨 Allocate Room</h2>

<?php if ($success): ?>

<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($error): ?>

<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="box">

<h5 class="mb-4">📋 Room Allocation Form</h5>

<form method="post">

<!-- STUDENT -->

<div class="mb-3">
<label class="mb-1">👤 Select Student</label>
<select name="student_id" class="form-control" required>

<option value="">Select Student</option>

<?php
$students = mysqli_query($conn,"SELECT * FROM students");

while ($row = mysqli_fetch_assoc($students)) {

$selected = ($selected_student == $row['id']) ? "selected" : "";

echo "<option value='".$row['id']."' $selected>"
     .$row['name']." (".$row['email'].")"
     ."</option>";
}
?>

</select>
</div>

<!-- ROOM -->

<div class="mb-4">
<label class="mb-1">🏠 Select Available Room</label>
<select name="room_id" class="form-control" required>

<option value="">Select Room</option>

<?php
$rooms = mysqli_query($conn,
    "SELECT * FROM rooms WHERE status='Available'"
);

while ($room = mysqli_fetch_assoc($rooms)) {

echo "<option value='".$room['id']."'>"
     ."Room ".$room['room_number']
     ." | Capacity ".$room['capacity']
     ." | ₹".$room['price']
     ."</option>";
}
?>

</select>
</div>

<button type="submit" name="allocate" class="btn btn-primary">
Allocate Room
</button>
<a href="report_room_pdf.php" class="btn btn-danger mb-3">
    Download PDF Report
</a>
</form>

</div>

</div>
</div>
</body>
</html>
