<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "student_portal_db";

try {
    $conn = new mysqli($hostname, $username, $password, $database);

    if ($conn->connect_error) {
        die("Database Connection Failed: " . $conn->connect_error);
    }
} catch (mysqli_sql_exception $e) {
    die("Database Connection Failed: " . $e->getMessage());
}