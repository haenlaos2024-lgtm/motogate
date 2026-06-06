<?php
session_start();
// ตรวจสอบว่าผู้ใช้เข้าสู่ระบบหรือไม่
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="My Project Dashboard">
    <title><?php echo htmlspecialchars(isset($page_title) ? $page_title : 'My Project Dashboard'); ?></title>
    <!-- Performance Optimization -->
    <link rel="preload" href="../assets/fonts/NotoSansLao-VariableFont_wdth,wght.ttf" as="font" type="font/ttf" crossorigin>

    <!-- Bootstrap 5 CSS -->
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Icons (Local) -->
    <link href="../assets/css/font-awesome.min.css" rel="stylesheet">

    <style>
        /* Force Mobile UI Debugging */
        @media (max-width: 991.98px) {
            .mobile-force-show {
                display: flex !important;
                visibility: visible !important;
                opacity: 1 !important;
            }
            .mobile-bottom-nav {
                position: fixed !important;
                bottom: 0 !important;
                left: 0 !important;
                right: 0 !important;
                height: 70px !important;
                background: #ffffff !important;
                border-top: 2px solid #27bc9c !important;
                z-index: 9999 !important;
                display: flex !important;
                justify-content: space-around !important;
                align-items: center !important;
                box-shadow: 0 -5px 15px rgba(0,0,0,0.1) !important;
            }
            body { padding-bottom: 80px !important; }
        }
    </style>

    <!-- Page-specific CSS -->
    <?php if (!empty($page_css)): ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($page_css); ?>">
    <?php endif; ?>

    <!-- Bootstrap 5 JS (Load immediately before other scripts) -->
    <script src="../assets/js/bootstrap.bundle.min.js" defer></script>
    
    <style>
        @font-face {
            font-family: 'Noto Sans Lao';
            src: url('../assets/fonts/NotoSansLao-VariableFont_wdth,wght.ttf') format('truetype');
            font-weight: 100 900;
            font-display: swap;
        }

        :root {
            --primary-color: #27bc9c;
            --secondary-color: #1e9e82;
            --success-color: #48bb78;
            --warning-color: #f6ad55;
            --danger-color: #f56565;
            --light-bg: #f0fdf9;
            --dark-text: #2d3748;
        }
        
        body {
            background-color: var(--light-bg);
            color: var(--dark-text);
            font-family: 'Noto Sans Lao', sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .sidebar {
            background: white;
            box-shadow: 2px 0 5px rgba(0,0,0,0.05);
        }

        /* ນຳໄປໃຊ້ກັບທັງໝົດ */
        * {
            font-family: 'Noto Sans Lao', sans-serif;
        }
    </style>
</head>
<body>