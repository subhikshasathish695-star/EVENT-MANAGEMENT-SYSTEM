<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM events WHERE id=$id");
$event = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $event_date = $_POST['event_date'];

    mysqli_query($conn, "UPDATE events 
                         SET title='$title', event_date='$event_date' 
                         WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Edit Event</h3>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Event Title</label>
            <input type="text" name="title" 
                   value="<?php echo $event['title']; ?>" 
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Event Date</label>
            <input type="date" name="event_date" 
                   value="<?php echo $event['event_date']; ?>" 
                   class="form-control" required>
        </div>

        <button type="submit" name="update" class="btn btn-success">
            Update Event
        </button>

        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>
