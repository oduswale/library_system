<?php
include(__DIR__ . '/../includes/header.php');
include(__DIR__ . '/../includes/navbar.php');
?>

<div class="container mt-5 col-12 col-sm-10 col-md-6 col-lg-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="card-title">Register</h5>
      <form action="/library_system/actions/register_action.php" method="POST">
        <div class="mb-3"><input class="form-control" type="text" name="name" placeholder="Full name" required></div>
        <div class="mb-3"><input class="form-control" type="email" name="email" placeholder="Email" required></div>
        <div class="mb-3"><input class="form-control" type="password" name="password" placeholder="Password" required></div>
        <button class="btn btn-success w-100">Create account</button>
      </form>
    </div>
  </div>
</div>

<?php include(__DIR__ . '/../includes/footer.php'); ?>  
