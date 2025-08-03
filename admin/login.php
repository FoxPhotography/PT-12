<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    // قراءة المستخدمين من ملف users.txt بصيغة JSON
    $usersData = json_decode(file_get_contents("users.txt"), true);
    $valid = false;

    foreach ($usersData as $user) {
        if ($user["username"] === $username && password_verify($password, $user["password"])) {
            $valid = true;
            break;
        }
    }

    if ($valid) {
        $_SESSION["logged_in"] = true;
        $_SESSION["username"] = $username;
        header("Location: admin.html");
        exit;
    } else {
        echo "❌ اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}
?>
