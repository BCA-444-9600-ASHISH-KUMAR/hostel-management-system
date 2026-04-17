<?php
include("includes/db.php");

$message = "";

if (isset($_POST['register'])) {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $course   = $_POST['course'];
    $year     = $_POST['year'];
    $password = $_POST['password'];

    $query = "INSERT INTO students (name, email, phone, course, year, password)
              VALUES ('$name', '$email', '$phone', '$course', '$year', '$password')";

    if (mysqli_query($conn, $query)) {
        $message = "Registration successful. You can login now.";
    } else {
        $message = "Registration failed!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

<h2>Student Registration</h2>

<?php
if ($message != "") {
    echo "<p style='color:green;'>$message</p>";
}
?>

<form method="post">
    <input type="text" name="name" placeholder="Full Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="text" name="phone" placeholder="Phone" required><br><br>
    <input type="text" name="course" placeholder="Course" required><br><br>
    <input type="text" name="year" placeholder="Year" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>

    <button type="submit" name="register">Register</button>
</form>

<br>
<a href="login.php">Go to Login</a>

</body>
</html>
