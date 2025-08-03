<?php
session_start();

// السماح فقط للمستخدمين المسجلين
if (!isset($_SESSION['logged_in']) || !isset($_SESSION['username'])) {
    http_response_code(403);
    echo "❌ غير مسموح بالوصول";
    exit;
}

// مثال: محتوى HTML ديناميكي
?>
<div class="protected-content">
  <h2>📜 سجل التعديلات</h2>
  <div id="logTableContainer">
    <!-- جدول السجل هيتعرض هنا باستخدام JavaScript -->
  </div>
</div>
