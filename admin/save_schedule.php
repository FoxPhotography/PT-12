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

// استلام الجدول الجديد
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!isset($data["schedule"])) {
    http_response_code(400);
    echo "❌ البيانات غير صالحة!";
    exit;
}

$new = $data["schedule"];
$old = [];

// قراءة الجدول القديم
if (file_exists("schedule.txt")) {
    $old = json_decode(file_get_contents("schedule.txt"), true);
    if (!is_array($old)) $old = [];
}

// مقارنة الجدول الجديد مع القديم
$changes = [];
for ($i = 0; $i < count($new); $i++) {
    for ($j = 0; $j < count($new[$i]); $j++) {
        $before = $old[$i][$j] ?? '';
        $after  = $new[$i][$j] ?? '';
        if ($before !== $after) {
            $changes[] = "[$i][$j] من: \"$before\" إلى: \"$after\"";
        }
    }
}

// حفظ الجدول
file_put_contents("schedule.txt", json_encode($new, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// حفظ اللوج لو في تغييرات
if (!empty($changes)) {
    $log = date("Y-m-d H:i:s") . " - المستخدم [$username] عدل الجدول:\n";
    $log .= implode("\n", $changes) . "\n";
    $log .= str_repeat("-", 40) . "\n";
    file_put_contents("logs.txt", $log, FILE_APPEND);
    echo "✅ تم الحفظ وتسجيل التعديلات.";
} else {
    echo "ℹ️ لا توجد تغييرات.";
}
?>
