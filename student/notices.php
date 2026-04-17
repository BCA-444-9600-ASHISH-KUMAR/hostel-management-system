<?php
session_start();
if (!isset($_SESSION['student'])) {
    header("Location: ../login.php");
    exit();
}

include('../includes/db.php');

/* Fetch notices */
$result = mysqli_query($conn,
"SELECT * FROM notices ORDER BY id DESC");
?>

<?php include('../includes/student_header.php'); ?>

<?php include('../includes/student_sidebar.php'); ?>

<style>
.box {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* NOTICE CARD */
.notice-card {
    border-radius: 12px;
    padding: 15px;
    background: #f8fbff;
    transition: 0.3s;
}

.notice-card:hover {
    background: #eef6ff;
    transform: translateY(-3px);
}
</style>

<div class="main-content">

<div class="container-fluid">

<h2 class="fw-bold mb-4">📢 Notice Board</h2>

<div class="box">

<?php if (mysqli_num_rows($result) > 0): ?>

<?php while ($notice = mysqli_fetch_assoc($result)): ?>

<div class="notice-card mb-3">

<h6 class="fw-bold mb-1">
<?php echo isset($notice['title']) ? $notice['title'] : 'Notice'; ?>
</h6>

<p class="mb-2">
<?php
echo isset($notice['message'])
? $notice['message']
: (isset($notice['notice']) ? $notice['notice'] : '');
?>
</p>

<?php if (isset($notice['created_at'])): ?>

<small class="text-muted">
📅 <?php echo $notice['created_at']; ?>
</small>
<?php endif; ?>

</div>

<?php endwhile; ?>

<?php else: ?>

<p class="text-muted mb-0">No notices available.</p>
<?php endif; ?>

</div>

</div>

</div>

</body>
</html>
