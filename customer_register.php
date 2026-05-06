<?php
ob_start();
session_start();
include 'db.php';

$message = "";
$message_type = "";

if(isset($_POST['register'])){

    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $balance = trim($_POST['balance'] ?? '');
    $photo = "";

    $today = date('Y-m-d');

    if(
        empty($full_name) || empty($email) || empty($phone) ||
        empty($username) || empty($password) || empty($dob) || $balance === ""
    ){
        $message = "All fields are required.";
        $message_type = "error";
    }
    elseif(!preg_match("/^[A-Za-z ]+$/", $full_name)){
        $message = "Full name should contain only letters and spaces.";
        $message_type = "error";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $message = "Enter a valid email address.";
        $message_type = "error";
    }
    elseif(!preg_match("/^[0-9]{10}$/", $phone)){
        $message = "Phone number must be exactly 10 digits.";
        $message_type = "error";
    }
    elseif($dob > $today){
        $message = "Date of birth cannot be a future date.";
        $message_type = "error";
    }
    elseif(!is_numeric($balance) || $balance < 0){
        $message = "Opening balance must be valid.";
        $message_type = "error";
    }
    else{

        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' OR username='$username' LIMIT 1");

        if($check && mysqli_num_rows($check) > 0){
            $message = "Email or username already exists.";
            $message_type = "error";
        }
        else{

            if(isset($_FILES['photo']) && $_FILES['photo']['name'] != ""){
                $photo_name = time() . "_" . basename($_FILES['photo']['name']);
                $target_dir = "uploads/";
                $target_file = $target_dir . $photo_name;

                if(move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)){
                    $photo = $photo_name;
                }
            }

            mysqli_begin_transaction($conn);

            try {

                $sql1 = "INSERT INTO users (full_name, email, phone, username, password, role, dob, status)
                         VALUES ('$full_name', '$email', '$phone', '$username', '$password', 'customer', '$dob', 'active')";

                if(!mysqli_query($conn, $sql1)){
                    throw new Exception("Users insert failed: " . mysqli_error($conn));
                }

                $user_id = mysqli_insert_id($conn);

                do {
                    $account_no = rand(1000000000, 9999999999);
                    $checkAcc = mysqli_query($conn, "SELECT account_no FROM accounts WHERE account_no='$account_no'");
                } while($checkAcc && mysqli_num_rows($checkAcc) > 0);

                $sql2 = "INSERT INTO accounts (account_no, name, email, phone, balance, photo, user_id, username)
                         VALUES ('$account_no', '$full_name', '$email', '$phone', '$balance', '$photo', '$user_id', '$username')";

                if(!mysqli_query($conn, $sql2)){
                    throw new Exception("Accounts insert failed: " . mysqli_error($conn));
                }

                mysqli_commit($conn);

                $message = "Registration successful. Your Account Number is: " . $account_no;
                $message_type = "success";

                $_POST = [];

            } catch (Exception $e){
                mysqli_rollback($conn);
                $message = $e->getMessage();
                $message_type = "error";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration - National Bank</title>
    <style>
        *{
            box-sizing:border-box;
            margin:0;
            padding:0;
        }

        body{
            font-family:Arial, sans-serif;
            background:linear-gradient(135deg,#0b3d91,#1d62d8,#5a36c9);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:30px 15px;
        }

        .container{
            width:100%;
            max-width:520px;
            background:rgba(255,255,255,0.96);
            border-radius:22px;
            padding:32px 30px;
            box-shadow:0 18px 40px rgba(0,0,0,0.2);
            animation:fadeUp 0.6s ease;
        }

        .brand{
            text-align:center;
            margin-bottom:22px;
        }

        .brand-logo{
            width:68px;
            height:68px;
            margin:0 auto 12px;
            background:#0b3d91;
            color:#fff;
            font-size:24px;
            font-weight:bold;
            border-radius:16px;
            display:flex;
            align-items:center;
            justify-content:center;
            box-shadow:0 10px 22px rgba(11,61,145,0.25);
        }

        .brand h2{
            color:#0b3d91;
            font-size:30px;
            margin-bottom:8px;
        }

        .brand p{
            color:#667;
            font-size:14px;
        }

        .alert{
            padding:14px 16px;
            border-radius:12px;
            margin-bottom:18px;
            font-weight:bold;
            line-height:1.6;
            font-size:14px;
        }

        .alert.success{
            background:#e9f9ee;
            color:#18794e;
            border:1px solid #b8ebc7;
        }

        .alert.error{
            background:#fff0f0;
            color:#c62828;
            border:1px solid #f3b6b6;
        }

        .form-group{
            margin-bottom:15px;
        }

        label{
            display:block;
            margin-bottom:7px;
            font-size:14px;
            font-weight:600;
            color:#223;
        }

        input{
            width:100%;
            padding:13px 14px;
            border:1px solid #cfd8e3;
            border-radius:12px;
            font-size:15px;
            outline:none;
            transition:0.2s;
            background:#fbfcff;
        }

        input:focus{
            border-color:#0b57d0;
            box-shadow:0 0 0 4px rgba(11,87,208,0.08);
            background:#fff;
        }

        .small-text{
            font-size:12px;
            color:#666;
            margin-top:6px;
        }

        .row{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:14px;
        }

        .btn{
            width:100%;
            padding:14px;
            background:linear-gradient(135deg,#17a34a,#0b8f3e);
            color:#fff;
            border:none;
            border-radius:14px;
            font-size:17px;
            font-weight:bold;
            cursor:pointer;
            margin-top:8px;
            transition:0.2s;
            box-shadow:0 10px 24px rgba(23,163,74,0.22);
        }

        .btn:hover{
            transform:translateY(-2px);
            opacity:0.97;
        }

        .footer-link{
            text-align:center;
            margin-top:18px;
            font-size:14px;
        }

        .footer-link a{
            color:#0b57d0;
            text-decoration:none;
            font-weight:bold;
        }

        @keyframes fadeUp{
            from{
                opacity:0;
                transform:translateY(25px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        @media(max-width:600px){
            .row{
                grid-template-columns:1fr;
            }

            .container{
                padding:24px 18px;
            }

            .brand h2{
                font-size:26px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="brand">
        <div class="brand-logo">NB</div>
        <h2>Customer Registration</h2>
        <p>Create your National Bank customer account</p>
    </div>

    <?php if($message != ""){ ?>
        <div class="alert <?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data" autocomplete="off">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" placeholder="Enter full name"
                   value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="example@gmail.com"
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" maxlength="10" placeholder="10 digit phone"
                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Choose username"
                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob" max="<?php echo date('Y-m-d'); ?>"
                       value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>" required>
                <div class="small-text">DOB cannot be a future date.</div>
            </div>

            <div class="form-group">
                <label>Opening Balance</label>
                <input type="number" step="0.01" name="balance" placeholder="0.00"
                       value="<?php echo htmlspecialchars($_POST['balance'] ?? '0'); ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Profile Photo (Optional)</label>
            <input type="file" name="photo" accept="image/*">
        </div>

        <button type="submit" name="register" class="btn">Register Now</button>
    </form>

    <div class="footer-link">
        Already have an account? <a href="role_login.php">Back to Login</a>
    </div>
</div>

</body>
</html>