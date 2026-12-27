<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event   = mysqli_real_escape_string($conn, $_POST['event_name']);
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $college = mysqli_real_escape_string($conn, $_POST['college_name']);
    $dept    = mysqli_real_escape_string($conn, $_POST['dept']);
    $class   = mysqli_real_escape_string($conn, $_POST['class']);
    $gender  = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Table name and columns match your SQL exactly
    $sql = "INSERT INTO event_registrations (event_name, name, college_name, dept, class, gender, phone, address) 
            VALUES ('$event', '$name', '$college', '$dept', '$class', '$gender', '$phone', '$address')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registration Successful!'); window.location.href='upcoming_events.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>