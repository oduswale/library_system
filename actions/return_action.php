<?php
session_start();
include(__DIR__.'/../config/database.php');

if (!isset($_SESSION['user_id'])) { 
    header('Location: /library_system/public/login.php'); 
    exit; 
}

$id = (int) $_GET['id'];

/* fetch record safely */
$stmt = $conn->prepare("SELECT * FROM borrow_records WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
$rec = $stmt->get_result()->fetch_assoc();

if (!$rec) { 
    die('Not found or not allowed'); 
}

if ($rec['status'] === 'returned') { 
    header('Location: /library_system/user/my_books.php'); 
    exit; 
}

$conn->begin_transaction();

try {

    /* 1. UPDATE BORROW RECORD */
    $stmt1 = $conn->prepare("
        UPDATE borrow_records 
        SET status='returned', return_date=NOW() 
        WHERE id=?
    ");
    $stmt1->bind_param('i', $id);

    if (!$stmt1->execute()) {
        throw new Exception("Borrow update failed");
    }

    /* 2. UPDATE BOOK STOCK */
    $stmt2 = $conn->prepare("
        UPDATE books 
        SET available = available + 1 
        WHERE id = ?
    ");
    $stmt2->bind_param('i', $rec['book_id']);

    if (!$stmt2->execute()) {
        throw new Exception("Stock update failed");
    }

    /* 3. UPDATE LOG TABLE (✅ FIXED POSITION) */
    $stmt3 = $conn->prepare("
        UPDATE log_table 
        SET date_returned = NOW(), status='returned'
        WHERE user_id=? AND book_id=? AND status='borrowed'
    ");
    $stmt3->bind_param("ii", $_SESSION['user_id'], $rec['book_id']);

    if (!$stmt3->execute()) {
        throw new Exception("Log update failed");
    }

    $conn->commit();

    header('Location: /library_system/user/my_books.php');
    exit;

} catch (Exception $e) {
    $conn->rollback();
    die('Error: ' . $e->getMessage());
}
?>