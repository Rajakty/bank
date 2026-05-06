<?php
session_start();
include 'db.php';
require('fpdf/fpdf.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'customer'){
    header("Location: role_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get account details
$acc_sql = "SELECT * FROM accounts WHERE user_id='$user_id' LIMIT 1";
$acc_result = mysqli_query($conn, $acc_sql);
$account = mysqli_fetch_assoc($acc_result);

if(!$account){
    die("No account found.");
}

$account_no = $account['account_no'];

// Get transactions
$tx_sql = "SELECT * FROM transactions WHERE account_no='$account_no' ORDER BY id DESC LIMIT 20";
$tx_result = mysqli_query($conn, $tx_sql);

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

$pdf->Cell(190,10,'Mini Passbook',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','',12);
$pdf->Cell(100,8,'Account Number: ' . $account['account_no'],0,1);
$pdf->Cell(100,8,'Name: ' . $account['name'],0,1);
$pdf->Cell(100,8,'Balance: Rs. ' . number_format($account['balance'], 2),0,1);
$pdf->Ln(8);

// Table header
$pdf->SetFont('Arial','B',11);
$pdf->Cell(20,10,'ID',1);
$pdf->Cell(45,10,'Account No',1);
$pdf->Cell(35,10,'Type',1);
$pdf->Cell(35,10,'Amount',1);
$pdf->Cell(55,10,'Date',1);
$pdf->Ln();

$pdf->SetFont('Arial','',10);

if(mysqli_num_rows($tx_result) > 0){
    while($row = mysqli_fetch_assoc($tx_result)){

        $date_value = "N/A";
        if(isset($row['date_time'])){
            $date_value = $row['date_time'];
        } elseif(isset($row['date'])){
            $date_value = $row['date'];
        }

        $pdf->Cell(20,10,$row['id'],1);
        $pdf->Cell(45,10,$row['account_no'],1);
        $pdf->Cell(35,10,ucfirst($row['type']),1);
        $pdf->Cell(35,10,'Rs. '.number_format($row['amount'],2),1);
        $pdf->Cell(55,10,$date_value,1);
        $pdf->Ln();
    }
} else {
    $pdf->Cell(190,10,'No transactions found.',1,1,'C');
}

$pdf->Output('D', 'Mini_Passbook.pdf');
exit();
?>