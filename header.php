<?php
$current = basename($_SERVER['PHP_SELF']);
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  .active-tab {
    border-bottom: 4px solid orange;
  }
  .text-custom {
    color: rgba(44, 88, 146, 0.78) !important;
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color:rgb(135, 231, 255);">
  <div class="container">
    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav w-100 d-flex justify-content-between text-center">
        <li class="nav-item flex-fill">
          <a class="nav-link text-custom fs-5 fw-bold <?= ($current == 'index.php') ? 'active-tab' : '' ?>" href="index.php">Add Voucher</a>
        </li>
        <li class="nav-item flex-fill">
          <a class="nav-link text-custom fs-5 fw-bold <?= ($current == 'view_vouchers.php') ? 'active-tab' : '' ?>" href="view_vouchers.php">View Vouchers</a>
        </li>
        <li class="nav-item flex-fill">
          <a class="nav-link text-custom fs-5 fw-bold <?= ($current == 'add_company.php') ? 'active-tab' : '' ?>" href="add_company.php">Add Company</a>
        </li>
        <li class="nav-item flex-fill">
          <a class="nav-link text-custom fs-5 fw-bold <?= ($current == 'add_customer.php') ? 'active-tab' : '' ?>" href="add_customer.php">Add Customer</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<?php if (isset($_SESSION['user'])): ?>
  <div style="position:absolute; top:10px; right:20px;">
    <a href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal"
       class="btn btn-light rounded-circle d-flex align-items-center justify-content-center"
       style="width: 50px; height: 50px;">
      <i class="fa fa-user" style="font-size: 24px;"></i>
    </a>
  </div>
<?php endif; ?>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="post" action="change_password_ajax.php" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title w-100 text-center text-primary" id="changePasswordModalLabel">
          <?= $_SESSION['user']['fullName'] ?>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <p class="text-center text-secondary mb-3">Change Your Password</p>
        <div class="d-flex gap-2 align-items-center justify-content-center flex-wrap">
          <input type="password" name="current_password" class="form-control w-25" required placeholder="Current Password">
          <input type="password" name="new_password" class="form-control w-25" required placeholder="New Password">
          <button type="submit" class="btn btn-primary">Change</button>
        </div>
      </div>

      <div class="modal-footer d-flex justify-content-center">
        <a href="logout.php" class="btn btn-danger mt-2 px-4">Logout</a>
      </div>
    </form>
  </div>
</div>
