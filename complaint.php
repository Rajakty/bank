<?php
ob_start();
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'customer'){
    header("Location: role_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

$acc_q = mysqli_query($conn, "SELECT account_no FROM accounts WHERE user_id='$user_id' LIMIT 1");
$acc = mysqli_fetch_assoc($acc_q);
$account_no = $acc['account_no'] ?? null;

if(isset($_POST['submit_complaint'])){
    $complaint_type = trim($_POST['complaint_type']);
    $subject = trim($_POST['subject']);
    $description = trim($_POST['description']);

    if(empty($complaint_type) || empty($subject) || empty($description)){
        $message = "All fields are required.";
    } else {
        $sql = "INSERT INTO complaints (user_id, account_no, complaint_type, subject, description)
                VALUES ('$user_id', '$account_no', '$complaint_type', '$subject', '$description')";

        if(mysqli_query($conn, $sql)){
            $message = "Complaint submitted successfully.";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

$my_complaints = mysqli_query($conn, "SELECT * FROM complaints WHERE user_id='$user_id' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Complaint Center</title>
<style>
body{margin:0;font-family:Arial;background:#eef3f9;}
.header{background:#0b3d91;color:white;padding:18px;text-align:center;}
.box{width:900px;max-width:95%;margin:30px auto;background:white;padding:25px;border-radius:16px;box-shadow:0 8px 20px #ccc;}
input,select,textarea{width:100%;padding:12px;margin:10px 0;box-sizing:border-box;border:1px solid #ccc;border-radius:8px;}
textarea{height:120px;}
button{background:#0b3d91;color:white;border:none;padding:12px 20px;border-radius:8px;cursor:pointer;}
.msg{font-weight:bold;color:green;text-align:center;}
table{width:100%;border-collapse:collapse;margin-top:25px;}
th{background:#0b3d91;color:white;padding:10px;}
td{border:1px solid #ddd;padding:10px;text-align:center;}
.back{display:inline-block;margin-bottom:15px;text-decoration:none;color:#0b3d91;font-weight:bold;}
</style>
</head>
<body>

<div class="header">
    <h2>Complaint Center</h2>
</div>

<div class="box">
    <a class="back" href="user_dashboard.php">← Back to Dashboard</a>

    <?php if($message!=""){ ?>
        <p class="msg"><?php echo $message; ?></p>
    <?php } ?>

    <form method="POST">
        <select name="complaint_type" required>
            <option value="">Select Complaint Type</option>
            <option value="Unknown Transaction">Unknown Transaction</option>
            <option value="Wrong Balance">Wrong Balance</option>
            <option value="Deposit Issue">Deposit Issue</option>
            <option value="Withdraw Issue">Withdraw Issue</option>
            <option value="Transfer Issue">Transfer Issue</option>
            <option value="Loan Issue">Loan Issue</option>
            <option value="Login Problem">Login Problem</option>
            <option value="Other">Other</option>
        </select>

        <input type="text" name="subject" placeholder="Complaint Subject" required>

        <textarea name="description" placeholder="Describe your complaint..." required></textarea>

        <button type="submit" name="submit_complaint">Submit Complaint</button>
    </form>

    <h3>My Complaints</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Subject</th>
            <th>Status</th>
            <th>Admin Reply</th>
            <th>Date</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($my_complaints)){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['complaint_type']; ?></td>
            <td><?php echo $row['subject']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['admin_reply'] ?: 'No reply yet'; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>