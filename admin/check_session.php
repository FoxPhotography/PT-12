<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    http_response_code(403);
    exit;
}
header('Content-Type: application/json');
echo json_encode(['username' => $_SESSION['username']]);
