<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us - National Bank</title>

<style>
*{
    box-sizing:border-box;
    margin:0;
    padding:0;
}

body{
    font-family:Arial, sans-serif;
    background:#f4f4f4;
    color:#163b6d;
}

/* SAME NAVBAR STYLE */
.navbar{
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
    position:sticky;
    top:0;
    z-index:1000;
}

.navbar .wrap{
    width:1200px;
    max-width:95%;
    margin:auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 0;
}

.logo{
    display:flex;
    align-items:center;
    gap:12px;
}

.logo-box{
    width:56px;
    height:56px;
    background:#d71910;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
    font-weight:bold;
    border-radius:8px;
}

.logo-text{
    font-size:28px;
    font-weight:bold;
    color:#163b6d;
}

.menu{
    display:flex;
    align-items:center;
    gap:30px;
}

.menu a{
    text-decoration:none;
    color:#163b6d;
    font-weight:500;
}

.login-btn{
    background:#d71910;
    color:white !important;
    padding:10px 20px;
    border-radius:6px;
}

/* CONTENT */
.container{
    width:1200px;
    max-width:95%;
    margin:60px auto;
}

h1{
    font-size:48px;
    margin-bottom:10px;
}

.line{
    width:80px;
    height:4px;
    background:#d71910;
    margin-bottom:25px;
}

p{
    font-size:18px;
    line-height:1.8;
    color:#2f3f52;
    margin-bottom:20px;
}

.cards{
    display:flex;
    gap:20px;
    margin-top:30px;
    flex-wrap:wrap;
}

.card{
    background:white;
    padding:25px;
    flex:1;
    min-width:260px;
    border-radius:8px;
    box-shadow:0 4px 14px rgba(0,0,0,0.08);
}

.card h3{
    margin-bottom:10px;
}

/* FOOTER */
.footer{
    background:#123e6f;
    color:white;
    text-align:center;
    padding:18px;
    margin-top:50px;
}
</style>
</head>

<body>

<!-- SAME NAVBAR -->
<div class="navbar">
    <div class="wrap">
        <div class="logo">
            <div class="logo-box">NB</div>
            <div class="logo-text">NationalBank</div>
        </div>

        <div class="menu">
            <a href="role_login.php?role=cashier">Cashier</a>
            <a href="role_login.php?role=loan_officer">Loans</a>
            <a href="role_login.php?role=customer">Personal</a>
            <a href="about_us.php">About Us</a>
            <a href="customer_register.php">Open Account</a>
            <a href="role_login.php?role=customer" class="login-btn">LOGIN</a>
        </div>
    </div>
</div>

<!-- CONTENT -->
<div class="container">

    <h1>About National Bank</h1>
    <div class="line"></div>

    <p>
        National Bank Management System is a modern web-based banking platform
        designed to simplify banking operations like account management,
        deposits, withdrawals, and loan services.
    </p>

    <p>
        Our system provides secure, fast, and user-friendly banking services
        for both customers and staff. It reduces manual work and improves efficiency.
    </p>

    <div class="cards">

        <div class="card">
            <h3>Our Mission</h3>
            <p>
                To deliver secure, reliable, and fast banking solutions with modern technology.
            </p>
        </div>

        <div class="card">
            <h3>Our Services</h3>
            <p>
                Account creation, transactions, loans, cashier operations, and real-time updates.
            </p>
        </div>

        <div class="card">
            <h3>Why Choose Us?</h3>
            <p>
                Easy interface, strong security, fast processing, and complete banking control.
            </p>
        </div>

    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    © National Bank Portal | Secure Banking System
</div>

</body>
</html>