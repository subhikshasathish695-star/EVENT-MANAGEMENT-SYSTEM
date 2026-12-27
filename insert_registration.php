<?php

$conn = mysqli_connect("localhost","root","","event_management");

if(!$conn){
die("Connection failed: ".mysqli_connect_error());
}

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$event_id = $_POST['event_id'];

$sql = "INSERT INTO registrations (name,email,phone,event_id)
VALUES ('$name','$email','$phone','$event_id')";

if(mysqli_query($conn,$sql)){
echo "Registration Successful!";
}
else{
echo "Error: ".mysqli_error($conn);
}

?>