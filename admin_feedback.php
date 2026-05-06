<?php
ob_start();
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: role_login.php");
    exit();
}

$feedback = mysqli_query($conn, "SELECT * FROM feedback ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Feedback</title>
    <style>
        body{
            margin:0;
            font-family:Arial, sans-serif;
            background:#f4f6f9;
        }

        .header{
            background:#071f3f;
            color:white;
            padding:20px;
            text-align:center;
        }

        .box{
            width:1000px;
            max-width:96%;
            margin:30px auto;
            background:white;
            padding:25px;
            border-radius:16px;
            box-shadow:0 8px 20px rgba(0,0,0,0.1);
            overflow-x:auto;
        }

        .back{
            display:inline-block;
            margin-bottom:15px;
            text-decoration:none;
            color:#071f3f;
            font-weight:bold;
        }

        table{
            width:100%;
            border-collapse:collapse;
            table-layout:fixed;
        }

        th{
            background:#071f3f;
            color:white;
            padding:12px;
        }

        td{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
            word-wrap:break-word;
            overflow-wrap:break-word;
            vertical-align:top;
        }

        .stars{
            color:#f59e0b;
            font-weight:bold;
        }

        .message{
            text-align:left;
            line-height:1.5;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>User Feedback Management</h2>
</div>

<div class="box">
    <a class="back" href="admin_dashboard.php">← Back to Dashboard</a>

    <table>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Email</th>
            <th>Rating</th>
            <th>Message</th>
            <th>Date</th>
        </tr>

        <?php if($feedback && mysqli_num_rows($feedback) > 0){ ?>
            <?php while($row = mysqli_fetch_assoc($feedback)){ ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td class="stars"><?php echo str_repeat("★", $row['rating']); ?></td>
                    <td class="message"><?php echo htmlspecialchars($row['message']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="6">No feedback found.</td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>