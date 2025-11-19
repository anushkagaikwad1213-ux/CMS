<?php
session_start();
require 'db_connect.php';

$id = intval($_GET['id'] ?? 0);

// If the logged-in user is employee, ensure they can only view their own profile
if (!isset($_SESSION['user_id'])) {
    header('Location: index.html'); exit;
}
if ($_SESSION['role'] === 'employee' && $_SESSION['user_id'] !== $id) {
    die('Access denied.');
}

// Fetch employee info
$stmt = $mysqli->prepare("SELECT id, username, display_name, email FROM users WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();
if (!$user) die('Employee not found.');

// Fetch tasks for this employee
$stmt = $mysqli->prepare("SELECT id, title, description, status, assigned_at, updated_at FROM tasks WHERE employee_id = ? ORDER BY assigned_at DESC");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$tasks = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Employee Profile - <?php echo htmlspecialchars($user['display_name']); ?></title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="profile-container">
    <h2>Employee Profile</h2>
    <div class="profile-info">
      <p><strong>Name:</strong> <?php echo htmlspecialchars($user['display_name']); ?></p>
      <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    </div>

    <div class="task-section">
      <h3>Your Tasks</h3>
      <?php if (count($tasks) === 0): ?>
        <p>No tasks assigned yet.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr><th>ID</th><th>Title</th><th>Description</th><th>Status</th><th>Assigned At</th><th>Updated At</th></tr>
          </thead>
          <tbody>
            <?php foreach ($tasks as $t): ?>
              <tr>
                <td><?php echo $t['id']; ?></td>
                <td><?php echo htmlspecialchars($t['title']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($t['description'])); ?></td>
                <td><?php echo $t['status']; ?></td>
                <td><?php echo $t['assigned_at']; ?></td>
                <td><?php echo $t['updated_at'] ?? '-'; ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>

    <nav class="profile-nav">
      <ul>
        <?php if ($_SESSION['role'] === 'owner'): ?>
          <li><a href="manage-task.php">Manage Tasks</a></li>
        <?php endif; ?>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </div>
</body>
</html>