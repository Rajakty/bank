<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'customer'){
    header("Location: role_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$acc_sql = "SELECT account_no FROM accounts WHERE user_id='$user_id'";
$acc_result = mysqli_query($conn, $acc_sql);
$acc = mysqli_fetch_assoc($acc_result);

$account_no = $acc['account_no'] ?? '';

$tx_sql = "SELECT * FROM transactions WHERE account_no='$account_no' ORDER BY id DESC";
$tx_result = mysqli_query($conn, $tx_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Transactions</title>
    <style>
        body{font-family:Arial;background:#f4f6f9;margin:0;}
        .sidebar{width:220px;height:100vh;background:#16a085;position:fixed;}
        .sidebar h2{color:#fff;text-align:center;padding:20px 0;margin:0;}
        .sidebar a{display:block;color:#fff;padding:14px;text-decoration:none;}
        .sidebar a:hover{background:#138d75;}
        .main{margin-left:220px;padding:30px;}
        table{width:100%;border-collapse:collapse;background:#fff;}
        th{background:#16a085;color:#fff;padding:12px;}
        td{padding:10px;border-bottom:1px solid #ddd;}
    </style>
</head>
<body>

<div class="sidebar">
    <h2>User Panel</h2>
    <a href="user_dashboard.php">Dashboard</a>
    <a href="my_profile.php">My Profile</a>
    <a href="my_transactions.php">My Transactions</a>
    <a href="apply_loan.php">Apply Loan</a>
    <a href="loan_status.php">Loan Status</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h2>My Transactions</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Account No</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Date</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($tx_result)){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['account_no']; ?></td>
            <td><?php echo $row['type']; ?></td>
            <td>₹ <?php echo $row['amount']; ?></td>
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
    </table>
</div>

</body>
</html>