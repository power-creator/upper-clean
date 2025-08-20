<?php
// process_devotion.php

// Database connection
$host = "localhost";
$db   = "upper_room";
$user = "root"; // change if necessary
$pass = "";     // change if necessary
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title      = $_POST['title'] ?? '';
    $verse      = $_POST['verse'] ?? '';
    $reference  = $_POST['reference'] ?? '';
    $reflection = $_POST['reflection'] ?? '';
    $prayer     = $_POST['prayer'] ?? '';
    $date       = $_POST['date'] ?? '';

    // Basic validation
    if (!$title || !$verse || !$reference || !$reflection || !$prayer || !$date) {
        echo "All fields are required.";
        exit;
    }

    // Insert into database
    $stmt = $pdo->prepare("INSERT INTO daily_devotions (title, verse, reference, reflection, prayer, date) VALUES (?, ?, ?, ?, ?, ?)");
    try {
        $stmt->execute([$title, $verse, $reference, $reflection, $prayer, $date]);
        echo "Devotion added successfully!";
    } catch (PDOException $e) {
        echo "Error adding devotion: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>
