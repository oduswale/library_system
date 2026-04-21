<?php
include(__DIR__.'/../config/database.php');
session_start();

$book_id = (int)$_GET['id'];  // GET from URL

$result = $conn->query("SELECT * FROM books WHERE id=$book_id");
$book = $result->fetch_assoc();
?>

<form action="../actions/edit_book_action.php" method="POST">

    <!-- THIS MUST BE HERE -->
    <input type="hidden" name="book_id" value="<?php echo $book_id; ?>">

    <input type="text" name="title" value="<?php echo $book['title']; ?>">
    <input type="text" name="author" value="<?php echo $book['author']; ?>">
    <input type="text" name="category" value="<?php echo $book['category']; ?>">
    <input type="number" name="quantity" value="<?php echo $book['quantity']; ?>">

    <button type="submit">Update</button>
</form>

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /library_system/public/login.php');
    exit;
}

$book_id = (int)$_POST['book_id'];
$title = $conn->real_escape_string($_POST['title']);
$author = $conn->real_escape_string($_POST['author']);
$category = $conn->real_escape_string($_POST['category']);
$quantity = (int)$_POST['quantity'];

// Fetch current available
$current = $conn->query("SELECT available, quantity FROM books WHERE id=$book_id")->fetch_assoc();
if (!$current) die('Book not found');

// Adjust available if quantity changed
$available = $current['available'] + ($quantity - $current['quantity']);
if ($available < 0) $available = 0;

$stmt = $conn->prepare('UPDATE books SET title=?, author=?, category=?, quantity=?, available=? WHERE id=?');
$stmt->bind_param('sssiii', $title, $author, $category, $quantity, $available, $book_id);
if ($stmt->execute()) {
    header('Location: /library_system/admin/manage_books.php');
    exit;
} else {
    die('Error: ' . $conn->error);
}
