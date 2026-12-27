<?php
session_start();
include("db.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['event_name'];
    $date = $_POST['event_date'];
    $location = $_POST['event_location'];
    $description = $_POST['event_description'];

    $sql = "INSERT INTO events (event_name, event_date, event_location, event_description)
            VALUES ('$name', '$date', '$location', '$description')";

    if($conn->query($sql) === TRUE){
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>