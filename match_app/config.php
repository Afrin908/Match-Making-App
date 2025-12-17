<?php
// config.php - update credentials as needed
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'matchmaking_app';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
session_start();
?>