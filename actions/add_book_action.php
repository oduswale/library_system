<?php
session_start();
include(__DIR__.'/../config/database.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /library_system/public/login.php');
    exit;
}

$title = $_POST['title'];
$author = $_POST['author'];
$course_id = (int)$_POST['course_id'];
$quantity = (int)$_POST['quantity'];
$available = $quantity;

$file_name = null;

/* FILE UPLOAD */
if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
    $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));

    if ($ext !== 'pdf') {
        die("Only PDF files are allowed.");
    }

    $file_name = time() . "_" . basename($_FILES['file']['name']);
    $upload_folder = __DIR__ . '/../uploads/';
    $upload_path = $upload_folder . $file_name;

    if (!move_uploaded_file($_FILES['file']['tmp_name'], $upload_path)) {
        die("Failed to upload file.");
    }
}

/* INSERT */
$stmt = $conn->prepare("
    INSERT INTO books (title, author, course_id, quantity, available, file_path)
    VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("ssiiis", $title, $author, $course_id, $quantity, $available, $file_name);
$stmt->execute();

header("Location: /library_system/admin/manage_books.php");
exit;