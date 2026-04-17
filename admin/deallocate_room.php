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

/* DEALLOCATE */
if (isset($_GET['deallocate'])) {

    $allocation_id = $_GET['deallocate'];

    $result = mysqli_query($conn,
    "SELECT room_id FROM room_allocation WHERE id='$allocation_id'");

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);
        $room_id = $row['room_id'];

        mysqli_query($conn,
        "DELETE FROM room_allocation WHERE id='$allocation_id'");

        mysqli_query($conn,
        "UPDATE rooms SET status='Available' WHERE id='$room_id'");

        $success = "Room de-allocated successfully.";
    } else {
        $error = "Allocation not found.";
    }
}

/* FETCH */
$allocations = mysqli_query($conn,
"SELECT 
    room_allocation.id AS allocation_id,
    students.name,
    students.email,
    rooms.room_number,
    room_allocation.allocation_date
 FROM room_allocation
 JOIN students ON room_allocation.student_id = students.id
 JOIN rooms ON room_allocation.room_id = rooms.id
 ORDER BY room_allocation.id DESC");
?>

<style>
body {
    background: #f4f7fb;
}

.box {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    animation: fadeIn 0.5s ease;
}

.table thead {
    background: linear-gradient(90deg, #007bff, #00c6ff);
    color: white;
}

.table tbody tr:hover {
    background: #f1f7ff;
}

#search {
    border-radius: 10px;
    padding: 10px;
}

@keyframes fadeIn {
    from {opacity:0; transform: translateY(10px);}
    to {opacity:1; transform: translateY(0);}
}
</style>

<div class="main-content">
<div class="container-fluid">
<h2 class="fw-bold mb-4">🔄 De-Allocate Rooms</h2>

<?php if ($success): ?>

<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($error): ?>

<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<!-- SEARCH -->

<input type="text" id="search" class="form-control mb-3" placeholder="🔍 Search allocations...">

<!-- TABLE -->

<div class="box">

<?php if (mysqli_num_rows($allocations) > 0): ?>

<table class="table table-hover">
<thead>
<tr>
<th>ID</th>
<th>👤 Student</th>
<th>📧 Email</th>
<th>🏠 Room</th>
<th>📅 Date</th>
<th>⚙ Action</th>
</tr>
</thead>

<tbody id="table">

<?php while ($row = mysqli_fetch_assoc($allocations)): ?>

<tr>

<td><?php echo $row['allocation_id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['room_number']; ?></td>
<td><?php echo $row['allocation_date']; ?></td>

<td>
<a href="?deallocate=<?php echo $row['allocation_id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('De-allocate this room?')">
De-Allocate
</a>
</td>

</tr>
<?php endwhile; ?>

</tbody>
</table>

<?php else: ?>

<p class="text-muted">No allocated rooms found.</p>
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
