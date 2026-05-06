<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'cashier'){
    header("Location: role_login.php");
    exit();
}

$tx_id = $_GET['tx_id'] ?? '';

if($tx_id == ''){
    die("Invalid receipt request.");
}

$sql = "SELECT * FROM transactions WHERE id='$tx_id' LIMIT 1";
$result = mysqli_query($conn, $sql);
$tx = mysqli_fetch_assoc($result);

if(!$tx){
    die("Transaction not found.");
}

$account_no = $tx['account_no'];
$acc_sql = "SELECT * FROM accounts WHERE account_no='$account_no' LIMIT 1";
$acc_result = mysqli_query($conn, $acc_sql);
$account = mysqli_fetch_assoc($acc_result);

$cashier_name = $_SESSION['full_name'];

$date_value = "N/A";
if(isset($tx['date_time']) && $tx['date_time'] != ''){
    $date_value = $tx['date_time'];
} elseif(isset($tx['date']) && $tx['date'] != ''){
    $date_value = $tx['date'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Transaction Receipt</title>
    <style>
        body{
            margin:0;
            font-family:Arial,sans-serif;
            background:#f4f6f9;
        }

        .sidebar{
            width:230px;
            height:100vh;
            background:#8e44ad;
            position:fixed;
            top:0;
            left:0;
        }

        .sidebar h2{
            color:white;
            text-align:center;
            padding:20px 0;
            margin:0;
            border-bottom:1px solid #9b59b6;
        }

        .sidebar a{
            display:block;
            color:white;
            padding:14px 18px;
            text-decoration:none;
            border-bottom:1px solid #9b59b6;
        }

        .sidebar a:hover{
            background:#9b59b6;
        }

        .main{
            margin-left:230px;
            padding:30px;
        }

        .receipt-box{
            max-width:700px;
            background:white;
            padding:30px;
            border-radius:12px;
            box-shadow:0 0 10px #ccc;
            margin:auto;
        }

        .title{
            text-align:center;
            color:#8e44ad;
            margin-bottom:25px;
        }

        .title h1{
            margin:0;
            font-size:28px;
        }

        .title p{
            margin:8px 0 0 0;
            color:#555;
        }

        .row{
            display:flex;
            justify-content:space-between;
            padding:12px 0;
            border-bottom:1px solid #eee;
            gap:20px;
        }

        .label{
            font-weight:bold;
            color:#333;
        }

        .value{
            color:#555;
            text-align:right;
        }

        .amount{
            font-size:26px;
            color:#8e44ad;
            font-weight:bold;
        }

        .btns{
            margin-top:25px;
            display:flex;
            gap:12px;
            flex-wrap:wrap;
        }

        .btn{
            display:inline-block;
            padding:12px 18px;
            text-decoration:none;
            color:white;
            border-radius:6px;
            background:#8e44ad;
        }

        .btn.print{
            background:#16a085;
        }

        @media print{
            .sidebar, .btns{
                display:none;
            }
            .main{
                margin-left:0;
                padding:0;
            }
            body{
                background:white;
            }
            .receipt-box{
                box-shadow:none;
                border:none;
                max-width:100%;
            }
        }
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
    <div class="receipt-box">
        <div class="title">
            <h1>Transaction Receipt</h1>
            <p>National Bank</p>
        </div>

        <div class="row">
            <div class="label">Receipt No.</div>
            <div class="value"><?php echo $tx['id']; ?></div>
        </div>

        <div class="row">
            <div class="label">Transaction Type</div>
            <div class="value"><?php echo ucwords(str_replace('_', ' ', $tx['type'])); ?></div>
        </div>

        <div class="row">
            <div class="label">Account Number</div>
            <div class="value"><?php echo $tx['account_no']; ?></div>
        </div>

        <div class="row">
            <div class="label">Account Holder</div>
            <div class="value"><?php echo $account['name'] ?? 'N/A'; ?></div>
        </div>

        <div class="row">
            <div class="label">Amount</div>
            <div class="value amount">₹ <?php echo number_format($tx['amount'], 2); ?></div>
        </div>

        <div class="row">
            <div class="label">Updated Balance</div>
            <div class="value">₹ <?php echo number_format(($account['balance'] ?? 0), 2); ?></div>
        </div>

        <div class="row">
            <div class="label">Processed By</div>
            <div class="value"><?php echo $cashier_name; ?></div>
        </div>

        <div class="row">
            <div class="label">Date / Time</div>
            <div class="value"><?php echo $date_value; ?></div>
        </div>

        <div class="btns">
            <a href="cashier_dashboard.php" class="btn">Back to Dashboard</a>
            <a href="javascript:window.print()" class="btn print">Print Receipt</a>
        </div>
    </div>
</div>

</body>
</html>