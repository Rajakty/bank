<?php
ob_start();
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: role_login.php");
    exit();
}

$message = "";

// UPDATE COMPLAINT
if(isset($_POST['update_complaint'])){
    $id = $_POST['id'];
    $status = $_POST['status'];
    $admin_reply = trim($_POST['admin_reply']);

    $sql = "UPDATE complaints 
            SET status='$status', admin_reply='$admin_reply' 
            WHERE id='$id'";

    if(mysqli_query($conn, $sql)){
        $message = "Complaint updated successfully.";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}

// FETCH DATA
$complaints = mysqli_query($conn, "
    SELECT c.*, u.full_name, u.email 
    FROM complaints c
    JOIN users u ON c.user_id = u.id
    ORDER BY c.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Complaint Management</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family:Arial;
    background:#f4f6f9;
}

/* HEADER */
.header{
    background:#071f3f;
    color:white;
    padding:18px;
    text-align:center;
}

/* CONTAINER */
.box{
    width:1200px;
    max-width:95%;
    margin:30px auto;
    background:white;
    padding:25px;
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    overflow-x:auto;
}

/* BACK BUTTON */
.back{
    text-decoration:none;
    color:#071f3f;
    font-weight:bold;
    display:inline-block;
    margin-bottom:15px;
}

/* MESSAGE */
.msg{
    text-align:center;
    color:green;
    font-weight:bold;
    margin-bottom:15px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
}

/* HEADER CELLS */
th{
    background:#071f3f;
    color:white;
    padding:12px;
    font-size:14px;
}

/* DATA CELLS */
td{
    border:1px solid #ddd;
    padding:10px;
    font-size:14px;
    vertical-align:top;
    word-wrap:break-word;
    overflow-wrap:break-word;
    white-space:normal;
}

/* SPECIAL COLUMNS */
td.subject{
    max-width:200px;
}

td.description{
    max-width:280px;
    text-align:left;
}

td.user{
    max-width:200px;
}

/* FORM */
select, textarea{
    width:100%;
    padding:6px;
    margin:4px 0;
    border-radius:6px;
    border:1px solid #ccc;
}

textarea{
    height:60px;
}

/* BUTTON */
button{
    background:#dc2626;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#b91c1c;
}

/* MOBILE */
@media(max-width:900px){
    th,td{
        font-size:12px;
        padding:8px;
    }
}
</style>

</head>
<body>

<div class="header">
    <h2>Admin Complaint Management</h2>
</div>

<div class="box">

    <a class="back" href="admin_dashboard.php">← Back to Dashboard</a>

    <?php if($message!=""){ ?>
        <p class="msg"><?php echo $message; ?></p>
    <?php } ?>

    <table>

        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Account</th>
            <th>Type</th>
            <th>Subject</th>
            <th>Description</th>
            <th>Status / Reply</th>
            <th>Date</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($complaints)){ ?>
        <tr>

            <td><?php echo $row['id']; ?></td>

            <td class="user">
                <?php echo htmlspecialchars($row['full_name']); ?><br>
                <small><?php echo htmlspecialchars($row['email']); ?></small>
            </td>

            <td><?php echo $row['account_no']; ?></td>

            <td><?php echo htmlspecialchars($row['complaint_type']); ?></td>

            <td class="subject">
                <?php echo htmlspecialchars($row['subject']); ?>
            </td>

            <td class="description">
                <?php echo htmlspecialchars($row['description']); ?>
            </td>

            <td>
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                    <select name="status">
                        <option value="Pending" <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>
                        <option value="In Progress" <?php if($row['status']=="In Progress") echo "selected"; ?>>In Progress</option>
                        <option value="Resolved" <?php if($row['status']=="Resolved") echo "selected"; ?>>Resolved</option>
                        <option value="Rejected" <?php if($row['status']=="Rejected") echo "selected"; ?>>Rejected</option>
                    </select>

                    <textarea name="admin_reply" placeholder="Write reply..."><?php echo htmlspecialchars($row['admin_reply']); ?></textarea>

                    <button type="submit" name="update_complaint">Update</button>
                </form>
            </td>

            <td><?php echo $row['created_at']; ?></td>

        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>