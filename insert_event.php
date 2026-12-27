<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $event_location = $_POST['event_location'];

    $sql = "INSERT INTO events (title, description, event_date, event_time, event_location)
            VALUES ('$title', '$description', '$event_date', '$event_time', '$event_location')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Event Created Successfully!');
                window.location.href='home.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>