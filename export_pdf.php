<?php

include 'db.php';

require('fpdf/fpdf.php');

$pdf = new FPDF();
$pdf->AddPage();

/* Title */

$pdf->SetFont('Arial','B',16);
$pdf->Cell(190,10,'Bank Accounts List',1,1,'C');

/* Table Header */

$pdf->SetFont('Arial','B',12);

$pdf->Cell(30,10,'Acc No',1);
$pdf->Cell(40,10,'Name',1);
$pdf->Cell(50,10,'Email',1);
$pdf->Cell(30,10,'Phone',1);
$pdf->Cell(40,10,'Balance',1);

$pdf->Ln();

/* Fetch Data */

$pdf->SetFont('Arial','',12);

$sql = "SELECT * FROM accounts";

$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){

$pdf->Cell(30,10,$row['account_no'],1);
$pdf->Cell(40,10,$row['name'],1);
$pdf->Cell(50,10,$row['email'],1);
$pdf->Cell(30,10,$row['phone'],1);
$pdf->Cell(40,10,$row['balance'],1);

$pdf->Ln();

}

/* Output PDF */

$pdf->Output();

mysqli_close($conn);

?>