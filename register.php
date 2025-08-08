<?php
require_once 'includes/db.php';
$register_error = "";
$register_success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST["name"]);
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];
    $role     = $_POST["role"];

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $register_error = "Email already registered.";
    } else {
    
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

        if ($stmt->execute()) {
            $register_success = "Registration successful. You can now <a href='login.php'>login</a>.";
        } else {
            $register_error = "Something went wrong. Please try again.";
        }

        $stmt->close();
    }

    $check->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - University Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #363780;">

<div class="container mt-5  w-50">
    <div class="w-50 mx-auto p-4 border rounded shadow bg-white">
        <h2 class="mb-4 text-center">Register</h2>

        <?php if ($register_error): ?>
            <div class="alert alert-danger"><?= $register_error ?></div>
        <?php endif; ?>

        <?php if ($register_success): ?>
            <div class="alert alert-success"><?= $register_success ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required />
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required />
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required />
            </div>
            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="">--Select Role--</option>
                    <option value="student">Student</option>
                    <option value="faculty">Faculty</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success w-100" style="background-color: #363780; border:none;">Register</button>
        </form>

        <p class="mt-3 text-center">Already have an account? <a href="login.php" style="color: #363780;">Login here</a></p>
    </div>
</div>
</style=>
</html>