<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

include('../includes/db.php');
include('../includes/admin_header.php');
include('../includes/admin_sidebar.php');

$success = "";
$error = "";

/* ADD ROOM */
if (isset($_POST['add_room'])) {

    $room_number = trim($_POST['room_number']);
    $capacity    = trim($_POST['capacity']);
    $price       = trim($_POST['price']);
    $status      = 'Available';

    // Validation
    if ($room_number == "" || $capacity == "" || $price == "") {
        $error = "All fields are required.";
    }
    elseif ($room_number <= 0 || $capacity <= 0 || $price < 0) {
        $error = "Values must be positive.";
    }
    else {

        // Check duplicate room
        $check = mysqli_query($conn,
        "SELECT * FROM rooms WHERE room_number='$room_number'");

        if (mysqli_num_rows($check) > 0) {
            $error = "Room number already exists!";
        } else {

            mysqli_query($conn,
            "INSERT INTO rooms (room_number, capacity, status, price)
             VALUES ('$room_number', '$capacity', '$status', '$price')");

            $success = "Room added successfully.";
        }
    }
}

/* DELETE ROOM */
if (isset($_GET['delete'])) {

    $room_id = $_GET['delete'];

    $check = mysqli_query($conn,
    "SELECT id FROM room_allocation WHERE room_id='$room_id'");

    if (mysqli_num_rows($check) > 0) {
        $error = "Cannot delete allocated room.";
    } else {
        mysqli_query($conn,
        "DELETE FROM rooms WHERE id='$room_id'");
        $success = "Room deleted successfully.";
    }
}

/* FETCH */
$result = mysqli_query($conn,
"SELECT * FROM rooms ORDER BY room_number");
?>

<style>
body { background: #f4f7fb; }

.box {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.form-control { border-radius: 10px; }

.table thead {
    background: linear-gradient(90deg, #007bff, #00c6ff);
    color: white;
}

.table tbody tr:hover { background: #f1f7ff; }

#search {
    border-radius: 10px;
    padding: 10px;
}
</style>

<div class="main-content">
<div class="container-fluid">

<h2 class="fw-bold mb-4">🏠 Manage Rooms</h2>

<?php if ($success): ?>

<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($error): ?>

<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<!-- ADD ROOM -->

<div class="box mb-4">

<h5 class="mb-3">➕ Add New Room</h5>

<form method="post" class="row g-3">

<div class="col-md-4">
<input type="number" name="room_number" class="form-control"
placeholder="Room Number" min="1" required>
</div>

<div class="col-md-4">
<input type="number" name="capacity" class="form-control"
placeholder="Capacity" min="1" required>
</div>

<div class="col-md-4">
<input type="number" name="price" class="form-control"
placeholder="Price" min="0" required>
</div>

<div class="col-md-12">
<button type="submit" name="add_room" class="btn btn-primary">
Add Room
</button>
</div>

</form>

</div>

<!-- SEARCH -->

<input type="text" id="search" class="form-control mb-3"
placeholder="🔍 Search rooms...">

<!-- TABLE -->

<div class="box">

<?php if (mysqli_num_rows($result) > 0): ?>

<table class="table table-hover align-middle">
<thead>
<tr>
<th>ID</th>
<th>🏷 Room No</th>
<th>👥 Capacity</th>
<th>📌 Status</th>
<th>💰 Price</th>
<th>⚙ Action</th>
</tr>
</thead>

<tbody id="table">

<?php while ($room = mysqli_fetch_assoc($result)): ?>

<tr>

<td><?php echo $room['id']; ?></td>
<td><strong><?php echo $room['room_number']; ?></strong></td>
<td><?php echo $room['capacity']; ?></td>

<td>
<?php if ($room['status'] == 'Available'): ?>
<span class="badge bg-success">Available</span>
<?php else: ?>
<span class="badge bg-danger">Occupied</span>
<?php endif; ?>
</td>

<td class="text-success fw-bold">₹<?php echo $room['price']; ?></td>

<td>
<a href="?delete=<?php echo $room['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this room?')">
Delete
</a>
</td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

<?php else: ?>

<p class="text-muted">No rooms found.</p>
<?php endif; ?>

</div>

</div>
</div>

<script>
document.getElementById("search").addEventListener("keyup", function() {
let val = this.value.toLowerCase();
document.querySelectorAll("#table tr").forEach(row => {
row.style.display = row.innerText.toLowerCase().includes(val) ? "" : "none";
});
});
</script>

</body>
</html>
