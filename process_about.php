<?php
// Include DB connection
require 'database/db.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $mission = trim($_POST['mission'] ?? '');
    $vision = trim($_POST['vision'] ?? '');
    $contactEmail = trim($_POST['contactEmail'] ?? '');

    // Basic validation
    if ($title && $description && $mission && $vision && filter_var($contactEmail, FILTER_VALIDATE_EMAIL)) {
        try {
            // For simplicity, assume you have a single row in a table 'about_page' with id=1
            $stmt = $pdo->prepare("UPDATE about_page SET title = ?, description = ?, mission = ?, vision = ?, contact_email = ? WHERE id = 1");
            $stmt->execute([$title, $description, $mission, $vision, $contactEmail]);

            echo "✅ About page updated successfully!";
        } catch (PDOException $e) {
            // Log $e->getMessage() in real app
            echo "❌ Failed to update About page.";
        }
    } else {
        echo "⚠ Please fill all fields correctly.";
    }
} else {
    echo "Invalid request.";
}
?>
