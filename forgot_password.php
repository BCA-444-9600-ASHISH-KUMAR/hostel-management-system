<?php
include("includes/db.php");

$success = "";
$error = "";

if (isset($_POST['reset'])) {

    $role = $_POST['role'];
    $username = $_POST['username'];
    $new_password = $_POST['new_password'];

    if ($role == "admin") {

        $check = mysqli_query($conn,
            "SELECT * FROM admin WHERE username='$username'"
        );

        if (mysqli_num_rows($check) == 1) {

            mysqli_query($conn,
                "UPDATE admin SET password='$new_password' 
                 WHERE username='$username'"
            );

            $success = "Admin password updated successfully.";
        } else {
            $error = "Admin username not found.";
        }

    } elseif ($role == "student") {

        $check = mysqli_query($conn,
            "SELECT * FROM students WHERE email='$username'"
        );

        if (mysqli_num_rows($check) == 1) {

            mysqli_query($conn,
                "UPDATE students SET password='$new_password' 
                 WHERE email='$username'"
            );

            $success = "Student password updated successfully.";
        } else {
            $error = "Student email not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-4" style="width:400px;">
    <h4 class="mb-3 text-center">Reset Password</h4>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post">

        <div class="mb-3">
            <label>Reset As</label><br>
            <input type="radio" name="role" value="admin" required> Admin
            <input type="radio" name="role" value="student" required class="ms-3"> Student
        </div>

        <div class="mb-3">
            <label>Username / Email</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>New Password</label>
            <input type="password" name="new_password" class="form-control" required>
        </div>

        <button type="submit" name="reset" class="btn btn-primary w-100">
            Reset Password
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="login.php">Back to Login</a>
    </div>
</div>

</body>
</html>
