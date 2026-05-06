<?php
ob_start();
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'cashier'){
    header("Location: role_login.php");
    exit();
}

$name = $_SESSION['username'] ?? 'Cashier';

// stats
$total_deposits = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM transactions WHERE type='deposit'"))['total'] ?? 0;
$total_withdraw = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM transactions WHERE type='withdraw'"))['total'] ?? 0;
$total_transfer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM transactions WHERE type LIKE 'transfer%'"))['total'] ?? 0;
$total_accounts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM accounts"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Cashier Dashboard</title>

<style>
*{margin:0;padding:0;box-sizing:border-box}

body{
    font-family:Arial;
    background:#f4f6fb;
}

/* TOP BAR */
.topbar{
    background:#4c1d95;
    color:white;
    padding:16px;
}

.wrap{
    width:1100px;
    max-width:95%;
    margin:auto;
}

.flex{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo-box{
    background:#22c55e;
    width:45px;
    height:45px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:10px;
    font-weight:bold;
}

.nav{
    background:white;
    padding:14px;
    display:flex;
    justify-content:center;
    gap:25px;
    border-bottom:1px solid #ddd;
}

.nav a{
    text-decoration:none;
    font-weight:bold;
    color:#333;
}

.nav a:hover{
    color:#4c1d95;
}

/* HERO */
.hero{
    background:linear-gradient(135deg,#4c1d95,#22c55e);
    color:white;
    text-align:center;
    padding:40px 0 90px;
}

.hero h1{
    font-size:32px;
}

/* STATS */
.stats{
    margin-top:30px;
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
}

.card{
    background:rgba(255,255,255,0.15);
    padding:20px;
    border-radius:15px;
    text-align:center;
}

.card h2{
    font-size:30px;
}

/* ACTION CARDS */
.actions{
    margin-top:-50px;
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
}

.action{
    background:white;
    padding:25px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

.icon{
    font-size:28px;
    margin-bottom:10px;
}

.btn{
    margin-top:10px;
    padding:10px 15px;
    background:#4c1d95;
    color:white;
    border-radius:8px;
    text-decoration:none;
    display:inline-block;
}

.btn:hover{
    background:#22c55e;
}

@media(max-width:900px){
    .stats,.actions{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:500px){
    .stats,.actions{grid-template-columns:1fr;}
}
</style>

</head>
<body>

<div class="topbar">
    <div class="wrap flex">
        <div class="logo">
            <div class="logo-box">NB</div>
            <h2>Cashier Panel</h2>
        </div>
        <div>Welcome, <?php echo $name; ?></div>
    </div>
</div>

<div class="nav">
    <a href="cashier_dashboard.php">Dashboard</a>
    <a href="cashier_deposit.php">Deposit</a>
    <a href="cashier_withdraw.php">Withdraw</a>
    <a href="cashier_transfer.php">Transfer</a>
    <a href="logout.php">Logout</a>
</div>

<section class="hero">
    <div class="wrap">
        <h1>Cashier Operations Center</h1>

        <div class="stats">
            <div class="card">
                <h2><?php echo $total_deposits; ?></h2>
                <p>Deposits</p>
            </div>

            <div class="card">
                <h2><?php echo $total_withdraw; ?></h2>
                <p>Withdrawals</p>
            </div>

            <div class="card">
                <h2><?php echo $total_transfer; ?></h2>
                <p>Transfers</p>
            </div>

            <div class="card">
                <h2><?php echo $total_accounts; ?></h2>
                <p>Total Accounts</p>
            </div>
        </div>
    </div>
</section>

<div class="wrap actions">

    <div class="action">
        <div class="icon">💰</div>
        <h3>Deposit</h3>
        <p>Add money to customer account</p>
        <a href="cashier_deposit.php" class="btn">Open</a>
    </div>

    <div class="action">
        <div class="icon">💸</div>
        <h3>Withdraw</h3>
        <p>Withdraw money from account</p>
        <a href="cashier_withdraw.php" class="btn">Open</a>
    </div>

    <div class="action">
        <div class="icon">🔄</div>
        <h3>Transfer</h3>
        <p>Transfer between accounts</p>
        <a href="cashier_transfer.php" class="btn">Open</a>
    </div>

    <div class="action">
        <div class="icon">📊</div>
        <h3>Transactions</h3>
        <p>View all transaction records</p>
        <a href="transactions.php" class="btn">View</a>
    </div>

</div>

</body>
</html>