<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "shopee_clone";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Bigo ang koneksyon sa Database: " . $conn->connect_error);
}
?>