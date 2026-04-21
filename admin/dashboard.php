<?php
include(__DIR__.'/../config/database.php');
include(__DIR__.'/../includes/header.php');
include(__DIR__.'/../includes/navbar.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header('Location:/library_system/public/login.php');
  exit;
}

// stats
$books = $conn->query('SELECT COUNT(*) as c FROM books')->fetch_assoc()['c'];
$users = $conn->query('SELECT COUNT(*) as c FROM users')->fetch_assoc()['c'];
$borrowed = $conn->query("SELECT COUNT(*) as c FROM borrow_records WHERE status='borrowed'")->fetch_assoc()['c'];

$courses = $conn->query('SELECT COUNT(*) as c FROM courses')->fetch_assoc()['c'];
$list = $conn->query('SELECT * FROM courses');
?>

<div class="container py-4">
  <h3>Admin Dashboard</h3>
  <div class="row g-3">
    <div class="col-12 col-md-4"><div class="card p-3">Books<br><strong><?= $books ?></strong></div></div>
    <div class="col-12 col-md-4"><div class="card p-3">Users<br><strong><?= $users ?></strong></div></div>
    <div class="col-12 col-md-4"><div class="card p-3">Currently Borrowed<br><strong><?= $borrowed ?></strong></div></div>
  </div>

  <hr>
  <a href="/library_system/admin/add_books.php" class="btn btn-success">Add Book</a>
  <a href="/library_system/admin/manage_books.php" class="btn btn-outline-secondary">Manage Books</a>
</div>

<div class="container py-4">
  <h3>Courses</h3>
  <div class="row g-3">
    
    <div class="col-12 col-md-4">
      <div class="card p-3">
        Courses<br>
        <strong><?= $courses ?></strong>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="card p-3">
        List Of Courses<br>
        <ul style="text-align:left; padding-left:15px;">
          <?php while($row = $list->fetch_assoc()): ?>
            <li><?= $row['course_name'] ?></li>
          <?php endwhile; ?>
        </ul>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="card p-3">
        Currently Borrowed<br>
        <strong><?= $borrowed ?></strong>
      </div>
    </div>

  </div>

  <hr>
  <a href="/library_system/admin/add_courses.php" class="btn btn-success">Add Courses</a>
  <a href="/library_system/admin/manage_courses.php" class="btn btn-outline-secondary">Manage Courses</a>
</div>

<div class="container py-4">
  <h3>Admin Tools</h3>
  <a href="/library_system/admin/log_dashboard.php" class="btn btn-dark">
    📊 Log Dashboard
  </a>
</div>

<div class="container py-4">
  <h3>Admin Tools</h3>
  <a href="/library_system/admin/analytics_dashboard.php" class="btn btn-dark">
    📊 Analytics Dashboard
  </a>
</div>

<?php include(__DIR__.'/../includes/footer.php'); ?>