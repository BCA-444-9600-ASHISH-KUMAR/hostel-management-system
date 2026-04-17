<?php
session_start();
include("../includes/db.php");

if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['room_id'])) {
    header("Location: available_rooms.php");
    exit();
}

$email = $_SESSION['student'];
$room_id = $_GET['room_id'];

// Get student id
$getStudent = "SELECT id FROM students WHERE email='$email'";
$resStudent = mysqli_query($conn, $getStudent);
$student = mysqli_fetch_assoc($resStudent);
$student_id = $student['id'];

// Get room details
$getRoom = "SELECT * FROM rooms WHERE id='$room_id' AND status='Available'";
$resRoom = mysqli_query($conn, $getRoom);

if (mysqli_num_rows($resRoom) == 0) {
    echo "Room not available.";
    exit();
}

$room = mysqli_fetch_assoc($resRoom);

// Handle Demo Payment
if (isset($_POST['pay_demo'])) {

    // 1. Insert into room_allocation
    mysqli_query($conn, "
        INSERT INTO room_allocation (student_id, room_id, allocation_date)
        VALUES ('$student_id', '$room_id', CURDATE())
    ");

    // 2. Insert fee record
    mysqli_query($conn, "
        INSERT INTO fees (student_id, amount, status)
        VALUES ('$student_id', '{$room['price']}', 'Paid')
    ");

    // 3. Update room status
    mysqli_query($conn, "
        UPDATE rooms SET status='Booked' WHERE id='$room_id'
    ");

    header("Location: my_room.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Room Payment</title>
</head>
<body>

<h2>Confirm & Pay</h2>

<p><strong>Room Number:</strong> <?php echo $room['room_number']; ?></p>
<p><strong>Capacity:</strong> <?php echo $room['capacity']; ?></p>
<p><strong>Price:</strong> ₹<?php echo $room['price']; ?></p>

<form method="post">
    <button type="submit" name="pay_demo">
        Pay Fee & Book Room (Demo)
    </button>
</form>

<hr>

<p><em>Online payment gateway will be integrated in future.</em></p>

<a href="available_rooms.php">Back</a>

</body>
</html>
