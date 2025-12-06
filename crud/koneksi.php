<?php
$servername = "localhost";
$username = "root";
$password = "wibr4h4s14";
$db = "dbpl";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $db);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// echo "Connected successfully";
?>