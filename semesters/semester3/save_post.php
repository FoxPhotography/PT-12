<?php
session_start();
date_default_timezone_set('Africa/Cairo');

if (!isset($_SESSION['logged_in'])) {
    http_response_code(403);
    exit("❌ غير مسموح!");
}

$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!isset($data['post']) || trim($data['post']) === '') {
    http_response_code(400);
    exit("❌ لا يمكن حفظ منشور فارغ!");
}

$post = trim($data['post']);
$username = $_SESSION['username'] ?? 'مستخدم مجهول';
$time = date("Y-m-d H:i");

// ✅ تنسيق التخزين الجديد (بـ | للفصل بين العناصر)
$entry = "{$username}|{$time}|{$post}\n";
file_put_contents("Anatomy3posts.txt", $entry, FILE_APPEND);

echo "✅ تم النشر!";
?>
