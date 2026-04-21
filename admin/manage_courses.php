  <?php
  include(__DIR__.'/../config/database.php');
  include(__DIR__.'/../includes/header.php');
  include(__DIR__.'/../includes/navbar.php');
  if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { header('Location: /library_system/public/login.php'); exit; }

  $books = $conn->query('SELECT * FROM courses order by created_at DESC');
  ?>
  <div class="container py-4">
    <h4>All Courses</h4>
    <table class="table table-striped table-sm">
      <thead><tr><th>#</th><th>Course Name</th><th>created_at</th><th>Actions</th></tr></thead>
      <tbody>
        <?php while($b = $books->fetch_assoc()): ?>
          <tr>
            <td><?= $b['id'] ?></td>
            <td><?= htmlspecialchars($b['course_name']) ?></td>
            <td><?= htmlspecialchars($b['created_at']) ?></td>
            
            <td>
            <a href="/library_system/admin/add_courses.php?edit=<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <a href="/library_system/actions/delete_course_action.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <?php include(__DIR__.'/../includes/footer.php'); ?>