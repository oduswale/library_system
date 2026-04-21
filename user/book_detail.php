<?php
include(__DIR__.'/../config/database.php');
include(__DIR__.'/../includes/header.php');
include(__DIR__.'/../includes/navbar.php');

if (!isset($_SESSION['user_id'])) {
  header('Location: /library_system/public/login.php');
  exit;
}

$id = (int)$_GET['id'];
$book = $conn->query("SELECT * FROM books WHERE id=$id")->fetch_assoc();

if (!$book) die('Book not found');
?>

<div class="container py-4">
  <h3><?= htmlspecialchars($book['title']) ?></h3>
  <p><strong>Author:</strong> <?= htmlspecialchars($book['author']) ?></p>
  <p><strong>Available:</strong> <?= $book['available'] ?></p>

  <a href="/library_system/user/browse.php" class="btn btn-secondary">
    Back to Browse
  </a>
</div>

<?php include(__DIR__.'/../includes/footer.php'); ?>
