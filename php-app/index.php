<!DOCTYPE html>
<html>
<head>
    <title>Create Support Ticket</title>
</head>
<body>

<h2>Create Support Ticket</h2>

<form action="add_ticket.php" method="POST">
    <label>Title:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Description:</label><br>
    <textarea name="description" rows="5" required></textarea><br><br>

    <button type="submit">Submit Ticket</button>
</form>

<br>
<a href="view_tickets.php">View All Tickets</a>

</body>
</html>
