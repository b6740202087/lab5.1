<?php
$servername = "127.0.0.1";
$username = "Monjota";
$password = "Monjota#2548";
$db = "monjota";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $db);
// Check connection
if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}
?>