<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isMobile = isset($_POST['isMobile']) && $_POST['isMobile'] == "1";

    if ($isMobile) {
        echo "User is on a mobile device (width < 768px)";
    } else {
        echo "User is on desktop or tablet (width ≥ 768px)";
    }
} else {
    echo "Invalid request.";
}
