<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}
include("../config/db.php");

$id = $_GET['id'];

// Get image name
$get = mysqli_query($conn, "SELECT event_image FROM events WHERE event_id='$id'");
$row = mysqli_fetch_assoc($get);
$image = $row['event_image'];

// Delete image from folder
if ($image) {
    unlink("../uploads/".$image);
}

// Delete event from database
$query = "DELETE FROM events WHERE event_id='$id'";
mysqli_query($conn, $query);

header("Location: view_events.php");
?>
