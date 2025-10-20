<?php
// DB connection
require 'auth.php';
require_once 'db.php';


// Insert logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = $_POST['customer_code'];
    $name = $_POST['customer_name'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];

    $tsql = "INSERT INTO customers (customer_code, customer_name, address, contact, email) VALUES (?, ?, ?, ?, ?)";
    $params = [$code, $name, $address, $contact, $email];
    $stmt = sqlsrv_prepare($conn, $tsql, $params);
    sqlsrv_execute($stmt);
}

// Delete logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $tsql = "DELETE FROM customers WHERE id = ?";
    $params = [$id];
    $stmt = sqlsrv_prepare($conn, $tsql, $params);
    sqlsrv_execute($stmt);
}

// Fetch customers in ascending order of ID
$customers = sqlsrv_query($conn, "SELECT * FROM customers ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<?php include 'header.php'; ?>

<div class="container mt-5">
  <form method="POST" action="">
    <div class="row align-items-center mb-3">
      <label for="customer_code" class="col-sm-2 col-form-label fw-bold">Customer Code:</label>
      <div class="col-sm-4">
        <input type="text" name="customer_code" class="form-control form-control-sm" required>
      </div>
    </div>

    <div class="row align-items-center mb-3">
      <label for="customer_name" class="col-sm-2 col-form-label fw-bold">Customer Name:</label>
      <div class="col-sm-4">
        <input type="text" name="customer_name" class="form-control form-control-sm" required>
      </div>
    </div>

    <div class="row align-items-center mb-3">
      <label for="address" class="col-sm-2 col-form-label fw-bold">Address:</label>
      <div class="col-sm-4">
        <input type="text" name="address" class="form-control form-control-sm" required>
      </div>
    </div>

    <div class="row align-items-center mb-3">
      <label for="contact" class="col-sm-2 col-form-label fw-bold">Contact No:</label>
      <div class="col-sm-4">
        <input type="text" name="contact" class="form-control form-control-sm" required>
      </div>
    </div>

    <div class="row align-items-center mb-3">
      <label for="email" class="col-sm-2 col-form-label fw-bold">Email:</label>
      <div class="col-sm-4">
        <input type="email" name="email" class="form-control form-control-sm" required>
      </div>
      <div class="col-sm-4">
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </div>
  </form>

  <br><hr>

  <h5>Customer List</h5>
  <table class="table table-bordered table-sm">
    <thead>
      <tr>
        <th>ID</th>
        <th>Code</th>
        <th>Name</th>
        <th>Address</th>
        <th>Contact</th>
        <th>Email</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (sqlsrv_has_rows($customers)): ?>
        <?php while ($row = sqlsrv_fetch_array($customers, SQLSRV_FETCH_ASSOC)): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['customer_code']) ?></td>
            <td><?= htmlspecialchars($row['customer_name']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= htmlspecialchars($row['contact']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td>
              <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Remove this entry?')">Remove</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center">No data available</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
