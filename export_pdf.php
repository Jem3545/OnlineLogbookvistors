<?php
require('fpdf/fpdf.php');
include 'db_config.php';

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Visitor Logbook', 0, 1, 'C');
$pdf->Ln();

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(10, 10, 'ID', 1);
$pdf->Cell(30, 10, 'Name', 1);
$pdf->Cell(30, 10, 'Contact', 1);
$pdf->Cell(50, 10, 'Email', 1);
$pdf->Cell(70, 10, 'Purpose', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 9);
$result = $conn->query("SELECT * FROM visitors");

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(10, 10, $row['id'], 1);
    $pdf->Cell(30, 10, $row['name'], 1);
    $pdf->Cell(30, 10, $row['contact_number'], 1);
    $pdf->Cell(50, 10, $row['email'], 1);
    $pdf->Cell(70, 10, $row['purpose'], 1);
    $pdf->Ln();
}

$pdf->Output();
?>