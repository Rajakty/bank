<?php
ob_start();
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: role_login.php");
    exit();
}

if (!isset($_SESSION['user_id'])) {
    die("User session not found. Please login again.");
}

$user_id = (int) $_SESSION['user_id'];

// Logged in user details
$user_sql = "SELECT * FROM users WHERE id = '$user_id' AND role='customer' LIMIT 1";
$user_result = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_result);

if (!$user) {
    die("Customer record not found.");
}

// Linked account details
$acc_sql = "SELECT * FROM accounts WHERE user_id = '$user_id' LIMIT 1";
$acc_result = mysqli_query($conn, $acc_sql);
$account = mysqli_fetch_assoc($acc_result);

// If no account found by user_id, try email match once for old broken rows
if (!$account) {
    $email = mysqli_real_escape_string($conn, $user['email']);
    $fix_sql = "SELECT * FROM accounts WHERE email = '$email' LIMIT 1";
    $fix_result = mysqli_query($conn, $fix_sql);
    $fix_account = mysqli_fetch_assoc($fix_result);

    if ($fix_account) {
        $acc_id = $fix_account['account_no'];
        mysqli_query($conn, "UPDATE accounts SET user_id='$user_id', username='{$user['username']}' WHERE account_no='$acc_id'");
        $account = $fix_account;
        $account['user_id'] = $user_id;
        $account['username'] = $user['username'];
    }
}

$balance = $account['balance'] ?? 0;
$account_no = $account['account_no'] ?? 'Not Available';

// Recent transactions
$transactions = [];
$tx_count = 0;

if ($account) {
    $account_no_safe = mysqli_real_escape_string($conn, $account['account_no']);
    $tx_sql = "SELECT * FROM transactions WHERE account_no='$account_no_safe' ORDER BY id DESC LIMIT 5";
    $tx_result = mysqli_query($conn, $tx_sql);

    if ($tx_result) {
        while ($row = mysqli_fetch_assoc($tx_result)) {
            $transactions[] = $row;
        }
        $tx_count = count($transactions);
    }
}

// Loan count
$total_loans = 0;
$loan_sql = "SELECT COUNT(*) AS total_loans FROM loans WHERE user_id='$user_id'";
$loan_result = mysqli_query($conn, $loan_sql);
if ($loan_result) {
    $loan_row = mysqli_fetch_assoc($loan_result);
    $total_loans = $loan_row['total_loans'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - National Bank</title>
    <style>
        *{box-sizing:border-box}
        body{
            margin:0;
            font-family:Arial, sans-serif;
            background:#eef3f9;
            color:#1d2b3a;
        }
        .wrap{
            width:1180px;
            max-width:95%;
            margin:auto;
        }
        .topbar{
            background:#0b3d91;
            color:white;
            padding:16px 0;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
        }
        .topbar .wrap{
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:14px;
        }
        .brand{
            display:flex;
            align-items:center;
            gap:12px;
        }
        .brand-box{
            width:46px;
            height:46px;
            border-radius:10px;
            background:white;
            color:#0b3d91;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:bold;
            font-size:20px;
        }
        .brand h2{
            margin:0;
            font-size:24px;
        }
        .user-badge{
            background:rgba(255,255,255,0.16);
            padding:10px 14px;
            border-radius:10px;
            font-size:14px;
        }
        .navbar{
            background:white;
            border-bottom:1px solid #dbe4ef;
        }
        .navbar .wrap{
            display:flex;
            justify-content:center;
            gap:30px;
            flex-wrap:wrap;
            padding:14px 0;
        }
        .navbar a{
            text-decoration:none;
            color:#23384f;
            font-size:15px;
            font-weight:600;
        }
        .navbar a:hover{
            color:#0b3d91;
        }
        .hero{
            background:linear-gradient(135deg,#0b3d91,#1458c7);
            color:white;
            padding:36px 0 95px;
        }
        .hero h1{
            margin:0 0 12px;
            text-align:center;
            font-size:34px;
            font-weight:300;
        }
        .hero p{
            margin:0;
            text-align:center;
            font-size:16px;
            color:rgba(255,255,255,0.9);
        }
        .stats{
            margin-top:34px;
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:18px;
        }
        .stat-card{
            background:rgba(255,255,255,0.12);
            border:1px solid rgba(255,255,255,0.15);
            border-radius:18px;
            padding:24px 18px;
            text-align:center;
        }
        .stat-card .icon{
            font-size:28px;
            margin-bottom:12px;
        }
        .stat-card .value{
            font-size:34px;
            font-weight:bold;
            margin-bottom:8px;
        }
        .stat-card .label{
            font-size:14px;
            color:rgba(255,255,255,0.9);
            line-height:1.5;
        }
        .quick-actions{
            margin-top:-56px;
            position:relative;
            z-index:5;
        }
        .action-grid{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:18px;
        }
        .action-card{
            background:white;
            border-radius:18px;
            box-shadow:0 10px 20px rgba(0,0,0,0.10);
            padding:24px 20px;
            text-align:center;
            border:1px solid #e1e8f0;
            transition:0.2s;
        }
        .action-card:hover{
            transform:translateY(-4px);
        }
        .action-icon{
            width:58px;
            height:58px;
            margin:0 auto 16px;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:26px;
            color:white;
        }
        .bg-red{ background:#e53935; }
        .bg-silver{ background:#7b8794; }
        .bg-blue{ background:#1976d2; }
        .bg-dark{ background:#3949ab; }

        .action-card h3{
            margin:0 0 10px;
            color:#0b3d91;
            font-size:18px;
        }
        .action-card p{
            margin:0 0 14px;
            color:#5c6b7a;
            font-size:14px;
            line-height:1.6;
            min-height:44px;
        }
        .action-card a{
            display:inline-block;
            text-decoration:none;
            background:#0b3d91;
            color:white;
            padding:10px 18px;
            border-radius:8px;
            font-size:14px;
            font-weight:bold;
        }
        .content{
            margin:28px auto 38px;
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:22px;
        }
        .panel{
            background:white;
            border-radius:18px;
            box-shadow:0 10px 20px rgba(0,0,0,0.08);
            padding:24px;
            border:1px solid #e1e8f0;
        }
        .panel h2{
            margin:0 0 20px;
            color:#0b3d91;
            font-size:24px;
        }
        .summary-grid{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:14px;
        }
        .summary-box{
            background:#f8fbff;
            border:1px solid #dce7f4;
            border-radius:14px;
            padding:16px;
        }
        .summary-box span{
            display:block;
            font-size:13px;
            color:#667;
            margin-bottom:8px;
        }
        .summary-box strong{
            color:#163b6d;
            font-size:18px;
            word-break:break-word;
        }
        table{
            width:100%;
            border-collapse:collapse;
            overflow:hidden;
            border-radius:12px;
        }
        th{
            background:#0b3d91;
            color:white;
            padding:12px 10px;
            font-size:14px;
        }
        td{
            padding:12px 10px;
            text-align:center;
            border-bottom:1px solid #ebeff4;
            font-size:14px;
        }
        .green{ color:green; font-weight:bold; }
        .red-text{ color:#d62828; font-weight:bold; }
        .empty-row{ color:#666; background:#fafbfd; }
        .warning-box{
            background:#fff3cd;
            border:1px solid #ffe69c;
            color:#664d03;
            padding:14px;
            border-radius:10px;
            margin-top:15px;
            font-weight:bold;
        }

        @media(max-width:1000px){
            .stats{grid-template-columns:repeat(2,1fr)}
            .action-grid{grid-template-columns:repeat(2,1fr)}
            .content{grid-template-columns:1fr}
        }
        @media(max-width:650px){
            .stats{grid-template-columns:1fr}
            .action-grid{grid-template-columns:1fr}
            .summary-grid{grid-template-columns:1fr}
            .hero h1{font-size:28px}
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="wrap">
        <div class="brand">
            <div class="brand-box">NB</div>
            <h2>National Bank</h2>
        </div>

        <div class="user-badge">
            Welcome, <?php echo htmlspecialchars($user['full_name'] ?? $_SESSION['username']); ?>
        </div>
    </div>
</div>

<div class="navbar">
    <div class="wrap">
        <a href="check_balance.php">Checking</a>
        <a href="mini_passbook.php">Savings & Passbook</a>
        <a href="my_transactions.php">Transactions</a>
        <a href="loan_status.php">Home Loans</a>
        <a href="apply_loan.php">Auto Loans</a>
        <a href="my_profile.php">My Profile</a>
        <a href="complaint.php">Complaints</a>
        <a href="feedback.php">Feedback</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<section class="hero">
    <div class="wrap">
        <h1>Choose the service that works for you</h1>
        <p>Access your banking, passbook, profile, and loan features from one place.</p>

        <div class="stats">
            <div class="stat-card">
                <div class="icon">💰</div>
                <div class="value">₹ <?php echo number_format((float)$balance, 2); ?></div>
                <div class="label">Current Account Balance</div>
            </div>

            <div class="stat-card">
                <div class="icon">📄</div>
                <div class="value"><?php echo $tx_count; ?></div>
                <div class="label">Recent Transactions Shown</div>
            </div>

            <div class="stat-card">
                <div class="icon">🏠</div>
                <div class="value"><?php echo $total_loans; ?></div>
                <div class="label">Loan Applications</div>
            </div>

            <div class="stat-card">
                <div class="icon">✅</div>
                <div class="value"><?php echo $account ? '1' : '0'; ?></div>
                <div class="label">Active Account Available</div>
            </div>
        </div>
    </div>
</section>

<div class="wrap quick-actions">
    <div class="action-grid">
        <div class="action-card">
            <div class="action-icon bg-red">₹</div>
            <h3>Check Balance</h3>
            <p>See your current available bank balance instantly.</p>
            <a href="check_balance.php">Open</a>
        </div>

        <div class="action-card">
            <div class="action-icon bg-silver">📘</div>
            <h3>Mini Passbook</h3>
            <p>View your passbook and recent account activity.</p>
            <a href="mini_passbook.php">View</a>
        </div>

        <div class="action-card">
            <div class="action-icon bg-blue">🚗</div>
            <h3>Apply for Loan</h3>
            <p>Start a loan application and track its progress.</p>
            <a href="apply_loan.php">Apply</a>
        </div>

        <div class="action-card">
            <div class="action-icon bg-dark">🔒</div>
            <h3>Profile & Security</h3>
            <p>Manage your personal details and account settings.</p>
            <a href="my_profile.php">Manage</a>
        </div>
    </div>

    <?php if(!$account){ ?>
        <div class="warning-box">
            No linked account found for this user. Please register again or link the account row with this user's id.
        </div>
    <?php } ?>
</div>

<div class="wrap content">
    <div class="panel">
        <h2>Account Summary</h2>

        <div class="summary-grid">
            <div class="summary-box">
                <span>Customer Name</span>
                <strong><?php echo htmlspecialchars($user['full_name'] ?? 'N/A'); ?></strong>
            </div>

            <div class="summary-box">
                <span>Username</span>
                <strong><?php echo htmlspecialchars($user['username'] ?? 'N/A'); ?></strong>
            </div>

            <div class="summary-box">
                <span>Account Number</span>
                <strong><?php echo htmlspecialchars($account_no); ?></strong>
            </div>

            <div class="summary-box">
                <span>Available Balance</span>
                <strong>₹ <?php echo number_format((float)$balance, 2); ?></strong>
            </div>
        </div>
    </div>

    <div class="panel">
        <h2>Recent Transactions</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Amount</th>
            </tr>

            <?php if(count($transactions) > 0){ ?>
                <?php foreach($transactions as $row){ ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td>
                            <?php
                            if($row['type'] == 'deposit'){
                                echo "<span class='green'>Deposit</span>";
                            } elseif($row['type'] == 'withdraw'){
                                echo "<span class='red-text'>Withdraw</span>";
                            } elseif($row['type'] == 'transfer_sent'){
                                echo "<span class='red-text'>Transfer Sent</span>";
                            } elseif($row['type'] == 'transfer_received'){
                                echo "<span class='green'>Transfer Received</span>";
                            } else {
                                echo htmlspecialchars($row['type']);
                            }
                            ?>
                        </td>
                        <td>₹ <?php echo number_format((float)$row['amount'], 2); ?></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr class="empty-row">
                    <td colspan="3">No recent transactions found.</td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

</body>
</html>