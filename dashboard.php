<?php
session_start();
include 'db.php';

$sql1 = "SELECT COUNT(*) as total_accounts FROM accounts";
$result1 = mysqli_query($conn,$sql1);
$row1 = mysqli_fetch_assoc($result1);

$sql2 = "SELECT SUM(balance) as total_balance FROM accounts";
$result2 = mysqli_query($conn,$sql2);
$row2 = mysqli_fetch_assoc($result2);

$sql3 = "SELECT * FROM accounts ORDER BY account_no DESC LIMIT 5";
$result3 = mysqli_query($conn,$sql3);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f4f6f9;
}

.sidebar{
    width:230px;
    height:100vh;
    background:#2c3e50;
    position:fixed;
    left:0;
    top:0;
    padding-top:20px;
}

.sidebar h2{
    color:white;
    text-align:center;
    margin-bottom:25px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:13px 25px;
    font-size:16px;
}

.sidebar a:hover{
    background:#1abc9c;
}

.main{
    margin-left:230px;
    padding:25px;
}

.header{
    background:#2c3e50;
    color:white;
    padding:15px;
    font-size:22px;
    border-radius:8px;
}

.cards{
    display:flex;
    gap:20px;
    margin-top:20px;
}

.card{
    flex:1;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 8px #ccc;
    text-align:center;
}

.card h2{
    margin:0;
    color:#2c3e50;
}

.card p{
    font-size:20px;
    margin-top:10px;
}

.quick-actions{
    margin-top:30px;
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.quick-actions a{
    padding:12px 18px;
    background:#1abc9c;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

.quick-actions a:hover{
    background:#16a085;
}

.table-box{
    margin-top:30px;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 8px #ccc;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#1abc9c;
    color:white;
    padding:10px;
}

td{
    padding:10px;
    border-bottom:1px solid #ddd;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>Bank System</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="about_us.php">About Us</a>
    <a href="create.html">Create Account</a>
    <a href="display.php">Display Accounts</a>
    <a href="transactions.php">Transactions</a>
    <a href="deposit.html">Deposit</a>
    <a href="withdraw.html">Withdraw</a>
    <a href="export_pdf.php">Export PDF</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="header">
        Welcome to Bank Dashboard
    </div>

    <p>Manage accounts easily and securely.</p>

    <div class="cards">

        <div class="card">
            <h2>Total Accounts</h2>
            <p><?php echo $row1['total_accounts']; ?></p>
        </div>

        <div class="card">
            <h2>Total Balance</h2>
            <p>₹ <?php echo $row2['total_balance'] ?? 0; ?></p>
        </div>

        <div class="card">
            <h2>System Status</h2>
            <p>Active</p>
        </div>

    </div>

    <div class="quick-actions">
        <a href="create.html">+ Create Account</a>
        <a href="deposit.html">+ Deposit Money</a>
        <a href="withdraw.html">+ Withdraw Money</a>
        <a href="display.php">View Accounts</a>
        <a href="about_us.php">About Us</a>
    </div>

    <div class="table-box">

        <h3>Recent Accounts</h3>

        <table>
            <tr>
                <th>Account No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Balance</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($result3)) { ?>
            <tr>
                <td><?php echo $row['account_no']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td>₹ <?php echo $row['balance']; ?></td>
            </tr>
            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>