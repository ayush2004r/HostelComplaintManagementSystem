<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../includes/db.php");
require("../fpdf/fpdf.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(190,10,'Hostel Complaint Report',0,1,'C');

$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);

$pdf->Cell(10,10,'ID',1);
$pdf->Cell(40,10,'Student',1);
$pdf->Cell(35,10,'Category',1);
$pdf->Cell(35,10,'Priority',1);
$pdf->Cell(30,10,'Status',1);
$pdf->Cell(40,10,'Room',1);

$pdf->Ln();

$sql="SELECT complaints.*, students.name
      FROM complaints
      INNER JOIN students
      ON complaints.student_id=students.id
      ORDER BY complaints.id DESC";

$result=mysqli_query($conn,$sql);

$pdf->SetFont('Arial','',9);

while($row=mysqli_fetch_assoc($result))
{

$pdf->Cell(10,10,$row['id'],1);

$pdf->Cell(40,10,$row['name'],1);

$pdf->Cell(35,10,$row['category'],1);

$pdf->Cell(35,10,$row['priority'],1);

$pdf->Cell(30,10,$row['status'],1);

$pdf->Cell(40,10,$row['room_number'],1);

$pdf->Ln();

}

$pdf->Output("D","Complaint_Report.pdf");
?>