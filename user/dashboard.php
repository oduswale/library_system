<?php
include(__DIR__.'/../config/database.php');
include(__DIR__.'/../includes/header.php');
include(__DIR__.'/../includes/navbar.php');
if (!isset($_SESSION['user_id'])) { header('Location: library_system/public/login.php'); exit; }


$userId = $_SESSION['user_id'];
$borrowed = $conn->query("SELECT COUNT(*) as c FROM borrow_records WHERE user_id=$userId AND status='borrowed'")->fetch_assoc()['c'];
?>
<div class="container py-4">
<h4>Your Dashboard</h4>
<p>Books currently borrowed: <strong><?= $borrowed ?></strong></p>
<a href="/library_system/user/browse.php" class="btn btn-primary">Browse Books</a>
<a href="/library_system/user/my_books.php" class="btn btn-outline-secondary">My Books</a>

</div>


<?php include(__DIR__.'/../includes/footer.php'); ?>