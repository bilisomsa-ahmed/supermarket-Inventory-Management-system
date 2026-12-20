<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>User Management</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/styles.css">
</head>

<body class="bg-light">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-7 col-lg-6">
        <div class="card shadow border-0">
          <div class="card-header bg-primary text-white py-3">
            <h4 class="mb-0">Create New User</h4>
          </div>
          <div class="card-body p-4">
            <?php if (isset($_SESSION['success'])): ?>

              <div class="alert alert-success alert-dismissible fade show" role="alert">

                <?php
                echo htmlspecialchars($_SESSION['success']);
                unset($_SESSION['success']);
                ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

              </div>

            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>

              <div class="alert alert-danger alert-dismissible fade show" role="alert">

                <?php
                echo htmlspecialchars($_SESSION['error']);
                unset($_SESSION['error']);
                ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

              </div>

            <?php endif; ?>
            <form action="../../api/users/create.php" method="POST" id="userForm"
              data-check-username="../../api/users/check-username.php">
              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
              <!-- Full Name -->
              <div class="mb-3">
                <label for="fullname" class="form-label">
                  Full Name
                </label>

                <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Enter full name">
                <small id="fullnameMessage"></small>
              </div>

              <!-- Username -->
              <div class="mb-3">
                <label for="username" class="form-label">
                  Username
                </label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Enter username">
                <small id="usernameMessage"></small>
              </div>

              <!-- Password -->
              <div class="mb-3">
                <label for="password" class="form-label">
                  Password
                </label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter password">
                <small id="passwordMessage"></small>
              </div>

              <!-- Role -->
              <div class="mb-4">
                <label for="role" class="form-label">
                  User Role
                </label>
                <select class="form-select" id="role" name="role">
                  <option value="" selected disabled>
                    Select user role
                  </option>
                  <option value="manager">Manager</option>
                  <option value="storekeeper">Storekeeper</option>
                </select>
                <small id="roleMessage"></small>
              </div>

              <!-- Submit Button -->
              <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                  Create User
                </button>
              </div>

            </form>
          </div>

        </div>
      </div>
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
            <?php include "../../api/users/list.php"; ?>
          </tbody>

        </table>
      </div>
    </div>
  </div>

  <!-- Bootstrap JavaScript -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../../assets/js/script.js"></script>
</body>

</html>