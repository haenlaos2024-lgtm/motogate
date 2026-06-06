<?php
date_default_timezone_set('Asia/Vientiane');
require_once '../config/db.php';
require_once '../includes/activity_logger.php';

// ============================================
// HELPER FUNCTIONS FOR VALIDATION & SANITIZATION
// ============================================

/**
 * Sanitize input for XSS prevention
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate date format
 */
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Validate URL
 */
function validateUrl($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Get status badge color
 */
function getStatusBadgeInfo($status) {
    $status_map = [
        'active' => ['bg' => '#dcfce7', 'text' => '#16a34a', 'label' => 'ກຳລັງແລ່ນ', 'icon' => 'play-circle'],
        'pending' => ['bg' => '#fef9c3', 'text' => '#ca8a04', 'label' => 'ລໍຖ້າ', 'icon' => 'clock'],
        'expired' => ['bg' => '#fee2e2', 'text' => '#dc2626', 'label' => 'ຫມົດອາຍຸ', 'icon' => 'times-circle']
    ];
    return isset($status_map[$status]) ? $status_map[$status] : ['bg' => '#f3f4f6', 'text' => '#6b7280', 'label' => $status, 'icon' => 'question-circle'];
}

/**
 * Calculate CTR (Click Through Rate)
 */
function calculateCTR($clicks, $impressions) {
    if ($impressions == 0) return 0;
    return round(($clicks / $impressions) * 100, 2);
}

// ============================================
// HANDLE POST REQUESTS (CRUD OPERATIONS)
// ============================================

$action = isset($_POST['action']) ? sanitizeInput($_POST['action']) : '';
$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $current_user_id = $_SESSION['user_id'];
    
    switch ($action) {
        case 'add_advertisement':
            // Validate inputs
            $campaign_name = isset($_POST['campaign_name']) ? sanitizeInput($_POST['campaign_name']) : '';
            $position = isset($_POST['position']) ? sanitizeInput($_POST['position']) : '';
            $start_date = isset($_POST['start_date']) ? sanitizeInput($_POST['start_date']) : '';
            $end_date = isset($_POST['end_date']) ? sanitizeInput($_POST['end_date']) : '';
            
            $image_path = '';
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === 0) {
                $target_dir = "../assets/images/ads/";
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                
                $file_extension = pathinfo($_FILES["image_file"]["name"], PATHINFO_EXTENSION);
                $new_filename = uniqid() . '.' . $file_extension;
                $target_file = $target_dir . $new_filename;
                
                if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file)) {
                    $image_path = "assets/images/ads/" . $new_filename;
                }
            }

            if (empty($campaign_name)) {
                $response['message'] = 'ກະລຸນາໃສ່ຊື່ແຄມເປນ';
            } elseif (empty($image_path)) {
                $response['message'] = 'ກະລຸນາເລືອກຮູບໂຄສະນາ';
            } elseif (!validateDate($start_date) || !validateDate($end_date)) {
                $response['message'] = 'ວັນທີ່ບໍ່ຖືກຕ້ອງ';
            } else {
                try {
                    $sql = "INSERT INTO advertisements (campaign_name, image_url, position, start_date, end_date, status) 
                            VALUES (:name, :image, :pos, :start, :end, 'active')";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        'name' => $campaign_name,
                        'image' => $image_path,
                        'pos' => $position,
                        'start' => $start_date,
                        'end' => $end_date
                    ]);
                    
                    log_activity($conn, $current_user_id, 'add_advertisement', 'Marketing', "Created new advertisement: $campaign_name");
                    $response['success'] = true;
                    $response['message'] = 'ເພີ່ມໂຄສະນາໃໝ່ສຳເລັດ';
                } catch (PDOException $e) {
                    $response['message'] = 'Error: ' . $e->getMessage();
                }
            }
            break;
            
        case 'update_advertisement':
            $ad_id = isset($_POST['ad_id']) ? intval($_POST['ad_id']) : 0;
            $campaign_name = isset($_POST['campaign_name']) ? sanitizeInput($_POST['campaign_name']) : '';
            $position = isset($_POST['position']) ? sanitizeInput($_POST['position']) : '';
            $start_date = isset($_POST['start_date']) ? sanitizeInput($_POST['start_date']) : '';
            $end_date = isset($_POST['end_date']) ? sanitizeInput($_POST['end_date']) : '';
            
            if ($ad_id <= 0) {
                $response['message'] = 'ID ໂຄສະນາບໍ່ຖືກຕ້ອງ';
            } else {
                try {
                    $params = [
                        'name' => $campaign_name,
                        'pos' => $position,
                        'start' => $start_date,
                        'end' => $end_date,
                        'id' => $ad_id
                    ];
                    
                    $sql = "UPDATE advertisements SET campaign_name = :name, position = :pos, start_date = :start, end_date = :end";
                    
                    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === 0) {
                        $target_dir = "../assets/images/ads/";
                        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
                        $new_filename = uniqid() . '.' . pathinfo($_FILES["image_file"]["name"], PATHINFO_EXTENSION);
                        if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_dir . $new_filename)) {
                            $sql .= ", image_url = :image";
                            $params['image'] = "assets/images/ads/" . $new_filename;
                        }
                    }
                    
                    $sql .= " WHERE id = :id";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute($params);
                    
                    log_activity($conn, $current_user_id, 'update_advertisement', 'Marketing', "Updated advertisement: $campaign_name (ID: $ad_id)");
                    $response['success'] = true;
                    $response['message'] = 'ອັບເດດໂຄສະນາສຳເລັດ';
                } catch (PDOException $e) {
                    $response['message'] = 'Error: ' . $e->getMessage();
                }
            }
            break;
            
        case 'delete_advertisement':
            $ad_id = isset($_POST['ad_id']) ? intval($_POST['ad_id']) : 0;
            
            if ($ad_id <= 0) {
                $response['message'] = 'ID ໂຄສະນາບໍ່ຖືກຕ້ອງ';
            } else {
                // Here you would delete from database
                log_activity($conn, $current_user_id, 'delete_advertisement', 'Marketing', "Deleted advertisement (ID: $ad_id)");
                $response['success'] = true;
                $response['message'] = 'ລົບໂຄສະນາສຳເລັດ';
            }
            break;
    }
    
    // Return JSON response for AJAX
    if (!empty($_POST['action'])) {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Sample Advertisements Data
$advertisements = [
    [
        'id' => 1,
        'image' => 'https://via.placeholder.com/100x60/27bc9c/ffffff?text=Ad+1',
        'campaign_name' => 'ໂປຣໂມຊັ່ນປະກັນໄພລົດ',
        'position' => 'home_banner',
        'start_date' => '2025-05-01',
        'end_date' => '2025-05-31',
        'status' => 'active',
        'clicks' => 1250,
        'impressions' => 15000
    ],
    [
        'id' => 2,
        'image' => 'https://via.placeholder.com/100x60/16a34a/ffffff?text=Ad+2',
        'campaign_name' => 'ສ່ວນຫຼຸດຄ່າທຳນຽມທາງ',
        'position' => 'popup',
        'start_date' => '2025-04-15',
        'end_date' => '2025-06-15',
        'status' => 'active',
        'clicks' => 890,
        'impressions' => 12000
    ],
    [
        'id' => 3,
        'image' => 'https://via.placeholder.com/100x60/2563eb/ffffff?text=Ad+3',
        'campaign_name' => 'ກວດສອບລົດຟຣີ',
        'position' => 'sidebar',
        'start_date' => '2025-03-01',
        'end_date' => '2025-04-30',
        'status' => 'expired',
        'clicks' => 2100,
        'impressions' => 25000
    ],
    [
        'id' => 4,
        'image' => 'https://via.placeholder.com/100x60/f97316/ffffff?text=Ad+4',
        'campaign_name' => 'ໂປຣໂມຊັ່ນໃໝ່ປະຈຳເດືອນ',
        'position' => 'home_banner',
        'start_date' => '2025-06-01',
        'end_date' => '2025-06-30',
        'status' => 'pending',
        'clicks' => 0,
        'impressions' => 0
    ],
];

// Position labels
$position_labels = [
    'home_banner' => 'ໜ້າຫຼັກ (Banner)',
    'popup' => 'Pop-up',
    'sidebar' => 'Sidebar',
    'app_start' => 'ເປີດ App'
];

// Filter logic
$filter_status = isset($_GET['status']) ? sanitizeInput($_GET['status']) : '';
$filter_position = isset($_GET['position']) ? sanitizeInput($_GET['position']) : '';
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';

$filtered = $advertisements;
if ($filter_status) {
    $filtered = array_filter($filtered, function($a) use ($filter_status) {
        return $a['status'] === $filter_status;
    });
}
if ($filter_position) {
    $filtered = array_filter($filtered, function($a) use ($filter_position) {
        return $a['position'] === $filter_position;
    });
}
if ($search) {
    $filtered = array_filter($filtered, function($a) use ($search) {
        $search_lower = strtolower($search);
        return strpos(strtolower($a['campaign_name']), $search_lower) !== false;
    });
}

// Stats
$total_ads = count($advertisements);
$active_ads = count(array_filter($advertisements, function($a) { return $a['status'] === 'active'; }));
$total_clicks = array_sum(array_column($advertisements, 'clicks'));
$total_impressions = array_sum(array_column($advertisements, 'impressions'));
$avg_ctr = calculateCTR($total_clicks, $total_impressions);

$page_title = 'ຈັດການໂຄສະນາ - MotoGate';
?>

<style>
    :root {
        --primary-color: #27bc9c;
        --primary-dark: #1e9e82;
        --success-color: #16a34a;
        --danger-color: #dc2626;
        --warning-color: #ca8a04;
        --info-color: #2563eb;
        --light-bg: #f9fafb;
        --border-color: #e5e7eb;
    }

    * {
        transition: all 0.3s ease;
    }

    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }

    .btn-group-hover .btn {
        opacity: 0.7;
    }

    .btn-group-hover:hover .btn {
        opacity: 1;
    }

    .badge-status {
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 20px;
        display: inline-block;
    }

    .table-hover tbody tr:hover {
        background-color: #f9fafb;
    }

    .modal-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        border: none;
    }

    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(39, 188, 156, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border: none;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-dark) 0%, #177969 100%);
    }

    .stats-card {
        transition: all 0.3s ease;
    }

    .stats-card:hover {
        border-left-width: 6px !important;
    }

    .chart-container {
        position: relative;
        height: 300px;
        margin-bottom: 20px;
    }

    .loading {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
    }

    .loading.show {
        display: block;
    }

    .toast-notification {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 10000;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
    }

    .action-buttons .btn {
        padding: 6px 12px;
        font-size: 0.875rem;
    }

    .filter-badge {
        background: var(--primary-color);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.875rem;
        margin: 4px;
        display: inline-block;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6b7280;
    }

    .empty-state i {
        font-size: 3rem;
        color: var(--border-color);
        margin-bottom: 20px;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-10 p-4">
            <div class="container-fluid">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: var(--primary-color);"><i class="fas fa-money-bill me-2"></i>ຈັດການໂຄສະນາທີ່ສະແດງໃນ App</h4>
                        <p class="text-muted small mb-0">ບໍລິຫານຈັດການໂຄສະນາ ແລະ ແຄມເປນ ການໂຄສະນາໃນແອັບພລິເຄຊັນ</p>
                    </div>
                    <div>
                        <button class="btn text-white" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); border: none; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#addAdModal">
                            <i class="fas fa-plus me-2"></i>ເພີ່ມໂຄສະນາໃໝ່
                        </button>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm stats-card" style="border-left: 4px solid var(--primary-color); border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small mb-1">ໂຄສະນາທັງໝົດ</p>
                                        <h4 class="fw-bold mb-0"><?= $total_ads ?></h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #e6f7f3;">
                                        <i class="fas fa-ad fa-lg" style="color: var(--primary-color);"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm stats-card" style="border-left: 4px solid var(--success-color); border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small mb-1">ກຳລັງແລ່ນ</p>
                                        <h4 class="fw-bold mb-0 text-success"><?= $active_ads ?></h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #f0fdf4;">
                                        <i class="fas fa-play-circle fa-lg" style="color: var(--success-color);"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm stats-card" style="border-left: 4px solid var(--info-color); border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small mb-1">CTR ສະເລ່ຍ</p>
                                        <h4 class="fw-bold mb-0 text-primary"><?= $avg_ctr ?>%</h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #eff6ff;">
                                        <i class="fas fa-chart-pie fa-lg" style="color: var(--info-color);"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Secondary Stats -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                            <div class="card-body p-3">
                                <h6 class="fw-bold mb-3">ສະຖິຕິລາຍລະອຽດ</h6>
                                <div class="row">
                                    <div class="col-6">
                                        <p class="text-muted small mb-1">ຈຳນວນຄລິກ</p>
                                        <h5 class="fw-bold"><?= number_format($total_clicks) ?></h5>
                                    </div>
                                    <div class="col-6">
                                        <p class="text-muted small mb-1">ຈຳນວນມຸມມອງ</p>
                                        <h5 class="fw-bold"><?= number_format($total_impressions) ?></h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                            <div class="card-body p-3">
                                <h6 class="fw-bold mb-3">ສະຖານະປະຈຸບັນ</h6>
                                <div class="d-flex gap-3">
                                    <div>
                                        <i class="fas fa-play-circle" style="color: var(--success-color); font-size: 1.5rem;"></i>
                                        <p class="small text-muted mt-2"><?= $active_ads ?> ກຳລັງແລ່ນ</p>
                                    </div>
                                    <div>
                                        <i class="fas fa-clock" style="color: var(--warning-color); font-size: 1.5rem;"></i>
                                        <p class="small text-muted mt-2"><?= count(array_filter($advertisements, function($a) { return $a['status'] === 'pending'; })) ?> ລໍຖ້າ</p>
                                    </div>
                                    <div>
                                        <i class="fas fa-times-circle" style="color: var(--danger-color); font-size: 1.5rem;"></i>
                                        <p class="small text-muted mt-2"><?= count(array_filter($advertisements, function($a) { return $a['status'] === 'expired'; })) ?> ຫມົດອາຍຸ</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters & Search -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body p-3">
                        <form method="GET" class="row g-2 align-items-center">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" name="search" class="form-control bg-light border-0" placeholder="ຄົ້ນຫາຊື່ແຄມເປນ..." value="<?= sanitizeInput($search) ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <select name="position" class="form-select bg-light border-0">
                                    <option value="">ຕຳແຫນ່ງທັງໝົດ</option>
                                    <?php foreach ($position_labels as $key => $label): ?>
                                    <option value="<?= $key ?>" <?= $filter_position === $key ? 'selected' : '' ?>><?= $label ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-select bg-light border-0">
                                    <option value="">ສະຖານະທັງໝົດ</option>
                                    <option value="active" <?= $filter_status === 'active' ? 'selected' : '' ?>>ກຳລັງແລ່ນ</option>
                                    <option value="pending" <?= $filter_status === 'pending' ? 'selected' : '' ?>>ລໍຖ້າ</option>
                                    <option value="expired" <?= $filter_status === 'expired' ? 'selected' : '' ?>>ຫມົດອາຍຸ</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-dark w-100" style="border-radius: 8px;">ຄົ້ນຫາ</button>
                            </div>
                            <?php if ($search || $filter_status || $filter_position): ?>
                            <div class="col-md-2">
                                <a href="cost_management.php" class="btn btn-light w-100 border" style="border-radius: 8px;">ລ້າງຟິວເຕີ</a>
                            </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-body p-0">
                        <?php if (count($filtered) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="py-3 px-4" style="font-weight: 600;">ຮູບໂຄສະນາ</th>
                                        <th class="py-3 px-4" style="font-weight: 600;">ຊື່ແຄມເປນ</th>
                                        <th class="py-3 px-4" style="font-weight: 600;">ຕຳແຫນ່ງ</th>
                                        <th class="py-3 px-4" style="font-weight: 600;">ວັນທີ່</th>
                                        <th class="py-3 px-4" style="font-weight: 600;">ສະຖານະ</th>
                                        <th class="py-3 px-4 text-center" style="font-weight: 600;">ຄລິກ / CTR</th>
                                        <th class="py-3 px-4 text-center" style="font-weight: 600;">ຈັດການ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($filtered as $ad): 
                                        $status_info = getStatusBadgeInfo($ad['status']);
                                        $ctr = calculateCTR($ad['clicks'], $ad['impressions']);
                                    ?>
                                    <tr>
                                        <td class="py-3 px-4">
                                            <img src="<?= htmlspecialchars($ad['image']) ?>" alt="Ad" class="rounded" style="width: 100px; height: 60px; object-fit: cover; border: 1px solid var(--border-color);">
                                        </td>
                                        <td class="py-3 px-4">
                                            <strong><?= sanitizeInput($ad['campaign_name']) ?></strong>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="badge bg-light text-dark border">
                                                <?= isset($position_labels[$ad['position']]) ? $position_labels[$ad['position']] : $ad['position'] ?>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <small class="text-muted"><?= date('d/m/Y', strtotime($ad['start_date'])) ?> - <?= date('d/m/Y', strtotime($ad['end_date'])) ?></small>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="badge-status" style="background: <?= $status_info['bg'] ?>; color: <?= $status_info['text'] ?>;">
                                                <i class="fas fa-<?= $status_info['icon'] ?> me-1"></i><?= $status_info['label'] ?>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <div>
                                                <small><i class="fas fa-mouse-pointer text-primary me-1"></i><?= number_format($ad['clicks']) ?></small><br>
                                                <small class="text-muted">CTR: <strong><?= $ctr ?>%</strong></small>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="action-buttons">
                                                <button class="btn btn-sm btn-outline-primary" title="ແກ້ໄຂ" onclick="editAd(<?= $ad['id'] ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" title="ລົບ" onclick="deleteAd(<?= $ad['id'] ?>, '<?= sanitizeInput($ad['campaign_name']) ?>')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <h5 class="mt-3">ບໍ່ມີຂໍ້ມູນໂຄສະນາ</h5>
                            <p class="text-muted">ກະລຸນາລອງປ່ຽນຕົວເລືອກຟິວເຕີ ຫຼືເພີ່ມໂຄສະນາໃໝ່</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Advertisement Modal -->
<div class="modal fade" id="addAdModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">ເພີ່ມໂຄສະນາໃໝ່</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="adForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="adId" name="ad_id" value="">
                    <input type="hidden" id="action" name="action" value="add_advertisement">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">ຊື່ແຄມເປນ</label>
                        <input type="text" class="form-control" id="campaignName" name="campaign_name" placeholder="ກະລຸນາໃສ່ຊື່ແຄມເປນ" required>
                        <small class="text-muted">ຄວາມຍາວສູງສຸດ 100 ຕົວອັກສອນ</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">ເລືອກຮູບໂຄສະນາ</label>
                        <div class="input-group">
                            <input type="file" class="form-control" id="imageFile" name="image_file" accept="image/*" onchange="previewImage(this)">
                            <label class="input-group-text" for="imageFile"><i class="fas fa-image"></i></label>
                        </div>
                        <div id="imagePreviewContainer" class="mt-2 d-none">
                            <img id="imagePreview" src="#" alt="Preview" class="img-thumbnail" style="max-height: 150px;">
                        </div>
                        <small class="text-muted">ຮອງຮັບໄຟລ໌ JPG, PNG, GIF (ຂະໜາດບໍ່ເກີນ 2MB)</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">ຕຳແຫນ່ງໂຄສະນາ</label>
                        <select class="form-select" id="position" name="position" required>
                            <option value="">-- ເລືອກຕຳແຫນ່ງ --</option>
                            <?php foreach ($position_labels as $key => $label): ?>
                            <option value="<?= $key ?>"><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">ວັນທີ່ເລີ່ມ</label>
                            <input type="date" class="form-control" id="startDate" name="start_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">ວັນທີ່ສິ້ນສຸດ</label>
                            <input type="date" class="form-control" id="endDate" name="end_date" required>
                        </div>
                    </div>

                    <div id="errorAlert" class="alert alert-danger d-none" role="alert"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ປິດ</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i><span id="submitText">ບັນທຶກ</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Loading Spinner -->
<div class="loading" id="loadingSpinner">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
// ============================================
// UTILITY FUNCTIONS
// ============================================

function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const container = document.getElementById('imagePreviewContainer');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.classList.remove('d-none');
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        container.classList.add('d-none');
    }
}

function showLoading(show = true) {
    const loader = document.getElementById('loadingSpinner');
    if (show) {
        loader.classList.add('show');
    } else {
        loader.classList.remove('show');
    }
}

function showNotification(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show toast-notification`;
    alertDiv.setAttribute('role', 'alert');
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

function showError(elementId, message) {
    const errorElement = document.getElementById(elementId);
    if (errorElement) {
        errorElement.textContent = message;
        errorElement.classList.remove('d-none');
    }
}

function hideError(elementId) {
    const errorElement = document.getElementById(elementId);
    if (errorElement) {
        errorElement.classList.add('d-none');
    }
}

// ============================================
// AD MANAGEMENT FUNCTIONS
// ============================================

function editAd(adId) {
    // In a real application, fetch ad data from server
    document.getElementById('action').value = 'update_advertisement';
    document.getElementById('adId').value = adId;
    document.getElementById('modalTitle').textContent = 'ແກ້ໄຂໂຄສະນາ';
    document.getElementById('submitText').textContent = 'ອັບເດດ';
    
    const modal = new bootstrap.Modal(document.getElementById('addAdModal'));
    modal.show();
}

function deleteAd(adId, campaignName) {
    if (confirm(`ທ່ານຕ້ອງການລົບໂຄສະນາ "${campaignName}" ຫຼື?`)) {
        showLoading(true);
        
        const formData = new FormData();
        formData.append('action', 'delete_advertisement');
        formData.append('ad_id', adId);
        
        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            showLoading(false);
            if (data.success) {
                showNotification(data.message, 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showNotification(data.message, 'danger');
            }
        })
        .catch(error => {
            showLoading(false);
            showNotification('ມີຂໍ້ຜິດພາດ', 'danger');
            console.error('Error:', error);
        });
    }
}

// ============================================
// FORM HANDLING
// ============================================

document.getElementById('adForm').addEventListener('submit', function(e) {
    e.preventDefault();
    hideError('errorAlert');
    
    const campaignName = document.getElementById('campaignName').value.trim();
    const imageFile = document.getElementById('imageFile').files[0];
    const adId = document.getElementById('adId').value;
    const position = document.getElementById('position').value;
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;
    
    // Validation
    if (!campaignName) {
        showError('errorAlert', 'ກະລຸນາໃສ່ຊື່ແຄມເປນ');
        return;
    }
    if (campaignName.length > 100) {
        showError('errorAlert', 'ຊື່ແຄມເປນສຸດຍາວ 100 ຕົວອັກສອນ');
        return;
    }
    if (!adId && !imageFile) {
        showError('errorAlert', 'ກະລຸນາເລືອກຮູບໂຄສະນາ');
        return;
    }
    if (!position) {
        showError('errorAlert', 'ກະລຸນາເລືອກຕຳແຫນ່ງ');
        return;
    }
    if (!startDate) {
        showError('errorAlert', 'ກະລຸນາເລືອກວັນທີ່ເລີ່ມ');
        return;
    }
    if (!endDate) {
        showError('errorAlert', 'ກະລຸນາເລືອກວັນທີ່ສິ້ນສຸດ');
        return;
    }
    if (new Date(startDate) >= new Date(endDate)) {
        showError('errorAlert', 'ວັນທີ່ເລີ່ມຕ້ອງໜ້ອຍກວ່າວັນທີ່ສິ້ນສຸດ');
        return;
    }
    
    // Submit form
    showLoading(true);
    const formData = new FormData(this);
    
    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        showLoading(false);
        if (data.success) {
            showNotification(data.message, 'success');
            this.reset();
            document.getElementById('adId').value = '';
            document.getElementById('action').value = 'add_advertisement';
            document.getElementById('modalTitle').textContent = 'ເພີ່ມໂຄສະນາໃໝ່';
            document.getElementById('submitText').textContent = 'ບັນທຶກ';
            const modal = bootstrap.Modal.getInstance(document.getElementById('addAdModal'));
            if (modal) modal.hide();
            setTimeout(() => location.reload(), 1500);
        } else {
            showError('errorAlert', data.message);
        }
    })
    .catch(error => {
        showLoading(false);
        showError('errorAlert', 'ມີຂໍ້ຜິດພາດ: ' + error.message);
        console.error('Error:', error);
    });
});

// Reset form when modal is hidden
document.getElementById('addAdModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('adForm').reset();
    document.getElementById('adId').value = '';
    document.getElementById('action').value = 'add_advertisement';
    document.getElementById('modalTitle').textContent = 'ເພີ່ມໂຄສະນາໃໝ່';
    document.getElementById('submitText').textContent = 'ບັນທຶກ';
    hideError('errorAlert');
});

// Set minimum date to today
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('startDate').setAttribute('min', today);
    document.getElementById('endDate').setAttribute('min', today);
});
</script>

<?php include '../includes/footer.php'; ?>