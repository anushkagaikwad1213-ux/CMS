<?php
// login.php
session_start();
require 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$role = $_POST['role'] ?? '';
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    die('Please fill in all fields. <a href="index.html">Back</a>');
}

$stmt = $mysqli->prepare("SELECT id, display_name, password, role FROM users WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();

if (!$user) {
    die('User not found. <a href="index.html">Back</a>');
}

if (!password_verify($password, $user['password'])) {
    die('Invalid password. <a href="index.html">Back</a>');
}

// role check
if ($role !== $user['role']) {
    die('Selected role does not match user role. <a href="index.html">Back</a>');
}

// store session
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $username;
$_SESSION['display_name'] = $user['display_name'];
$_SESSION['role'] = $user['role'];

if ($user['role'] === 'owner') {
    header('Location: owner-profile.php');
    exit;
} else {
    // employee — redirect to employee page by id
    header('Location: employee.php?id=' . $user['id']);
    exit;
}