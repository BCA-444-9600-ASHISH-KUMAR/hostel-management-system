<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}


include('../includes/db.php');
include('../includes/admin_header.php');
include('../includes/admin_sidebar.php');

/* RESOLVE */
if (isset($_GET['resolve'])) {
    $id = $_GET['resolve'];
    mysqli_query($conn,
    "UPDATE complaints SET status='Resolved' WHERE id='$id'");
    header("Location: manage_complaints.php");
    exit();
}

/* FETCH */
$result = mysqli_query($conn,
"SELECT complaints.*, students.name, students.email
 FROM complaints
 JOIN students ON complaints.student_id = students.id
 ORDER BY complaints.id DESC");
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

.badge {
    padding: 6px 10px;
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
<h2 class="fw-bold mb-4">📢 Manage Complaints</h2>

<!-- SEARCH -->

<input type="text" id="search" class="form-control mb-3" placeholder="🔍 Search complaints...">

<!-- TABLE -->

<div class="box">

<?php if (mysqli_num_rows($result) > 0): ?>

<table class="table table-hover">
<thead>
<tr>
<th>ID</th>
<th>👤 Student</th>
<th>📧 Email</th>
<th>📝 Complaint</th>
<th>📌 Status</th>
<th>⚙ Action</th>
</tr>
</thead>

<tbody id="table">

<?php while ($row = mysqli_fetch_assoc($result)): ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['complaint']; ?></td>

<td>
<?php if ($row['status'] == 'Pending'): ?>
<span class="badge bg-warning text-dark">Pending</span>
<?php else: ?>
<span class="badge bg-success">Resolved</span>
<?php endif; ?>
</td>

<td>

<?php if ($row['status'] == 'Pending'): ?>

<a href="?resolve=<?php echo $row['id']; ?>"
class="btn btn-sm btn-success"
onclick="return confirm('Mark as resolved?')">
Resolve </a>

<?php else: ?>

<span class="text-muted">Done</span>

<?php endif; ?>

</td>

</tr>
<?php endwhile; ?>

</tbody>
</table>

<?php else: ?>

<p class="text-muted">No complaints found.</p>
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
