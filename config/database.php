<?php
// Database Configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'db_tokobesi';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");

// Helper function to sanitize input
function sanitize($input) {
    global $conn;
    return $conn->real_escape_string($input);
}

// Helper function to execute query
function executeQuery($query) {
    global $conn;
    return $conn->query($query);
}

// Helper function to fetch all results
function fetchAll($query) {
    global $conn;
    $result = $conn->query($query);
    $data = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    return $data;
}

// Helper function to fetch single result
function fetchOne($query) {
    global $conn;
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}
?>
