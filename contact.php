<?php
$host = "localhost";
$user = "database_username";
$password = "database_password";
$database = "restaurant_db";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Database Connection Failed");
}
?>