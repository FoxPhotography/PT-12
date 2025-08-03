<?php
$dir = "uploads";
if (!is_dir($dir)) {
    http_response_code(500);
    echo json_encode(["error" => "❌ المجلد uploads غير موجود"]);
    exit;
}

$files = array_filter(scandir($dir), function($f) use ($dir) {
    $path = $dir . "/" . $f;
    return is_file($path) && preg_match('/\.(mp3|wav|ogg)$/i', $f);
});

header("Content-Type: application/json");
echo json_encode(array_values($files));
?>
