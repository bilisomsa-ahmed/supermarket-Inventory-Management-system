<?php
require_once __DIR__ . '/../../includes/auth.php';

$user = requireRole('manager');
$csrfToken = getCsrfToken();

$pageTitle = 'User Management';
$activeNav = 'users';
$pageScripts = ['assets/js/users.js'];

require_once __DIR__ . '/../../includes/header.php';
?>



<div class="container mt-4 mb-5">

  <!-- Create user form -->
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
      <div class="card shadow border-0">
        <div class="card-header bg-primary text-white py-3">
          <h4 class="mb-0">Create New User</h4>
        </div>

        <div class="card-body p-4">

          <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success" role="alert">
              <?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8') ?>
            </div>
            <?php unset($_SESSION['success']); ?>
          <?php endif; ?>

          <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger" role="alert">
              <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
            </div>
            <?php unset($_SESSION['error']); ?>
          <?php endif; ?>

          <form action="../../api/users/create.php" method="POST" id="userForm"
            data-check-username="../../api/users/check-username.php">

            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <!-- Full name -->
            <div class="mb-3">
              <label for="fullname" class="form-label">
                Full Name
              </label>
              <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Enter full name"
                minlength="3" maxlength="100" required>
              <small id="fullnameMessage"></small>
            </div>

            <!-- Username -->
            <div class="mb-3">
              <label for="username" class="form-label">
                Username
              </label>
              <input type="text" class="form-control" id="username" name="username" placeholder="Enter username"
                minlength="4" maxlength="50" required>
              <small id="usernameMessage"></small>
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label for="password" class="form-label">
                Password
              </label>
              <input type="password" class="form-control" id="password" name="password" placeholder="Enter password"
                autocomplete="new-password" minlength="8" required>
              <small id="passwordMessage"></small>
            </div>

            <!-- Role -->
            <div class="mb-4">
              <label for="role" class="form-label">
                User Role
              </label>
              <select class="form-select" id="role" name="role" required>
                <option value="" selected disabled>
                  Select user role
                </option>
                <option value="manager">Manager</option>
                <option value="storekeeper">Storekeeper</option>
              </select>
              <small id="roleMessage"></small>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                Create User
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>

  <!-- Registered users -->
  <h3 class="mt-5">Registered Users</h3>

  <div class="table-responsive">
    <table class="table table-bordered table-striped mt-3">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Full Name</th>
          <th>Username</th>
          <th>Role</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php require __DIR__ . '/../../api/users/list.php'; ?>
      </tbody>
    </table>
  </div>

</div>

<?php
require_once __DIR__ . '/../../includes/footer.php';
?>