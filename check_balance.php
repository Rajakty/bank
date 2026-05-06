<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'customer'){
    header("Location: role_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM accounts WHERE user_id='$user_id' LIMIT 1";
$result = mysqli_query($conn, $sql);
$account = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Check Balance</title>
    <style>
        body{
            margin:0;
            font-family:Arial, sans-serif;
            background:#f4f6f9;
        }

        .sidebar{
            width:220px;
            height:100vh;
            background:#16a085;
            position:fixed;
            top:0;
            left:0;
        }

        .sidebar h2{
            color:white;
            text-align:center;
            padding:20px 0;
            margin:0;
        }

        .sidebar a{
            display:block;
            color:white;
            padding:14px;
            text-decoration:none;
        }

        .sidebar a:hover{
            background:#138d75;
        }

        .main{
            margin-left:220px;
            padding:30px;
        }

        .balance-box{
            max-width:500px;
            background:white;
            padding:30px;
            border-radius:12px;
            box-shadow:0 0 10px #ccc;
        }

        .balance-box h2{
            margin-top:0;
            color:#16a085;
        }

        .balance{
            font-size:34px;
            font-weight:bold;
            color:#134a91;
            margin:20px 0;
        }

        .info{
            font-size:16px;
            color:#555;
            line-height:1.8;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>User Panel</h2>
    <a href="user_dashboard.php">Dashboard</a>
    <a href="my_profile.php">My Profile</a>
    <a href="check_balance.php">Check Balance</a>
    <a href="my_transactions.php">Transactions</a>
    <a href="apply_loan.php">Apply Loan</a>
    <a href="loan_status.php">Loan Status</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="balance-box">
        <h2>My Account Balance</h2>

        <?php if($account){ ?>
            <div class="info">
                <p><b>Account Number:</b> <?php echo $account['account_no']; ?></p>
                <p><b>Name:</b> <?php echo $account['name']; ?></p>
            </div>

            <div class="balance">
                ₹ <?php echo number_format($account['balance'], 2); ?>
            </div>
        <?php } else { ?>
            <p>No account found for this user.</p>
        <?php } ?>
    </div>
</div>

</body>
</html>