<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}
include 'db.php';

$message = "";
$id = $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $role_id = $_POST['role_id'];

    if (empty($name) || empty($email)) {
        $message = "error:Name and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "error:Invalid email format.";
    } else {
        $stmt2 = mysqli_prepare($conn, "UPDATE users SET name=?, email=?, role_id=? WHERE id=?");
        mysqli_stmt_bind_param($stmt2, "ssii", $name, $email, $role_id, $id);

        if (mysqli_stmt_execute($stmt2)) {
            $message = "success:User updated successfully!";
            $user['name']    = $name;
            $user['email']   = $email;
            $user['role_id'] = $role_id;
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
    <title>Edit User</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; }
        input, select { width: 100%; padding: 8px; margin: 6px 0 14px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #2196F3; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 15px; }
        button:hover { background: #1976D2; }
        .success { padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 14px; color: #155724; }
        .error   { padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px; margin-bottom: 14px; color: #721c24; }
        a { display: inline-block; margin-top: 12px; color: #2196F3; text-decoration: none; }
        label { font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>
    <h2>Edit User</h2>

    <?php if ($msg_text) echo "<div class='$msg_type'>$msg_text</div>"; ?>

    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" required>

        <label>Role</label>
        <select name="role_id">
            <option value="1" <?php if($user['role_id']==1) echo 'selected'; ?>>Admin</option>
            <option value="2" <?php if($user['role_id']==2) echo 'selected'; ?>>User</option>
        </select>

        <button type="submit">Update User</button>
    </form>

    <a href="users.php">← Back to Users</a>
</body>
</html>