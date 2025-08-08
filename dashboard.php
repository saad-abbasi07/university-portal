<?php
session_start();

// Redirect to login if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get session data
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - University Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #7c61c2;">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary" style="background-color:rgb(77, 56, 129) !important;">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">University Portal</a>
    <div class="d-flex">
      <span class="text-white me-3">Logged in as: <?= htmlspecialchars($user_name) ?> (<?= $user_role ?>)</span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <div class="p-5 bg-white shadow rounded text-center">
        <h1>Welcome, <?= htmlspecialchars($user_name) ?>!</h1>
        <p class="lead">You are logged in as <strong><?= $user_role ?></strong>.</p>

        <?php if ($user_role == 'admin'): ?>
            <a href="admin/manage_users.php" class="btn btn-primary mt-3">Manage Users</a>
            <a href="admin/manage_courses.php" class="btn btn-secondary mt-3">Manage Courses</a>
        <?php elseif ($user_role == 'faculty'): ?>
            <a href="faculty/upload_results.php" class="btn btn-primary mt-3">Upload Results</a>
            <a href="faculty/notices.php" class="btn btn-secondary mt-3">Post Notices</a>
        <?php elseif ($user_role == 'student'): ?>
            <a href="student/view_courses.php" class="btn btn-primary mt-3">View Courses</a>
            <a href="student/view_results.php" class="btn btn-secondary mt-3">View Results</a>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
