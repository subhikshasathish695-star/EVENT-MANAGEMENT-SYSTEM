<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Event</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">EVENTORA 🎓</div>
    <a href="index.php">Home</a>
    <a href="logout.php">Logout</a>
</div>

<div class="form-container">
    <h2>Create New Event</h2>

    <form action="save_event.php" method="POST">
        <input type="text" name="event_name" placeholder="Event Name" required>
        <input type="date" name="event_date" required>
        <input type="text" name="event_location" placeholder="Event Location" required>
        <textarea name="event_description" placeholder="Event Description"></textarea>
        <button type="submit">Create Event</button>
    </form>
</div>

</body>
</html>