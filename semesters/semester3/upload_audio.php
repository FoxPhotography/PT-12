<?php
$targetDir = "uploads/";

if (!isset($_FILES['uploads'])) {
    http_response_code(400);
    echo "لم يتم إرسال ملف.";
    exit;
}

$fileName = basename($_FILES["uploads"]["name"]);
$targetFile = $targetDir . $fileName;

if (move_uploaded_file($_FILES["uploads"]["tmp_name"], $targetFile)) {
    echo "✅ تم رفع الملف بنجاح!";
} else {
    http_response_code(500);
    echo "❌ فشل في رفع الملف.";
}
