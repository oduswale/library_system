<?php
include(__DIR__.'/../config/database.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_POST['book_id'])) {
        die("Book ID missing.");
    }

    $book_id = (int)$_POST['book_id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $course_id = (int)$_POST['course_id'];
    $quantity = (int)$_POST['quantity'];

    $stmt = $conn->prepare("UPDATE books SET title=?, author=?, course_id=?, quantity=? WHERE id=?");
    $stmt->bind_param("ssiii", $title, $author, $course_id, $quantity, $book_id);

    if ($stmt->execute()) {
        header("Location: ../library_system/admin/manage_books.php");
        exit;
    } else {
        echo "Update failed.";
    }
}
?>