<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$dbname = "upper_room";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ministry_id = $_POST['ministry_id'];
    $full_name   = $_POST['full_name'];
    $email       = $_POST['email'];
    $phone       = $_POST['phone'];

    $sql = "INSERT INTO ministry_members (ministry_id, full_name, email, phone) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $ministry_id, $full_name, $email, $phone);

    if ($stmt->execute()) {
        echo "✅ Your request to join has been submitted!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
      