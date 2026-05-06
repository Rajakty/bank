<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'loan_officer'){
    header("Location: role_login.php");
    exit();
}

$sql = "SELECT * FROM loans ORDER BY loan_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Loan Requests</title>
    <style>
        body{font-family:Arial;background:#f4f6f9;margin:0;}
        .sidebar{width:220px;height:100vh;background:#34495e;position:fixed;}
        .sidebar h2{color:#fff;text-align:center;padding:20px 0;margin:0;}
        .sidebar a{display:block;color:#fff;padding:14px;text-decoration:none;}
        .sidebar a:hover{background:#1abc9c;}
        .main{margin-left:220px;padding:30px;}
        table{width:100%;border-collapse:collapse;background:#fff;}
        th{background:#34495e;color:#fff;padding:12px;}
        td{padding:10px;border-bottom:1px solid #ddd;text-align:center;}
        .approve{background:#28a745;color:#fff;padding:6px 10px;text-decoration:none;border-radius:4px;}
        .reject{background:#dc3545;color:#fff;padding:6px 10px;text-decoration:none;border-radius:4px;}
        .verify{background:#007BFF;color:#fff;padding:6px 10px;text-decoration:none;border-radius:4px;}
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Loan Officer</h2>
    <a href="loan_officer_dashboard.php">Dashboard</a>
    <a href="loan_requests.php">Loan Requests</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h2>All Loan Requests</h2>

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
            <th>Aadhaar</th>
            <th>PAN</th>
            <th>Salary Slip</th>
            <th>Verification</th>
            <th>Status</th>
            <th>Action</th>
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
            <td><a href="loan_docs/<?php echo $row['aadhaar_file']; ?>" target="_blank">View</a></td>
            <td><a href="loan_docs/<?php echo $row['pan_file']; ?>" target="_blank">View</a></td>
            <td><a href="loan_docs/<?php echo $row['salary_slip_file']; ?>" target="_blank">View</a></td>
            <td><?php echo $row['verification_status']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <a class="verify" href="verify_loan.php?loan_id=<?php echo $row['loan_id']; ?>">Verify</a>
                <a class="approve" href="approve_loan.php?loan_id=<?php echo $row['loan_id']; ?>">Approve</a>
                <a class="reject" href="reject_loan.php?loan_id=<?php echo $row['loan_id']; ?>">Reject</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>