<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}


include('../includes/db.php');
include('../includes/main_header.php');
include('../includes/admin_sidebar.php');
$success = "";
$error   = "";

/* ADD */
if (isset($_POST['add_student'])) {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $course   = $_POST['course'];
    $year     = $_POST['year'];
    $password = $_POST['password'];

    if (!preg_match("/^[A-Za-z ]+$/", $name)) {
        $error = "Name should contain only letters.";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $error = "Phone must be 10 digits.";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM students WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Email already exists.";
        } else {
            mysqli_query($conn, "INSERT INTO students (name,email,phone,course,year,password)
            VALUES ('$name','$email','$phone','$course','$year','$password')");
            $success = "Student added successfully.";
        }
    }
}

/* DELETE */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $check = mysqli_query($conn, "SELECT id FROM room_allocation WHERE student_id='$id'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Cannot delete allocated student.";
    } else {
        mysqli_query($conn, "DELETE FROM students WHERE id='$id'");
        $success = "Deleted successfully.";
    }
}

/* EDIT FETCH */
$edit_student = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM students WHERE id='$id'");
    $edit_student = mysqli_fetch_assoc($res);
}

/* UPDATE */
if (isset($_POST['update_student'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $year = $_POST['year'];

    mysqli_query($conn, "UPDATE students SET 
        name='$name', email='$email', phone='$phone',
        course='$course', year='$year'
        WHERE id='$id'");

    $success = "Updated successfully.";
}

/* FETCH */
$result = mysqli_query($conn,
"SELECT students.*, room_allocation.id AS allocation_id
 FROM students
 LEFT JOIN room_allocation 
 ON students.id = room_allocation.student_id
 ORDER BY students.id DESC");
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: #f4f7fb;
}

/* CARD */
.box {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    animation: fadeIn 0.5s ease;
}

/* INPUT */
.form-control {
    border-radius: 10px;
}

/* BUTTON */
.btn {
    border-radius: 8px;
}

/* TABLE */
.table thead {
    background: linear-gradient(90deg, #007bff, #00c6ff);
    color: white;
}

.table tbody tr:hover {
    background: #f1f7ff;
    transition: 0.2s;
}

/* BADGE */
.badge {
    padding: 6px 10px;
}

/* SEARCH */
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
<h2 class="fw-bold mb-4">🎓 Manage Students</h2>

<?php if ($success): ?>

<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($error): ?>

<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<!-- FORM -->

<div class="box mb-4">

<h5 class="mb-3">
<i class="fas fa-user-plus me-2"></i>
<?php echo $edit_student ? "Edit Student" : "Add Student"; ?>
</h5>

<form method="post" class="row g-3">

<input type="hidden" name="id" value="<?php echo $edit_student['id'] ?? ''; ?>">

<div class="col-md-4">
<input type="text" name="name" class="form-control" placeholder="Name"
value="<?php echo $edit_student['name'] ?? ''; ?>" required>
</div>

<div class="col-md-4">
<input type="email" name="email" class="form-control" placeholder="Email"
value="<?php echo $edit_student['email'] ?? ''; ?>" required>
</div>

<div class="col-md-4">
<input type="text" name="phone" class="form-control" placeholder="Phone"
value="<?php echo $edit_student['phone'] ?? ''; ?>" required>
</div>

<div class="col-md-4">
<input type="text" name="course" class="form-control" placeholder="Course"
value="<?php echo $edit_student['course'] ?? ''; ?>" required>
</div>

<div class="col-md-4">
<input type="text" name="year" class="form-control" placeholder="Year"
value="<?php echo $edit_student['year'] ?? ''; ?>" required>
</div>

<?php if (!$edit_student): ?>

<div class="col-md-4">
<input type="text" name="password" class="form-control" placeholder="Password" required>
</div>
<?php endif; ?>

<div class="col-md-12">
<button type="submit"
name="<?php echo $edit_student ? 'update_student' : 'add_student'; ?>"
class="btn btn-primary">
<?php echo $edit_student ? "Update" : "Add Student"; ?>
</button>
</div>

</form>
</div>

<!-- SEARCH -->

<input type="text" id="search" class="form-control mb-3" placeholder="🔍 Search students...">

<!-- TABLE -->

<div class="box">

<table class="table table-hover">
<thead>
<tr>
<th>ID</th>
<th>👤 Name</th>
<th>📧 Email</th>
<th>📱 Phone</th>
<th>📘 Course</th>
<th>📅 Year</th>
<th>⚙ Action</th>
</tr>
</thead>

<tbody id="table">

<?php while($s = mysqli_fetch_assoc($result)): ?>

<tr>
<td><?php echo $s['id']; ?></td>
<td><?php echo $s['name']; ?></td>
<td><?php echo $s['email']; ?></td>
<td><?php echo $s['phone']; ?></td>
<td><?php echo $s['course']; ?></td>
<td><?php echo $s['year']; ?></td>

<td>

<?php if ($s['allocation_id']): ?>

<span class="badge bg-success">Allocated</span>

<?php else: ?>

<a href="allocate_room.php?student_id=<?php echo $s['id']; ?>" class="btn btn-sm btn-success">Allocate</a>

<?php endif; ?>

<a href="?edit=<?php echo $s['id']; ?>" class="btn btn-sm btn-warning text-white">Edit</a>

<a href="?delete=<?php echo $s['id']; ?>" 
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this student?')">
Delete </a>

</td>

</tr>
<?php endwhile; ?>

</tbody>
</table>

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
