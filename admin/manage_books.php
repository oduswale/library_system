  <?php
  include(__DIR__.'/../config/database.php');
  include(__DIR__.'/../includes/header.php');
  include(__DIR__.'/../includes/navbar.php');
  if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header('Location: /library_system/public/login.php'); exit; }

  $books = $conn->query('SELECT * FROM books ORDER BY created_at DESC');
  ?>
  <div class="container py-4">
    <h4>All Books</h4>
    <table class="table table-striped table-sm">
      <thead><tr><th>#</th><th>Title</th><th>Author</th><th>Available</th><th>Actions</th></tr></thead>
      <tbody>
        <?php while($b = $books->fetch_assoc()): ?>
          <tr>
            <td><?= $b['id'] ?></td>
            <td><?= htmlspecialchars($b['title']) ?></td>
            <td><?= htmlspecialchars($b['author']) ?></td>
            <td><?= $b['available'] ?>/<?= $b['quantity'] ?></td>
            <td>
            <a href="/library_system/admin/add_books.php?edit=<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <a href="/library_system/actions/delete_book_action.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <?php include(__DIR__.'/../includes/footer.php'); ?>