<?php
// Include database connection (adjust path if needed)
require 'database/db.php';

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form inputs
    $name = trim($_POST['name']);
    $request = trim($_POST['request']);

    if (!empty($name) && !empty($request)) {
        try {
            // Insert into the prayer_requests table
            $stmt = $pdo->prepare("INSERT INTO prayer_requests (name, request, submitted_at) VALUES (?, ?, NOW())");
            $stmt->execute([$name, $request]);

            echo "✅ Prayer request submitted successfully!";
        } catch (PDOException $e) {
            echo "❌ Error saving your prayer request. Please try again.";
        }
    } else {
        echo "⚠ Please fill in all fields.";
    }
} else {
    echo "Invalid request.";
}
?>
