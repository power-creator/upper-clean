<?php
require 'database/db.php';

echo "Trying DB connection...<br>";

try {
    $stmt = $pdo->query("SELECT DATABASE()"); 
    $dbName = $stmt->fetchColumn();
    echo "Connected successfully to database: " . htmlspecialchars($dbName);
} catch (Exception $e) {
    echo "Query failed: " . htmlspecialchars($e->getMessage());
}
