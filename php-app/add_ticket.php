<?php
include 'db.php';

$title = $_POST['title'];
$description = $_POST['description'];

$query = "INSERT INTO tickets (title, description) 
          VALUES ('$title', '$description')";

mysqli_query($conn, $query);

header("Location: view_tickets.php");
exit;
?>
