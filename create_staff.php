<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: role_login.php");
    exit();
}

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? '');

    if(empty($full_name) || empty($email) || empty($phone) || empty($username) || empty($password) || empty($role)){
        $message = "All fields are required.";
    }
    elseif(!preg_match("/^[A-Za-z ]+$/", $full_name)){
        $message = "Name must contain only letters and spaces.";
    }
    elseif(!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email)){
        $message = "Only valid Gmail address is allowed.";
    }
    elseif(!preg_match("/^[0-9]{10}$/", $phone)){
        $message = "Phone number must be exactly 10 digits.";
    }
    elseif(!in_array($role, ['loan_officer', 'cashier', 'admin'])){
        $message = "Invalid staff role selected.";
    }
    else{
        $check = "SELECT * FROM users WHERE username='$username' OR email='$email'";
        $result = mysqli_query($conn, $check);

        if(mysqli_num_rows($result) > 0){
            $message = "Username or Email already exists.";
        }
        else{
            $sql = "INSERT INTO users (full_name, email, phone, username, password, role, status)
                    VALUES ('$full_name', '$email', '$phone', '$username', '$password', '$role', 'active')";

            if(mysqli_query($conn, $sql)){
                $message = "Staff account created successfully.";
            } else {
                $message = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create Staff Account</title>
    <style>
        body{margin:0;font-family:Arial,sans-serif;background:#f4f6f9;}
        .sidebar{width:230px;height:100vh;background:#2c3e50;position:fixed;top:0;left:0;}
        .sidebar h2{color:white;text-align:center;padding:20px 0;margin:0;border-bottom:1px solid #34495e;}
        .sidebar a{display:block;color:white;padding:14px 18px;text-decoration:none;border-bottom:1px solid #34495e;}
        .sidebar a:hover{background:#1abc9c;}
        .main{margin-left:230px;padding:30px;}
        .box{max-width:520px;background:white;padding:25px;border-radius:10px;box-shadow:0 0 8px #ccc;}
        .box h2{margin-top:0;color:#2c3e50;}
        label{display:block;margin-top:10px;margin-bottom:5px;font-weight:bold;color:#333;}
        input, select{width:100%;padding:10px;margin-bottom:10px;box-sizing:border-box;}
        button{width:100%;padding:12px;background:#1abc9c;color:white;border:none;border-radius:5px;cursor:pointer;font-size:16px;}
        button:hover{background:#16a085;}
        .msg{margin-bottom:10px;color:#c0392b;font-weight:bold;}
        .note{background:#eefaf7;padding:10px;border-left:4px solid #1abc9c;margin-bottom:15px;color:#333;}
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
    <div class="box">
        <h2>Create Staff Account</h2>

        <div class="note">
            Admin can create <b>Loan Officer</b>, <b>Cashier</b>, or another <b>Admin</b> account from here.
        </div>

        <?php if($message != ""){ ?>
            <div class="msg"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST" autocomplete="off">
            <label>Full Name</label>
            <input type="text" name="full_name" placeholder="Enter full name" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="Enter Gmail address" required>

            <label>Phone</label>
            <input type="text" name="phone" placeholder="Enter 10-digit phone number" maxlength="10" required>

            <label>Username</label>
            <input type="text" name="username" placeholder="Enter username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>

            <label>Staff Role</label>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="loan_officer">Loan Officer</option>
                <option value="cashier">Cashier</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit">Create Staff Account</button>
        </form>
    </div>
</div>

</body>
</html>