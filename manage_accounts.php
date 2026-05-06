<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: role_login.php");
    exit();
}

if(isset($_GET['disable'])){
    $user_id = $_GET['disable'];
    mysqli_query($conn, "UPDATE users SET status='inactive' WHERE id='$user_id'");
    header("Location: manage_accounts.php");
    exit();
}

if(isset($_GET['enable'])){
    $user_id = $_GET['enable'];
    mysqli_query($conn, "UPDATE users SET status='active' WHERE id='$user_id'");
    header("Location: manage_accounts.php");
    exit();
}

$accounts = mysqli_query($conn, "
    SELECT a.*, u.status 
    FROM accounts a
    LEFT JOIN users u ON a.user_id = u.id
    ORDER BY a.account_no DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Accounts</title>
<style>
body{margin:0;font-family:Arial;background:#f4f6f9;}
.sidebar{width:220px;height:100vh;background:#2c3e50;position:fixed;color:white;}
.sidebar h2{text-align:center;padding:20px;}
.sidebar a{display:block;color:white;text-decoration:none;padding:15px;}
.sidebar a:hover{background:#34495e;}
.main{margin-left:220px;padding:30px;}
table{width:100%;border-collapse:collapse;background:white;box-shadow:0 5px 15px #ccc;}
th{background:#2c3e50;color:white;padding:14px;}
td{padding:12px;text-align:center;border-bottom:1px solid #ddd;}
img{width:55px;height:55px;border-radius:50%;object-fit:cover;}
.active{color:green;font-weight:bold;}
.inactive{color:red;font-weight:bold;}
.btn{padding:8px 14px;border-radius:6px;color:white;text-decoration:none;}
.disable{background:#dc3545;}
.enable{background:#28a745;}
.na{color:#777;}
</style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_customers.php">Manage Customers</a>
    <a href="manage_accounts.php">Manage Accounts</a>
    <a href="manage_staff.php">Manage Staff</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
<h2>All Accounts</h2>

<table>
<tr>
    <th>Account No</th>
    <th>User ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Balance</th>
    <th>Photo</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($accounts)){ ?>
<tr>
    <td><?php echo $row['account_no']; ?></td>
    <td><?php echo $row['user_id'] ?: 'Not Linked'; ?></td>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo htmlspecialchars($row['email']); ?></td>
    <td><?php echo htmlspecialchars($row['phone']); ?></td>
    <td>₹ <?php echo number_format($row['balance'], 2); ?></td>
    <td>
        <?php if(!empty($row['photo'])){ ?>
            <img src="uploads/<?php echo htmlspecialchars($row['photo']); ?>">
        <?php } else { ?>
            No Photo
        <?php } ?>
    </td>
    <td>
        <?php if($row['status'] == 'active'){ ?>
            <span class="active">Active</span>
        <?php } elseif($row['status'] == 'inactive'){ ?>
            <span class="inactive">Inactive</span>
        <?php } else { ?>
            <span class="na">Not Linked</span>
        <?php } ?>
    </td>
    <td>
        <?php if(!empty($row['user_id'])){ ?>
            <?php if($row['status'] == 'active'){ ?>
                <a class="btn disable" href="manage_accounts.php?disable=<?php echo $row['user_id']; ?>" onclick="return confirm('Disable this account user?')">Disable</a>
            <?php } else { ?>
                <a class="btn enable" href="manage_accounts.php?enable=<?php echo $row['user_id']; ?>" onclick="return confirm('Enable this account user?')">Enable</a>
            <?php } ?>
        <?php } else { ?>
            <span class="na">No Action</span>
        <?php } ?>
    </td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>