<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'customer'){
    header("Location: role_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get account details
$acc_sql = "SELECT * FROM accounts WHERE user_id='$user_id' LIMIT 1";
$acc_result = mysqli_query($conn, $acc_sql);
$account = mysqli_fetch_assoc($acc_result);

$account_no = $account['account_no'] ?? '';

$tx_result = false;
if($account_no != ""){
    $tx_sql = "SELECT * FROM transactions WHERE account_no='$account_no' ORDER BY id DESC LIMIT 10";
    $tx_result = mysqli_query($conn, $tx_sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mini Passbook</title>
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

        .top-box{
            background:white;
            padding:20px;
            border-radius:12px;
            box-shadow:0 0 10px #ccc;
            margin-bottom:20px;
        }

        .top-box h2{
            margin-top:0;
            color:#134a91;
        }

        .balance{
            font-size:28px;
            color:#16a085;
            font-weight:bold;
            margin-top:10px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            box-shadow:0 0 10px #ccc;
            border-radius:12px;
            overflow:hidden;
        }

        th{
            background:#134a91;
            color:white;
            padding:12px;
        }

        td{
            padding:12px;
            border-bottom:1px solid #eee;
            text-align:center;
        }

        .deposit{
            color:green;
            font-weight:bold;
        }

        .withdraw{
            color:red;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>User Panel</h2>
    <a href="user_dashboard.php">Dashboard</a>
    <a href="my_profile.php">My Profile</a>
    <a href="check_balance.php">Check Balance</a>
    <a href="mini_passbook.php">Mini Passbook</a>
    <a href="my_transactions.php">Transactions</a>
    <a href="apply_loan.php">Apply Loan</a>
    <a href="loan_status.php">Loan Status</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="top-box">
        <h2>Mini Passbook</h2>

        <?php if($account){ ?>
            <p><b>Account Number:</b> <?php echo $account['account_no']; ?></p>
            <p><b>Name:</b> <?php echo $account['name']; ?></p>
            <div class="balance">Balance: ₹ <?php echo number_format($account['balance'], 2); ?></div>
            <a href="download_passbook.php" style="display:inline-block; margin-top:15px; padding:10px 18px; background:#134a91; color:white; text-decoration:none; border-radius:6px;">Download Passbook PDF</a>

        <?php } else { ?>
            <p>No account found for this user.</p>
        <?php } ?>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Account No</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Date</th>
        </tr>

        <?php if($tx_result && mysqli_num_rows($tx_result) > 0){ ?>
            <?php while($row = mysqli_fetch_assoc($tx_result)){ ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['account_no']; ?></td>
                    <td>
                        <?php
                            if($row['type'] == 'deposit'){
                            echo "<span style='color:green;font-weight:bold;'>Deposit</span>";
                                        }
                             elseif($row['type'] == 'withdraw'){
                             echo "<span style='color:red;font-weight:bold;'>Withdraw</span>";
                                    }
                                elseif($row['type'] == 'transfer_sent'){
                              echo "<span style='color:#c0392b;font-weight:bold;'>Transfer Sent</span>";
                                 }
                                    elseif($row['type'] == 'transfer_received'){
                                       echo "<span style='color:#2980b9;font-weight:bold;'>Transfer Received</span>";
                                }
                                 else{
                                     echo ucfirst($row['type']);
                                }
                                ?>
                            </td>
                    <td>₹ <?php echo number_format($row['amount'], 2); ?></td>
                    <td>
                        <?php
                        if(isset($row['date_time'])){
                            echo $row['date_time'];
                        } elseif(isset($row['date'])){
                            echo $row['date'];
                        } else {
                            echo "N/A";
                        }
                        ?>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="5">No transactions found.</td>
            </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>