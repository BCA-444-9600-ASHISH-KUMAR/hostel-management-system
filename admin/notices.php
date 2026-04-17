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

/* ADD NOTICE */
if (isset($_POST['add_notice'])) {

    $title   = $_POST['title'];
    $message = $_POST['message'];

    if ($title == "" || $message == "") {
        $error = "All fields are required.";
    } else {
        mysqli_query($conn,
        "INSERT INTO notices (title, message)
         VALUES ('$title', '$message')");
        $success = "Notice added successfully.";
    }
}

/* DELETE */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn,
    "DELETE FROM notices WHERE id='$id'");
    $success = "Notice deleted successfully.";
}

/* FETCH */
$result = mysqli_query($conn,
"SELECT * FROM notices ORDER BY id DESC");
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

.form-control {
    border-radius: 10px;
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

textarea {
    border-radius: 10px;
}

@keyframes fadeIn {
    from {opacity:0; transform: translateY(10px);}
    to {opacity:1; transform: translateY(0);}
}
</style>

<div class="main-content">
<div class="container-fluid">
<h2 class="fw-bold mb-4">📢 Manage Notices</h2>

<?php if ($success): ?>

<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($error): ?>

<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<!-- ADD NOTICE -->

<div class="box mb-4">

<h5 class="mb-3">➕ Add New Notice</h5>

<form method="post">

<div class="mb-3">
<input type="text" name="title" class="form-control" placeholder="Notice Title" required>
</div>

<div class="mb-3">
<textarea name="message" rows="4" class="form-control" placeholder="Write notice message..." required></textarea>
</div>

<button type="submit" name="add_notice" class="btn btn-primary">
Add Notice
</button>

</form>

</div>

<!-- SEARCH -->

<input type="text" id="search" class="form-control mb-3" placeholder="🔍 Search notices...">

<!-- TABLE -->

<div class="box">

<?php if (mysqli_num_rows($result) > 0): ?>

<table class="table table-hover">
<thead>
<tr>
<th>ID</th>
<th>📌 Title</th>
<th>📝 Message</th>
<th>📅 Date</th>
<th>⚙ Action</th>
</tr>
</thead>

<tbody id="table">

<?php while ($notice = mysqli_fetch_assoc($result)): ?>

<tr>

<td><?php echo $notice['id']; ?></td>
<td><?php echo $notice['title']; ?></td>
<td><?php echo $notice['message']; ?></td>

<td>
<?php echo isset($notice['created_at']) ? $notice['created_at'] : '-'; ?>
</td>

<td>
<a href="?delete=<?php echo $notice['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this notice?')">
Delete
</a>
</td>

</tr>
<?php endwhile; ?>

</tbody>
</table>

<?php else: ?>

<p class="text-muted">No notices found.</p>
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
