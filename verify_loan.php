<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'loan_officer'){
    header("Location: role_login.php");
    exit();
}

$loan_id = $_GET['loan_id'];

$sql = "UPDATE loans
SET verification_status='Verified', remarks='Documents verified by loan officer'
WHERE loan_id='$loan_id'";

mysqli_query($conn, $sql);

header("Location: loan_requests.php");
exit();
?>