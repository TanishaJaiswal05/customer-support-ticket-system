<?php
include 'db.php';

$id = $_POST['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$status = $_POST['status'];

$query = "UPDATE tickets 
          SET title='$title', description='$description', status='$status' 
          WHERE id=$id";

mysqli_query($conn, $query);

header("Location: view_tickets.php");
exit;
?>
