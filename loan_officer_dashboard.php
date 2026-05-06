<?php
ob_start();
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'loan_officer'){
    header("Location: role_login.php");
    exit();
}

$name = $_SESSION['username'] ?? 'Loan Officer';

$total_loans = 0;
$pending_loans = 0;
$approved_loans = 0;
$rejected_loans = 0;

$q1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM loans");
if($q1){ $total_loans = mysqli_fetch_assoc($q1)['total']; }

$q2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM loans WHERE status='pending'");
if($q2){ $pending_loans = mysqli_fetch_assoc($q2)['total']; }

$q3 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM loans WHERE status='approved'");
if($q3){ $approved_loans = mysqli_fetch_assoc($q3)['total']; }

$q4 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM loans WHERE status='rejected'");
if($q4){ $rejected_loans = mysqli_fetch_assoc($q4)['total']; }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Loan Officer Dashboard</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        body{
            font-family:Arial, sans-serif;
            background:#f4f6fb;
            color:#1e293b;
        }

        .wrap{
            width:1100px;
            max-width:95%;
            margin:auto;
        }

        .topbar{
            background:#0f172a;
            color:white;
            padding:16px 0;
        }

        .flex{
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:12px;
        }

        .logo{
            display:flex;
            align-items:center;
            gap:12px;
        }

        .logo-box{
            background:#f97316;
            width:48px;
            height:48px;
            border-radius:12px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:white;
            font-weight:bold;
            font-size:20px;
        }

        .badge{
            background:rgba(255,255,255,0.14);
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
            gap:28px;
            flex-wrap:wrap;
            padding:15px 0;
        }

        .nav a{
            text-decoration:none;
            font-weight:bold;
            color:#0f172a;
            font-size:15px;
        }

        .nav a:hover{
            color:#f97316;
        }

        .hero{
            background:linear-gradient(135deg,#0f172a,#f97316);
            color:white;
            text-align:center;
            padding:42px 0 95px;
        }

        .hero h1{
            font-size:34px;
            font-weight:300;
            margin-bottom:10px;
        }

        .hero p{
            opacity:0.92;
            font-size:16px;
        }

        .stats{
            margin-top:32px;
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:18px;
        }

        .stat-card{
            background:rgba(255,255,255,0.15);
            border:1px solid rgba(255,255,255,0.18);
            border-radius:18px;
            padding:24px 18px;
            text-align:center;
        }

        .stat-card .icon{
            font-size:30px;
            margin-bottom:12px;
        }

        .stat-card .value{
            font-size:34px;
            font-weight:bold;
            margin-bottom:8px;
        }

        .stat-card .label{
            font-size:14px;
            opacity:0.9;
        }

        .actions{
            margin-top:-55px;
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:20px;
            position:relative;
            z-index:5;
        }

        .action-card{
            background:white;
            border-radius:18px;
            padding:26px 20px;
            text-align:center;
            box-shadow:0 12px 25px rgba(0,0,0,0.10);
            transition:0.25s;
        }

        .action-card:hover{
            transform:translateY(-5px);
        }

        .action-icon{
            width:62px;
            height:62px;
            margin:0 auto 16px;
            border-radius:50%;
            background:#f97316;
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:28px;
        }

        .action-card h3{
            color:#0f172a;
            margin-bottom:10px;
            font-size:19px;
        }

        .action-card p{
            color:#64748b;
            font-size:14px;
            line-height:1.6;
            min-height:44px;
            margin-bottom:15px;
        }

        .action-card a{
            background:#0f172a;
            color:white;
            padding:10px 18px;
            border-radius:8px;
            text-decoration:none;
            font-weight:bold;
            display:inline-block;
            font-size:14px;
        }

        .action-card a:hover{
            background:#f97316;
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
            color:#0f172a;
            margin-bottom:18px;
        }

        .panel ul{
            padding-left:22px;
            line-height:2;
            color:#374151;
        }

        .footer{
            background:#0f172a;
            color:white;
            text-align:center;
            padding:18px;
            margin-top:40px;
        }

        @media(max-width:1000px){
            .stats,.actions{grid-template-columns:repeat(2,1fr);}
            .content{grid-template-columns:1fr;}
        }

        @media(max-width:600px){
            .stats,.actions{grid-template-columns:1fr;}
            .hero h1{font-size:28px;}
            .topbar .wrap{flex-direction:column;}
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="wrap flex">
        <div class="logo">
            <div class="logo-box">NB</div>
            <h2>Loan Officer Panel</h2>
        </div>
        <div class="badge">Welcome, <?php echo htmlspecialchars($name); ?></div>
    </div>
</div>

<div class="nav">
    <div class="wrap">
        <a href="loan_officer_dashboard.php">Dashboard</a>
        <a href="loan_requests.php">Loan Requests</a>
        <a href="manage_loans.php">Manage Loans</a>
        <a href="verify_loan.php">Verify Documents</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<section class="hero">
    <div class="wrap">
        <h1>Loan Management Center</h1>
        <p>Review loan applications, verify documents, and manage approvals.</p>

        <div class="stats">
            <div class="stat-card">
                <div class="icon">📄</div>
                <div class="value"><?php echo $total_loans; ?></div>
                <div class="label">Total Applications</div>
            </div>

            <div class="stat-card">
                <div class="icon">⏳</div>
                <div class="value"><?php echo $pending_loans; ?></div>
                <div class="label">Pending Loans</div>
            </div>

            <div class="stat-card">
                <div class="icon">✅</div>
                <div class="value"><?php echo $approved_loans; ?></div>
                <div class="label">Approved Loans</div>
            </div>

            <div class="stat-card">
                <div class="icon">❌</div>
                <div class="value"><?php echo $rejected_loans; ?></div>
                <div class="label">Rejected Loans</div>
            </div>
        </div>
    </div>
</section>

<div class="wrap actions">
    <div class="action-card">
        <div class="action-icon">📥</div>
        <h3>Loan Requests</h3>
        <p>View all pending loan applications submitted by customers.</p>
        <a href="loan_requests.php">Open</a>
    </div>

    <div class="action-card">
        <div class="action-icon">🧾</div>
        <h3>Verify Documents</h3>
        <p>Review Aadhaar, PAN, salary slip, and uploaded documents.</p>
        <a href="verify_loan.php">Verify</a>
    </div>

    <div class="action-card">
        <div class="action-icon">🏦</div>
        <h3>Manage Loans</h3>
        <p>Approve, reject, and update customer loan applications.</p>
        <a href="manage_loans.php">Manage</a>
    </div>

    <div class="action-card">
        <div class="action-icon">📊</div>
        <h3>Loan Reports</h3>
        <p>Track approved, rejected, and pending loan records.</p>
        <a href="manage_loans.php">View</a>
    </div>
</div>

<div class="wrap content">
    <div class="panel">
        <h2>Officer Responsibilities</h2>
        <ul>
            <li>Verify customer loan applications</li>
            <li>Review uploaded loan documents</li>
            <li>Approve or reject loan requests</li>
            <li>Maintain clean loan records</li>
        </ul>
    </div>

    <div class="panel">
        <h2>Loan Rules</h2>
        <ul>
            <li>Check customer identity before approval</li>
            <li>Verify income and document authenticity</li>
            <li>Apply interest calculation properly</li>
            <li>Keep pending applications updated</li>
        </ul>
    </div>
</div>

<div class="footer">
    © National Bank Loan Officer Panel
</div>

</body>
</html>