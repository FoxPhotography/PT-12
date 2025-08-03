<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'fox') {
    http_response_code(403);
    exit("❌ غير مصرح لك!");
}

$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!isset($data['index'])) {
    http_response_code(400);
    exit("❌ طلب غير صالح!");
}

$index = (int)$data['index'];
$lines = file("Anatomy3posts.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$total = count($lines);

$realIndex = $total - 1 - $index;
unset($lines[$realIndex]);

file_put_contents("Anatomy3posts.txt", implode(PHP_EOL, $lines) . PHP_EOL);

echo "✅ تم الحذف.";
