<?php include(__DIR__ . '/../includes/header.php');
include(__DIR__ . '/../includes/navbar.php'); ?>


<div class="container mt-5 col-12 col-sm-8 col-md-6 col-lg-4">
<div class="card shadow-sm">
<div class="card-body">
<h5 class="card-title">Login</h5>
<form action="../actions/login_action.php" method="POST">
<div class="mb-3"><input class="form-control" type="email" name="email" placeholder="Email" required></div>
<div class="mb-3"><input class="form-control" type="password" name="password" placeholder="Password" required></div>
<button class="btn btn-primary w-100">Login</button>
</form>
</div>
</div>
</div>


<?php include(__DIR__ . '/../includes/footer.php'); ?>