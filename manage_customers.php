<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: role_login.php");
    exit();
}

if(isset($_GET['disable'])){
    $id = $_GET['disable'];
    mysqli_query($conn, "UPDATE users SET status='inactive' WHERE id='$id' AND role='customer'");
    header("Location: manage_customers.php");
    exit();
}

if(isset($_GET['enable'])){
    $id = $_GET['enable'];
    mysqli_query($conn, "UPDATE users SET status='active' WHERE id='$id' AND role='customer'");
    header("Location: manage_customers.php");
    exit();
}

$customers = mysqli_query($conn, "SELECT * FROM users WHERE role='customer' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Customers</title>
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
.active{color:green;font-weight:bold;}
.inactive{color:red;font-weight:bold;}
.btn{padding:8px 14px;border-radius:6px;color:white;text-decoration:none;}
.disable{background:#dc3545;}
.enable{background:#28a745;}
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
<h2>Manage Customers</h2>

<table>
<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Username</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($customers)){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
    <td><?php echo htmlspecialchars($row['email']); ?></td>
    <td><?php echo htmlspecialchars($row['phone']); ?></td>
    <td><?php echo htmlspecialchars($row['username']); ?></td>
    <td>
        <?php if($row['status'] == 'active'){ ?>
            <span class="active">Active</span>
        <?php } else { ?>
            <span class="inactive">Inactive</span>
        <?php } ?>
    </td>
    <td>
        <?php if($row['status'] == 'active'){ ?>
            <a class="btn disable" href="manage_customers.php?disable=<?php echo $row['id']; ?>" onclick="return confirm('Disable this customer?')">Disable</a>
        <?php } else { ?>
            <a class="btn enable" href="manage_customers.php?enable=<?php echo $row['id']; ?>" onclick="return confirm('Enable this customer?')">Enable</a>
        <?php } ?>
    </td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>