<?php
session_start();
if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>University Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="" style="background-color: #363780;">

<div class="container mt-5" style="margin-top:150px!important;">
    <div class="text-center mb-4">
        <h1 style="color: white;">Welcome to the University Portal</h1>
        <p class="lead" style="color: white;">Please login or register to continue</p>
    </div>

    <div class="d-flex justify-content-center gap-3">
        <a href="login.php" class="btn btn-primary btn-lg">Login</a>
        <a href="register.php" class="btn btn-outline-primary btn-lg">Register</a>
    </div>
</div>

</body>
</html>