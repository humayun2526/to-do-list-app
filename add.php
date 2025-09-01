<?php
include 'db.php';

if(isset($_POST['add'])){
    $title = $_POST['title'];
    $conn->query("INSERT INTO tasks (title) VALUES ('$title')");
}
header("Location: index.php");
exit;
?>