<?php
require('fpdf/fpdf.php');
require 'config.php';

$pdf = new FPDF();
$pdf->AddPage();

/* ===== LOGO (TOP CENTER SMALL) ===== */
if(file_exists('images/logo.png')){
    $pdf->Image('images/logo.png',90,10,20); // center + small size
}

$pdf->Ln(25); // space after logo

/* ===== TITLE ===== */
$pdf->SetFont('Arial','B',18);
$pdf->Cell(0,10,'Complaint Report',0,1,'C');

$pdf->SetFont('Arial','',11);
$pdf->Cell(0,8,'Complaint Management System',0,1,'C');

$pdf->Ln(5);

/* ===== TABLE HEADER ===== */
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(30,144,255);
$pdf->SetTextColor(255,255,255);

$pdf->Cell(15,10,'No.',1,0,'C',true);
$pdf->Cell(30,10,'User',1,0,'C',true);
$pdf->Cell(50,10,'Email',1,0,'C',true);
$pdf->Cell(45,10,'Subject',1,0,'C',true);
$pdf->Cell(25,10,'Status',1,0,'C',true);
$pdf->Cell(25,10,'Date',1,1,'C',true);

/* RESET COLOR */
$pdf->SetTextColor(0,0,0);

/* ===== DATA ===== */
$pdf->SetFont('Arial','',9);

$stmt = $pdo->query("
SELECT complaints.*, users.username, users.email 
FROM complaints 
JOIN users ON complaints.user_id = users.id
ORDER BY complaints.created_at DESC
");

$no = 1;

while($row = $stmt->fetch(PDO::FETCH_ASSOC)){

    static $fill = false;
    $fill = !$fill;

    if($fill){
        $pdf->SetFillColor(240,240,240);
    }else{
        $pdf->SetFillColor(255,255,255);
    }

    $pdf->Cell(15,10,$no++,1,0,'C',true);
    $pdf->Cell(30,10,$row['username'],1,0,'L',true);
    $pdf->Cell(50,10,$row['email'],1,0,'L',true);
    $pdf->Cell(45,10,$row['subject'],1,0,'L',true);
    $pdf->Cell(25,10,$row['status'],1,0,'C',true);
    $pdf->Cell(25,10,date('d-m-Y',strtotime($row['created_at'])),1,1,'C',true);
}

/* ===== FOOTER ===== */
$pdf->Ln(10);
$pdf->SetFont('Arial','I',10);
$pdf->Cell(0,10,'Generated on: '.date('d-m-Y H:i'),0,1,'R');

$pdf->Output();
?>