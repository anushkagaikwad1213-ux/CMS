<?php
session_start();
require 'db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header('Location: index.html');
    exit;
}

// Handle POST actions: add task, update status, delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $employee_id = intval($_POST['employee_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($employee_id && $title) {
            $stmt = $mysqli->prepare("INSERT INTO tasks (employee_id, title, description, assigned_by) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('issi', $employee_id, $title, $description, $_SESSION['user_id']);
            $stmt->execute();
            $stmt->close();
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
        $task_id = intval($_POST['task_id'] ?? 0);
        $status = $_POST['status'] ?? 'Pending';
        $stmt = $mysqli->prepare("UPDATE tasks SET status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param('si', $status, $task_id);
        $stmt->execute();
        $stmt->close();
    }

    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $task_id = intval($_POST['task_id'] ?? 0);
        $stmt = $mysqli->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->bind_param('i', $task_id);
        $stmt->execute();
        $stmt->close();
    }

    // redirect to avoid repost
    header('Location: manage-task.php');
    exit;
}

// Fetch employees
$employees = [];
$res = $mysqli->query("SELECT id, display_name, username FROM users WHERE role='employee' ORDER BY display_name");
while ($r = $res->fetch_assoc()) {
    $employees[] = $r;
}
$res->free();

// Fetch tasks
$tasks = [];
$res = $mysqli->query("SELECT t.id, t.title, t.description, t.status, t.assigned_at, u.display_name AS employee_name FROM tasks t JOIN users u ON t.employee_id = u.id ORDER BY t.assigned_at DESC");
while ($r = $res->fetch_assoc()) {
    $tasks[] = $r;
}
$res->free();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Manage Tasks</title>
    <link rel="stylesheet" href="taskstyle.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h2>Manage Tasks</h2>
      <a href="owner-profile.php">Back to Profile</a> | <a href="logout.php">Logout</a>
    </div>

    <section class="assign">
      <h3>Assign New Task</h3>
      <form method="post" action="manage-task.php">
        <input type="hidden" name="action" value="add">
        <label>Employee:</label>
        <select name="employee_id" required>
          <option value="">-- Select Employee --</option>
          <?php foreach ($employees as $emp): ?>
            <option value="<?php echo $emp['id']; ?>"><?php echo htmlspecialchars($emp['display_name']); ?></option>
          <?php endforeach; ?>
        </select>
        <label>Title:</label>
        <input type="text" name="title" required>
        <label>Description (optional):</label>
        <textarea name="description"></textarea>
        <button type="submit">Assign Task</button>
      </form>
    </section>

    <section class="tasks">
      <h3>All Tasks</h3>
      <table>
        <thead>
          <tr><th>ID</th><th>Employee</th><th>Title</th><th>Status</th><th>Assigned At</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php if (count($tasks) === 0): ?>
            <tr><td colspan="6">No tasks yet.</td></tr>
          <?php else: ?>
            <?php foreach ($tasks as $t): ?>
              <tr>
                <td><?php echo $t['id']; ?></td>
                <td><?php echo htmlspecialchars($t['employee_name']); ?></td>
                <td><?php echo htmlspecialchars($t['title']); ?><?php if($t['description']): ?><div class="desc"><?php echo nl2br(htmlspecialchars($t['description'])); ?></div><?php endif; ?></td>
                <td><?php echo $t['status']; ?></td>
                <td><?php echo $t['assigned_at']; ?></td>
                <td>
                  <form method="post" style="display:inline">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="task_id" value="<?php echo $t['id']; ?>">
                    <select name="status">
                      <option value="Pending" <?php if($t['status']=='Pending') echo 'selected'; ?>>Pending</option>
                      <option value="In Progress" <?php if($t['status']=='In Progress') echo 'selected'; ?>>In Progress</option>
                      <option value="Completed" <?php if($t['status']=='Completed') echo 'selected'; ?>>Completed</option>
                    </select>
                    <button type="submit">Update</button>
                  </form>
                  <form method="post" style="display:inline" onsubmit="return confirm('Delete this task?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="task_id" value="<?php echo $t['id']; ?>">
                    <button type="submit">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </section>
  </div>
</body>
</html>