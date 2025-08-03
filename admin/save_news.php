<?php
session_start();
date_default_timezone_set('Africa/Cairo');
// التأكد من تسجيل الدخول
if (!isset($_SESSION['logged_in'])) {
    http_response_code(403);
    echo "❌ غير مسموح!";
    exit;
}

$username = $_SESSION['username'] ?? 'غير معروف';

// استلام البيانات
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!isset($data["news"])) {
    http_response_code(400);
    echo "❌ البيانات غير صالحة!";
    exit;
}

// تحويل النص إلى مصفوفة أسطر
$newsArray = explode("\n", trim($data["news"]));
$cleaned = array_filter(array_map('trim', $newsArray));
$cleaned = array_values($cleaned);

// قراءة البيانات الحالية من الملف
$existing = [];
if (file_exists("news.json")) {
    $existing = json_decode(file_get_contents("news.json"), true);
    if (!is_array($existing)) $existing = [];
}

// مقارنة البيانات: لو مفيش تغيير، نخرج
if ($cleaned === $existing) {
    echo "ℹ️ لم يتم الحفظ: لا توجد تغييرات.";
    exit;
}

// الحفظ في news.json
file_put_contents("news.json", json_encode($cleaned, JSON_UNESCAPED_UNICODE));

// كتابة في log النصي بنفس الشكل المستخدم في تعديل الجدول
$logText = date("Y-m-d H:i:s") . " - المستخدم [{$username}] عدل الأخبار:\n";
foreach ($cleaned as $line) {
    $logText .= "- {$line}\n";
}
$logText .= str_repeat("-", 40) . "\n";

file_put_contents("logs.txt", $logText, FILE_APPEND);

echo "✅ تم الحفظ بنجاح!";
?>
