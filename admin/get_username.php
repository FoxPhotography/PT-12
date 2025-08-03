<?php
session_start();

if (!isset($_SESSION['logged_in']) || !isset($_SESSION['username'])) {
    http_response_code(403);
    echo json_encode(["error" => "غير مسموح"]);
    exit;
}

echo json_encode(["username" => $_SESSION['username']]);
?>
