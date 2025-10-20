<?php

require 'auth.php';
require_once 'db.php';


// Handle form submission to insert new company
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['company_code'] ?? '';
    $name = $_POST['company_name'] ?? '';
    $address = $_POST['address'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $email = $_POST['email'] ?? '';
    $registration = $_POST['registration'] ?? '';

    // Prepare insert statement
    $sql = "INSERT INTO companies (company_code, company_name, address, contact, email, registration) VALUES (?, ?, ?, ?, ?, ?)";
    $params = [$code, $name, $address, $contact, $email, $registration];

    $stmt = sqlsrv_prepare($conn, $sql, $params);
    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if (!sqlsrv_execute($stmt)) {
        die(print_r(sqlsrv_errors(), true));
    }

    // Optional: redirect after insert to avoid resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $sql = "DELETE FROM companies WHERE id = ?";
    $stmt = sqlsrv_prepare($conn, $sql, [$id]);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    if (!sqlsrv_execute($stmt)) {
        die(print_r(sqlsrv_errors(), true));
    }

    // Redirect after delete
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Fetch all companies
$companies = sqlsrv_query($conn, "SELECT * FROM companies ORDER BY id ASC");
if ($companies === false) {
    die(print_r(sqlsrv_errors(), true));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Company Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<?php include 'header.php'; ?>

<div class="container mt-2">
  <br><br>
  <form method="POST" action="">
    <div class="mb-3 row">
      <label for="company_code" class="col-sm-2 col-form-label fw-bold">Company Code:</label>
      <div class="col-sm-4">
        <input type="text" name="company_code" id="company_code" class="form-control form-control-sm" required />
      </div>
    </div>

    <div class="mb-3 row">
      <label for="company_name" class="col-sm-2 col-form-label fw-bold">Company Name:</label>
      <div class="col-sm-4">
        <input type="text" name="company_name" id="company_name" class="form-control form-control-sm" required />
      </div>
    </div>

    <div class="mb-3 row">
      <label for="address" class="col-sm-2 col-form-label fw-bold">Address:</label>
      <div class="col-sm-4">
        <input type="text" name="address" id="address" class="form-control form-control-sm" required />
      </div>
    </div>

    <div class="mb-3 row">
      <label for="contact" class="col-sm-2 col-form-label fw-bold">Contact No:</label>
      <div class="col-sm-4">
        <input type="text" name="contact" id="contact" class="form-control form-control-sm" required />
      </div>
    </div>

    <div class="mb-3 row">
      <label for="email" class="col-sm-2 col-form-label fw-bold">Email:</label>
      <div class="col-sm-4">
        <input type="email" name="email" id="email" class="form-control form-control-sm" required />
      </div>
    </div>

    <div class="mb-3 row">
      <label for="registration" class="col-sm-2 col-form-label fw-bold">Registration No:</label>
      <div class="col-sm-4">
        <input type="text" name="registration" id="registration" class="form-control form-control-sm" required />
      </div>
      <div class="col-sm-2">
        <button type="submit" class="btn btn-primary">Add</button>
      </div>
    </div>
  </form>
  <br>
  <hr />

  <h5>Company List</h5>
  <table class="table table-bordered table-sm">
    <thead>
      <tr>
        <th>#</th>
        <th>Code</th>
        <th>Name</th>
        <th>Address</th>
        <th>Contact</th>
        <th>Email</th>
        <th>Registration No</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (sqlsrv_has_rows($companies)): ?>
        <?php while ($row = sqlsrv_fetch_array($companies, SQLSRV_FETCH_ASSOC)): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['company_code']) ?></td>
            <td><?= htmlspecialchars($row['company_name']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= htmlspecialchars($row['contact']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['registration']) ?></td>
            <td>
              <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Remove this entry?')">Remove</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="8" class="text-center">No data available</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
