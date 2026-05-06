<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: role_login.php");
    exit();
}

$sql = "SELECT * FROM users WHERE role IN ('admin', 'loan_officer', 'cashier') ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Staff</title>
    <style>
        body{font-family:Arial;background:#f4f6f9;margin:0;}
        .sidebar{width:230px;height:100vh;background:#2c3e50;position:fixed;}
        .sidebar h2{color:#fff;text-align:center;padding:20px 0;margin:0;}
        .sidebar a{display:block;color:#fff;padding:14px 18px;text-decoration:none;}
        .sidebar a:hover{background:#1abc9c;}
        .main{margin-left:230px;padding:30px;}
        table{width:100%;border-collapse:collapse;background:#fff;box-shadow:0 0 8px #ccc;}
        th{background:#2c3e50;color:#fff;padding:12px;}
        td{padding:10px;border-bottom:1px solid #ddd;text-align:center;}
        .btn{
            display:inline-block;
            padding:6px 10px;
            color:white;
            text-decoration:none;
            border-radius:4px;
            font-size:14px;
        }
        .disable{background:#dc3545;}
        .enable{background:#28a745;}
        .status-active{color:green;font-weight:bold;}
        .status-disabled{color:red;font-weight:bold;}
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="create_staff.php">Create Staff</a>
    <a href="manage_staff.php">Manage Staff</a>
    <a href="manage_customers.php">Manage Customers</a>
    <a href="manage_accounts.php">Manage Accounts</a>
    <a href="manage_loans.php">Manage Loans</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h2>Staff Accounts</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['full_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['username']; ?></td>
            <td><?php echo ucfirst(str_replace('_', ' ', $row['role'])); ?></td>
            <td>
                <?php if(($row['status'] ?? 'active') == 'active'){ ?>
                    <span class="status-active">Active</span>
                <?php } else { ?>
                    <span class="status-disabled">Disabled</span>
                <?php } ?>
            </td>
            <td>
                <?php if(($row['status'] ?? 'active') == 'active'){ ?>
                    <a class="btn disable" href="disable_staff.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Disable this staff account?');">Disable</a>
                <?php } else { ?>
                    <a class="btn enable" href="enable_staff.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Enable this staff account?');">Enable</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>