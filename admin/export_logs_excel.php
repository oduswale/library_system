<?php
session_start();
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

/* IMPORTANT FIX: use users table */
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

/* ================= QUERY ================= */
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

/* ================= EXPORT HEADERS ================= */
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=logs_export.csv");

/* ================= OUTPUT ================= */
$output = fopen("php://output", "w");

/* HEADERS */
fputcsv($output, ['User', 'Book', 'Borrowed Date', 'Returned Date', 'Status', 'IP Address']);

/* DATA */
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['user_name'] ?? 'Unknown User',
        $row['book_title'] ?? 'Unknown Book',
        $row['date_borrowed'],
        $row['date_returned'] ?: '-',
        $row['status'],
        $row['ip_address']
    ]);
}

fclose($output);
exit;