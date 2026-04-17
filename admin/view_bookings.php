<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}

include('../includes/db.php');
include('../includes/admin_header.php'); 
include('../includes/admin_sidebar.php'); 

/* Fetch bookings */
$result = mysqli_query($conn,
"SELECT 
    room_allocation.id AS booking_id,
    students.name,
    students.email,
    rooms.room_number,
    rooms.price,
    room_allocation.allocation_date
 FROM room_allocation
 JOIN students ON room_allocation.student_id = students.id
 JOIN rooms ON room_allocation.room_id = rooms.id
 ORDER BY room_allocation.id DESC");

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<style>
body {
    background: #f4f7fb;
}

/* CARD BOX */
.box {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    animation: fadeIn 0.5s ease;
}

/* TABLE HEADER */
.table thead {
    background: linear-gradient(90deg, #007bff, #00c6ff);
    color: white;
}

/* HOVER EFFECT */
.table tbody tr:hover {
    background: #f1f7ff;
}

/* SEARCH BAR */
#search {
    border-radius: 10px;
    padding: 10px;
}

/* ANIMATION */
@keyframes fadeIn {
    from {opacity:0; transform: translateY(10px);}
    to {opacity:1; transform: translateY(0);}
}
</style>

<div class="main-content">

<div class="container-fluid">

<h2 class="fw-bold mb-4">💳 Bookings & Payments</h2>

<!-- SEARCH -->

<input type="text" id="search" class="form-control mb-4"
placeholder="🔍 Search bookings...">

<!-- TABLE -->

<div class="box">

<?php if (mysqli_num_rows($result) > 0): ?>

<table class="table table-hover align-middle">

<thead>
<tr>
<th>🆔 Booking ID</th>
<th>👤 Student</th>
<th>📧 Email</th>
<th>🏠 Room</th>
<th>💰 Amount</th>
<th>📅 Date</th>
</tr>
</thead>

<tbody id="table">

<?php while ($row = mysqli_fetch_assoc($result)): ?>

<tr>

<td><strong>#<?php echo $row['booking_id']; ?></strong></td>

<td><?php echo $row['name']; ?></td>

<td class="text-muted"><?php echo $row['email']; ?></td>

<td>
<span class="badge bg-primary">
Room <?php echo $row['room_number']; ?>
</span>
</td>

<td>
<span class="fw-bold text-success">
₹<?php echo $row['price']; ?>
</span>
</td>

<td><?php echo $row['allocation_date']; ?></td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

<?php else: ?>

<p class="text-muted">No bookings found.</p>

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
