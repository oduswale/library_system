<?php
include(__DIR__.'/../config/database.php');
include(__DIR__.'/../includes/header.php');
include(__DIR__.'/../includes/navbar.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /library_system/public/login.php');
    exit;
}

$users = $conn->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC');
?>

<div class="container py-4">
    <h4>All Users</h4>
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Registered</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($u = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= $u['role'] ?></td>
                <td><?= $u['created_at'] ?></td>
                <td>
                    <?php if ($u['role'] !== 'admin'): ?>
                        <a href="/library_system/actions/delete_user_action.php?id=<?= $u['id'] ?>"
   class="btn btn-sm btn-outline-danger"
   onclick="return confirm('Delete this user?')">
   Delete
</a>
                    <?php else: ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include(__DIR__.'/../includes/footer.php'); ?>

