<?php
include(__DIR__ . '/../config/database.php');
session_start();

// User must be logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: /library_system/public/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$book_id = intval($_POST['book_id']);

// Check if the book exists and is available
$check = $conn->prepare("SELECT title, available FROM books WHERE id = ?");
$check->bind_param("i", $book_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    die("❌ Error: Book not found.");
}

$book = $result->fetch_assoc();

if ($book['available'] < 1) {
    die("❌ Sorry, this book is currently unavailable.");
}

// Reduce available count
$new_available = $book['available'] - 1;

$update = $conn->prepare("UPDATE books SET available = ? WHERE id = ?");
$update->bind_param("ii", $new_available, $book_id);

// Insert borrow record
$borrow = $conn->prepare("
    INSERT INTO borrow_records (user_id, book_id, borrow_date, status) 
    VALUES (?, ?, NOW(), 'borrowed')
");
$borrow->bind_param("ii", $user_id, $book_id);

// Execute updates
if ($update->execute() && $borrow->execute()) {
    echo "✅ You have successfully borrowed: <strong>" . $book['title'] . "</strong>";
    echo "<br><a href='/u
