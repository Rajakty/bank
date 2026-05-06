<?php
ob_start();
session_start();
include 'db.php';
require_once __DIR__ . '/mail_helper.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'cashier'){
    header("Location: role_login.php");
    exit();
}

$message = "";
$showOtpForm = isset($_SESSION['deposit_otp']);
$account_no_value = $_SESSION['deposit_data']['account_no'] ?? '';
$amount_value = $_SESSION['deposit_data']['amount'] ?? '';

if(isset($_POST['send_otp'])){
    $account_no_value = trim($_POST['account_no'] ?? '');
    $amount_value = trim($_POST['amount'] ?? '');

    if(empty($account_no_value) || empty($amount_value)){
        $message = "All fields are required.";
    } elseif(!is_numeric($amount_value) || $amount_value <= 0){
        $message = "Enter valid deposit amount.";
    } else {
        $sql = "SELECT * FROM accounts WHERE account_no='$account_no_value' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if($result && mysqli_num_rows($result) > 0){
            $row = mysqli_fetch_assoc($result);
            $otp = rand(100000, 999999);

            $_SESSION['deposit_otp'] = $otp;
            $_SESSION['deposit_data'] = [
                'account_no' => $account_no_value,
                'amount' => $amount_value
            ];

            $subject = "National Bank - Deposit OTP";
            $body = "<h2>Deposit OTP</h2><p>Hello {$row['name']},</p><h1>$otp</h1>";

            $mailStatus = sendOtpMail($row['email'], $row['name'], $subject, $body);

            if($mailStatus['success']){
                $message = "OTP sent successfully.";
                $showOtpForm = true;
            } else {
                $message = "Mail failed: " . $mailStatus['message'];
            }
        } else {
            $message = "Account not found.";
        }
    }
}

if(isset($_POST['verify_otp'])){
    $enteredOtp = trim($_POST['otp'] ?? '');
    $showOtpForm = true;

    if(!isset($_SESSION['deposit_otp']) || !isset($_SESSION['deposit_data'])){
        $message = "Session expired. Please send OTP again.";
        $showOtpForm = false;
    } elseif($enteredOtp != $_SESSION['deposit_otp']){
        $message = "Invalid OTP.";
    } else {
        $account_no = $_SESSION['deposit_data']['account_no'];
        $amount = $_SESSION['deposit_data']['amount'];

        $sql = "SELECT * FROM accounts WHERE account_no='$account_no' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if(!$row){
            $message = "Account not found.";
        } else {
            $new_balance = $row['balance'] + $amount;

            mysqli_query($conn, "UPDATE accounts SET balance='$new_balance' WHERE account_no='$account_no'");
            mysqli_query($conn, "INSERT INTO transactions (account_no, type, amount) VALUES ('$account_no', 'deposit', '$amount')");
            $tx_id = mysqli_insert_id($conn);

            unset($_SESSION['deposit_otp']);
            unset($_SESSION['deposit_data']);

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
    <title>Cashier Deposit</title>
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
        <h2>Deposit Money with OTP</h2>

        <?php if($message != ""){ ?><div class="msg"><?php echo $message; ?></div><?php } ?>

        <form method="POST">
            <input type="text" name="account_no" placeholder="Enter Account Number" value="<?php echo htmlspecialchars($account_no_value); ?>" required>
            <input type="number" step="0.01" name="amount" placeholder="Enter Deposit Amount" value="<?php echo htmlspecialchars($amount_value); ?>" required>
            <button type="submit" name="send_otp">Send OTP</button>
        </form>

        <?php if($showOtpForm || isset($_SESSION['deposit_otp'])){ ?>
            <form method="POST">
                <input type="text" name="otp" placeholder="Enter OTP" required>
                <button type="submit" name="verify_otp">Verify OTP & Deposit</button>
            </form>
        <?php } ?>
    </div>
</div>
</body>
</html>