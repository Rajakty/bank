<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: role_login.php");
    exit();
}

$id = $_GET['id'] ?? '';

if($id != ''){
    $sql = "UPDATE users SET status='disabled' 
            WHERE id='$id' AND role IN ('admin','loan_officer','cashier')";
    mysqli_query($conn, $sql);
}

header("Location: manage_staff.php");
exit();
?>