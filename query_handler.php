<?php

// Function to sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Check if there are any query parameters
if (!empty($_GET)) {
    // Loop through all query parameters
    foreach ($_GET as $key => $value) {
        // Sanitize the key and value
        $sanitizedKey = sanitizeInput($key);
        $sanitizedValue = sanitizeInput($value);
        
        // Display the name and value of each parameter
        echo $sanitizedKey . ": " . $sanitizedValue . "<br>";
    }
} else {
    // Handle the case where no parameters are provided
    echo "No query parameters were provided.";
}

// Error handling for unexpected input
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    foreach ($_GET as $key => $value) {
        if (!is_string($key) || !is_string($value)) {
            echo "Unexpected input detected for parameter: " . sanitizeInput($key);
            break;
        }
    }
}


?>