<?php
// submit_testimony.php

// Database connection settings
$host = "localhost";        // Database host
$dbname = "upper_room";  // Database name
$username = "root";
$password = "";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get form inputs (and trim whitespace)
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $testimony = trim($_POST['testimony'] ?? '');

    // Basic validation
    if (empty($name) || empty($email) || empty($testimony)) {
        die("All fields are required.");
    }

    // Optional: validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    try {
        // Create PDO connection
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Insert into testimonies table
        $sql = "INSERT INTO testimonies (name, email, testimony) VALUES (:name, :email, :testimony)";
        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':testimony' => $testimony
        ]);
echo "<div style='text-align:center; margin:20px;'>";
echo "✅ Testimony submitted successfully!<br>";
echo "<em>\"Let the redeemed of the Lord tell their story...</em> <strong>(Psalm 107:2)</strong><br><br>";
echo "<a href='prayer.php' style='
    display: inline-block;
    padding: 10px 20px;
    background: #4CAF50;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    margin-top: 15px;
'>Return to Testimonies</a>";
echo "</div>";

} catch (PDOException $e) {
    echo "<div style='text-align:center; margin:20px; color:red;'>";
    echo "❌ Error: " . $e->getMessage() . "<br><br>";
    echo "<a href='prayer.php' style='
        display: inline-block;
        padding: 10px 20px;
        background: #f44336;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        margin-top: 15px;
    '>Return to prayer</a>";
    echo "</div>";
}
}