<?php
require_once "config.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    die("❌ Please <a href='login.php'>login with Twitter</a> first.");
}

$user_id = $_SESSION['user_id'];

// Fetch tasks for logged-in user
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY deadline ASC");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Tasks</title>
</head>
<body>
    <h1>Welcome to Meme TODO ✅</h1>
    <p>Hello, you’re logged in with Twitter. Below are your tasks:</p>

    <?php if (count($tasks) > 0): ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Task</th>
                <th>Deadline</th>
                <th>Status</th>
            </tr>
            <?php foreach ($tasks as $task): ?>
            <tr>
                <td><?= htmlspecialchars($task['task_text']) ?></td>
                <td><?= htmlspecialchars($task['deadline']) ?></td>
                <td><?= htmlspecialchars($task['status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>📭 No tasks yet. Add one below!</p>
    <?php endif; ?>

    <br>
    <a href="add_task.php">➕ Add New Task</a>
</body>
</html>
