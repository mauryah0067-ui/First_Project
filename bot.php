<?php
// Initialize cURL session
$ch = curl_init();

// Set the URL with name parameter
$name = "John"; // You can change this name as needed
$url = "http://localhost/api.php?name=" . urlencode($name);

// Set cURL options
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPGET, true);

// Execute the request
$response = curl_exec($ch);

// Check for cURL errors
if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch) . "\n";
} else {
    // Get HTTP status code
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    // Decode and display JSON response
    $decodedResponse = json_decode($response, true);
    echo "HTTP Status Code: " . $httpCode . "\n";
    echo "Response: " . print_r($decodedResponse, true) . "\n";
}

// Close cURL session
curl_close($ch); 