<?php
ob_start();
session_start();
include 'db.php';
require_once __DIR__ . '/mail_helper.php';

$message = "";
$showOtpForm = false;
$email_value = $_SESSION['forgot_email'] ?? '';

if (isset($_POST['send_otp'])) {
    $email_value = trim($_POST['email'] ?? '');

    if (empty($email_value)) {
        $message = "Email is required.";
    } elseif (!filter_var($email_value, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        $sql = "SELECT * FROM users WHERE email='$email_value' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if (!$result) {
            $message = "Database error: " . mysqli_error($conn);
        } elseif (mysqli_num_rows($result) == 0) {
            $message = "Email not found.";
        } else {
            $user = mysqli_fetch_assoc($result);
            $otp = rand(100000, 999999);

            $_SESSION['forgot_otp'] = $otp;
            $_SESSION['forgot_email'] = $email_value;
            $_SESSION['forgot_name'] = $user['full_name'];

            $subject = "National Bank - Password Reset OTP";
            $body = "
                <h2>Password Reset OTP</h2>
                <p>Hello {$user['full_name']},</p>
                <p>Your OTP is:</p>
                <h1 style='color:#0b3d91;'>$otp</h1>
                <p>This OTP is valid for your National Bank password reset.</p>
            ";

            $mailStatus = sendOtpMail($email_value, $user['full_name'], $subject, $body);

            if ($mailStatus['success']) {
                $message = "OTP sent successfully. Please check Inbox or Spam.";
                $showOtpForm = true;
            } else {
                $message = "Mail failed: " . $mailStatus['message'];
            }
        }
    }
}

if (isset($_POST['verify_otp'])) {
    $enteredOtp = trim($_POST['otp'] ?? '');
    $email_value = $_SESSION['forgot_email'] ?? '';
    $showOtpForm = true;

    if (!isset($_SESSION['forgot_otp']) || !isset($_SESSION['forgot_email'])) {
        $message = "Session expired. Please send OTP again.";
        $showOtpForm = false;
    } elseif (empty($enteredOtp)) {
        $message = "Please enter OTP.";
    } elseif ($enteredOtp != $_SESSION['forgot_otp']) {
        $message = "Invalid OTP.";
    } else {
        header("Location: reset_password.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <style>
        body{margin:0;font-family:Arial;background:#f4f6f9;}
        .box{width:420px;margin:80px auto;background:#fff;padding:25px;border-radius:10px;box-shadow:0 0 10px #ccc;}
        h2{text-align:center;color:#0b3d91;margin-bottom:20px;}
        input{width:100%;padding:10px;margin:10px 0;box-sizing:border-box;}
        button{width:100%;padding:12px;background:#16a085;color:#fff;border:none;border-radius:5px;cursor:pointer;}
        .msg{text-align:center;margin-bottom:12px;font-weight:bold;line-height:1.6;color:#c0392b;}
        .success{color:green;}
        .otp-box{margin-top:15px;padding-top:10px;border-top:1px solid #ddd;}
        .small-text{font-size:13px;color:#666;text-align:center;}
    </style>
</head>
<body>
<div class="box">
    <h2>Forgot Password</h2>

    <?php if ($message != "") { ?>
        <div class="msg <?php echo (strpos($message, 'OTP sent successfully') !== false) ? 'success' : ''; ?>">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <form method="POST" autocomplete="off">
        <input type="email" name="email" placeholder="Enter registered email"
               value="<?php echo htmlspecialchars($email_value); ?>" required>
        <button type="submit" name="send_otp">Send OTP</button>
    </form>

    <?php if ($showOtpForm || isset($_SESSION['forgot_otp'])) { ?>
        <div class="otp-box">
            <form method="POST" autocomplete="off">
                <input type="text" name="otp" placeholder="Enter OTP" required>
                <button type="submit" name="verify_otp">Verify OTP</button>
            </form>
            <div class="small-text">
                OTP sent to: <?php echo htmlspecialchars($_SESSION['forgot_email'] ?? ''); ?>
            </div>
        </div>
    <?php } ?>
</div>
</body>
</html>