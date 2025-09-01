<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Todo List App</h2>

    <!-- Add Task Form -->
    <form action="add.php" method="POST">
        <input type="text" name="title" placeholder="Enter task..." required>
        <button type="submit" name="add">Add</button>
    </form>

    <!-- Task List -->
    <table>
        <tr>
            <th>ID</th>
            <th>Task</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['title']."</td>
                    <td>".$row['status']."</td>
                    <td>
                        <a href='edit.php?id=".$row['id']."' class='edit'>Edit</a> 
                        <a href='delete.php?id=".$row['id']."' class='delete'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>