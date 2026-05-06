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

// Fetch logged-in user's account
$acc_sql = "SELECT * FROM accounts WHERE user_id='$user_id' LIMIT 1";
$acc_result = mysqli_query($conn, $acc_sql);
$account = mysqli_fetch_assoc($acc_result);

if(!$account){
    die("No account found for this user.");
}

$account_no = $account['account_no'];
$full_name = $account['name'];

if(isset($_POST['apply_loan'])){

    $loan_type = $_POST['loan_type'];
    $amount = $_POST['amount'];
    $income = $_POST['income'];
    $purpose = $_POST['purpose'];

    $interest_rate = 5;
    $interest_amount = ($amount * $interest_rate) / 100;
    $total_payable = $amount + $interest_amount;

    $aadhaar_file = "";
    $pan_file = "";
    $salary_slip_file = "";

    $upload_dir = "loan_docs/";

    if(!is_dir($upload_dir)){
        mkdir($upload_dir, 0777, true);
    }

    if($_FILES['aadhaar_file']['name'] != ""){
        $aadhaar_file = time() . "_aadhaar_" . $_FILES['aadhaar_file']['name'];
        move_uploaded_file($_FILES['aadhaar_file']['tmp_name'], $upload_dir . $aadhaar_file);
    }

    if($_FILES['pan_file']['name'] != ""){
        $pan_file = time() . "_pan_" . $_FILES['pan_file']['name'];
        move_uploaded_file($_FILES['pan_file']['tmp_name'], $upload_dir . $pan_file);
    }

    if($_FILES['salary_slip_file']['name'] != ""){
        $salary_slip_file = time() . "_salary_" . $_FILES['salary_slip_file']['name'];
        move_uploaded_file($_FILES['salary_slip_file']['tmp_name'], $upload_dir . $salary_slip_file);
    }

    $sql = "INSERT INTO loans 
    (user_id, full_name, account_no, loan_type, amount, income, purpose, status, remarks, aadhaar_file, pan_file, salary_slip_file, interest_rate, interest_amount, total_payable) 
    VALUES 
    ('$user_id','$full_name','$account_no','$loan_type','$amount','$income','$purpose','Pending','','$aadhaar_file','$pan_file','$salary_slip_file','$interest_rate','$interest_amount','$total_payable')";

    if(mysqli_query($conn, $sql)){
        $message = "Loan Applied Successfully. Total Payable: ₹" . number_format($total_payable,2);
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Apply Loan</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#eef3f9;
}

.sidebar{
    width:230px;
    height:100vh;
    background:#16a085;
    position:fixed;
    color:white;
}

.sidebar h2{
    text-align:center;
    padding:25px;
}

.sidebar a{
    display:block;
    color:white;
    padding:15px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#138d75;
}

.main{
    margin-left:230px;
    padding:30px;
}

.card{
    width:600px;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 8px 20px #ccc;
}

.info{
    background:#e9f8f5;
    padding:12px;
    margin-bottom:15px;
}

input,select,textarea{
    width:100%;
    padding:12px;
    margin-bottom:12px;
    border:1px solid #ccc;
    border-radius:6px;
}

input[readonly]{
    background:#f3f3f3;
}

button{
    width:100%;
    padding:12px;
    background:#16a085;
    color:white;
    border:none;
    border-radius:6px;
}

.msg{
    background:#fff3cd;
    padding:10px;
    margin-bottom:10px;
}
</style>

</head>
<body>

<div class="sidebar">
    <h2>User Panel</h2>
    <a href="user_dashboard.php">Dashboard</a>
    <a href="apply_loan.php">Apply Loan</a>
    <a href="loan_status.php">Loan Status</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <div class="card">
        <h2>Apply for Loan</h2>

        <div class="info">Loan interest rate is fixed at 5%</div>

        <?php if($message!=""){ echo "<div class='msg'>$message</div>"; } ?>

        <form method="POST" enctype="multipart/form-data">

            <input type="text" value="<?php echo $full_name; ?>" readonly>

            <input type="text" value="<?php echo $account_no; ?>" readonly>

            <select name="loan_type" required>
                <option value="">Select Loan Type</option>
                <option>Home Loan</option>
                <option>Car Loan</option>
                <option>Education Loan</option>
                <option>Personal Loan</option>
            </select>

            <input type="number" name="amount" placeholder="Loan Amount" required>

            <input type="number" name="income" placeholder="Monthly Income" required>

            <textarea name="purpose" placeholder="Purpose"></textarea>

            <label>Aadhaar</label>
            <input type="file" name="aadhaar_file">

            <label>PAN</label>
            <input type="file" name="pan_file">

            <label>Salary Slip</label>
            <input type="file" name="salary_slip_file">

            <button name="apply_loan">Apply Loan</button>

        </form>
    </div>
</div>

</body>
</html>