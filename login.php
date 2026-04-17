<?php
session_start();
include("includes/db.php");

$error = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    if ($role == "admin") {

        $query = "SELECT * FROM admin 
                  WHERE username='$username' AND password='$password'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) == 1) {
            $_SESSION['admin'] = $username;
            header("Location: admin/dashboard.php");
            exit();
        } else {
            $error = "Invalid admin credentials.";
        }

    } elseif ($role == "student") {

        $query = "SELECT * FROM students 
                  WHERE email='$username' AND password='$password'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) == 1) {
            $_SESSION['student'] = $username;
            header("Location: student/dashboard.php");
            exit();
        } else {
            $error = "Invalid student credentials.";
        }
    }
}
?>

<!DOCTYPE html>

<html>
<head>
<title>Login | HostelMS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background: url('https://images.unsplash.com/photo-1555854877-bab0e564b8d5') no-repeat center center/cover;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* DARK OVERLAY */
body::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    top: 0;
    left: 0;
}

/* LOGIN CARD */
.login-card {
    position: relative;
    z-index: 2;
    width: 380px;
    padding: 35px;
    border-radius: 20px;
    backdrop-filter: blur(15px);
    background: rgba(255,255,255,0.1);
    color: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
}

/* INPUT */
.form-control {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
}

.form-control::placeholder {
    color: #ddd;
}

.form-control:focus {
    background: rgba(255,255,255,0.3);
    box-shadow: none;
}

/* ROLE BUTTONS */
.role-box {
    display: flex;
    justify-content: space-between;
}

.role-box label {
    flex: 1;
    text-align: center;
    padding: 8px;
    border-radius: 10px;
    cursor: pointer;
    background: rgba(255,255,255,0.2);
    margin: 2px;
}

.role-box input {
    display: none;
}

.role-box input:checked + label {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
}

/* BUTTON */
.btn-login {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    border: none;
    font-weight: bold;
}

.btn-login:hover {
    opacity: 0.9;
}

/* TITLE */
.login-title {
    font-weight: bold;
}
</style>

</head>
<body>

<div class="login-card text-center">

<h3 class="login-title mb-2">🏨 HostelMS</h3>
<p class="mb-4">Login to continue</p>

<?php if ($error != ""): ?>

<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<form method="post">

<!-- ROLE -->

<div class="role-box mb-3">
    <input type="radio" id="admin" name="role" value="admin" required>
    <label for="admin">Admin</label>


<input type="radio" id="student" name="role" value="student" required>
<label for="student">Student</label>


</div>

<!-- USERNAME -->

<div class="mb-3 text-start">
<label>Username / Email</label>
<input type="text" name="username" class="form-control" required>
</div>

<!-- PASSWORD -->

<div class="mb-3 text-start">
<label>Password</label>
<div class="input-group">
<input type="password" name="password" id="password" class="form-control" required>

<button class="btn btn-light" type="button" onclick="togglePassword()">
<i class="fa fa-eye"></i>
</button>
</div>
</div>

<!-- FORGOT -->

<div class="text-end mb-3">
<a href="forgot_password.php" class="text-light">Forgot Password?</a>
</div>

<!-- BUTTON -->

<button type="submit" name="login" class="btn btn-login w-100">
<i class="fas fa-sign-in-alt"></i> Login
</button>

</form>

</div>

<script>
function togglePassword() {
    var x = document.getElementById("password");
    x.type = (x.type === "password") ? "text" : "password";
}
</script>

</body>
</html>
