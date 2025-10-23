<?php
header('Content-Type: application/json');

// Include database configuration
require_once 'config.php';

try {
    // Fetch all submissions
    $query = "SELECT * FROM contact_submissions ORDER BY created_at DESC";
    $result = $conn->query($query);

    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }

    $submissions = [];
    while ($row = $result->fetch_assoc()) {
        $submissions[] = $row;
    }

    // Send success response
    echo json_encode([
        'status' => 'success',
        'data' => $submissions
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