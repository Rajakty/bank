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
$showOtpForm = otpExists('transfer');

if(isset($_POST['generate_otp'])){

    $from_account = trim($_POST['from_account'] ?? '');
    $to_account = trim($_POST['to_account'] ?? '');
    $amount = trim($_POST['amount'] ?? '');

    if(empty($from_account) || empty($to_account) || empty($amount)){
        $message = "All fields are required.";
    }
    elseif($from_account == $to_account){
        $message = "Sender and receiver account cannot be same.";
    }
    elseif(!is_numeric($amount) || $amount <= 0){
        $message = "Enter valid transfer amount.";
    }
    else{
        $cooldown = otpCanResend('transfer', 60);

        if(!$cooldown['allowed']){
            $message = "Please wait {$cooldown['remaining']} seconds before requesting another OTP.";
        }
        else{
            $from_sql = "SELECT * FROM accounts WHERE account_no='$from_account' LIMIT 1";
            $from_result = mysqli_query($conn, $from_sql);

            $to_sql = "SELECT * FROM accounts WHERE account_no='$to_account' LIMIT 1";
            $to_result = mysqli_query($conn, $to_sql);

            if(mysqli_num_rows($from_result) == 0){
                $message = "Sender account not found.";
            }
            elseif(mysqli_num_rows($to_result) == 0){
                $message = "Receiver account not found.";
            }
            else{
                $from_row = mysqli_fetch_assoc($from_result);

                if($from_row['balance'] < $amount){
                    $message = "Insufficient balance in sender account.";
                }
                else{
                    $otp = otpCreate('transfer', [
                        'from_account' => $from_account,
                        'to_account' => $to_account,
                        'amount' => $amount
                    ], 300);

                    $subject = "National Bank - Transfer OTP";
                    $body = "
                        <h2>Transfer OTP</h2>
                        <p>Hello {$from_row['name']},</p>
                        <p>Your OTP for transfer is:</p>
                        <h1 style='color:#0b3d91;'>$otp</h1>
                        <p>From Account: {$from_account}</p>
                        <p>To Account: {$to_account}</p>
                        <p>Amount: ₹ " . number_format($amount, 2) . "</p>
                        <p>This OTP is valid for 5 minutes.</p>
                    ";

                    $mailStatus = sendOtpMail($from_row['email'], $from_row['name'], $subject, $body);

                    if($mailStatus['success']){
                        $message = "OTP sent successfully to sender email.";
                        $showOtpForm = true;
                    } else {
                        otpClear('transfer');
                        $message = "Mail failed: " . $mailStatus['message'];
                    }
                }
            }
        }
    }
}

if(isset($_POST['verify_otp'])){

    $enteredOtp = trim($_POST['otp'] ?? '');
    $verify = otpVerify('transfer', $enteredOtp, 3);

    if(!$verify['success']){
        $message = $verify['message'];
        $showOtpForm = otpExists('transfer');
    }
    else{
        $from_account = $verify['data']['from_account'];
        $to_account = $verify['data']['to_account'];
        $amount = $verify['data']['amount'];

        $from_sql = "SELECT * FROM accounts WHERE account_no='$from_account' LIMIT 1";
        $from_result = mysqli_query($conn, $from_sql);

        $to_sql = "SELECT * FROM accounts WHERE account_no='$to_account' LIMIT 1";
        $to_result = mysqli_query($conn, $to_sql);

        $from_row = mysqli_fetch_assoc($from_result);
        $to_row = mysqli_fetch_assoc($to_result);

        if(!$from_row || !$to_row){
            $message = "Account not found.";
        }
        elseif($from_row['balance'] < $amount){
            $message = "Insufficient balance in sender account.";
        }
        else{
            $new_from_balance = $from_row['balance'] - $amount;
            $new_to_balance = $to_row['balance'] + $amount;

            mysqli_begin_transaction($conn);

            try {
                mysqli_query($conn, "UPDATE accounts SET balance='$new_from_balance' WHERE account_no='$from_account'");
                mysqli_query($conn, "UPDATE accounts SET balance='$new_to_balance' WHERE account_no='$to_account'");

                mysqli_query($conn, "INSERT INTO transactions (account_no, type, amount) VALUES ('$from_account', 'transfer_sent', '$amount')");
                $sender_tx_id = mysqli_insert_id($conn);

                mysqli_query($conn, "INSERT INTO transactions (account_no, type, amount) VALUES ('$to_account', 'transfer_received', '$amount')");

                mysqli_commit($conn);

                otpClear('transfer');

                header("Location: transaction_receipt.php?tx_id=" . $sender_tx_id);
                exit();
            } catch (Exception $e) {
                mysqli_rollback($conn);
                $message = "Transfer failed.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cashier Transfer Money</title>
    <style>
        body{margin:0;font-family:Arial;background:#f4f6f9;}
        .sidebar{width:230px;height:100vh;background:#8e44ad;position:fixed;top:0;left:0;}
        .sidebar h2{color:white;text-align:center;padding:20px 0;margin:0;border-bottom:1px solid #9b59b6;}
        .sidebar a{display:block;color:white;padding:14px 18px;text-decoration:none;border-bottom:1px solid #9b59b6;}
        .sidebar a:hover{background:#9b59b6;}
        .main{margin-left:230px;padding:30px;}
        .box{max-width:520px;background:white;padding:25px;border-radius:10px;box-shadow:0 0 8px #ccc;}
        .box h2{margin-top:0;color:#8e44ad;}
        input{width:100%;padding:10px;margin:8px 0;box-sizing:border-box;}
        button{width:100%;padding:12px;background:#8e44ad;color:white;border:none;border-radius:5px;cursor:pointer;font-size:16px;}
        button:hover{background:#7d3c98;}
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
        <h2>Transfer Money with OTP</h2>

        <?php if($message != ""){ ?>
            <div class="msg"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="from_account" placeholder="Sender Account Number" required>
            <input type="text" name="to_account" placeholder="Receiver Account Number" required>
            <input type="number" step="0.01" name="amount" placeholder="Transfer Amount" required>
            <button type="submit" name="generate_otp" onclick="this.disabled=true; this.form.submit();">Send OTP</button>
        </form>

        <?php if($showOtpForm){ ?>
            <form method="POST">
                <input type="text" name="otp" placeholder="Enter OTP" required>
                <button type="submit" name="verify_otp">Verify OTP & Transfer</button>
            </form>
        <?php } ?>
    </div>
</div>
</body>
</html>