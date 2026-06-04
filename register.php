<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password)) {
        $message = "error:All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "error:Invalid email format.";
    } elseif ($password !== $confirm) {
        $message = "error:Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $message = "error:Password must be at least 6 characters.";
    } else {
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $message = "error:Email already registered.";
        } else {
            $hashed  = password_hash($password, PASSWORD_BCRYPT);
            $role_id = 2;

            $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $hashed, $role_id);

            if (mysqli_stmt_execute($stmt)) {
                $message = "success:Registration successful!";
            } else {
                $message = "error:Something went wrong. Try again.";
            }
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
    <title>Register</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 450px; margin: 60px auto; padding: 20px; }
        input { width: 100%; padding: 9px; margin: 5px 0 14px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; background: #4CAF50; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background: #45a049; }
        .success { padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 14px; color: #155724; }
        .error   { padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px; margin-bottom: 14px; color: #721c24; }
        a { color: #4CAF50; }
        .link { margin-top: 14px; text-align: center; font-size: 14px; }
        label { font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>
    <h2>Create Account</h2>

    <?php if ($msg_text) echo "<div class='$msg_type'>$msg_text</div>"; ?>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>

    <div class="link">Already have an account? <a href="login.php">Login</a></div>
</body>
</html>