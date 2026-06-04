<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 60px auto; padding: 20px; }
        .card { background: #f4f4f4; border-radius: 8px; padding: 20px; margin-bottom: 16px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: bold; }
        .admin { background: #ffc107; color: #333; }
        .user  { background: #4CAF50; color: white; }
        nav a { color: #2196F3; text-decoration: none; margin-right: 16px; font-size: 15px; }
        .logout { color: red !important; }
        .admin-box { background: #fff3cd; border: 1px solid #ffc107; padding: 16px; border-radius: 8px; margin-top: 16px; }
        .admin-box a { color: #2196F3; text-decoration: none; margin-right: 12px; }
    </style>
</head>
<body>

    <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>

    <div class="card">
        <p><strong>Email:</strong> <?php echo $_SESSION['user_email']; ?></p>
        <p>
            <strong>Role:</strong>
            <span class="badge <?php echo $_SESSION['role']; ?>">
                <?php echo strtoupper($_SESSION['role']); ?>
            </span>
        </p>
    </div>

    <nav>
        <a href="profile.php">My Profile</a>
        <a href="users.php">All Users</a>
        <a href="logout.php" class="logout">Logout</a>
    </nav>

    <?php if ($_SESSION['role'] === 'admin') { ?>
        <div class="admin-box">
            <h3>Admin Panel</h3>
            <p>You have admin access. You can manage all users.</p>
            <a href="users.php">Manage Users</a>
            <a href="add_user.php">Add New User</a>
        </div>
    <?php } else { ?>
        <div class="card">
            <p>You are logged in as a regular user.</p>
        </div>
    <?php } ?>

</body>
</html>