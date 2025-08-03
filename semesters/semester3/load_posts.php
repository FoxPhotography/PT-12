<?php
session_start();

$posts = file("Anatomy3posts.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$is_admin = isset($_SESSION['username']) && $_SESSION['username'] === 'fox';
$index = count($posts) - 1;

foreach ($posts as $line) {
    list($user, $time, $content) = explode("|", $line, 3);

    echo "
    <div class='post-card'>
        <div class='info'>
            <div><span class='user'>👤 $user</span> | <span class='time'>🕓 $time</span></div>
        </div>
        <div class='content'>" . nl2br(htmlspecialchars($content)) . "</div>";

    // زر الحذف لو أدمن
    if ($is_admin) {
        echo "<button class='delete-btn' onclick='deletePost($index)'>🗑️ حذف</button>";
    }

    echo "</div>";
    $index--;
}
?>
