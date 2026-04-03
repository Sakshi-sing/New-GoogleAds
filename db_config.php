<?php
$servername = "localhost";
$username   = "root";      
$password   = "";          
$dbname     = "inquiries"; 

// Connection banana
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>