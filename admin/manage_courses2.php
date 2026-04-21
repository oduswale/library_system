<?php
include(__DIR__.'/../config/database.php');
include(__DIR__.'/../includes/header.php');
include(__DIR__.'/../includes/navbar.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /library_system/public/login.php');
    exit;
}

$users = $conn->query('SELECT id, course_name,  created_at FROM courses ORDER BY created_at DESC');
?>

<div class="container py-4">
    <h4>All Courses</h4>
    <table class="table table-striped table-sm">
        <thead>
            <tr>
               <th>#</th>
                <th>Course Name</th>
                
                <th>Registered</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($u = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['course_name']) ?></td>
                
                
                <td><?= $u['created_at'] ?></td>
                <td>
                    
                        <a href="/library_system/actions/delete_user_action.php?id=<?= $u['id'] ?>"
   class="btn btn-sm btn-outline-danger"
   onclick="return confirm('Delete this course?')">
   Delete
</a>
                    
                        <span class="text-muted">—</span>
                    
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include(__DIR__.'/../includes/footer.php'); ?>

