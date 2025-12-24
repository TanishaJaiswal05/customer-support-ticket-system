<?php
include 'db.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM tickets WHERE id=$id");

header("Location: view_tickets.php");
exit;
?>
