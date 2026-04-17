<?php
require_once('../tcpdf/tcpdf.php'); // adjust path if needed
include('../includes/db.php');

/* Create PDF */
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Hostel Management');
$pdf->SetTitle('Room Allocation Report');

$pdf->AddPage();

/* Title */
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Room Allocation Report', 0, 1, 'C');

$pdf->Ln(5);

/* Table Header */
$pdf->SetFont('helvetica', 'B', 10);

$pdf->Cell(20, 8, 'ID', 1);
$pdf->Cell(40, 8, 'Student', 1);
$pdf->Cell(40, 8, 'Email', 1);
$pdf->Cell(25, 8, 'Room', 1);
$pdf->Cell(25, 8, 'Amount', 1);
$pdf->Cell(30, 8, 'Date', 1);
$pdf->Ln();

/* Fetch Data */
$query = mysqli_query($conn,
"SELECT 
    room_allocation.id,
    students.name,
    students.email,
    rooms.room_number,
    rooms.price,
    room_allocation.allocation_date
 FROM room_allocation
 JOIN students ON room_allocation.student_id = students.id
 JOIN rooms ON room_allocation.room_id = rooms.id
 ORDER BY room_allocation.id DESC"
);

/* Table Data */
$pdf->SetFont('helvetica', '', 10);

while ($row = mysqli_fetch_assoc($query)) {

    $pdf->Cell(20, 8, $row['id'], 1);
    $pdf->Cell(40, 8, $row['name'], 1);
    $pdf->Cell(40, 8, $row['email'], 1);
    $pdf->Cell(25, 8, $row['room_number'], 1);
    $pdf->Cell(25, 8, '₹'.$row['price'], 1);
    $pdf->Cell(30, 8, $row['allocation_date'], 1);
    $pdf->Ln();
}

/* Output PDF */
$pdf->Output('Room_Report.pdf', 'I');
?>