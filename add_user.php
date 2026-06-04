<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $role_id  = $_POST['role_id'];

    if (empty($name) || empty($email) || empty($password)) {
        $message = "error:All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "error:Invalid email format.";
    } elseif (strlen($password) < 6) {
        $message = "error:Password must be at least 6 characters.";
    } else {
        $hashed = password_hash($password, PASSWORD_BCRYPT);

        $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $hashed, $role_id);

        if (mysqli_stmt_execute($stmt)) {
            $message = "success:User added successfully!";
        } else {
            $message = "error:Email already exists.";
        }
    }
}

$msg_type = $msg_text = "";
if ($message) {
    $parts    = explode(":", $message, 2);
    $msg_type = $parts[0];
    $msg_text = $parts[1];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; }
        input, select { width: 100%; padding: 8px; margin: 6px 0 14px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 15px; }
        button:hover { background: #45a049; }
        .success { padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 14px; color: #155724; }
        .error   { padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px; margin-bottom: 14px; color: #721c24; }
        a { display: inline-block; margin-top: 12px; color: #2196F3; text-decoration: none; }
        label { font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>
    <h2>Add New User</h2>

    <?php if ($msg_text) echo "<div class='$msg_type'>$msg_text</div>"; ?>

    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Role</label>
        <select name="role_id">
            <option value="1">Admin</option>
            <option value="2" selected>User</option>
        </select>

        <button type="submit">Add User</button>
    </form>

    <a href="users.php">← View All Users</a>
</body>
</html>