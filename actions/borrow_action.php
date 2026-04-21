<?php
session_start();
include(__DIR__ . '/../config/database.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: /library_system/public/login.php");
    exit;
}

if (!isset($_POST['book_id'])) {
    die("Invalid borrow request");
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'] ?? 'Unknown'; // ✅ FIXED
$book_id = (int)$_POST['book_id'];

/* ==========================
CHECK BOOK + GET TITLE
========================== */
$stmt = $conn->prepare("SELECT title, available FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$res = $stmt->get_result();
$book = $res->fetch_assoc();

if (!$book) {
    die("Book not found");
}

if ($book['available'] <= 0) {
    die("Book not available");
}

$book_title = $book['title'];

/* ==========================
PREVENT DUPLICATE BORROW
========================== */
$check = $conn->prepare("
    SELECT id FROM borrow_records 
    WHERE user_id = ? AND book_id = ? AND status = 'borrowed'
");
$check->bind_param("ii", $user_id, $book_id);
$check->execute();

if ($check->get_result()->num_rows > 0) {
    die("You already borrowed this book.");
}

/* ==========================
START TRANSACTION
========================== */
$conn->begin_transaction();

try {

    /* 1. INSERT BORROW RECORD */
    $stmt1 = $conn->prepare("
        INSERT INTO borrow_records (user_id, book_id, status, borrow_date)
        VALUES (?, ?, 'borrowed', NOW())
    ");
    $stmt1->bind_param("ii", $user_id, $book_id);

    if (!$stmt1->execute()) {
        throw new Exception("Borrow insert failed");
    }

    /* 2. UPDATE BOOK STOCK */
    $stmt2 = $conn->prepare("
        UPDATE books 
        SET available = available - 1 
        WHERE id = ?
    ");
    $stmt2->bind_param("i", $book_id);

    if (!$stmt2->execute()) {
        throw new Exception("Stock update failed");
    }

    /* 3. INSERT INTO LOG TABLE */
    $ip_address = $_SERVER['REMOTE_ADDR'];

    $stmt3 = $conn->prepare("
        INSERT INTO log_table 
        (user_id, name, book_id, book_title, date_borrowed, ip_address, status)
        VALUES (?, ?, ?, ?, NOW(), ?, 'borrowed')
    ");

    $stmt3->bind_param(
        "isiss",
        $user_id,
        $name,
        $book_id,
        $book_title,
        $ip_address
    );

    if (!$stmt3->execute()) {
        throw new Exception("Log insert failed");
    }

    /* ==========================
    COMMIT ALL
    ========================== */
    $conn->commit();

    header("Location: /library_system/user/my_books.php");
    exit;

} catch (Exception $e) {

    $conn->rollback();
    die("Error: " . $e->getMessage());
}
?>