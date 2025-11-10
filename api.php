<?php
// Set headers for JSON response
header('Content-Type: application/json');

// Check if it's a GET request
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get the name parameter from query string
$name = isset($_GET['name']) ? $_GET['name'] : null;

// Check if name is provided
if ($name === null || $name === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Name is required']);
    exit;
}

// Return success response
echo json_encode(['message' => "Hello, $name!"]); 