<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM tasks WHERE id=$id");
$task = $result->fetch_assoc();

if(isset($_POST['update'])){
    $title  = $_POST['title'];
    $status = $_POST['status'];

    $conn->query("UPDATE tasks SET title='$title', status='$status' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Task</h2>
    <form method="POST">
        <input type="text" name="title" value="<?= $task['title']; ?>" required>
        <select name="status">
            <option value="pending" <?= $task['status']=='pending'?'selected':''; ?>>Pending</option>
            <option value="completed" <?= $task['status']=='completed'?'selected':''; ?>>Completed</option>
        </select>
        <button type="submit" name="update">Update</button>
    </form>
</div>
</body>
</html>