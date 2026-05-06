<?php
ob_start();
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: role_login.php");
    exit();
}

$admin_name = $_SESSION['username'] ?? 'Admin';

$total_users = 0;
$total_accounts = 0;
$total_loans = 0;
$total_transactions = 0;

$q1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='customer'");
if($q1){ $total_users = mysqli_fetch_assoc($q1)['total']; }

$q2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM accounts");
if($q2){ $total_accounts = mysqli_fetch_assoc($q2)['total']; }

$q3 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM loans");
if($q3){ $total_loans = mysqli_fetch_assoc($q3)['total']; }

$q4 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM transactions");
if($q4){ $total_transactions = mysqli_fetch_assoc($q4)['total']; }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - National Bank</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}

        body{
            font-family:Arial, sans-serif;
            background:#f1f5f9;
            color:#1f2937;
        }

        .topbar{
            background:#071f3f;
            color:white;
            padding:18px 0;
        }

        .wrap{
            width:1180px;
            max-width:95%;
            margin:auto;
        }

        .topbar .wrap{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:12px;
        }

        .logo{
            width:48px;
            height:48px;
            background:#dc2626;
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            border-radius:12px;
            font-weight:bold;
            font-size:20px;
        }

        .brand h2{
            font-size:26px;
        }

        .badge{
            background:rgba(255,255,255,0.13);
            padding:10px 16px;
            border-radius:10px;
        }

        .nav{
            background:white;
            border-bottom:1px solid #e5e7eb;
        }

        .nav .wrap{
            display:flex;
            justify-content:center;
            gap:30px;
            flex-wrap:wrap;
            padding:15px 0;
        }

        .nav a{
            text-decoration:none;
            color:#071f3f;
            font-weight:bold;
            font-size:15px;
        }

        .nav a:hover{
            color:#dc2626;
        }

        .hero{
            background:linear-gradient(135deg,#071f3f,#dc2626);
            color:white;
            padding:42px 0 100px;
            text-align:center;
        }

        .hero h1{
            font-size:36px;
            font-weight:300;
            margin-bottom:10px;
        }

        .hero p{
            font-size:16px;
            opacity:0.9;
        }

        .stats{
            margin-top:34px;
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:18px;
        }

        .stat{
            background:rgba(255,255,255,0.14);
            border:1px solid rgba(255,255,255,0.18);
            border-radius:18px;
            padding:25px 18px;
            text-align:center;
        }

        .stat .icon{
            font-size:30px;
            margin-bottom:12px;
        }

        .stat .num{
            font-size:34px;
            font-weight:bold;
            margin-bottom:8px;
        }

        .stat .label{
            font-size:14px;
            opacity:0.9;
        }

        .cards{
            margin-top:-56px;
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:20px;
        }

        .card{
            background:white;
            border-radius:18px;
            padding:26px 20px;
            text-align:center;
            box-shadow:0 12px 25px rgba(0,0,0,0.10);
            transition:0.25s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card-icon{
            width:62px;
            height:62px;
            margin:0 auto 16px;
            background:#dc2626;
            color:white;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:28px;
        }

        .card h3{
            color:#071f3f;
            margin-bottom:10px;
            font-size:19px;
        }

        .card p{
            color:#64748b;
            font-size:14px;
            line-height:1.6;
            min-height:45px;
            margin-bottom:15px;
        }

        .card a{
            background:#071f3f;
            color:white;
            padding:10px 18px;
            border-radius:8px;
            text-decoration:none;
            font-weight:bold;
            display:inline-block;
            font-size:14px;
        }

        .card a:hover{
            background:#dc2626;
        }

        .content{
            margin:35px auto;
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:22px;
        }

        .panel{
            background:white;
            padding:25px;
            border-radius:18px;
            box-shadow:0 10px 22px rgba(0,0,0,0.07);
        }

        .panel h2{
            color:#071f3f;
            margin-bottom:18px;
        }

        .panel ul{
            padding-left:22px;
            line-height:2;
            color:#374151;
        }

        .footer{
            background:#071f3f;
            color:white;
            text-align:center;
            padding:18px;
            margin-top:40px;
        }

        @media(max-width:1000px){
            .stats,.cards{grid-template-columns:repeat(2,1fr);}
            .content{grid-template-columns:1fr;}
        }

        @media(max-width:600px){
            .stats,.cards{grid-template-columns:1fr;}
            .hero h1{font-size:28px;}
            .topbar .wrap{flex-direction:column;gap:12px;}
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="wrap">
        <div class="brand">
            <div class="logo">NB</div>
            <h2>National Bank Admin</h2>
        </div>
        <div class="badge">Welcome, <?php echo htmlspecialchars($admin_name); ?></div>
    </div>
</div>

<div class="nav">
    <div class="wrap">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="manage_customers.php">Customers</a>
        <a href="manage_accounts.php">Accounts</a>
        <a href="manage_loans.php">Loans</a>
        <a href="transactions.php">Transactions</a>
        <a href="create_staff.php">Create Staff</a>
        <a href="admin_complaints.php">Complaints</a>
        <a href="admin_feedback.php">Feedback</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<section class="hero">
    <div class="wrap">
        <h1>Admin Control Center</h1>
        <p>Manage customers, accounts, staff, loans, and transactions securely.</p>

        <div class="stats">
            <div class="stat">
                <div class="icon">👥</div>
                <div class="num"><?php echo $total_users; ?></div>
                <div class="label">Total Customers</div>
            </div>

            <div class="stat">
                <div class="icon">🏦</div>
                <div class="num"><?php echo $total_accounts; ?></div>
                <div class="label">Bank Accounts</div>
            </div>

            <div class="stat">
                <div class="icon">📄</div>
                <div class="num"><?php echo $total_loans; ?></div>
                <div class="label">Loan Applications</div>
            </div>

            <div class="stat">
                <div class="icon">💳</div>
                <div class="num"><?php echo $total_transactions; ?></div>
                <div class="label">Transactions</div>
            </div>
        </div>
    </div>
</section>

<div class="wrap cards">
    <div class="card">
        <div class="card-icon">👤</div>
        <h3>Manage Customers</h3>
        <p>View, edit, search, and manage registered customers.</p>
        <a href="manage_customers.php">Open</a>
    </div>

    <div class="card">
        <div class="card-icon">🏦</div>
        <h3>Manage Accounts</h3>
        <p>Check customer accounts, balances, and linked records.</p>
        <a href="manage_accounts.php">Open</a>
    </div>

    <div class="card">
        <div class="card-icon">🧑‍💼</div>
        <h3>Create Staff</h3>
        <p>Create cashier, loan officer, and admin staff accounts.</p>
        <a href="create_staff.php">Create</a>
    </div>

    <div class="card">
        <div class="card-icon">📊</div>
        <h3>Reports</h3>
        <p>View transactions, loans, and system activity reports.</p>
        <a href="transactions.php">View</a>
    </div>
</div>

<div class="wrap content">
    <div class="panel">
        <h2>Admin Operations</h2>
        <ul>
            <li>Manage customer registration records</li>
            <li>Monitor account balances and transactions</li>
            <li>Create and control staff access</li>
            <li>Review loan and system reports</li>
        </ul>
    </div>

    <div class="panel">
        <h2>Security Notes</h2>
        <ul>
            <li>Never share admin credentials</li>
            <li>Disable unused staff accounts</li>
            <li>Verify customer records before changes</li>
            <li>Review transaction activity regularly</li>
        </ul>
    </div>
</div>

<div class="footer">
    © National Bank Admin Panel
</div>

</body>
</html>