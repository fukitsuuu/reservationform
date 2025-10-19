<?php

// LOCAL HOST

$host = "localhost:3307";
$port = 3307;
$dbname = "logistic2_db";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// REMOTE HOST
/* 
$host = "localhost";
$port = 3306;
$dbname = "logi_logistic2_db";
$username = "logi_log2atiera";
$password = "Logistic2_db@1234";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
*/

?>

