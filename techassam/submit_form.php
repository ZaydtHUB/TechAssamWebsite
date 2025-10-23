<?php
header('Content-Type: application/json');

// Include database configuration
require_once 'config.php';

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

try {
    // Check if request method is POST
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        throw new Exception("Invalid request method");
    }

    // Validate and sanitize input data
    $name = isset($_POST['name']) ? sanitize_input($_POST['name']) : '';
    $phone = isset($_POST['phone']) ? sanitize_input($_POST['phone']) : '';
    $email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';
    $service = isset($_POST['service']) ? sanitize_input($_POST['service']) : '';
    $message = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';

    // Validate required fields
    if (empty($name) || empty($phone) || empty($email) || empty($service) || empty($message)) {
        throw new Exception("All fields are required");
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email format");
    }

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO contact_submissions (name, phone, email, service, message) VALUES (?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        throw new Exception("Preparation failed: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("sssss", $name, $phone, $email, $service, $message);

    // Execute the statement
    if (!$stmt->execute()) {
        throw new Exception("Execution failed: " . $stmt->error);
    }

    // Close statement
    $stmt->close();

    // Send success response
    echo json_encode([
        'status' => 'success',
        'message' => 'Thank you for your submission. We will contact you soon!'
    ]);

} catch (Exception $e) {
    // Send error response
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

// Close database connection
$conn->close();
?>