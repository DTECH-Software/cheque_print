<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user']['id'])) {
    die('User not logged in.');
}

$userId = $_SESSION['user']['id'] ?? null;
$currentPassword = $_POST['current_password'] ?? '';
$newPassword = $_POST['new_password'] ?? '';

if (!$currentPassword || !$newPassword) {
    die('Missing data.');
}

// Step 1: Get hashed password from DB using sqlsrv_prepare and sqlsrv_execute
$sql = "SELECT password FROM users WHERE userId = ?";
$params = [$userId];
$stmt = sqlsrv_prepare($conn, $sql, $params);

if (!$stmt) {
    die(print_r(sqlsrv_errors(), true));
}

if (!sqlsrv_execute($stmt)) {
    die(print_r(sqlsrv_errors(), true));
}

$hashedPassword = null;
if (sqlsrv_fetch($stmt)) {
    $hashedPassword = sqlsrv_get_field($stmt, 0);
}
sqlsrv_free_stmt($stmt);

if (!$hashedPassword) {
    die('User not found.');
}

// Step 2: Check current password (your DB stores MD5 in lowercase)
if (strtolower(md5($currentPassword)) !== strtolower($hashedPassword)) {
    die('Incorrect current password.');
}

// Step 3: Hash new password (with MD5 as per your system) and update
$newHashedPassword = strtolower(md5($newPassword));

$sqlUpdate = "UPDATE users SET password = ? WHERE userId = ?";
$paramsUpdate = [$newHashedPassword, $userId];
$stmtUpdate = sqlsrv_prepare($conn, $sqlUpdate, $paramsUpdate);

if (!$stmtUpdate) {
    die(print_r(sqlsrv_errors(), true));
}

if (!sqlsrv_execute($stmtUpdate)) {
    die(print_r(sqlsrv_errors(), true));
}

sqlsrv_free_stmt($stmtUpdate);

echo 'Password changed successfully.';
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;

?>
