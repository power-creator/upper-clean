<?php
// process_program.php

$host = "localhost";
$db   = "upperroom";
$user = "root";
$pass = "";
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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $type        = $_POST['type'] ?? ''; // 'program' or 'event'
    $title       = $_POST['title'] ?? '';
    $time        = $_POST['time'] ?? '';
    $location    = $_POST['location'] ?? '';
    $description = $_POST['description'] ?? '';
    $icon        = $_POST['icon'] ?? '';
    $color       = $_POST['color'] ?? '';
    $date        = $_POST['date'] ?? '';

    if ($type === 'program') {
        if (!$title || !$time || !$location || !$description || !$icon || !$color) {
            echo "All fields are required for a program.";
            exit;
        }
        $stmt = $pdo->prepare("INSERT INTO programs (title, time, location, description, icon, color) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $time, $location, $description, $icon, $color]);
        echo "Program added successfully!";
    } elseif ($type === 'event') {
        if (!$title || !$date || !$description) {
            echo "All fields are required for an event.";
            exit;
        }
        $stmt = $pdo->prepare("INSERT INTO events (title, date, description) VALUES (?, ?, ?)");
        $stmt->execute([$title, $date, $description]);
        echo "Event added successfully!";
    } else {
        echo "Invalid type.";
    }
} else {
    echo "Invalid request.";
}
