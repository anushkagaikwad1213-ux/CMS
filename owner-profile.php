<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header('Location: index.html');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Owner Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="profile-container">
      <h2>Owner Profile</h2>
      <div class="profile-info">
          <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
          <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['display_name']); ?></p>
      </div>

      <nav class="profile-nav">
          <ul>
              <li><a href="manage-task.php">Manage Tasks</a></li>
              <li><a href="logout.php">Logout</a></li>
          </ul>
      </nav>
  </div>
</body>
</html>
