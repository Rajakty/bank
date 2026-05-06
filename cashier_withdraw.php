<?php
session_start();
include 'db.php';
require_once __DIR__ . '/mail_helper.php';
require_once __DIR__ . '/otp_helper.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'cashier'){
    header("Location: role_login.php");
    exit();
}

$message = "";
$showOtpForm = otpExists('withdraw');

if(isset($_POST['generate_otp'])){

    $account_no = trim($_POST['account_no'] ?? '');
    $amount = trim($_POST['amount'] ?? '');

    if(empty($account_no) || empty($amount)){
        $message = "All fields are required.";
    }
    elseif(!is_numeric($amount) || $amount <= 0){
        $message = "Enter valid withdraw amount.";
    }
    else{
        $cooldown = otpCanResend('withdraw', 60);

        if(!$cooldown['allowed']){
            $message = "Please wait {$cooldown['remaining']} seconds before requesting another OTP.";
        }
        else{
            $sql = "SELECT * FROM accounts WHERE account_no='$account_no' LIMIT 1";
            $result = mysqli_query($conn, $sql);

            if($result && mysqli_num_rows($result) > 0){
                $row = mysqli_fetch_assoc($result);

                if($row['balance'] < $amount){
                    $message = "Insufficient balance.";
                } else {
                    $otp = otpCreate('withdraw', [
                        'account_no' => $account_no,
                        'amount' => $amount
                    ], 300);

                    $subject = "National Bank - Withdrawal OTP";
                    $body = "
                        <h2>Withdrawal OTP</h2>
                        <p>Hello {$row['name']},</p>
                        <p>Your OTP for withdrawal is:</p>
                        <h1 style='color:#8e44ad;'>$otp</h1>
                        <p>Account Number: {$row['account_no']}</p>
                        <p>Amount: ₹ " . number_format($amount, 2) . "</p>
                        <p>This OTP is valid for 5 minutes.</p>
                    ";

                    $mailStatus = sendOtpMail($row['email'], $row['name'], $subject, $body);

                    if($mailStatus['success']){
                        $message = "OTP sent successfully to registered email.";
                        $showOtpForm = true;
                    } else {
                        otpClear('withdraw');
                        $message = "Mail failed: " . $mailStatus['message'];
                    }
                }
            } else {
                $message = "Account not found.";
            }
        }
    }
}

if(isset($_POST['verify_otp'])){

    $enteredOtp = trim($_POST['otp'] ?? '');
    $verify = otpVerify('withdraw', $enteredOtp, 3);

    if(!$verify['success']){
        $message = $verify['message'];
        $showOtpForm = otpExists('withdraw');
    }
    else{
        $account_no = $verify['data']['account_no'];
        $amount = $verify['data']['amount'];

        $sql = "SELECT * FROM accounts WHERE account_no='$account_no' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if(!$row){
            $message = "Account not found.";
        }
        elseif($row['balance'] < $amount){
            $message = "Insufficient balance.";
        }
        else{
            $new_balance = $row['balance'] - $amount;

            mysqli_query($conn, "UPDATE accounts SET balance='$new_balance' WHERE account_no='$account_no'");
            mysqli_query($conn, "INSERT INTO transactions (account_no, type, amount) VALUES ('$account_no', 'withdraw', '$amount')");
            $tx_id = mysqli_insert_id($conn);

            otpClear('withdraw');

            header("Location: transaction_receipt.php?tx_id=" . $tx_id);
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cashier Withdraw</title>
    <style>
        body{margin:0;font-family:Arial;background:#f4f6f9;}
        .sidebar{width:230px;height:100vh;background:#8e44ad;position:fixed;}
        .sidebar h2{color:white;text-align:center;padding:20px 0;margin:0;}
        .sidebar a{display:block;color:white;padding:14px 18px;text-decoration:none;}
        .sidebar a:hover{background:#9b59b6;}
        .main{margin-left:230px;padding:30px;}
        .box{max-width:460px;background:white;padding:25px;border-radius:10px;box-shadow:0 0 8px #ccc;}
        input{width:100%;padding:10px;margin:8px 0;box-sizing:border-box;}
        button{width:100%;padding:12px;background:#8e44ad;color:white;border:none;border-radius:5px;cursor:pointer;}
        .msg{margin-bottom:12px;color:#8e44ad;font-weight:bold;line-height:1.6;}
    </style>
</head>
<body>
<div class="sidebar">
    <h2>Cashier Panel</h2>
    <a href="cashier_dashboard.php">Dashboard</a>
    <a href="cashier_deposit.php">Deposit Money</a>
    <a href="cashier_withdraw.php">Withdraw Money</a>
    <a href="cashier_transfer.php">Transfer Money</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="box">
        <h2>Withdraw Money with OTP</h2>

        <?php if($message != ""){ ?>
            <div class="msg"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="account_no" placeholder="Enter Account Number" required>
            <input type="number" step="0.01" name="amount" placeholder="Enter Withdraw Amount" required>
            <button type="submit" name="generate_otp" onclick="this.disabled=true; this.form.submit();">Send OTP</button>
        </form>

        <?php if($showOtpForm){ ?>
            <form method="POST">
                <input type="text" name="otp" placeholder="Enter OTP" required>
                <button type="submit" name="verify_otp">Verify OTP & Withdraw</button>
            </form>
        <?php } ?>
    </div>
</div>
</body>
</html>