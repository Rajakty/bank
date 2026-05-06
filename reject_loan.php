<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'loan_officer'){
    header("Location: role_login.php");
    exit();
}

$loan_id = $_GET['loan_id'];

$sql = "UPDATE loans 
SET status='Rejected', remarks='Loan rejected by officer'
WHERE loan_id='$loan_id'";

mysqli_query($conn, $sql);

header("Location: loan_requests.php");
exit();
?>