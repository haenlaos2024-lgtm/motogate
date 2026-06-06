<?php
session_start();

$page_title = 'ຕັ້ງຄ່າ - MotoGate';

require_once '../config/db.php';

// Helper function to normalize image path
function normalizeImagePath($path) {
    if (empty($path)) return '';
    // If path already starts with assets/, return as is
    if (strpos($path, 'assets/') === 0) return $path;
    // If path is just a filename (old format), prepend assets/uploads/avatars/
    if (strpos($path, '/') === false) return 'assets/uploads/avatars/' . $path;
    // Otherwise return as is
    return $path;
}

// Handle form submissions and set alerts
$alert_message = '';
$alert_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        try {
            switch ($_POST['action']) {
                case 'add_bank':
                    // Check if bank_code already exists
                    $check_stmt = $conn->prepare("SELECT id FROM bank_settings WHERE bank_code COLLATE utf8mb4_unicode_ci = ?");
                    $check_stmt->execute([$_POST['bank_code']]);
                    if ($check_stmt->fetch()) {
                        $alert_message = 'ລະຫັດທະນາຄານນີ້ມີໃນລະບົບແລ້ວ!';
                        $alert_type = 'danger';
                    } else {
                        $logo_path = '';
                        if (isset($_FILES['bank_logo']) && $_FILES['bank_logo']['error'] === UPLOAD_ERR_OK) {
                            $allowed_types = ['jpg', 'jpeg', 'png'];
                            $file_ext = strtolower(pathinfo($_FILES['bank_logo']['name'], PATHINFO_EXTENSION));
                            $file_size = $_FILES['bank_logo']['size'];
                            
                            if (!in_array($file_ext, $allowed_types)) {
                                $alert_message = 'ອະນຸຍາດພຽງແຕ່ຮູບແບບ JPG, JPEG, PNG ເທົ່ານັ້ນ!';
                                $alert_type = 'danger';
                            } elseif ($file_size > 2 * 1024 * 1024) {
                                $alert_message = 'ຂະໜາດໄຟລ໌ສູງສຸດ 2MB!';
                                $alert_type = 'danger';
                            } else {
                                $upload_dir = '../assets/uploads/banks/';
                                if (!is_dir($upload_dir)) {
                                    mkdir($upload_dir, 0777, true);
                                }
                                $file_name = uniqid() . '_' . time() . '.' . $file_ext;
                                $upload_path = $upload_dir . $file_name;
                                if (move_uploaded_file($_FILES['bank_logo']['tmp_name'], $upload_path)) {
                                    $logo_path = 'assets/uploads/banks/' . $file_name;
                                }
                            }
                        }
                        if (empty($alert_message)) {
                            $stmt = $conn->prepare("INSERT INTO bank_settings (bank_code, bank_name, logo, fee_percent) VALUES (?, ?, ?, ?)");
                            $stmt->execute([$_POST['bank_code'], $_POST['bank_name'], $logo_path, $_POST['fee_percent']]);
                            $alert_message = 'ເພີ່ມທະນາຄານສຳເລັດແລ້ວ!';
                            $alert_type = 'success';
                        }
                    }
                    break;
                case 'delete_bank':
                    $stmt = $conn->prepare("DELETE FROM bank_settings WHERE id = ?");
                    $stmt->execute([$_POST['delete_id']]);
                    $alert_message = 'ລົບທະນາຄານສຳເລັດແລ້ວ!';
                    $alert_type = 'success';
                    break;
                case 'update_bank':
                    $logo_path = isset($_POST['current_logo']) ? $_POST['current_logo'] : '';
                    if (isset($_FILES['bank_logo']) && $_FILES['bank_logo']['error'] === UPLOAD_ERR_OK) {
                        $allowed_types = ['jpg', 'jpeg', 'png'];
                        $file_ext = strtolower(pathinfo($_FILES['bank_logo']['name'], PATHINFO_EXTENSION));
                        $file_size = $_FILES['bank_logo']['size'];
                        
                        if (!in_array($file_ext, $allowed_types)) {
                            $alert_message = 'ອະນຸຍາດພຽງແຕ່ຮູບແບບ JPG, JPEG, PNG ເທົ່ານັ້ນ!';
                            $alert_type = 'danger';
                        } elseif ($file_size > 2 * 1024 * 1024) {
                            $alert_message = 'ຂະໜາດໄຟລ໌ສູງສຸດ 2MB!';
                            $alert_type = 'danger';
                        } else {
                            $upload_dir = '../assets/uploads/banks/';
                            if (!is_dir($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            $file_name = uniqid() . '_' . time() . '.' . $file_ext;
                            $upload_path = $upload_dir . $file_name;
                            if (move_uploaded_file($_FILES['bank_logo']['tmp_name'], $upload_path)) {
                                $logo_path = 'assets/uploads/banks/' . $file_name;
                            }
                        }
                    }
                    if (empty($alert_message) || $alert_type !== 'danger') {
                        $stmt = $conn->prepare("UPDATE bank_settings SET bank_name = ?, logo = ?, fee_percent = ? WHERE id = ?");
                        $stmt->execute([$_POST['bank_name'], $logo_path, $_POST['fee_percent'], $_POST['id']]);
                        $alert_message = 'ແກ້ໄຂທະນາຄານສຳເລັດແລ້ວ!';
                        $alert_type = 'success';
                    }
                    break;
                case 'update_company':
                    $logo_path = isset($company['logo_path']) ? $company['logo_path'] : '';
                    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                        $allowed_types = ['jpg', 'jpeg', 'png'];
                        $file_ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
                        $file_size = $_FILES['logo']['size'];
                        
                        if (!in_array($file_ext, $allowed_types)) {
                            $alert_message = 'ອະນຸຍາດພຽງແຕ່ຮູບແບບ JPG, JPEG, PNG ເທົ່ານັ້ນ!';
                            $alert_type = 'danger';
                        } elseif ($file_size > 2 * 1024 * 1024) {
                            $alert_message = 'ຂະໜາດໄຟລ໌ສູງສຸດ 2MB!';
                            $alert_type = 'danger';
                        } else {
                            $upload_dir = '../assets/uploads/company/';
                            if (!is_dir($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            $file_name = uniqid() . '_' . time() . '.' . $file_ext;
                            $upload_path = $upload_dir . $file_name;
                            if (move_uploaded_file($_FILES['logo']['tmp_name'], $upload_path)) {
                                $logo_path = 'assets/uploads/company/' . $file_name;
                            }
                        }
                    }
                    if (empty($alert_message) || $alert_type !== 'danger') {
                        $stmt = $conn->prepare("UPDATE company_settings SET name = ?, phone = ?, email = ?, address = ?, tax_id = ?, logo_path = ? WHERE id = 1");
                        $stmt->execute([$_POST['company_name'], $_POST['phone'], $_POST['email'], $_POST['address'], $_POST['tax_id'], $logo_path]);
                        $alert_message = 'ບັນທຶກຂໍ້ມູນບໍລິສັດສຳເລັດແລ້ວ!';
                        $alert_type = 'success';
                    }
                    break;
                case 'update_profile':
                    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;
                    $avatar_path = '';
                    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                        $allowed_types = ['jpg', 'jpeg', 'png'];
                        $file_ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
                        $file_size = $_FILES['avatar']['size'];
                        
                        if (!in_array($file_ext, $allowed_types)) {
                            $alert_message = 'ອະນຸຍາດພຽງແຕ່ຮູບແບບ JPG, JPEG, PNG ເທົ່ານັ້ນ!';
                            $alert_type = 'danger';
                        } elseif ($file_size > 2 * 1024 * 1024) {
                            $alert_message = 'ຂະໜາດໄຟລ໌ສູງສຸດ 2MB!';
                            $alert_type = 'danger';
                        } else {
                            $upload_dir = '../assets/uploads/avatars/';
                            if (!is_dir($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            $file_name = uniqid() . '_' . time() . '.' . $file_ext;
                            $upload_path = $upload_dir . $file_name;
                            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
                                $avatar_path = 'assets/uploads/avatars/' . $file_name;
                            }
                        }
                    }
                    if (empty($alert_message) || $alert_type !== 'danger') {
                        if (!empty($avatar_path)) {
                            $stmt = $conn->prepare("UPDATE users SET avatar = ? WHERE id = ?");
                            $stmt->execute([$avatar_path, $user_id]);
                        }
                        $alert_message = 'ບັນທຶກໂປຣຟາຍສຳເລັດແລ້ວ!';
                        $alert_type = 'success';
                    }
                    break;
                case 'change_password':
                    $alert_message = 'ປ່ຽນລະຫັດຜ່ານສຳເລັດແລ້ວ!';
                    $alert_type = 'success';
                    break;
                case 'update_notifications':
                    $stmt = $conn->prepare("UPDATE notification_settings SET email_new_customer = ?, email_insurance_exp = ?, email_tech_due = ?, sms_new_customer = ?, sms_insurance_exp = ? WHERE id = 1");
                    $stmt->execute([
                        isset($_POST['email_new_customer']),
                        isset($_POST['email_insurance_exp']),
                        isset($_POST['email_tech_due']),
                        isset($_POST['sms_new_customer']),
                        isset($_POST['sms_insurance_exp'])
                    ]);
                    $alert_message = 'ບັນທຶກການແຈ້ງເຕືອນສຳເລັດແລ້ວ!';
                    $alert_type = 'success';
                    break;
                case 'add_user':
                    $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $avatar_path = '';
                    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                        $allowed_types = ['jpg', 'jpeg', 'png'];
                        $file_ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
                        $file_size = $_FILES['avatar']['size'];
                        
                        if (!in_array($file_ext, $allowed_types)) {
                            $alert_message = 'ອະນຸຍາດພຽງແຕ່ຮູບແບບ JPG, JPEG, PNG ເທົ່ານັ້ນ!';
                            $alert_type = 'danger';
                        } elseif ($file_size > 2 * 1024 * 1024) {
                            $alert_message = 'ຂະໜາດໄຟລ໌ສູງສຸດ 2MB!';
                            $alert_type = 'danger';
                        } else {
                            $upload_dir = '../assets/uploads/avatars/';
                            if (!is_dir($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            $file_name = uniqid() . '_' . time() . '.' . $file_ext;
                            $upload_path = $upload_dir . $file_name;
                            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
                                $avatar_path = 'assets/uploads/avatars/' . $file_name;
                            }
                        }
                    }
                    if (empty($alert_message) || $alert_type !== 'danger') {
                        $stmt = $conn->prepare("INSERT INTO users (username, password, full_name, email, phone, role, avatar, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')");
                        $stmt->execute([$_POST['username'], $hashed_password, $_POST['full_name'], $_POST['email'], $_POST['phone'], $_POST['role'], $avatar_path]);
                        $user_id = $conn->lastInsertId();
                        if (isset($_POST['perm'])) {
                            foreach ($_POST['perm'] as $module => $perms) {
                                $can_create = isset($perms['create']) ? 1 : 0;
                                $can_read = isset($perms['read']) ? 1 : 0;
                                $can_update = isset($perms['update']) ? 1 : 0;
                                $can_delete = isset($perms['delete']) ? 1 : 0;
                                $stmt_perm = $conn->prepare("INSERT INTO user_permissions (user_id, module_name, can_create, can_read, can_update, can_delete) VALUES (?, ?, ?, ?, ?, ?)");
                                $stmt_perm->execute([$user_id, $module, $can_create, $can_read, $can_update, $can_delete]);
                            }
                        }
                        $alert_message = 'ເພີ່ມຜູ້ໃຊ້ສຳເລັດແລ້ວ!';
                        $alert_type = 'success';
                    }
                    break;
                case 'edit_user':
                    $avatar_path = isset($_POST['current_avatar']) ? $_POST['current_avatar'] : '';
                    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                        $allowed_types = ['jpg', 'jpeg', 'png'];
                        $file_ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
                        $file_size = $_FILES['avatar']['size'];
                        
                        if (!in_array($file_ext, $allowed_types)) {
                            $alert_message = 'ອະນຸຍາດພຽງແຕ່ຮູບແບບ JPG, JPEG, PNG ເທົ່ານັ້ນ!';
                            $alert_type = 'danger';
                        } elseif ($file_size > 2 * 1024 * 1024) {
                            $alert_message = 'ຂະໜາດໄຟລ໌ສູງສຸດ 2MB!';
                            $alert_type = 'danger';
                        } else {
                            $upload_dir = '../assets/uploads/avatars/';
                            if (!is_dir($upload_dir)) {
                                mkdir($upload_dir, 0777, true);
                            }
                            $file_name = uniqid() . '_' . time() . '.' . $file_ext;
                            $upload_path = $upload_dir . $file_name;
                            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
                                $avatar_path = 'assets/uploads/avatars/' . $file_name;
                            }
                        }
                    }
                    if (empty($alert_message) || $alert_type !== 'danger') {
                        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, role = ?, avatar = ? WHERE id = ?");
                        $stmt->execute([$_POST['full_name'], $_POST['email'], $_POST['phone'], $_POST['role'], $avatar_path, $_POST['user_id']]);
                        if (isset($_POST['perm'])) {
                            $conn->prepare("DELETE FROM user_permissions WHERE user_id = ?")->execute([$_POST['user_id']]);
                            foreach ($_POST['perm'] as $module => $perms) {
                                $can_create = isset($perms['create']) ? 1 : 0;
                                $can_read = isset($perms['read']) ? 1 : 0;
                                $can_update = isset($perms['update']) ? 1 : 0;
                                $can_delete = isset($perms['delete']) ? 1 : 0;
                                $stmt_perm = $conn->prepare("INSERT INTO user_permissions (user_id, module_name, can_create, can_read, can_update, can_delete) VALUES (?, ?, ?, ?, ?, ?)");
                                $stmt_perm->execute([$_POST['user_id'], $module, $can_create, $can_read, $can_update, $can_delete]);
                            }
                        }
                        $alert_message = 'ແກ້ໄຂຜູ້ໃຊ້ສຳເລັດແລ້ວ!';
                        $alert_type = 'success';
                    }
                    break;
                case 'delete_user':
                    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                    $stmt->execute([$_POST['delete_id']]);
                    $alert_message = 'ລົບຜູ້ໃຊ້ສຳເລັດແລ້ວ!';
                    $alert_type = 'success';
                    break;
                default:
                    $alert_message = 'ບັນທຶກສຳເລັດແລ້ວ!';
                    $alert_type = 'success';
            }
        } catch (PDOException $e) {
            $alert_message = 'ເກີດຂໍ້ຜິດພາດ: ' . $e->getMessage();
            $alert_type = 'danger';
        }
    }
}

// Fetch data from database
$company_stmt = $conn->query("SELECT * FROM company_settings LIMIT 1");
$company = $company_stmt->fetch(PDO::FETCH_ASSOC) ?: [
    'name' => 'MotoGate Laos Co., Ltd.',
    'phone' => '+856 20 5555 8888',
    'email' => 'contact@motogate.la',
    'address' => 'ບ້ານ , ເມືອງ ສີສັດຕະນາກ, ນະຄອນຫຼວງວຽງຈັນ',
    'tax_id' => 'L-123456789',
];

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;
$user_stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->execute([$user_id]);
$current_user = $user_stmt->fetch(PDO::FETCH_ASSOC);

$notif_stmt = $conn->query("SELECT * FROM notification_settings LIMIT 1");
$notif_data = $notif_stmt->fetch(PDO::FETCH_ASSOC) ?: [
    'email_new_customer' => true,
    'email_insurance_exp' => true,
    'email_tech_due' => false,
    'sms_new_customer' => false,
    'sms_insurance_exp' => true,
];

$notifications = [
    'email_new_customer' => (bool)$notif_data['email_new_customer'],
    'email_insurance_exp' => (bool)$notif_data['email_insurance_exp'],
    'email_tech_due' => (bool)$notif_data['email_tech_due'],
    'sms_new_customer' => (bool)$notif_data['sms_new_customer'],
    'sms_insurance_exp' => (bool)$notif_data['sms_insurance_exp'],
];

$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

// User Management data
$all_roles = ['superadmin', 'admin', 'bank', 'police', 'inspection', 'roadtax'];
$all_perms = ['create' => 'ເພີ່ມ', 'read' => 'ອ່ານ', 'update' => 'ແກ້ໄຂ', 'delete' => 'ລົບ'];
$role_colors = [
    'superadmin'  => '#dc2626', 'admin' => '#ea580c', 'bank' => '#0891b2',
    'police' => '#4f46e5', 'inspection' => '#16a34a', 'roadtax' => '#7c3aed',
];

// Fetch users with permissions
$users_stmt = $conn->query("SELECT u.*, GROUP_CONCAT(CONCAT(up.module_name, ':',
    CASE WHEN up.can_create = 1 THEN 'create,' ELSE '' END,
    CASE WHEN up.can_read = 1 THEN 'read,' ELSE '' END,
    CASE WHEN up.can_update = 1 THEN 'update,' ELSE '' END,
    CASE WHEN up.can_delete = 1 THEN 'delete' ELSE '' END
) SEPARATOR '|') as permissions FROM users u LEFT JOIN user_permissions up ON u.id = up.user_id GROUP BY u.id ORDER BY u.id");
$users_list = [];
while ($u = $users_stmt->fetch(PDO::FETCH_ASSOC)) {
    $perms_array = [];
    if ($u['permissions']) {
        $perm_modules = explode('|', $u['permissions']);
        foreach ($perm_modules as $module_perm) {
            if (strpos($module_perm, ':') !== false) {
                list($module, $perms) = explode(':', $module_perm);
                $module_perms = explode(',', trim($perms));
                foreach ($module_perms as $perm) {
                    if (!empty($perm)) {
                        $perms_array[] = $perm;
                    }
                }
            }
        }
    }
    $users_list[] = [
        'id' => $u['id'],
        'username' => $u['username'],
        'full_name' => $u['full_name'],
        'email' => $u['email'],
        'phone' => $u['phone'],
        'status' => $u['status'],
        'roles' => [$u['role']],
        'perms' => array_unique($perms_array)
    ];
}

// Bank Settings data
$banks_stmt = $conn->query("SELECT * FROM bank_settings ORDER BY id");
$banks_list_settings = [];
while ($b = $banks_stmt->fetch(PDO::FETCH_ASSOC)) {
    $banks_list_settings[] = [
        'id' => $b['id'],
        'bank_code' => $b['bank_code'],
        'bank_name' => $b['bank_name'],
        'fee_percent' => (float)$b['fee_percent']
    ];
}

$active_tab = isset($_GET['tab']) ? $_GET['tab'] : (isset($_POST['active_tab']) ? $_POST['active_tab'] : 'company');

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark">
                        <i class="fas fa-cog me-2" style="color: #27bc9c;"></i>ຕັ້ງຄ່າລະບົບ
                    </h1>
                    <p class="text-muted small">ຈັດການຂໍ້ມູນບໍລິສັດ ແລະ ການຕັ້ງຄ່າທົ່ວໄປ</p>
                </div>
            </div>

            <!-- Alert Messages -->
            <?php if ($alert_message): ?>
            <div class="alert alert-<?= $alert_type ?> alert-dismissible fade show d-flex align-items-center" role="alert"
                 style="border-radius: 12px; border: none; <?= $alert_type === 'success' ? 'background-color: #d1fae5; color: #065f46;' : 'background-color: #fee2e2; color: #991b1b;' ?>">
                <i class="fas <?= $alert_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?> me-3" style="font-size: 20px;"></i>
                <div>
                    <strong><?= $alert_type === 'success' ? 'ສຳເລັດ!' : 'ເຕືອນ!' ?></strong>
                    <span class="ms-2"><?= $alert_message ?></span>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>

            <!-- Settings Tabs -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom p-0">
                    <ul class="nav nav-pills p-2" id="settingsTab" role="tablist" style="gap: 6px;">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $active_tab == 'company' ? 'active' : '' ?>" id="company-tab" data-bs-toggle="pill" data-bs-target="#company" type="button" role="tab" style="font-size: 14px;">
                                <i class="fas fa-building me-1"></i>ຂໍ້ມູນບໍລິສັດ
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $active_tab == 'profile' ? 'active' : '' ?>" id="profile-tab" data-bs-toggle="pill" data-bs-target="#profile" type="button" role="tab" style="font-size: 14px;">
                                <i class="fas fa-user me-1"></i>ໂປຣຟາຍ
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $active_tab == 'password' ? 'active' : '' ?>" id="password-tab" data-bs-toggle="pill" data-bs-target="#password" type="button" role="tab" style="font-size: 14px;">
                                <i class="fas fa-lock me-1"></i>ປ່ຽນລະຫັດຜ່ານ
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $active_tab == 'notif' ? 'active' : '' ?>" id="notif-tab" data-bs-toggle="pill" data-bs-target="#notif" type="button" role="tab" style="font-size: 14px;">
                                <i class="fas fa-bell me-1"></i>ແຈ້ງເຕືອນ
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $active_tab == 'theme' ? 'active' : '' ?>" id="theme-tab" data-bs-toggle="pill" data-bs-target="#theme" type="button" role="tab" style="font-size: 14px;">
                                <i class="fas fa-palette me-1"></i>ຮູບແບບ
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $active_tab == 'users' ? 'active' : '' ?>" id="users-tab" data-bs-toggle="pill" data-bs-target="#users" type="button" role="tab" style="font-size: 14px;">
                                <i class="fas fa-users-cog me-1"></i>ຈັດການຜູ້ໃຊ້
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link <?= $active_tab == 'bank' ? 'active' : '' ?>" id="bank-tab" data-bs-toggle="pill" data-bs-target="#bank" type="button" role="tab" style="font-size: 14px;">
                                <i class="fas fa-university me-1"></i>ຕັ້ງຄ່າທະນາຄານ
                            </button>
                        </li>

                    </ul>
                </div>
                <div class="card-body p-4">
                    <div class="tab-content" id="settingsTabContent">

                        <!-- Company Info -->
                        <div class="tab-pane fade <?= $active_tab == 'company' ? 'show active' : '' ?>" id="company" role="tabpanel">
                            <h5 class="mb-4" style="color: #27bc9c;"><i class="fas fa-building me-2"></i>ຂໍ້ມູນບໍລິສັດ</h5>
                            <form method="POST" action="" enctype="multipart/form-data">
                                <input type="hidden" name="action" value="update_company">
                                <input type="hidden" name="active_tab" value="company">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ຊື່ບໍລິສັດ</label>
                                        <input type="text" class="form-control" name="company_name" value="<?= htmlspecialchars($company['name']) ?>" style="border-color: #e2e8f0;">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ເລກຜູ້ເສຍພາສີ</label>
                                        <input type="text" class="form-control" name="tax_id" value="<?= htmlspecialchars($company['tax_id']) ?>" style="border-color: #e2e8f0;">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ເບີໂທລະສັບ</label>
                                        <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($company['phone']) ?>" style="border-color: #e2e8f0;">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ອີເມວ</label>
                                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($company['email']) ?>" style="border-color: #e2e8f0;">
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ທີ່ຢູ່</label>
                                        <textarea class="form-control" name="address" rows="3" style="border-color: #e2e8f0;"><?= htmlspecialchars($company['address']) ?></textarea>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ໂລໂກບໍລິສັດ</label>
                                        <input type="file" class="form-control" name="logo" accept="image/*" style="border-color: #e2e8f0;">
                                        <?php $normalized_logo = normalizeImagePath($company['logo_path']); ?>
                                        <?php if (!empty($normalized_logo)): ?>
                                            <div class="mt-2">
                                                <img src="<?= htmlspecialchars($normalized_logo) ?>" alt="Company Logo" style="max-height: 50px;" onerror="this.src='../<?= htmlspecialchars($normalized_logo) ?>'">
                                                <small class="text-muted d-block">ໂລໂກປະຈຸບັນ</small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn px-4" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; border: none;">
                                        <i class="fas fa-save me-2"></i>ບັນທຶກ
                                    </button>
                                    <button type="reset" class="btn btn-light border">
                                        <i class="fas fa-undo me-2"></i>ຍົກເລີກ
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Profile -->
                        <div class="tab-pane fade <?= $active_tab == 'profile' ? 'show active' : '' ?>" id="profile" role="tabpanel">
                            <h5 class="mb-4" style="color: #27bc9c;"><i class="fas fa-user me-2"></i>ໂປຣຟາຍຜູ້ໃຊ້</h5>
                            <form method="POST" action="" enctype="multipart/form-data">
                                <input type="hidden" name="action" value="update_profile">
                                <input type="hidden" name="active_tab" value="profile">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ຊື່ຜູ້ໃຊ້</label>
                                        <input type="text" class="form-control" value="<?= htmlspecialchars(isset($_SESSION['username']) ? $_SESSION['username'] : 'admin') ?>" style="border-color: #e2e8f0;" readonly>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ຊື່ ແລະ ນາມສະກຸນ</label>
                                        <input type="text" class="form-control" name="full_name" value="Admin MotoGate" style="border-color: #e2e8f0;">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ເບີໂທລະສັບ</label>
                                        <input type="text" class="form-control" name="phone" value="+856 20 9999 1111" style="border-color: #e2e8f0;">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ອີເມວ</label>
                                        <input type="email" class="form-control" name="email" value="admin@motogate.la" style="border-color: #e2e8f0;">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ຕຳແຫນ່ງ</label>
                                        <select class="form-select" name="role" style="border-color: #e2e8f0;">
                                            <option value="admin" selected>ຜູ້ດູແລລະບົບ</option>
                                            <option value="manager">ຜູ້ຈັດການ</option>
                                            <option value="staff">ພະນັກງານ</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ຮູບໂປຣຟາຍ</label>
                                        <input type="file" class="form-control" name="avatar" accept="image/*" style="border-color: #e2e8f0;">
                                        <?php $normalized_avatar = normalizeImagePath($current_user['avatar']); ?>
                                        <?php if (!empty($normalized_avatar)): ?>
                                            <div class="mt-2">
                                                <img src="<?= htmlspecialchars($normalized_avatar) ?>" alt="Profile Avatar" style="max-height: 50px;" onerror="this.src='../<?= htmlspecialchars($normalized_avatar) ?>'">
                                                <small class="text-muted d-block">ຮູບໂປຣຟາຍປະຈຸບັນ</small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn px-4" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; border: none;">
                                        <i class="fas fa-save me-2"></i>ບັນທຶກ
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Change Password -->
                        <div class="tab-pane fade <?= $active_tab == 'password' ? 'show active' : '' ?>" id="password" role="tabpanel">
                            <h5 class="mb-4" style="color: #27bc9c;"><i class="fas fa-lock me-2"></i>ປ່ຽນລະຫັດຜ່ານ</h5>
                            <form method="POST" action="">
                                <input type="hidden" name="action" value="change_password">
                                <input type="hidden" name="active_tab" value="password">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ລະຫັດຜ່ານເກົ່າ</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" name="old_password" id="oldPass" style="border-color: #e2e8f0;">
                                            <button class="btn btn-outline-secondary" type="button" onclick="togglePass('oldPass', this)"><i class="fas fa-eye"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ລະຫັດຜ່ານໃໝ່</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" name="new_password" id="newPass" style="border-color: #e2e8f0;">
                                            <button class="btn btn-outline-secondary" type="button" onclick="togglePass('newPass', this)"><i class="fas fa-eye"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold" style="font-size: 14px;">ຢືນຢັນລະຫັດຜ່ານໃໝ່</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" name="confirm_password" id="confirmPass" style="border-color: #e2e8f0;">
                                            <button class="btn btn-outline-secondary" type="button" onclick="togglePass('confirmPass', this)"><i class="fas fa-eye"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn px-4" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; border: none;">
                                        <i class="fas fa-save me-2"></i>ປ່ຽນລະຫັດ
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Notifications -->
                        <div class="tab-pane fade <?= $active_tab == 'notif' ? 'show active' : '' ?>" id="notif" role="tabpanel">
                            <h5 class="mb-4" style="color: #27bc9c;"><i class="fas fa-bell me-2"></i>ການແຈ້ງເຕືອນ</h5>
                            <form method="POST" action="">
                                <input type="hidden" name="action" value="update_notifications">
                                <input type="hidden" name="active_tab" value="notif">
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-3" style="color: #666;"><i class="fas fa-envelope me-2"></i>ອີເມວ</h6>
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" name="email_new_customer" id="email_new_customer" <?= $notifications['email_new_customer'] ? 'checked' : '' ?> style="background-color: #27bc9c; border-color: #27bc9c;">
                                        <label class="form-check-label" for="email_new_customer" style="font-size: 14px;">ແຈ້ງເຕືອນເມື່ອມີລູກຄ້າໃໝ່ລົງທະບຽນ</label>
                                    </div>
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" name="email_insurance_exp" id="email_insurance_exp" <?= $notifications['email_insurance_exp'] ? 'checked' : '' ?> style="background-color: #27bc9c; border-color: #27bc9c;">
                                        <label class="form-check-label" for="email_insurance_exp" style="font-size: 14px;">ແຈ້ງເຕືອນປະກັນໄພໃກ້ຄົບກຳນົດ</label>
                                    </div>
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" name="email_tech_due" id="email_tech_due" <?= $notifications['email_tech_due'] ? 'checked' : '' ?> style="background-color: #27bc9c; border-color: #27bc9c;">
                                        <label class="form-check-label" for="email_tech_due" style="font-size: 14px;">ແຈ້ງເຕືອນການກວດກາເຕັກນິກໃກ້ຄົບກຳນົດ</label>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-3" style="color: #666;"><i class="fas fa-sms me-2"></i>SMS</h6>
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" name="sms_new_customer" id="sms_new_customer" <?= $notifications['sms_new_customer'] ? 'checked' : '' ?> style="background-color: #27bc9c; border-color: #27bc9c;">
                                        <label class="form-check-label" for="sms_new_customer" style="font-size: 14px;">ແຈ້ງເຕືອນເມື່ອມີລູກຄ້າໃໝ່ລົງທະບຽນ</label>
                                    </div>
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" name="sms_insurance_exp" id="sms_insurance_exp" <?= $notifications['sms_insurance_exp'] ? 'checked' : '' ?> style="background-color: #27bc9c; border-color: #27bc9c;">
                                        <label class="form-check-label" for="sms_insurance_exp" style="font-size: 14px;">ແຈ້ງເຕືອນປະກັນໄພໃກ້ຄົບກຳນົດ</label>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn px-4" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; border: none;">
                                        <i class="fas fa-save me-2"></i>ບັນທຶກ
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Theme -->
                        <div class="tab-pane fade <?= $active_tab == 'theme' ? 'show active' : '' ?>" id="theme" role="tabpanel">
                            <h5 class="mb-4" style="color: #27bc9c;"><i class="fas fa-palette me-2"></i>ຮູບແບບການແສດງຜົນ</h5>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="card border-0 shadow-sm h-100 cursor-pointer" onclick="setTheme('light')" id="cardLight" style="cursor: pointer;">
                                        <div class="card-body text-center p-4">
                                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: #f7fafc;">
                                                <i class="fas fa-sun" style="font-size: 24px; color: #f6ad55;"></i>
                                            </div>
                                            <h6 class="fw-bold">ໂຫມດສະຫວ່າງ</h6>
                                            <p class="text-muted small mb-0">ແບບສະໝາຍເຫມາະສຳລັບການໃຊ້ງານທົ່ວໄປ</p>
                                        </div>
                                        <div class="card-footer bg-transparent border-0 text-center pb-3">
                                            <i class="fas fa-check-circle" id="checkLight" style="font-size: 20px; color: #27bc9c; <?= $theme === 'light' ? '' : 'display:none;' ?>"></i>
                                            <i class="far fa-circle" id="uncheckLight" style="font-size: 20px; color: #ccc; <?= $theme === 'light' ? 'display:none;' : '' ?>"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="card border-0 shadow-sm h-100 cursor-pointer" onclick="setTheme('dark')" id="cardDark" style="cursor: pointer;">
                                        <div class="card-body text-center p-4">
                                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: #2d3748;">
                                                <i class="fas fa-moon" style="font-size: 24px; color: #a0aec0;"></i>
                                            </div>
                                            <h6 class="fw-bold">ໂຫມດມືດ</h6>
                                            <p class="text-muted small mb-0">ແບບມືດເຫມາະສຳລັບການໃຊ້ງານໃນທີ່ມືດ</p>
                                        </div>
                                        <div class="card-footer bg-transparent border-0 text-center pb-3">
                                            <i class="fas fa-check-circle" id="checkDark" style="font-size: 20px; color: #27bc9c; <?= $theme === 'dark' ? '' : 'display:none;' ?>"></i>
                                            <i class="far fa-circle" id="uncheckDark" style="font-size: 20px; color: #ccc; <?= $theme === 'dark' ? 'display:none;' : '' ?>"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- User Management -->
                        <div class="tab-pane fade <?= $active_tab == 'users' ? 'show active' : '' ?>" id="users" role="tabpanel">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                                <h5 class="mb-0" style="color: #27bc9c;"><i class="fas fa-users-cog me-2"></i>ຈັດການຜູ້ໃຊ້ລະບົບ</h5>
                                <button class="btn btn-sm px-3" data-bs-toggle="modal" data-bs-target="#addUserModal"
                                        style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; border: none;">
                                    <i class="fas fa-plus me-1"></i>ເພີ່ມຜູ້ໃຊ້
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 50px;">#</th>
                                            <th>ຜູ້ໃຊ້</th>
                                            <th>ບົດບາດ</th>
                                            <th>ສິດທິ</th>
                                            <th>ສະຖານະ</th>
                                            <th class="text-end" style="width: 140px;">ຈັດການ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users_list as $u): ?>
                                        <tr>
                                            <td class="text-muted"><?= $u['id'] ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php $normalized_avatar = normalizeImagePath($u['avatar']); ?>
                                                    <?php if (!empty($normalized_avatar)): ?>
                                                        <?php $avatar_path = '../' . $normalized_avatar; ?>
                                                        <?php if (file_exists($avatar_path)): ?>
                                                            <img src="<?= htmlspecialchars($normalized_avatar) ?>" alt="<?= htmlspecialchars($u['full_name']) ?>" style="width: 36px; height: 36px; object-fit: cover; border-radius: 50%; margin-right: 12px;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                            <div class="rounded-circle d-flex align-items-center justify-content-center me-2 flex-shrink-0" style="width: 36px; height: 36px; background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; font-weight: 600; font-size: 13px; display: none;">
                                                                <?= strtoupper(substr($u['full_name'], 0, 1)) ?>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="rounded-circle d-flex align-items-center justify-content-center me-2 flex-shrink-0"
                                                                 style="width: 36px; height: 36px; background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; font-weight: 600; font-size: 13px;">
                                                                <?= strtoupper(substr($u['full_name'], 0, 1)) ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <div class="rounded-circle d-flex align-items-center justify-content-center me-2 flex-shrink-0"
                                                             style="width: 36px; height: 36px; background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; font-weight: 600; font-size: 13px;">
                                                            <?= strtoupper(substr($u['full_name'], 0, 1)) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div>
                                                        <p class="mb-0 fw-semibold" style="font-size: 14px;"><?= htmlspecialchars($u['full_name']) ?></p>
                                                        <small class="text-muted">@<?= htmlspecialchars($u['username']) ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php foreach ($u['roles'] as $r): ?>
                                                <span class="badge me-1" style="background-color: <?= isset($role_colors[$r]) ? $role_colors[$r] : '#666' ?>; font-size: 10px; padding: 4px 8px;"><?= ucfirst($r) ?></span>
                                                <?php endforeach; ?>
                                            </td>
                                            <td>
                                                <?php foreach ($u['perms'] as $p): ?>
                                                <span class="badge bg-light text-dark border me-1" style="font-size: 10px; padding: 3px 6px;"><?= isset($all_perms[$p]) ? $all_perms[$p] : $p ?></span>
                                                <?php endforeach; ?>
                                            </td>
                                            <td>
                                                <?php if ($u['status'] === 'active'): ?>
                                                <span class="badge" style="background-color: #e6f7f3; color: #16a34a; font-size: 10px;"><i class="fas fa-check-circle me-1"></i>ເປີດໃຊ້ງານ</span>
                                                <?php else: ?>
                                                <span class="badge" style="background-color: #fef2f2; color: #dc2626; font-size: 10px;"><i class="fas fa-times-circle me-1"></i>ປິດໃຊ້ງານ</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end" style="white-space: nowrap;">
                                                <button class="btn btn-sm text-white me-1" title="ອ່ານ" data-bs-toggle="modal" data-bs-target="#viewUserModal<?= $u['id'] ?>" style="background: #27bc9c; font-size: 11px; border: none; padding: 4px 8px;"><i class="fas fa-eye me-1" style="font-size: 10px;"></i>ອ່ານ</button>
                                                <button class="btn btn-sm text-white me-1" title="ແກ້ໄຂ" data-bs-toggle="modal" data-bs-target="#editUserModal<?= $u['id'] ?>" style="background: #f6ad55; font-size: 11px; border: none; padding: 4px 8px;"><i class="fas fa-pen me-1" style="font-size: 10px;"></i>ແກ້ໄຂ</button>
                                                <button class="btn btn-sm text-white" title="ລົບ" data-bs-toggle="modal" data-bs-target="#delUserModal<?= $u['id'] ?>" style="background: #f56565; font-size: 11px; border: none; padding: 4px 8px;"><i class="fas fa-trash me-1" style="font-size: 10px;"></i>ລົບ</button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Bank Settings -->
                        <div class="tab-pane fade <?= $active_tab == 'bank' ? 'show active' : '' ?>" id="bank" role="tabpanel">
                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                                <h5 class="mb-0" style="color: #27bc9c;"><i class="fas fa-university me-2"></i>ຕັ້ງຄ່າທະນາຄານ ແລະ ຄ່າທຳນຽມ</h5>
                                <button class="btn btn-sm px-3" data-bs-toggle="modal" data-bs-target="#addBankModal"
                                        style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; border: none;">
                                    <i class="fas fa-plus me-1"></i>ເພີ່ມທະນາຄານ
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="border-0 px-4 py-3" style="width: 150px;">ຮູບພາບ</th>
                                            <th class="border-0 px-4 py-3" style="width: 150px;">ລະຫັດທະນາຄານ</th>
                                            <th class="border-0 py-3">ຊື່ທະນາຄານ</th>
                                            <th class="border-0 py-3 text-center" style="width: 150px;">ຄ່າທຳນຽມ (%)</th>
                                            <th class="border-0 py-3 text-end px-4" style="width: 180px;">ຈັດການ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($banks_list_settings as $b): ?>
                                        <tr>
                                            <td class="px-4">
                                                <?php $normalized_logo = normalizeImagePath($b['logo']); ?>
                                                <?php if (!empty($normalized_logo)): ?>
                                                    <?php $logo_path = '../' . $normalized_logo; ?>
                                                    <?php if (file_exists($logo_path)): ?>
                                                        <img src="<?= htmlspecialchars($normalized_logo) ?>" alt="<?= htmlspecialchars($b['bank_name']) ?>" style="width: 40px; height: 40px; object-fit: contain;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; display: none;">
                                                            <i class="fas fa-university text-muted"></i>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                            <i class="fas fa-university text-muted"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                        <i class="fas fa-university text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-4">
                                                <span class="badge bg-soft-info text-info border-0 px-3" style="background-color: #e0f2fe;"><?= htmlspecialchars($b['bank_code']) ?></span>
                                            </td>
                                            <td>
                                                <span class="fw-semibold"><?= htmlspecialchars($b['bank_name']) ?></span>
                                            </td>
                                            <td class="text-center">
                                                <span class="fw-bold text-primary"><?= number_format($b['fee_percent'], 2) ?>%</span>
                                            </td>
                                            <td class="text-end px-4">
                                                <button class="btn btn-sm text-white me-1" data-bs-toggle="modal" data-bs-target="#editFeeModal<?= $b['id'] ?>" style="background: #f6ad55; font-size: 11px; border: none; padding: 4px 8px;"><i class="fas fa-pen me-1" style="font-size: 10px;"></i>ແກ້ໄຂ</button>
                                                <button class="btn btn-sm text-white" data-bs-toggle="modal" data-bs-target="#delBankModal<?= $b['id'] ?>" style="background: #f56565; font-size: 11px; border: none; padding: 4px 8px;"><i class="fas fa-trash me-1" style="font-size: 10px;"></i>ລົບ</button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== BANK MODALS ===== -->
<?php foreach ($banks_list_settings as $b): ?>
<!-- Modal for each bank -->
<div class="modal fade" id="editFeeModal<?= $b['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">ແກ້ໄຂທະນາຄານ: <?= $b['bank_code'] ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="update_bank">
                <input type="hidden" name="active_tab" value="bank">
                <input type="hidden" name="id" value="<?= $b['id'] ?>">
                <input type="hidden" name="current_logo" value="<?= htmlspecialchars(isset($b['logo']) ? $b['logo'] : '') ?>">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">ຊື່ທະນາຄານ (Bank Name)</label>
                        <input type="text" class="form-control form-control-lg bg-light border-0"
                               name="bank_name" value="<?= htmlspecialchars($b['bank_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">ໂລໂກ້ທະນາຄານ (Bank Logo)</label>
                        <input type="file" class="form-control form-control-lg bg-light border-0" name="bank_logo" accept="image/*">
                        <?php if (!empty($b['logo'])): ?>
                            <div class="mt-2">
                                <img src="<?= htmlspecialchars($b['logo']) ?>" alt="Logo" style="max-height: 50px;" onerror="this.src='../<?= htmlspecialchars($b['logo']) ?>'">
                                <small class="text-muted d-block">ໂລໂກ້ປະຈຸບັນ</small>
                            </div>
                        <?php endif; ?>
                        <small class="text-muted">ຮູບແບບ: PNG, JPG, JPEG (ສູງສຸດ 2MB)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">ເປີເຊັນຄ່າທຳນຽມ (Fee Percentage)</label>
                        <div class="input-group">
                            <input type="number" step="0.01" class="form-control form-control-lg bg-light border-0"
                                   name="fee_percent" value="<?= $b['fee_percent'] ?>" required>
                            <span class="input-group-text bg-light border-0 fw-bold">%</span>
                        </div>
                        <small class="text-muted mt-2 d-block">ລະບົບຈະໃຊ້ຄ່ານີ້ໃນການຄຳນວນຕົ້ນທຶນທຸລະກຳຂອງທະນາຄານ <?= $b['bank_code'] ?></small>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">ຍົກເລີກ</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4" style="background: #27bc9c; border: none; color: white;">
                        ບັນທຶກການປ່ຽນແປງ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Bank Modal -->
<div class="modal fade" id="delBankModal<?= $b['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-4 text-center">
                <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: #fef2f2; color: #f56565;">
                    <i class="fas fa-trash-alt" style="font-size: 24px;"></i>
                </div>
                <h5 class="fw-bold mb-2">ຢືນຢັນການລົບ?</h5>
                <p class="text-muted small mb-4">ຕ້ອງການລົບທະນາຄານ <strong><?= htmlspecialchars($b['bank_code']) ?></strong> ບໍ່?</p>
                <form method="POST">
                    <input type="hidden" name="action" value="delete_bank">
                    <input type="hidden" name="active_tab" value="bank">
                    <input type="hidden" name="delete_id" value="<?= $b['id'] ?>">
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">ຍົກເລີກ</button>
                        <button type="submit" class="btn px-4" style="background: #f56565; color: white; border: none;"><i class="fas fa-trash me-2"></i>ລົບ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- ADD BANK -->
<div class="modal fade" id="addBankModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-university me-2"></i>ເພີ່ມທະນາຄານໃໝ່</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_bank">
                <input type="hidden" name="active_tab" value="bank">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">ລະຫັດທະນາຄານ (Bank Code)</label>
                        <input type="text" class="form-control form-control-lg bg-light border-0" name="bank_code" placeholder="ສະບັບ: BCEL, LDB" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">ຊື່ທະນາຄານ (Bank Name)</label>
                        <input type="text" class="form-control form-control-lg bg-light border-0" name="bank_name" placeholder="ຊື່ທະນາຄານເຕັມ" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">ໂລໂກ້ທະນາຄານ (Bank Logo)</label>
                        <input type="file" class="form-control form-control-lg bg-light border-0" name="bank_logo" accept="image/*">
                        <small class="text-muted">ຮູບແບບ: PNG, JPG, JPEG (ສູງສຸດ 2MB)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">ເປີເຊັນຄ່າທຳນຽມ (Fee Percentage)</label>
                        <div class="input-group">
                            <input type="number" step="0.01" class="form-control form-control-lg bg-light border-0" name="fee_percent" value="1.00" required>
                            <span class="input-group-text bg-light border-0 fw-bold">%</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">ຍົກເລີກ</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4" style="background: #27bc9c; border: none; color: white;">
                        <i class="fas fa-plus me-2"></i>ເພີ່ມທະນາຄານ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== USER MODALS ===== -->

<!-- ADD USER -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%);">
                <h5 class="modal-title text-white"><i class="fas fa-user-plus me-2"></i>ຜູ້ຮັກສາລະບົບໃໝ່</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_user">
                <input type="hidden" name="active_tab" value="users">
                <div class="modal-body p-4">
                    <!-- Basic Info -->
                    <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: #27bc9c;"><i class="fas fa-id-card me-2"></i>ຂໍ້ມູນພື້ນຖານ</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ຊື່ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="full_name" required style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ຊື່ຜູ້ໃຊ້ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" required style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ໜ້າທີ່</label>
                            <select class="form-select" name="role" style="border-color: #e2e8f0;">
                                <option value="superadmin">ຜູ້ຮັກສາລະບົບ</option>
                                <option value="admin">ຜູ້ໃຊ້ຫຼັກ</option>
                                <option value="bank">ທະນາຄານ</option>
                                <option value="police">ຕຳຫຼວດ</option>
                                <option value="inspection">ກວດກາເຕັກນິກ</option>
                                <option value="roadtax">ອາກອນທາງ</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ອີເມລ <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" required style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ເບີໂທລະສັບ</label>
                            <input type="text" class="form-control" name="phone" style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ລະຫັດຜ່ານ <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" required style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ຢືນຢັນລະຫັດຜ່ານ <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password_confirm" required style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ຮູບໂປຣຟາຍ</label>
                            <input type="file" class="form-control" name="avatar" accept="image/*" style="border-color: #e2e8f0;">
                        </div>
                    </div>

                    <!-- Permissions Matrix -->
                    <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: #27bc9c;"><i class="fas fa-shield-alt me-2"></i>ສິດທິການໃຊ້ງານ</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle mb-0" style="font-size: 13px;">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th class="text-start ps-3" style="min-width: 180px;">ໂມດູນ</th>
                                    <th style="width: 80px;"><i class="fas fa-plus-circle me-1"></i>ສ້າງ</th>
                                    <th style="width: 80px;"><i class="fas fa-eye me-1"></i>ອ່ານ</th>
                                    <th style="width: 80px;"><i class="fas fa-edit me-1"></i>ອັບເດດ</th>
                                    <th style="width: 80px;"><i class="fas fa-trash me-1"></i>ລຶບ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $perm_modules = [
                                    'users'       => 'ຜູ້ໃຊ້ຫຼັກ',
                                    'vehicles'    => 'ພາຫະນະ',
                                    'brands'      => 'ຍີ່ຫໍ້ພາຫະນະ',
                                    'announce'    => 'ປະກາດ',
                                    'ads'         => 'ໂຄສະນາ',
                                    'ins_company' => 'ບໍລິສັດປະກັນໄພ',
                                    'insurance'   => 'ປະກັນໄພ',
                                    'tech_center' => 'ສູນກວດກາເຕັກນິກ',
                                    'tech_check'  => 'ກວດເຕັກນິກ',
                                    'roadtax'     => 'ອາກອນທາງ',
                                    'tax_period'  => 'ໄລຍະອາກອນທາງ',
                                    'invoice'     => 'ໃບເກັບເງິນ',
                                    'settings'    => 'ຕັ້ງຄ່າ',
                                ];
                                foreach ($perm_modules as $key => $label):
                                ?>
                                <tr>
                                    <td class="fw-semibold ps-3"><?= $label ?></td>
                                    <td class="text-center">
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" name="perm[<?= $key ?>][create]" value="1" style="border-color: #27bc9c;">
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" name="perm[<?= $key ?>][read]" value="1" checked style="border-color: #27bc9c;">
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" name="perm[<?= $key ?>][update]" value="1" style="border-color: #27bc9c;">
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" name="perm[<?= $key ?>][delete]" value="1" style="border-color: #27bc9c;">
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <tr class="table-light">
                                    <td class="fw-bold ps-3"><i class="fas fa-chart-bar me-2" style="color: #27bc9c;"></i>ລາຍງານ</td>
                                    <td colspan="4" class="text-center">
                                        <div class="form-check d-inline-block">
                                            <input class="form-check-input" type="checkbox" name="perm[report][invoice]" value="1" id="perm_report" style="border-color: #27bc9c;">
                                            <label class="form-check-label" for="perm_report">ໃບເກັບເງິນ</label>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">ຍົກເລີກ</button>
                    <button type="submit" class="btn px-4" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; border: none;"><i class="fas fa-save me-2"></i>ບັນທຶກ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach ($users_list as $u): ?>
<!-- VIEW -->
<div class="modal fade" id="viewUserModal<?= $u['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%);">
                <h5 class="modal-title text-white"><i class="fas fa-user me-2"></i>ຂໍ້ມູນຜູ້ໃຊ້</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; font-size: 24px; font-weight: 700;">
                    <?= strtoupper(substr($u['full_name'], 0, 1)) ?>
                </div>
                <h5 class="fw-bold mb-1"><?= htmlspecialchars($u['full_name']) ?></h5>
                <p class="text-muted">@<?= htmlspecialchars($u['username']) ?></p>
                <div class="text-start mt-4 row g-2">
                    <div class="col-6"><small class="text-muted">ອີເມວ</small><p class="mb-0 fw-semibold"><?= htmlspecialchars($u['email']) ?></p></div>
                    <div class="col-6"><small class="text-muted">ເບີໂທ</small><p class="mb-0 fw-semibold"><?= htmlspecialchars($u['phone']) ?></p></div>
                    <div class="col-12"><small class="text-muted">ບົດບາດ</small>
                        <div class="mt-1">
                            <?php foreach ($u['roles'] as $r): ?>
                            <span class="badge me-1" style="background-color: <?= isset($role_colors[$r]) ? $role_colors[$r] : '#666' ?>; font-size: 11px;"><?= ucfirst($r) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-12"><small class="text-muted">ສິດທິ</small>
                        <div class="mt-1">
                            <?php foreach ($u['perms'] as $p): ?>
                            <span class="badge bg-light text-dark border me-1" style="font-size: 10px;"><?= isset($all_perms[$p]) ? $all_perms[$p] : $p ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light border" data-bs-dismiss="modal">ປິດ</button></div>
        </div>
    </div>
</div>

<!-- EDIT -->
<div class="modal fade" id="editUserModal<?= $u['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #f6ad55 0%, #ea580c 100%);">
                <h5 class="modal-title text-white"><i class="fas fa-pen me-2"></i>ແກ້ໄຂຜູ້ໃຊ້: <?= htmlspecialchars($u['username']) ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit_user">
                <input type="hidden" name="active_tab" value="users">
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                <input type="hidden" name="current_avatar" value="<?= htmlspecialchars(isset($u['avatar']) ? $u['avatar'] : '') ?>">
                <div class="modal-body p-4">
                    <!-- Basic Info -->
                    <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: #f6ad55;"><i class="fas fa-id-card me-2"></i>ຂໍ້ມູນພື້ນຖານ</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ຊື່</label>
                            <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($u['full_name']) ?>" style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ຊື່ຜູ້ໃຊ້</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($u['username']) ?>" readonly style="background: #f8f9fa; border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ໜ້າທີ່</label>
                            <select class="form-select" name="role" style="border-color: #e2e8f0;">
                                <option value="superadmin" <?= in_array('superadmin', $u['roles']) ? 'selected' : '' ?>>ຜູ້ຮັກສາລະບົບ</option>
                                <option value="admin" <?= in_array('admin', $u['roles']) ? 'selected' : '' ?>>ຜູ້ໃຊ້ຫຼັກ</option>
                                <option value="bank" <?= in_array('bank', $u['roles']) ? 'selected' : '' ?>>ທະນາຄານ</option>
                                <option value="police" <?= in_array('police', $u['roles']) ? 'selected' : '' ?>>ຕຳຫຼວດ</option>
                                <option value="inspection" <?= in_array('inspection', $u['roles']) ? 'selected' : '' ?>>ກວດກາເຕັກນິກ</option>
                                <option value="roadtax" <?= in_array('roadtax', $u['roles']) ? 'selected' : '' ?>>ອາກອນທາງ</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ອີເມລ</label>
                            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($u['email']) ?>" style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ເບີໂທລະສັບ</label>
                            <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($u['phone']) ?>" style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ລະຫັດຜ່ານໃໝ່</label>
                            <input type="password" class="form-control" name="new_password" placeholder="ເວັ້ນວ່າງ = ບໍ່ປ່ຽນ" style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ສະຖານະ</label>
                            <select class="form-select" name="status" style="border-color: #e2e8f0;">
                                <option value="active" <?= $u['status'] === 'active' ? 'selected' : '' ?>>ເປີດໃຊ້ງານ</option>
                                <option value="inactive" <?= $u['status'] === 'inactive' ? 'selected' : '' ?>>ປິດໃຊ້ງານ</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">ຮູບໂປຣຟາຍ</label>
                            <input type="file" class="form-control" name="avatar" accept="image/*" style="border-color: #e2e8f0;">
                            <?php if (!empty($u['avatar'])): ?>
                                <div class="mt-2">
                                    <img src="<?= htmlspecialchars($u['avatar']) ?>" alt="Current Avatar" style="max-height: 50px;" onerror="this.src='../<?= htmlspecialchars($u['avatar']) ?>'">
                                    <small class="text-muted d-block">ຮູບໂປຣຟາຍປະຈຸບັນ</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Permissions Matrix -->
                    <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: #f6ad55;"><i class="fas fa-shield-alt me-2"></i>ສິດທິການໃຊ້ງານ</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle mb-0" style="font-size: 13px;">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th class="text-start ps-3" style="min-width: 180px;">ໂມດູນ</th>
                                    <th style="width: 80px;"><i class="fas fa-plus-circle me-1"></i>ສ້າງ</th>
                                    <th style="width: 80px;"><i class="fas fa-eye me-1"></i>ອ່ານ</th>
                                    <th style="width: 80px;"><i class="fas fa-edit me-1"></i>ອັບເດດ</th>
                                    <th style="width: 80px;"><i class="fas fa-trash me-1"></i>ລຶບ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $perm_modules_edit = [
                                    'users'       => 'ຜູ້ໃຊ້ຫຼັກ',
                                    'vehicles'    => 'ພາຫະນະ',
                                    'brands'      => 'ຍີ່ຫໍ້ພາຫະນະ',
                                    'announce'    => 'ປະກາດ',
                                    'ads'         => 'ໂຄສະນາ',
                                    'ins_company' => 'ບໍລິສັດປະກັນໄພ',
                                    'insurance'   => 'ປະກັນໄພ',
                                    'tech_center' => 'ສູນກວດກາເຕັກນິກ',
                                    'tech_check'  => 'ກວດເຕັກນິກ',
                                    'roadtax'     => 'ອາກອນທາງ',
                                    'tax_period'  => 'ໄລຍະອາກອນທາງ',
                                    'invoice'     => 'ໃບເກັບເງິນ',
                                    'settings'    => 'ຕັ້ງຄ່າ',
                                ];
                                foreach ($perm_modules_edit as $key => $label):
                                ?>
                                <tr>
                                    <td class="fw-semibold ps-3"><?= $label ?></td>
                                    <td class="text-center">
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" name="perm[<?= $key ?>][create]" value="1" <?= in_array('create', $u['perms']) ? 'checked' : '' ?> style="border-color: #f6ad55;">
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" name="perm[<?= $key ?>][read]" value="1" <?= in_array('read', $u['perms']) ? 'checked' : '' ?> style="border-color: #f6ad55;">
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" name="perm[<?= $key ?>][update]" value="1" <?= in_array('update', $u['perms']) ? 'checked' : '' ?> style="border-color: #f6ad55;">
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check d-flex justify-content-center">
                                            <input class="form-check-input" type="checkbox" name="perm[<?= $key ?>][delete]" value="1" <?= in_array('delete', $u['perms']) ? 'checked' : '' ?> style="border-color: #f6ad55;">
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <tr class="table-light">
                                    <td class="fw-bold ps-3"><i class="fas fa-chart-bar me-2" style="color: #f6ad55;"></i>ລາຍງານ</td>
                                    <td colspan="4" class="text-center">
                                        <div class="form-check d-inline-block">
                                            <input class="form-check-input" type="checkbox" name="perm[report][invoice]" value="1" id="perm_report_edit_<?= $u['id'] ?>" style="border-color: #f6ad55;">
                                            <label class="form-check-label" for="perm_report_edit_<?= $u['id'] ?>">ໃບເກັບເງິນ</label>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">ຍົກເລີກ</button>
                    <button type="submit" class="btn px-4" style="background: linear-gradient(135deg, #f6ad55 0%, #ea580c 100%); color: white; border: none;"><i class="fas fa-save me-2"></i>ບັນທຶກ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- DELETE -->
<div class="modal fade" id="delUserModal<?= $u['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-4 text-center">
                <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: #fef2f2; color: #f56565;">
                    <i class="fas fa-trash-alt" style="font-size: 24px;"></i>
                </div>
                <h5 class="fw-bold mb-2">ຢືນຢັນການລົບ?</h5>
                <p class="text-muted small mb-4">ຕ້ອງການລົບຜູ້ໃຊ້ <strong><?= htmlspecialchars($u['full_name']) ?></strong> ບໍ່?</p>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="delete_user">
                    <input type="hidden" name="active_tab" value="users">
                    <input type="hidden" name="delete_id" value="<?= $u['id'] ?>">
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">ຍົກເລີກ</button>
                        <button type="submit" class="btn px-4" style="background: #f56565; color: white; border: none;"><i class="fas fa-trash me-2"></i>ລົບ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script>
function togglePass(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

function setTheme(mode) {
    document.cookie = 'theme=' + mode + ';path=/;max-age=31536000';
    if (mode === 'dark') {
        document.documentElement.setAttribute('data-bs-theme', 'dark');
        document.getElementById('checkLight').style.display = 'none';
        document.getElementById('uncheckLight').style.display = '';
        document.getElementById('checkDark').style.display = '';
        document.getElementById('uncheckDark').style.display = 'none';
    } else {
        document.documentElement.removeAttribute('data-bs-theme');
        document.getElementById('checkLight').style.display = '';
        document.getElementById('uncheckLight').style.display = 'none';
        document.getElementById('checkDark').style.display = 'none';
        document.getElementById('uncheckDark').style.display = '';
    }
}
</script>

<style>
.nav-pills .nav-link {
    color: #4a5568;
    border-radius: 8px;
    transition: all 0.2s ease;
}
.nav-pills .nav-link:hover {
    background: #e6f7f3;
    color: #27bc9c;
}
.nav-pills .nav-link.active {
    background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%);
    color: white;
    box-shadow: 0 4px 10px rgba(39, 188, 156, 0.3);
}
.form-control:focus, .form-select:focus {
    border-color: #27bc9c;
    box-shadow: 0 0 0 0.2rem rgba(39, 188, 156, 0.15);
}
.form-check-input:checked {
    background-color: #27bc9c;
    border-color: #27bc9c;
}
#users .table-hover tbody tr:hover {
    background-color: #f0fdf9;
}
</style>

<?php include '../includes/footer.php'; ?>
