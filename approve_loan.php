<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'loan_officer'){
    header("Location: role_login.php");
    exit();
}

$loan_id = $_GET['loan_id'];

$check = "SELECT * FROM loans WHERE loan_id='$loan_id'";
$result = mysqli_query($conn, $check);
$row = mysqli_fetch_assoc($result);

if($row['verification_status'] == 'Verified'){
    $sql = "UPDATE loans
    SET status='Approved', remarks='Loan approved by officer'
    WHERE loan_id='$loan_id'";
    mysqli_query($conn, $sql);
}

header("Location: loan_requests.php");
exit();
?>