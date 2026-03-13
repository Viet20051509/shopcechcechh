<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cechcech";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
$conn->query($sql);

$conn->select_db($dbname);
$conn->set_charset('utf8mb4');