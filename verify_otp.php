<?php
session_start();

$message = "";

if (!isset($_SESSION['reset_email']) || !isset($_SESSION['reset_otp'])) {
    header("Location: forgot_password.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $entered_otp = trim($_POST['otp'] ?? "");

    if ($entered_otp == $_SESSION['reset_otp']) {
        header("Location: reset_password.php");
        exit();
    } else {
        $message = "Invalid OTP.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verify OTP</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }
        .box{
            width: 400px;
            margin: 80px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }
        h2{text-align:center;}
        input{
            width:100%;
            padding:10px;
            margin:10px 0;
            box-sizing:border-box;
        }
        button{
            width:100%;
            padding:12px;
            background:#16a085;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }
        .msg{
            color:red;
            text-align:center;
            margin-bottom:10px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Verify OTP</h2>

    <?php if($message != "") { ?>
        <div class="msg"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <button type="submit">Verify OTP</button>
    </form>
</div>

</body>
</html>