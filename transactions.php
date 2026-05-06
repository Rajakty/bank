<?php
ob_start();
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: role_login.php");
    exit();
}

/* DOWNLOAD ALL TRANSACTIONS AS CSV */
if(isset($_GET['download']) && $_GET['download'] == 'csv'){

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=all_transactions.csv');

    $output = fopen("php://output", "w");

    fputcsv($output, ['ID', 'Account No', 'Type', 'Amount', 'Date/Time']);

    $query = mysqli_query($conn, "SELECT * FROM transactions ORDER BY id DESC");

    while($row = mysqli_fetch_assoc($query)){
        $date = "";

        if(isset($row['date_time'])){
            $date = $row['date_time'];
        } elseif(isset($row['created_at'])){
            $date = $row['created_at'];
        }

        fputcsv($output, [
            $row['id'],
            $row['account_no'],
            $row['type'],
            $row['amount'],
            $date
        ]);
    }

    fclose($output);
    exit();
}

$transactions = mysqli_query($conn, "SELECT * FROM transactions ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>All Transactions</title>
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
            color:white;
            position:fixed;
            left:0;
            top:0;
        }

        .sidebar h2{
            text-align:center;
            padding:22px 10px;
            margin:0;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px 22px;
            font-weight:bold;
        }

        .sidebar a:hover{
            background:#34495e;
        }

        .main{
            margin-left:230px;
            padding:30px;
        }

        .top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
            flex-wrap:wrap;
            gap:12px;
        }

        h2{
            margin:0;
            color:#111827;
        }

        .download-btn{
            display:inline-block;
            background:#0b3d91;
            color:white;
            padding:11px 18px;
            border-radius:8px;
            text-decoration:none;
            font-weight:bold;
        }

        .download-btn:hover{
            background:#072f70;
        }

        .card{
            background:white;
            border-radius:14px;
            box-shadow:0 8px 22px rgba(0,0,0,0.08);
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width:850px;
        }

        th{
            background:#2c3e50;
            color:white;
            padding:14px;
            text-align:center;
        }

        td{
            padding:13px;
            text-align:center;
            border-bottom:1px solid #e5e7eb;
        }

        tr:hover{
            background:#f8fafc;
        }

        .deposit{
            color:green;
            font-weight:bold;
        }

        .withdraw{
            color:#dc2626;
            font-weight:bold;
        }

        .transfer{
            color:#0b3d91;
            font-weight:bold;
        }

        .empty{
            padding:25px;
            text-align:center;
            color:#666;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_customers.php">Manage Customers</a>
    <a href="manage_accounts.php">Manage Accounts</a>
    <a href="manage_loans.php">Manage Loans</a>
    <a href="transactions.php">Transactions</a>
    <a href="admin_complaints.php">Complaints</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="top">
        <h2>All Transactions</h2>

        <a href="transactions.php?download=csv" class="download-btn">
            Download All Transactions
        </a>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>ID</th>
                <th>Account No</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Date / Time</th>
            </tr>

            <?php if($transactions && mysqli_num_rows($transactions) > 0){ ?>
                <?php while($row = mysqli_fetch_assoc($transactions)){ ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['account_no']); ?></td>
                        <td>
                            <?php
                                $type = $row['type'];

                                if($type == 'deposit'){
                                    echo "<span class='deposit'>Deposit</span>";
                                } elseif($type == 'withdraw'){
                                    echo "<span class='withdraw'>Withdraw</span>";
                                } elseif(strpos($type, 'transfer') !== false){
                                    echo "<span class='transfer'>" . htmlspecialchars($type) . "</span>";
                                } else {
                                    echo htmlspecialchars($type);
                                }
                            ?>
                        </td>
                        <td>₹ <?php echo number_format((float)$row['amount'], 2); ?></td>
                        <td>
                            <?php
                                if(isset($row['date_time'])){
                                    echo htmlspecialchars($row['date_time']);
                                } elseif(isset($row['created_at'])){
                                    echo htmlspecialchars($row['created_at']);
                                } else {
                                    echo "N/A";
                                }
                            ?>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="5" class="empty">No transactions found.</td>
                </tr>
            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>