<?php
$conn = mysqli_connect("localhost","root","","event_management");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM events";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Events</title>
<style>
table{
    width:80%;
    border-collapse:collapse;
    margin:auto;
}
th,td{
    border:1px solid black;
    padding:10px;
    text-align:center;
}
th{
    background-color:#4CAF50;
    color:white;
}
</style>
</head>

<body>

<h2 style="text-align:center;">Event List</h2>

<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Description</th>
<th>Date</th>
<th>Time</th>
<th>Location</th>
</tr>

<?php
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['description']; ?></td>
<td><?php echo $row['event_date']; ?></td>
<td><?php echo $row['event_time']; ?></td>
<td><?php echo $row['event_location']; ?></td>
</tr>

<?php
    }
}else{
    echo "<tr><td colspan='6'>No Events Found</td></tr>";
}
?>

</table>

</body>
</html>