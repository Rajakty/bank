<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'customer'){
    header("Location: role_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM loans WHERE user_id='$user_id' ORDER BY loan_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Loan Status</title>
    <style>
        body{font-family:Arial;background:#f4f6f9;margin:0;}
        .sidebar{width:220px;height:100vh;background:#16a085;position:fixed;}
        .sidebar h2{color:#fff;text-align:center;padding:20px 0;margin:0;}
        .sidebar a{display:block;color:#fff;padding:14px;text-decoration:none;}
        .sidebar a:hover{background:#138d75;}
        .main{margin-left:220px;padding:30px;}
        table{width:100%;border-collapse:collapse;background:#fff;}
        th{background:#16a085;color:#fff;padding:12px;}
        td{padding:10px;border-bottom:1px solid #ddd;text-align:center;}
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
    <h2>My Loan Status</h2>

    <table>
        <tr>
            <th>Loan ID</th>
            <th>Loan Type</th>
            <th>Loan Amount</th>
            <th>Interest Rate</th>
            <th>Interest Amount</th>
            <th>Total Payable</th>
            <th>Status</th>
            <th>Verification</th>
            <th>Remarks</th>
            <th>Applied On</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['loan_id']; ?></td>
            <td><?php echo $row['loan_type']; ?></td>
            <td>₹ <?php echo $row['amount']; ?></td>
            <td><?php echo $row['interest_rate']; ?>%</td>
            <td>₹ <?php echo $row['interest_amount']; ?></td>
            <td>₹ <?php echo $row['total_payable']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['verification_status']; ?></td>
            <td><?php echo $row['remarks']; ?></td>
            <td><?php echo $row['applied_on']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>