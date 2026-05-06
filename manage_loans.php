<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: role_login.php");
    exit();
}

$where = "";

if(isset($_GET['status']) && $_GET['status'] != ""){
    $status = $_GET['status'];
    $where = "WHERE status='$status'";
}

$sql = "SELECT * FROM loans $where ORDER BY loan_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Loans</title>
    <style>
        body{font-family:Arial;background:#f4f6f9;margin:0;}
        .sidebar{width:220px;height:100vh;background:#2c3e50;position:fixed;}
        .sidebar h2{color:#fff;text-align:center;padding:20px 0;margin:0;}
        .sidebar a{display:block;color:#fff;padding:14px;text-decoration:none;}
        .sidebar a:hover{background:#1abc9c;}
        .main{margin-left:220px;padding:30px;}
        table{width:100%;border-collapse:collapse;background:#fff;}
        th{background:#2c3e50;color:#fff;padding:12px;}
        td{padding:10px;border-bottom:1px solid #ddd;text-align:center;}
        .filter-box{margin-bottom:20px;background:#fff;padding:15px;border-radius:8px;}
        select, button{padding:10px;}
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_customers.php">Manage Customers</a>
    <a href="manage_accounts.php">Manage Accounts</a>
    <a href="manage_loans.php">Manage Loans</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h2>All Loans</h2>

    <div class="filter-box">
        <form method="GET">
            <select name="status">
                <option value="">All Status</option>
                <option value="Pending">Pending</option>
                <option value="Approved">Approved</option>
                <option value="Rejected">Rejected</option>
            </select>
            <button type="submit">Filter</button>
        </form>
    </div>

    <table>
        <tr>
            <th>Loan ID</th>
            <th>Name</th>
            <th>Account No</th>
            <th>Loan Type</th>
            <th>Loan Amount</th>
            <th>Interest Rate</th>
            <th>Interest Amount</th>
            <th>Total Payable</th>
            <th>Income</th>
            <th>Status</th>
            <th>Verification</th>
            <th>Remarks</th>
            <th>Applied On</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['loan_id']; ?></td>
            <td><?php echo $row['full_name']; ?></td>
            <td><?php echo $row['account_no']; ?></td>
            <td><?php echo $row['loan_type']; ?></td>
            <td>₹ <?php echo $row['amount']; ?></td>
            <td><?php echo $row['interest_rate']; ?>%</td>
            <td>₹ <?php echo $row['interest_amount']; ?></td>
            <td>₹ <?php echo $row['total_payable']; ?></td>
            <td>₹ <?php echo $row['income']; ?></td>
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