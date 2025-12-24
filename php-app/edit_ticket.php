<?php
include 'db.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM tickets WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Ticket</title>
</head>
<body>

<h2>Edit Ticket</h2>

<form action="update_ticket.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    Title:<br>
    <input type="text" name="title" value="<?= $row['title'] ?>"><br><br>

    Description:<br>
    <textarea name="description"><?= $row['description'] ?></textarea><br><br>

    Status:<br>
    <select name="status">
        <option <?= $row['status']=='Open'?'selected':'' ?>>Open</option>
        <option <?= $row['status']=='In Progress'?'selected':'' ?>>In Progress</option>
        <option <?= $row['status']=='Closed'?'selected':'' ?>>Closed</option>
    </select><br><br>

    <button type="submit">Update Ticket</button>
</form>

</body>
</html>
