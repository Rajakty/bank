<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'customer'){
    header("Location: role_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

if(isset($_POST['update_profile'])){

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE users 
    SET full_name='$full_name', email='$email', phone='$phone'
    WHERE id='$user_id'";

    if(mysqli_query($conn, $sql)){

        $sql2 = "UPDATE accounts 
        SET name='$full_name', email='$email', phone='$phone'
        WHERE user_id='$user_id'";
        mysqli_query($conn, $sql2);

        $_SESSION['full_name'] = $full_name;

        $message = "Profile updated successfully.";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <style>
        body{font-family:Arial;background:#f4f6f9;margin:0;}
        .sidebar{width:220px;height:100vh;background:#16a085;position:fixed;}
        .sidebar h2{color:#fff;text-align:center;padding:20px 0;margin:0;}
        .sidebar a{display:block;color:#fff;padding:14px;text-decoration:none;}
        .sidebar a:hover{background:#138d75;}
        .main{margin-left:220px;padding:30px;}
        .box{background:#fff;padding:25px;border-radius:10px;box-shadow:0 0 8px #ccc;max-width:500px;}
        input{width:100%;padding:10px;margin:8px 0;box-sizing:border-box;}
        button{width:100%;padding:12px;background:#16a085;color:#fff;border:none;border-radius:5px;cursor:pointer;}
        .msg{margin-bottom:10px;color:green;}
    </style>
</head>
<body>

<div class="sidebar">
    <h2>User Panel</h2>
    <a href="user_dashboard.php">Dashboard</a>
    <a href="my_profile.php">My Profile</a>
    <a href="my_transactions.php">My Transactions</a>
    <a href="apply_loan.php">Apply Loan</a>
    <a href="loan_status.php">Loan Status</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="box">
        <h2>My Profile</h2>

        <?php if($message != ""){ ?>
            <div class="msg"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="full_name" value="<?php echo $user['full_name']; ?>" required>
            <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
            <input type="text" name="phone" value="<?php echo $user['phone']; ?>" required>
            <input type="text" value="<?php echo $user['username']; ?>" disabled>
            <button type="submit" name="update_profile">Update Profile</button>
        </form>
    </div>
</div>

</body>
</html>