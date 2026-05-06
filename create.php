<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    // ===== GET DATA =====
    $account_no = trim($_POST['account_no'] ?? '');
    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $balance    = trim($_POST['balance'] ?? '');

    // ===== EMPTY CHECK =====
    if(empty($account_no) || empty($name) || empty($email) || empty($phone) || $balance === ''){
        echo "<script>alert('All fields are required'); window.history.back();</script>";
        exit();
    }

    // ===== NAME VALIDATION =====
    if(!preg_match("/^[A-Za-z ]+$/", $name)){
        echo "<script>alert('Name must contain only letters'); window.history.back();</script>";
        exit();
    }

    // ===== EMAIL FORMAT CHECK =====
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "<script>alert('Invalid Email Format'); window.history.back();</script>";
        exit();
    }

    // ===== STRICT DOMAIN CHECK =====
    $valid_domains = ["gmail.com", "yahoo.com", "outlook.com"];

    $email_parts = explode("@", $email);

    if(count($email_parts) != 2){
        echo "<script>alert('Invalid Email'); window.history.back();</script>";
        exit();
    }

    $domain = strtolower($email_parts[1]);

    if(!in_array($domain, $valid_domains)){
        echo "<script>alert('Only gmail.com, yahoo.com, outlook.com allowed'); window.history.back();</script>";
        exit();
    }

    // ===== PHONE VALIDATION =====
    if(!preg_match("/^[0-9]{10}$/", $phone)){
        echo "<script>alert('Phone must be 10 digits'); window.history.back();</script>";
        exit();
    }

    // ===== BALANCE CHECK =====
    if($balance < 0){
        echo "<script>alert('Balance cannot be negative'); window.history.back();</script>";
        exit();
    }

    // ===== DUPLICATE ACCOUNT CHECK =====
    $check = "SELECT * FROM accounts WHERE account_no='$account_no'";
    $result = mysqli_query($conn, $check);

    if(mysqli_num_rows($result) > 0){
        echo "<script>alert('Account Number already exists'); window.history.back();</script>";
        exit();
    }

    // ===== PHOTO UPLOAD =====
    $photo = "";

    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){

        $photo = time() . "_" . basename($_FILES['photo']['name']);
        $target = "uploads/" . $photo;

        move_uploaded_file($_FILES['photo']['tmp_name'], $target);
    }

    // ===== INSERT INTO DATABASE =====
    $sql = "INSERT INTO accounts (account_no, name, email, phone, balance, photo)
            VALUES ('$account_no', '$name', '$email', '$phone', '$balance', '$photo')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Account Created Successfully'); window.location.href='display.php';</script>";
    } else {
        echo "<script>alert('Error: ".mysqli_error($conn)."'); window.history.back();</script>";
    }
}
?>