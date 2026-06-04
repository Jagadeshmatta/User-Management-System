<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

$message = "";
$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);

    if (empty($name) || empty($email)) {
        $message = "error:Name and email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "error:Invalid email format.";
    } else {
        $pic_name = $user['profile_pic'];

        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
            $file     = $_FILES['profile_pic'];
            $allowed  = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 2 * 1024 * 1024;

            if (!in_array($file['type'], $allowed)) {
                $message = "error:Only JPG, PNG and GIF images are allowed.";
            } elseif ($file['size'] > $max_size) {
                $message = "error:Image must be smaller than 2MB.";
            } else {
                $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
                $pic_name = "user_" . $user_id . "_" . time() . "." . $ext;
                move_uploaded_file($file['tmp_name'], "uploads/" . $pic_name);
            }
        }

        if (empty($message)) {
            $stmt2 = mysqli_prepare($conn, "UPDATE users SET name=?, email=?, profile_pic=? WHERE id=?");
            mysqli_stmt_bind_param($stmt2, "sssi", $name, $email, $pic_name, $user_id);

            if (mysqli_stmt_execute($stmt2)) {
                $_SESSION['user_name']  = $name;
                $_SESSION['user_email'] = $email;
                $message = "success:Profile updated successfully!";
                $user['name']        = $name;
                $user['email']       = $email;
                $user['profile_pic'] = $pic_name;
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
    <title>My Profile</title>
    <style>
        body      { font-family: Arial, sans-serif; max-width: 520px; margin: 50px auto; padding: 20px; }
        input     { width: 100%; padding: 9px; margin: 5px 0 14px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button    { width: 100%; background: #4CAF50; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 15px; }
        button:hover { background: #45a049; }
        .success  { padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 14px; color: #155724; }
        .error    { padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px; margin-bottom: 14px; color: #721c24; }
        label     { font-size: 14px; font-weight: bold; color: #333; }
        a         { color: #2196F3; text-decoration: none; display: inline-block; margin-top: 14px; }
        .pic-wrap { text-align: center; margin-bottom: 24px; }
        .pic-wrap img { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 3px solid #4CAF50; }
        .initials { width: 110px; height: 110px; border-radius: 50%; background: #4CAF50; display: flex; align-items: center; justify-content: center; font-size: 40px; color: white; margin: 0 auto; }
        .username { margin: 10px 0 0; font-size: 18px; font-weight: bold; }
        .role-badge { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 12px; background: #2196F3; color: white; margin-left: 6px; }
        .hint     { font-size: 12px; color: #888; font-weight: normal; }
    </style>
</head>
<body>

    <div class="pic-wrap">
        <?php
        $pic_path = "uploads/" . $user['profile_pic'];
        if ($user['profile_pic'] != 'default.png' && file_exists($pic_path)) {
            echo "<img src='$pic_path' alt='Profile Picture'>";
        } else {
            echo "<div class='initials'>" . strtoupper(substr($user['name'], 0, 1)) . "</div>";
        }
        ?>
        <p class="username">
            <?php echo $user['name']; ?>
            <span class="role-badge"><?php echo $_SESSION['role']; ?></span>
        </p>
    </div>

    <h2>Edit Profile</h2>

    <?php if ($msg_text) echo "<div class='$msg_type'>$msg_text</div>"; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Full Name</label>
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" required>

        <label>Profile Picture <span class="hint">(JPG / PNG / GIF only — max 2MB)</span></label>
        <input type="file" name="profile_pic" accept="image/*">

        <button type="submit">Save Changes</button>
    </form>

    <a href="dashboard.php">← Back to Dashboard</a>

</body>
</html>