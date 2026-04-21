<?php
session_start();
require(__DIR__.'/../libs/fpdf.php');
include(__DIR__.'/../config/database.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    exit('Unauthorized');
}

/* ================= FILTERS ================= */
$user = $_GET['user'] ?? '';
$book = $_GET['book'] ?? '';
$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';

$where = [];
$params = [];

/* FIXED: use proper table fields */
if ($user !== '') {
    $where[] = "users.name LIKE ?";
    $params[] = "%$user%";
}

if ($book !== '') {
    $where[] = "books.title LIKE ?";
    $params[] = "%$book%";
}

if ($from !== '') {
    $where[] = "log_table.date_borrowed >= ?";
    $params[] = $from;
}

if ($to !== '') {
    $where[] = "log_table.date_borrowed <= ?";
    $params[] = $to;
}

$whereSQL = count($where) ? "WHERE " . implode(" AND ", $where) : "";

/* ================= QUERY WITH JOINS ================= */
$sql = "SELECT 
            log_table.*,
            users.name AS user_name,
            books.title AS book_title
        FROM log_table
        LEFT JOIN users ON users.id = log_table.user_id
        LEFT JOIN books ON books.id = log_table.book_id
        $whereSQL
        ORDER BY log_table.date_borrowed DESC";

$stmt = $conn->prepare($sql);

if ($params) {
    $types = str_repeat("s", count($params));
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

/* ================= PDF ================= */
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 10);

/* HEADER */
$headers = ['User', 'Book', 'Borrowed', 'Returned', 'Status', 'IP'];
$widths = [30, 40, 30, 30, 25, 35];

foreach ($headers as $i => $col) {
    $pdf->Cell($widths[$i], 7, $col, 1);
}
$pdf->Ln();

/* DATA */
$pdf->SetFont('Arial', '', 9);

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(30, 6, $row['user_name'] ?? 'Unknown User', 1);
    $pdf->Cell(40, 6, $row['book_title'] ?? 'Unknown Book', 1);
    $pdf->Cell(30, 6, $row['date_borrowed'], 1);
    $pdf->Cell(30, 6, $row['date_returned'] ?: '-', 1);
    $pdf->Cell(25, 6, $row['status'], 1);
    $pdf->Cell(35, 6, $row['ip_address'], 1);
    $pdf->Ln();
}

/* OUTPUT */
$pdf->Output('D', 'logs_export.pdf');
exit;