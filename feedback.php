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

$user_q = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id' LIMIT 1");
$user = mysqli_fetch_assoc($user_q);

if(!$user){
    die("User not found.");
}

if(isset($_POST['submit_feedback'])){
    $rating = trim($_POST['rating'] ?? '');
    $feedback_message = trim($_POST['message'] ?? '');

    if(empty($rating) || empty($feedback_message)){
        $message = "Please select rating and write feedback.";
    }
    elseif($rating < 1 || $rating > 5){
        $message = "Invalid rating.";
    }
    else{
        $full_name = $user['full_name'];
        $email = $user['email'];

        $sql = "INSERT INTO feedback (user_id, full_name, email, rating, message)
                VALUES ('$user_id', '$full_name', '$email', '$rating', '$feedback_message')";

        if(mysqli_query($conn, $sql)){
            $message = "Thank you! Your feedback has been submitted.";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}

$my_feedback = mysqli_query($conn, "SELECT * FROM feedback WHERE user_id='$user_id' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Feedback</title>
    <style>
        body{
            margin:0;
            font-family:Arial, sans-serif;
            background:#eef3f9;
        }

        .header{
            background:#0b3d91;
            color:white;
            padding:20px;
            text-align:center;
        }

        .box{
            width:850px;
            max-width:95%;
            margin:30px auto;
            background:white;
            padding:25px;
            border-radius:16px;
            box-shadow:0 8px 20px rgba(0,0,0,0.1);
        }

        .back{
            display:inline-block;
            margin-bottom:15px;
            text-decoration:none;
            color:#0b3d91;
            font-weight:bold;
        }

        .msg{
            text-align:center;
            font-weight:bold;
            color:green;
            margin-bottom:15px;
        }

        label{
            font-weight:bold;
            margin-top:10px;
            display:block;
        }

        select, textarea{
            width:100%;
            padding:12px;
            margin:10px 0 15px;
            border:1px solid #ccc;
            border-radius:8px;
            box-sizing:border-box;
            font-size:15px;
        }

        textarea{
            height:120px;
            resize:none;
        }

        button{
            width:100%;
            padding:13px;
            background:#0b3d91;
            color:white;
            border:none;
            border-radius:8px;
            font-size:16px;
            cursor:pointer;
            font-weight:bold;
        }

        button:hover{
            background:#073272;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:25px;
            table-layout:fixed;
        }

        th{
            background:#0b3d91;
            color:white;
            padding:12px;
        }

        td{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
            word-wrap:break-word;
            overflow-wrap:break-word;
        }

        .stars{
            color:#f59e0b;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Feedback Center</h2>
</div>

<div class="box">
    <a class="back" href="user_dashboard.php">← Back to Dashboard</a>

    <?php if($message != ""){ ?>
        <div class="msg"><?php echo $message; ?></div>
    <?php } ?>

    <h3>Submit Your Feedback</h3>

    <form method="POST">
        <label>Rating</label>
        <select name="rating" required>
            <option value="">Select Rating</option>
            <option value="5">★★★★★ Excellent</option>
            <option value="4">★★★★ Good</option>
            <option value="3">★★★ Average</option>
            <option value="2">★★ Poor</option>
            <option value="1">★ Very Poor</option>
        </select>

        <label>Feedback Message</label>
        <textarea name="message" placeholder="Write your feedback here..." required></textarea>

        <button type="submit" name="submit_feedback">Submit Feedback</button>
    </form>

    <h3>My Previous Feedback</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Rating</th>
            <th>Message</th>
            <th>Date</th>
        </tr>

        <?php if($my_feedback && mysqli_num_rows($my_feedback) > 0){ ?>
            <?php while($row = mysqli_fetch_assoc($my_feedback)){ ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td class="stars">
                        <?php echo str_repeat("★", $row['rating']); ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['message']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="4">No feedback submitted yet.</td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>