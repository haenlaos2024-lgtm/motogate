<?php
session_start();

// 1. ล้างตัวแปรใน $_SESSION ทั้งหมด
$_SESSION = array();

// 2. ลบ Session Cookie ในเบราว์เซอร์
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. ทำลาย Session ที่ Server
session_destroy();

// 4. Redirect กลับไปหน้า Login พร้อมป้องกันการกด Back
header("Location: login.php");
exit;