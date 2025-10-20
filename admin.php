<?php
require 'auth.php'; // Optional: Restrict non-logged-in users
require 'db.php';   // DB connection

$message = "";

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Handle Add User
    if ($action === 'add_user') {
        $username = $_POST['username'] ?? '';
        $fullname = $_POST['fullname'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm'] ?? '';

        if ($password !== $confirm) {
            $message = "<div class='alert alert-danger'>Passwords do not match.</div>";
        } else {
            $hashedPassword = strtolower(bin2hex(md5($password, true)));
            $sql = "INSERT INTO users (userName, fullName, password) VALUES (?, ?, ?)";
            $params = [$username, $fullname, $hashedPassword];
            $stmt = sqlsrv_query($conn, $sql, $params);

            $message = $stmt
                ? "<div class='alert alert-success'>User inserted successfully.</div>"
                : "<div class='alert alert-danger'>Error inserting user.</div>";
        }
    }

    // Handle Password Update
    elseif ($action === 'update_password') {
        $userId = $_POST['user_id'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm'] ?? '';

        if ($password === $confirm && !empty($userId)) {
            $hashedPassword = strtolower(md5($password));
            $sql = "UPDATE users SET password = ? WHERE userId = ?";
            $params = [$hashedPassword, $userId];
            $stmt = sqlsrv_query($conn, $sql, $params);

            $message = $stmt
                ? "<div class='alert alert-success'>Password updated successfully.</div>"
                : "<div class='alert alert-danger'>Error updating password.</div>";
        } else {
            $message = "<div class='alert alert-warning'>Password mismatch or user not selected.</div>";
        }
    }
}

// Load all users
$users = [];
$sql = "SELECT userId, fullName FROM users";
$result = sqlsrv_query($conn, $sql);
while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
    $users[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex justify-content-between p-4 container mt-5">
    <!-- Left Column -->
    <div class="w-50 pr-2 container">
        <h2 class="mb-4">Add New User</h2>
        <?= $message ?>
        <form method="POST" class="bg-white p-4 rounded shadow">
            <input type="hidden" name="action" value="add_user">
            <div class="mb-3">
                <label class="form-label">User Name</label>
                <input type="text" name="username" class="form-control" required/>
            </div>
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="fullname" class="form-control" required/>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required/>
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm" class="form-control" required/>
            </div>
            <button type="submit" class="btn btn-primary w-100">Add User</button>
        </form>
    </div>

    <!-- Right Column -->
    <div class="w-50 pl-2 container">
        <h2 class="mb-4">Update User Password</h2>

        <form method="POST" class="bg-white p-4 rounded shadow">
            <input type="hidden" name="action" value="update_password">
            <div class="mb-3">
                <label class="form-label">User</label>
                <select name="user_id" class="form-control" required>
                    <option value="">-- Select User --</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= $user['userId'] ?>"><?= htmlspecialchars($user['fullName']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" required/>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm" class="form-control" required/>
            </div>

            <button type="submit" class="btn btn-primary w-100">Update Password</button>
        </form>
    </div>
</div>
</body>
</html>
