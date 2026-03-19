<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'chalone_db';
$port=3306; // <-- CORRECT DB NAME

$conn = new mysqli($host, $user, $pass, $dbname);

if($conn->connect_error){
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
