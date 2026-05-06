<?php
ob_start();
session_start();
include 'db.php';

if (!isset($_SESSION['forgot_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$message = "";
$email = $_SESSION['forgot_email'];

if (isset($_POST['reset_password'])) {
    $new_password = trim($_POST['new_password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if (empty($new_password) || empty($confirm_password)) {
        $message = "All fields are required.";
    } elseif ($new_password !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {
        $sql = "UPDATE users SET password='$new_password' WHERE email='$email'";

        if (mysqli_query($conn, $sql)) {
            unset($_SESSION['forgot_otp']);
            unset($_SESSION['forgot_email']);
            unset($_SESSION['forgot_name']);

            header("Location: role_login.php");
            exit();
        } else {
            $message = "Error updating password.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <style>
        body{margin:0;font-family:Arial;background:#f4f6f9;}
        .box{width:420px;margin:80px auto;background:#fff;padding:25px;border-radius:10px;box-shadow:0 0 10px #ccc;}
        h2{text-align:center;color:#0b3d91;margin-bottom:20px;}
        input{width:100%;padding:10px;margin:10px 0;box-sizing:border-box;}
        button{width:100%;padding:12px;background:#16a085;color:#fff;border:none;border-radius:5px;cursor:pointer;}
        .msg{text-align:center;margin-bottom:12px;font-weight:bold;color:#c0392b;}
    </style>
</head>
<body>
<div class="box">
    <h2>Reset Password</h2>

    <?php if ($message != "") { ?>
        <div class="msg"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST" autocomplete="off">
        <input type="password" name="new_password" placeholder="Enter new password" required>
        <input type="password" name="confirm_password" placeholder="Confirm new password" required>
        <button type="submit" name="reset_password">Reset Password</button>
    </form>
</div>
</body>
</html>