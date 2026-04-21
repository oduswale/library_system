<?php
session_start();
include(__DIR__.'/../config/database.php');
include(__DIR__.'/../includes/header.php');
include(__DIR__.'/../includes/navbar.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: /library_system/public/login.php');
    exit;
}

$q = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
$where = $q ? "WHERE title LIKE '%$q%' OR author LIKE '%$q%'" : '';

$books = $conn->query("SELECT * FROM books $where ORDER BY title ASC");
?>

<div class="container py-4">
<h4>Browse Books</h4>

<form method="GET" class="mb-3">
  <input type="search" name="q"
         value="<?= htmlspecialchars($q) ?>"
         class="form-control"
         placeholder="Search by title or author">
</form>

<div class="row">
<?php while($b = $books->fetch_assoc()): ?>
  <div class="col-12 col-sm-6 mb-3">
    <div class="card h-100">
      <div class="card-body">

        <h5><?= htmlspecialchars($b['title']) ?></h5>
        <p>
          By <?= htmlspecialchars($b['author']) ?><br>
          Available: <?= $b['available'] ?>
        </p>

        <?php if ($b['available'] > 0): ?>
          <form action="/library_system/actions/borrow_action.php" method="POST">
            <input type="hidden" name="book_id" value="<?= $b['id'] ?>">
            <button class="btn btn-primary btn-sm">Borrow</button>
          </form>
        <?php else: ?>
          <button class="btn btn-secondary btn-sm" disabled>Unavailable</button>
        <?php endif; ?>

      </div>
    </div>
  </div>
<?php endwhile; ?>
</div>
</div>

<?php include(__DIR__.'/../includes/footer.php'); ?>