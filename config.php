<?php

$host = 'localhost';
$username = 'root';
$password = ''; // Leave empty since root has no password
$database = 'willoLake';

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
