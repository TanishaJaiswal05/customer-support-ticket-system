<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM tickets ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Tickets</title>
</head>
<body>

<h2>All Support Tickets</h2>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Description</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['title'] ?></td>
    <td><?= $row['description'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <a href="edit_ticket.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="delete_ticket.php?id=<?= $row['id'] ?>" 
           onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="index.php">Create New Ticket</a>

</body>
</html>
