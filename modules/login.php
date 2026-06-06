<?php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ป้องกัน Cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

require_once '../config/db.php';
require_once '../includes/activity_logger.php';

// ตรวจสอบการ Login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username AND status = 'active' LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['login_time'] = time();

            // Log successful login
            log_activity($conn, $user['id'], 'login', 'Auth', 'User logged into the system');

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Username ຫຼື Password ບໍ່ຖືກຕ້ອງ!";
        }
    } catch (PDOException $e) {
        $error = "ເກີດຂໍ້ຜິດພາດໃນການເຊື່ອມຕໍ່ລະບົບ";
    }
}
?>

<!DOCTYPE html>
<html lang="th" data-turbo="false">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Welcome Login</title>
    <style>
        * { box-sizing: border-box; font-family: 'Noto Sans Lao', sans-serif; }
        @font-face {
            font-family: 'Noto Sans Lao';
            src: url('../assets/fonts/NotoSansLao-VariableFont_wdth,wght.ttf?v=1') format('truetype-variations');
            font-weight: 100 900;
            font-display: swap;
        }
        body {
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #6edec2; /* สีพื้นหลังตามรูป */
        }
        .container {
            display: flex;
            width: 900px;
            height: 500px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        /* ฝั่งซ้าย (รูปภาพ) */
        .illustration-side {
            flex: 1.2;
            background: #27bc9c;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        .illustration-side img {
            width: 80%;
            z-index: 2;
        }
        /* ฝั่งขวา (ฟอร์ม) */
        .login-side {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .avatar {
            width: 80px;
            height: 80px;
            background: #eee;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        h2 { color: #333; margin-bottom: 30px; letter-spacing: 2px; }
        .input-group {
            width: 100%;
            margin-bottom: 20px;
            border-bottom: 2px solid #ddd;
        }
        .input-group input {
            width: 100%;
            border: none;
            padding: 10px;
            outline: none;
            font-size: 16px;
        }
        .forgot-pass {
            align-self: flex-end;
            font-size: 12px;
            color: #888;
            text-decoration: none;
            margin-bottom: 30px;
        }
        .login-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 25px;
            background-color: #45bfa3;
            color: white;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .login-btn:hover { background-color: #38a68d; }
        .error-msg { color: red; font-size: 14px; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="container">
    <div class="illustration-side">
        <h5 style="color:white; margin:0;">Version1.0.0</h5>
    </div>

    <div class="login-side">
        <div class="avatar">
            <img src="../assets/images/motogate.png" width="100%" style="border-radius:50%">
        </div>
        <h2>WELCOME</h2>

        <?php if(isset($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" style="width: 100%; display: flex; flex-direction: column; align-items: center;" autocomplete="off">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" value="" autocomplete="off" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" value="" autocomplete="off" required>
            </div>
            <button type="submit" class="login-btn">LOGIN</button>
        </form>
    </div>
</div>

</body>
</html>