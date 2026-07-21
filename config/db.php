<?php
$host = "localhost";
$dbname = "himalayan"; 
$username = "root";
$password = "";

$conn = mysqli_connect($host, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>