<?php
require_once "config.php";
session_start();

// Check if user is logged in (Twitter OAuth flow should set this)
if (!isset($_SESSION['user_id'])) {
    die("❌ Please <a href='login.php'>login with Twitter</a> first.");
}

$user_id = $_SESSION['user_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $task_text = trim($_POST['task_text']);
    $deadline  = $_POST['deadline'];

    if (!empty($task_text) && !empty($deadline)) {
        $stmt = $pdo->prepare("INSERT INTO tasks (user_id, task_text, deadline) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $task_text, $deadline]);
        echo "<p style='color:green'>✅ Task added successfully!</p>";
    } else {
        echo "<p style='color:red'>❌ Please fill all fields.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Task</title>
</head>
<body>
    <h1>Add a New Task</h1>
    <form method="POST">
        <label>Task:</label><br>
        <textarea name="task_text" rows="3" cols="40" required></textarea><br><br>

        <label>Deadline:</label><br>
        <input type="datetime-local" name="deadline" required><br><br>

        <button type="submit">Add Task</button>
    </form>
    <br>
    <a href="view_tasks.php">📋 View My Tasks</a>
</body>
</html>
