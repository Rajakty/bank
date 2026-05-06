<?php
ob_start();
session_start();
include 'db.php';

$message = "";

if(isset($_POST['login'])){

    $role = trim($_POST['role']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($role) || empty($username) || empty($password)){
        $message = "All fields are required.";
    } else {

        $sql = "SELECT * FROM users 
                WHERE username='$username' 
                AND password='$password' 
                AND role='$role' 
                AND status='active' 
                LIMIT 1";

        $result = mysqli_query($conn, $sql);

        if($result && mysqli_num_rows($result) == 1){

            $user = mysqli_fetch_assoc($result);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            if($role == "admin"){
                header("Location: admin_dashboard.php");
                exit();
            }
            elseif($role == "cashier"){
                header("Location: cashier_dashboard.php");
                exit();
            }
            elseif($role == "loan_officer"){
                header("Location: loan_officer_dashboard.php");
                exit();
            }
            elseif($role == "customer"){
                header("Location: user_dashboard.php");
                exit();
            }

        } else {
            $message = "Invalid username, password, role, or account inactive.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>National Bank Login</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            min-height:100vh;
            font-family:Arial, sans-serif;
            background:linear-gradient(135deg,#0b3d91,#155bd5,#16a085);
            overflow:hidden;
        }

        .topbar{
            height:72px;
            background:rgba(255,255,255,0.13);
            backdrop-filter:blur(12px);
            color:white;
            display:flex;
            align-items:center;
            padding:0 40px;
            box-shadow:0 4px 18px rgba(0,0,0,0.12);
            position:relative;
            z-index:5;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:14px;
        }

        .logo{
            width:48px;
            height:48px;
            background:white;
            color:#0b3d91;
            border-radius:14px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:bold;
            font-size:22px;
            animation:pulse 2s infinite;
        }

        .brand h2{
            font-size:26px;
            letter-spacing:0.5px;
        }

        .bg-circle{
            position:absolute;
            border-radius:50%;
            background:rgba(255,255,255,0.13);
            animation:float 7s ease-in-out infinite;
        }

        .c1{
            width:180px;
            height:180px;
            top:120px;
            left:100px;
        }

        .c2{
            width:120px;
            height:120px;
            bottom:80px;
            right:160px;
            animation-delay:1s;
        }

        .c3{
            width:90px;
            height:90px;
            top:180px;
            right:260px;
            animation-delay:2s;
        }

        .main{
            min-height:calc(100vh - 72px);
            display:flex;
            align-items:center;
            justify-content:center;
            padding:30px;
            position:relative;
            z-index:2;
        }

        .login-card{
            width:430px;
            max-width:95%;
            background:rgba(255,255,255,0.94);
            border-radius:24px;
            padding:35px 32px;
            box-shadow:0 25px 60px rgba(0,0,0,0.25);
            animation:slideUp 0.8s ease;
        }

        .login-card h1{
            text-align:center;
            color:#0b3d91;
            margin-bottom:8px;
            font-size:30px;
        }

        .login-card p{
            text-align:center;
            color:#667085;
            margin-bottom:24px;
            font-size:14px;
        }

        .alert{
            background:#ffeaea;
            color:#c62828;
            padding:12px 14px;
            border-radius:12px;
            margin-bottom:18px;
            font-size:14px;
            font-weight:bold;
            text-align:center;
        }

        .form-group{
            margin-bottom:16px;
        }

        label{
            display:block;
            margin-bottom:7px;
            color:#1f2937;
            font-weight:bold;
            font-size:14px;
        }

        select,input{
            width:100%;
            padding:14px 15px;
            border:1px solid #d0d7e2;
            border-radius:13px;
            font-size:15px;
            outline:none;
            transition:0.25s;
            background:white;
        }

        select:focus,input:focus{
            border-color:#0b57d0;
            box-shadow:0 0 0 4px rgba(11,87,208,0.12);
        }

        .btn{
            width:100%;
            padding:14px;
            border:none;
            border-radius:14px;
            background:linear-gradient(135deg,#0b3d91,#16a085);
            color:white;
            font-size:17px;
            font-weight:bold;
            cursor:pointer;
            transition:0.25s;
            margin-top:5px;
        }

        .btn:hover{
            transform:translateY(-2px);
            box-shadow:0 12px 25px rgba(11,61,145,0.25);
        }

        .links{
            text-align:center;
            margin-top:22px;
            display:flex;
            flex-direction:column;
            gap:10px;
        }

        .links a{
            color:#0b57d0;
            text-decoration:none;
            font-weight:bold;
            font-size:15px;
        }

        .links a:hover{
            color:#16a085;
            text-decoration:underline;
        }

        .role-preview{
            margin-top:18px;
            background:#f1f7ff;
            border:1px solid #dbeafe;
            border-radius:14px;
            padding:14px;
            font-size:14px;
            color:#344054;
            text-align:center;
        }

        @keyframes slideUp{
            from{
                opacity:0;
                transform:translateY(35px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        @keyframes float{
            0%,100%{
                transform:translateY(0);
            }
            50%{
                transform:translateY(-25px);
            }
        }

        @keyframes pulse{
            0%,100%{
                transform:scale(1);
            }
            50%{
                transform:scale(1.06);
            }
        }

        @media(max-width:600px){
            .topbar{
                padding:0 18px;
            }

            .brand h2{
                font-size:21px;
            }

            .login-card{
                padding:28px 20px;
            }
        }
    </style>
</head>
<body>

<div class="bg-circle c1"></div>
<div class="bg-circle c2"></div>
<div class="bg-circle c3"></div>

<div class="topbar">
    <div class="brand">
        <div class="logo">NB</div>
        <h2>National Bank Login</h2>
    </div>
</div>

<div class="main">
    <div class="login-card">
        <h1>Login Portal</h1>
        <p>Secure role-based access for National Bank users</p>

        <?php if($message != ""){ ?>
            <div class="alert"><?php echo $message; ?></div>
        <?php } ?>

        <form method="POST" autocomplete="off">
            <div class="form-group">
                <label>Select Role</label>
                <select name="role" id="roleSelect" required>
                    <option value="customer">Customer</option>
                    <option value="cashier">Cashier Officer</option>
                    <option value="loan_officer">Loan Officer</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>

            <button type="submit" name="login" class="btn">Login</button>
        </form>

        <div class="role-preview" id="roleText">
            Customer can access account balance, passbook, loans, and profile.
        </div>

        <div class="links">
            <a href="customer_register.php">New Customer? Register here</a>
            <a href="forgot_password.php">Forgot Password?</a>
            <a href="index.php">Back to Home</a>
        </div>
    </div>
</div>

<script>
    const roleSelect = document.getElementById("roleSelect");
    const roleText = document.getElementById("roleText");

    const messages = {
        customer: "Customer can access account balance, passbook, loans, and profile.",
        cashier: "Cashier can manage deposit, withdraw, and transfer operations.",
        loan_officer: "Loan Officer can verify loan requests and manage approvals.",
        admin: "Admin can manage customers, accounts, staff, loans, and reports."
    };

    roleSelect.addEventListener("change", function(){
        roleText.innerText = messages[this.value];
    });
</script>

</body>
</html>