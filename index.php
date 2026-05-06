<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>National Bank</title>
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
            box-shadow:0 4px 12px rgba(215,25,16,0.25);
        }

        .logo-text{
            font-size:28px;
            font-weight:bold;
            color:#163b6d;
        }

        .menu{
            display:flex;
            align-items:center;
            gap:38px;
            flex-wrap:wrap;
        }

        .menu a{
            text-decoration:none;
            color:#163b6d;
            font-size:16px;
            font-weight:500;
            transition:0.2s;
        }

        .menu a:hover{
            color:#d71910;
        }

        .login-btn{
            background:#d71910;
            color:white !important;
            padding:12px 24px;
            border-radius:6px;
            font-weight:bold;
            box-shadow:0 4px 10px rgba(215,25,16,0.22);
        }

        .hero{
            background:#f7f7f7;
            overflow:hidden;
            position:relative;
        }

        .hero .wrap{
            width:1200px;
            max-width:95%;
            margin:auto;
            min-height:620px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            position:relative;
            gap:30px;
        }

        .hero-left{
            width:42%;
            z-index:2;
            animation:fadeUp 0.8s ease;
        }

        .hero-left h1{
            font-size:64px;
            line-height:1.08;
            font-weight:300;
            color:#163b6d;
            margin-bottom:20px;
        }

        .hero-line{
            width:78px;
            height:4px;
            background:#d71910;
            margin:10px 0 28px;
        }

        .hero-left p{
            font-size:19px;
            line-height:1.9;
            color:#2f3f52;
            margin-bottom:34px;
            max-width:90%;
        }

        .hero-left .cta{
            display:inline-block;
            background:#d71910;
            color:white;
            text-decoration:none;
            padding:16px 28px;
            font-weight:bold;
            letter-spacing:0.5px;
            border-radius:4px;
            transition:0.25s;
            box-shadow:0 6px 16px rgba(215,25,16,0.22);
        }

        .hero-left .cta:hover{
            transform:translateY(-2px);
            background:#b8140c;
        }

        .hero-right{
            width:54%;
            height:620px;
            position:relative;
            z-index:1;
            animation:fadeIn 1s ease;
        }

        .hero-slider{
            width:100%;
            height:100%;
            position:relative;
        }

        .hero-slide{
            display:none;
            width:100%;
            height:100%;
            position:absolute;
            top:0;
            left:0;
        }

        .hero-slide.active{
            display:block;
        }

        .hero-shape{
            position:absolute;
            inset:0;
            clip-path:polygon(22% 0, 100% 0, 100% 100%, 58% 100%, 0 28%);
            overflow:hidden;
            border-radius:8px;
            box-shadow:0 10px 24px rgba(0,0,0,0.12);
            background:#ddd;
        }

        .hero-shape img{
            width:100%;
            height:100%;
            object-fit:contain;
            background:#f5f5f5;
            padding:20px;
            transition:0.5s;
        }

        .hero-shape:hover img{
            transform:scale(1.05);
        }

        .hero-overlay{
            position:absolute;
            inset:0;
            background:linear-gradient(135deg, rgba(255,255,255,0.06), rgba(22,59,109,0.08));
            pointer-events:none;
        }

        .slider-btn{
            position:absolute;
            top:50%;
            transform:translateY(-50%);
            background:rgba(255,255,255,0.85);
            border:none;
            width:42px;
            height:42px;
            border-radius:50%;
            cursor:pointer;
            font-size:20px;
            color:#163b6d;
            z-index:10;
            box-shadow:0 4px 12px rgba(0,0,0,0.15);
        }

        .slider-btn.prev{
            left:12px;
        }

        .slider-btn.next{
            right:12px;
        }

        .slider-btn:hover{
            background:white;
        }

        .slider-dots{
            position:absolute;
            bottom:18px;
            left:50%;
            transform:translateX(-50%);
            display:flex;
            gap:10px;
            z-index:10;
        }

        .dot{
            width:12px;
            height:12px;
            border-radius:50%;
            background:rgba(255,255,255,0.65);
            cursor:pointer;
            border:2px solid rgba(0,0,0,0.08);
        }

        .dot.active{
            background:#d71910;
        }

        .cards-row{
            width:1200px;
            max-width:95%;
            margin:-72px auto 50px auto;
            position:relative;
            z-index:5;
            display:flex;
            gap:22px;
            flex-wrap:wrap;
        }

        .feature-card{
            background:white;
            flex:1;
            min-width:260px;
            min-height:190px;
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
            border-bottom:4px solid #d71910;
            padding:32px 26px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            transition:0.28s;
            border-radius:8px;
        }

        .feature-card:hover{
            transform:translateY(-6px);
            box-shadow:0 14px 28px rgba(0,0,0,0.12);
        }

        .feature-icon{
            font-size:42px;
            margin-bottom:18px;
        }

        .feature-card a{
            text-decoration:none;
            color:#163b6d;
            font-size:18px;
            font-weight:bold;
            line-height:1.4;
        }

        .feature-card a:hover{
            color:#d71910;
        }

        .section{
            width:1200px;
            max-width:95%;
            margin:0 auto 40px auto;
        }

        .section h2{
            color:#163b6d;
            margin-bottom:18px;
            font-size:28px;
        }

        .services{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:18px;
        }

        .service{
            background:white;
            border:1px solid #dde3ea;
            padding:20px;
            min-height:140px;
            box-shadow:0 4px 14px rgba(0,0,0,0.04);
            border-radius:8px;
            transition:0.25s;
        }

        .service:hover{
            transform:translateY(-4px);
            box-shadow:0 10px 22px rgba(0,0,0,0.08);
        }

        .service h3{
            color:#163b6d;
            font-size:19px;
            margin-bottom:10px;
        }

        .service p{
            color:#4f5d6b;
            font-size:14px;
            line-height:1.6;
            margin-bottom:12px;
        }

        .service a{
            color:#d71910;
            text-decoration:none;
            font-weight:bold;
        }

        .footer{
            background:#123e6f;
            color:white;
            text-align:center;
            padding:18px;
            margin-top:50px;
        }

        .chat-btn{
            position:fixed;
            right:22px;
            bottom:22px;
            width:58px;
            height:58px;
            border:none;
            border-radius:50%;
            background:#0bb39c;
            color:white;
            font-size:26px;
            cursor:pointer;
            box-shadow:0 10px 20px rgba(0,0,0,0.2);
            z-index:999;
        }

        .chat-box{
            position:fixed;
            right:22px;
            bottom:92px;
            width:320px;
            background:white;
            border-radius:12px;
            box-shadow:0 0 18px rgba(0,0,0,0.18);
            overflow:hidden;
            display:none;
            z-index:999;
        }

        .chat-header{
            background:#123e6f;
            color:white;
            padding:12px;
            font-weight:bold;
        }

        .chat-body{
            height:220px;
            overflow-y:auto;
            padding:12px;
            background:#f7f9fc;
        }

        .chat-footer{
            display:flex;
            border-top:1px solid #ddd;
        }

        .chat-footer input{
            flex:1;
            padding:10px;
            border:none;
            outline:none;
        }

        .chat-footer button{
            border:none;
            background:#0bb39c;
            color:white;
            padding:10px 14px;
            cursor:pointer;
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

        @keyframes fadeIn{
            from{
                opacity:0;
            }
            to{
                opacity:1;
            }
        }

        @media(max-width:980px){
            .navbar .wrap{
                flex-direction:column;
                gap:15px;
            }

            .menu{
                flex-wrap:wrap;
                gap:18px;
                justify-content:center;
            }

            .hero .wrap{
                flex-direction:column;
                padding:40px 0;
            }

            .hero-left,
            .hero-right{
                width:100%;
            }

            .hero-left h1{
                font-size:42px;
            }

            .hero-right{
                height:360px;
                margin-top:25px;
            }

            .cards-row{
                flex-direction:column;
                margin-top:20px;
            }

            .services{
                grid-template-columns:repeat(2,1fr);
            }
        }

        @media(max-width:600px){
            .services{
                grid-template-columns:1fr;
            }

            .hero-left h1{
                font-size:34px;
            }

            .logo-text{
                font-size:22px;
            }
        }
    </style>
</head>
<body>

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
        

    <section class="hero">
        <div class="wrap">
            <div class="hero-left">
                <h1>Modern Banking.<br>Lasting Relationships.</h1>
                <div class="hero-line"></div>
                <p>
                    Manage your accounts, loans, cashier services, and
                    customer banking from one secure portal built for speed,
                    clarity, and trust.
                </p>
                <a href="customer_register.php" class="cta">OPEN NEW ACCOUNT</a>
            </div>

            <div class="hero-right">
                <div class="hero-slider">

                    <div class="hero-slide active">
                        <div class="hero-shape">
                            <img src="Images/loans.jpg" alt="Banking Hero 1">
                            <div class="hero-overlay"></div>
                        </div>
                    </div>

                    <div class="hero-slide">
                        <div class="hero-shape">
                            <img src="Images/rupee.jpg" alt="Banking Hero 2">
                            <div class="hero-overlay"></div>
                        </div>
                    </div>

                    <div class="hero-slide">
                        <div class="hero-shape">
                            <img src="Images/banks.jpg" alt="Banking Hero 3">
                            <div class="hero-overlay"></div>
                        </div>
                    </div>

                    <button class="slider-btn prev" onclick="changeSlide(-1)">❮</button>
                    <button class="slider-btn next" onclick="changeSlide(1)">❯</button>

                    <div class="slider-dots">
                        <span class="dot active" onclick="goToSlide(0)"></span>
                        <span class="dot" onclick="goToSlide(1)"></span>
                        <span class="dot" onclick="goToSlide(2)"></span>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <div class="cards-row">
        <div class="feature-card">
            <div class="feature-icon">🏢</div>
            <a href="role_login.php?role=admin">ADMIN OPERATIONS</a>
        </div>

        <div class="feature-card">
            <div class="feature-icon">💼</div>
            <a href="role_login.php?role=cashier">CASHIER SERVICES</a>
        </div>

        <div class="feature-card">
            <div class="feature-icon">💰</div>
            <a href="role_login.php?role=loan_officer">LOAN MANAGEMENT</a>
        </div>
    </div>

    <div class="section">
        <h2>Popular Banking Services</h2>
        <div class="services">
            <div class="service">
                <h3>Open New Account</h3>
                <p>Create a new customer account and start banking online.</p>
                <a href="customer_register.php">Get Started</a>
            </div>

            <div class="service">
                <h3>Customer Login</h3>
                <p>Check balance, passbook, transactions, and loan status.</p>
                <a href="role_login.php?role=customer">Login</a>
            </div>

            <div class="service">
                <h3>Cashier Login</h3>
                <p>Deposit, withdraw, and transfer money securely.</p>
                <a href="role_login.php?role=cashier">Open</a>
            </div>

            <div class="service">
                <h3>Loan Officer</h3>
                <p>Review loan documents and manage loan approvals.</p>
                <a href="role_login.php?role=loan_officer">Open</a>
            </div>
        </div>
    </div>

    <div class="footer">
        © National Bank Portal | Secure Banking, Loans, and Cashier Services
    </div>

    <button class="chat-btn" onclick="toggleChat()">💬</button>

    <div class="chat-box" id="chatBox">
        <div class="chat-header">24×7 Support Chat</div>
        <div class="chat-body" id="chatBody">
            <p><b>Bot:</b> Welcome to National Bank. How can we help you?</p>
        </div>
        <div class="chat-footer">
            <input type="text" id="msg" placeholder="Type here...">
            <button onclick="sendMsg()">Send</button>
        </div>
    </div>

    <script>
        function toggleChat(){
            var box = document.getElementById("chatBox");
            box.style.display = (box.style.display === "block") ? "none" : "block";
        }

        function sendMsg(){
            var input = document.getElementById("msg");
            var text = input.value.trim();
            var body = document.getElementById("chatBody");

            if(text === "") return;

            body.innerHTML += "<p><b>You:</b> " + text + "</p>";
            input.value = "";

            setTimeout(function(){
                body.innerHTML += "<p><b>Bot:</b> Thank you. Our banking support team will assist you shortly.</p>";
                body.scrollTop = body.scrollHeight;
            }, 500);
        }

        let currentSlide = 0;
        const slides = document.querySelectorAll(".hero-slide");
        const dots = document.querySelectorAll(".dot");

        function showSlide(index){
            slides.forEach((slide, i) => {
                slide.classList.remove("active");
                dots[i].classList.remove("active");
            });

            slides[index].classList.add("active");
            dots[index].classList.add("active");
        }

        function changeSlide(step){
            currentSlide += step;

            if(currentSlide >= slides.length){
                currentSlide = 0;
            }

            if(currentSlide < 0){
                currentSlide = slides.length - 1;
            }

            showSlide(currentSlide);
        }

        function goToSlide(index){
            currentSlide = index;
            showSlide(currentSlide);
        }

        setInterval(function(){
            changeSlide(1);
        }, 4000);
    </script>

</body>
</html>