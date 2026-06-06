<?php
/**
 * MotoGate - Renewal & Expiration Alerts Dashboard
 * This module tracks and manages vehicle compliance dates.
 */
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

$page_title = 'Expiration Alerts - MotoGate';

// Set timezone
date_default_timezone_set('Asia/Vientiane');

// ============================================
// DATA LOGIC (Hybrid: DB Check + Mock Fallback)
// ============================================

// 1. Helper for Expiry Status
function getExpiryStatus($date) {
    if (!$date || $date === '-') return ['label' => 'No Data', 'class' => 'text-muted', 'bg' => 'bg-light', 'days' => 999];
    $today = new DateTime();
    $expiry = new DateTime($date);
    $diff = $today->diff($expiry);
    $days = (int)$diff->format('%r%a');

    if ($days < 0) return ['label' => 'ໝົດອາຍຸ', 'class' => 'text-danger', 'bg' => 'bg-danger-light', 'days' => $days];
    if ($days <= 30) return ['label' => 'ໃກ້ໝົດອາຍຸ', 'class' => 'text-warning', 'bg' => 'bg-warning-light', 'days' => $days];
    return ['label' => 'ຍັງໃຊ້ໄດ້', 'class' => 'text-success', 'bg' => 'bg-success-light', 'days' => $days];
}

// 2. Fetch Data (Mock for Prototype)
$expiring_vehicles = [
    [
        'id' => 1, 'plate_no' => '1234', 'plate_type' => 'ກນ', 'owner' => 'ສອນໄຊ ສຸກກະທຳ', 'phone' => '02055512345', 'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'tax_expiry' => date('Y-m-d', strtotime('-5 days')), 
        'insurance_expiry' => date('Y-m-d', strtotime('+15 days')), 
        'inspection_expiry' => date('Y-m-d', strtotime('-2 days'))
    ],
    [
        'id' => 2, 'plate_no' => '8888', 'plate_type' => 'ກຊ', 'owner' => 'ພອນສະຫວັນ ວົງສາ', 'phone' => '02055588888', 'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'tax_expiry' => date('Y-m-d', strtotime('-40 days')), 
        'insurance_expiry' => date('Y-m-d', strtotime('+120 days')), 
        'inspection_expiry' => date('Y-m-d', strtotime('+45 days'))
    ],
    [
        'id' => 3, 'plate_no' => '9012', 'plate_type' => 'ບຈ', 'owner' => 'ໄວລິດ ພົນສີ', 'phone' => '02055599999', 'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'tax_expiry' => date('Y-m-d', strtotime('+200 days')), 
        'insurance_expiry' => date('Y-m-d', strtotime('+5 days')), 
        'inspection_expiry' => date('Y-m-d', strtotime('+10 days'))
    ],
    [
        'id' => 4, 'plate_no' => '3456', 'plate_type' => 'ກມ', 'owner' => 'ສົມສີ ຄົມສີ', 'phone' => '02055533333', 'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'tax_expiry' => date('Y-m-d', strtotime('+12 days')), 
        'insurance_expiry' => date('Y-m-d', strtotime('+300 days')), 
        'inspection_expiry' => date('Y-m-d', strtotime('+1 days'))
    ],
    [
        'id' => 5, 'plate_no' => '7890', 'plate_type' => 'ປກສ', 'owner' => 'ບຸນສັດ ແສນສີ', 'phone' => '02055577777', 'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'tax_expiry' => date('Y-m-d', strtotime('-15 days')), 
        'insurance_expiry' => date('Y-m-d', strtotime('-10 days')), 
        'inspection_expiry' => date('Y-m-d', strtotime('-20 days'))
    ],
];

// 3. Summaries
$summary = [
    'expired' => 0,
    'due_soon' => 0,
    'active' => 0,
    'total' => 1250 // Simulated total from DB
];

foreach ($expiring_vehicles as $v) {
    $tax = getExpiryStatus($v['tax_expiry']);
    $ins = getExpiryStatus($v['insurance_expiry']);
    $insp = getExpiryStatus($v['inspection_expiry']);
    
    if ($tax['label'] === 'ໝົດອາຍຸ' || $ins['label'] === 'ໝົດອາຍຸ' || $insp['label'] === 'ໝົດອາຍຸ') $summary['expired']++;
    elseif ($tax['label'] === 'ໃກ້ໝົດອາຍຸ' || $ins['label'] === 'ໃກ້ໝົດອາຍຸ' || $insp['label'] === 'ໃກ້ໝົດອາຍຸ') $summary['due_soon']++;
    else $summary['active']++;
}

/**
 * ຟັງຊັນການສະແດງຊື່ແຂວງ
 */
function DisplayProvince($plateType, $provinceName) {
    $noProvincePlates = ['ປກສ', 'ກທ', 'ຂຕ', 'ສປຊ', 'ສປ', 'ສທ', 'ສກ2', 'ສບທ', 'ສກ', '2ຖ', 'ຖ2', 'ສ1', '1ສ'];
    return in_array($plateType, $noProvincePlates) ? "" : $provinceName;
}

/**
 * ຟັງຊັນກໍານົດສີປ້ายທະບຽນ
 */
function GetPlateColorClass($plateType) {
    switch ($plateType) {
        case 'ກນ': return 'plate-yellow';
        case 'ກຊ': return 'plate-blue';
        case 'ບຈ': return 'plate-white';
        case 'ກມ': return 'plate-white-lightblue';
        case 'ປກສ': return 'plate-red-underline';
        default: return 'plate-yellow';
    }
}
?>

<style>
    :root { 
        --primary-color: #27bc9c; 
        --secondary-color: #3498db;
        --danger-color: #dc2626;
        --warning-color: #ca8a04;
        --bg-light: #f1f5f9; 
    }
    body { background-color: var(--bg-light); font-family: 'Noto Sans Lao', sans-serif; }
    
    /* ===== ປ້າຍທະບຽນ Style ຈາກ vehicle.php ===== */
    .plate-badge {
        border: 2px solid #333;
        border-radius: 8px;
        padding: 5px 10px;
        display: inline-block;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        min-width: 90px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        line-height: 1.1;
    }
    .plate-province { font-size: 8px; font-weight: bold; display: block; text-transform: uppercase; margin-bottom: 1px; }
    .plate-number { font-size: 14px; font-weight: 900; display: block; letter-spacing: 0.5px; }
    
    .plate-yellow { background: linear-gradient(135deg, #ffcc00 0%, #ffdb4d 100%); color: #000; border-color: #333; }
    .plate-blue { background: linear-gradient(135deg, #1e3a8a 0%, #1e3a8a 100%); color: #fff; border-color: #1e3a8a; }
    .plate-white { background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%); color: #000; border-color: #333; }
    .plate-white-lightblue { background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%); color: #60a5fa; border-color: #60a5fa; }
    .plate-red-underline { background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: #fff; border-color: #7f1d1d; }

    .alert-card {
        background: white;
        border-radius: 16px;
        border: none;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
    }
    .alert-header { 
        padding: 1.5rem; 
        background: white;
        border-bottom: 1px solid #f1f5f9; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
    }
    
    .status-badge {
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 700;
        display: inline-block;
        text-transform: uppercase;
    }
    
    .bg-danger-light { background: #fee2e2; color: #dc2626; }
    .bg-warning-light { background: #fef9c3; color: #ca8a04; }
    .bg-success-light { background: #dcfce7; color: #16a34a; }

    .plate-box {
        border: 2px solid #000;
        border-radius: 6px;
        padding: 3px 10px;
        font-weight: 900;
        font-size: 14px;
        background: #ffcc00;
        color: #000;
        display: inline-block;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .stat-box {
        background: white;
        border-radius: 12px;
        padding: 20px;
        border-left: 5px solid var(--primary-color);
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }
    
    .nav-pills-custom .nav-link {
        color: #64748b;
        font-weight: 600;
        border-radius: 10px;
        padding: 10px 20px;
        transition: all 0.2s;
    }
    .nav-pills-custom .nav-link.active {
        background: var(--primary-color);
        color: white;
        box-shadow: 0 4px 12px rgba(39, 188, 156, 0.2);
    }

    .table-modern thead th {
        background: #f8fafc;
        border-bottom: 2px solid #f1f5f9;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        padding: 15px;
    }
    .table-modern tbody td { padding: 15px; border-bottom: 1px solid #f1f5f9; }
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-10 p-4">
            
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1" style="color: #1e293b;">
                        <i class="fas fa-bell me-2 text-danger"></i> Renewal & Expiration Center
                    </h3>
                    <p class="text-muted small mb-0">ບໍລິຫານຈັດການ ແລະ ຕິດຕາມວັນໝົດອາຍຸຂອງເອກະສານພາຫານະທັງໝົດ</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary px-4 shadow-sm" onclick="location.reload()">
                        <i class="fas fa-sync-alt me-2"></i> Refresh Data
                    </button>
                    <button class="btn btn-dark px-4 shadow-sm" onclick="window.print()">
                        <i class="fas fa-print me-2"></i> Export Report
                    </button>
                </div>
            </div>

            <!-- Summary Stats Grid -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="stat-box border-danger">
                        <small class="text-muted text-uppercase fw-bold">ໝົດອາຍຸແລ້ວ</small>
                        <h2 class="fw-bold text-danger mb-0"><?= $summary['expired'] ?></h2>
                        <div class="small mt-1 text-danger"><i class="fas fa-exclamation-triangle me-1"></i> ຕ້ອງການດຳເນີນການດ່ວນ</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box border-warning">
                        <small class="text-muted text-uppercase fw-bold">ໃກ້ຈະໝົດອາຍຸ</small>
                        <h2 class="fw-bold text-warning mb-0"><?= $summary['due_soon'] ?></h2>
                        <div class="small mt-1 text-warning"><i class="fas fa-clock me-1"></i> ພາຍໃນ 30 ວັນ</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box border-success">
                        <small class="text-muted text-uppercase fw-bold">ຍັງໃຊ້ໄດ້ປົກກະຕິ</small>
                        <h2 class="fw-bold text-success mb-0"><?= $summary['total'] - ($summary['expired'] + $summary['due_soon']) ?></h2>
                        <div class="small mt-1 text-success"><i class="fas fa-check-circle me-1"></i> ຂໍ້ມູນສົມບູນ</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box border-primary">
                        <small class="text-muted text-uppercase fw-bold">ພາຫານະທັງໝົດ</small>
                        <h2 class="fw-bold text-primary mb-0"><?= number_format($summary['total']) ?></h2>
                        <div class="small mt-1 text-primary"><i class="fas fa-car me-1"></i> ໃນລະບົບ MotoGate</div>
                    </div>
                </div>
            </div>

            <!-- Alerts & Actions Table -->
            <div class="alert-card shadow-sm">
                <div class="alert-header">
                    <ul class="nav nav-pills nav-pills-custom" id="alertTabs">
                        <li class="nav-item"><a class="nav-link active" data-bs-toggle="pill" href="#all-alerts">ທັງໝົດ (<?= count($expiring_vehicles) ?>)</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#expired-only">ໝົດອາຍຸ</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#due-soon-only">ໃກ້ໝົດອາຍຸ</a></li>
                    </ul>
                    <div class="input-group" style="width: 300px;">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                        <input type="text" id="alertSearch" class="form-control bg-light border-0" placeholder="ຄົ້ນຫາເຈົ້າຂອງ ຫຼື ທະບຽນ..." onkeyup="filterAlerts()">
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0" id="alertsTable">
                        <thead>
                            <tr>
                                <th width="150">ທະບຽນລົດ</th>
                                <th>ເຈົ້າຂອງພາຫານະ</th>
                                <th>ລາຍລະອຽດວັນໝົດອາຍຸ</th>
                                <th class="text-center">ການແຈ້ງເຕືອນ</th>
                                <th class="text-end">ດຳເນີນການ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($expiring_vehicles as $v): ?>
                            <tr class="alert-row" data-owner="<?= $v['owner'] ?>" data-plate="<?= $v['plate'] ?>">
                                <td>
                                    <?php 
                                    $plateColorClass = GetPlateColorClass($v['plate_type']);
                                    $provinceDisplay = DisplayProvince($v['plate_type'], $v['province']);
                                    ?>
                                    <div class="plate-badge <?= $plateColorClass ?>">
                                        <?php if (!empty($provinceDisplay)): ?>
                                        <span class="plate-province"><?= $provinceDisplay ?></span>
                                        <?php endif; ?>
                                        <span class="plate-number">
                                            <?= $v['plate_type'] ?> <?= $v['plate_no'] ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= $v['owner'] ?></div>
                                    <div class="text-muted small"><i class="fas fa-phone-alt me-1"></i> <?= $v['phone'] ?></div>
                                </td>
                                <td>
                                    <div class="row g-2">
                                        <div class="col-4">
                                            <div class="p-2 rounded bg-light border">
                                                <small class="text-muted d-block" style="font-size: 9px;">ROAD TAX</small>
                                                <?php $s = getExpiryStatus($v['tax_expiry']); ?>
                                                <div class="small fw-bold <?= $s['class'] ?>"><?= date('d/m/Y', strtotime($v['tax_expiry'])) ?></div>
                                                <span class="status-badge <?= $s['bg'] ?>"><?= $s['label'] ?></span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-2 rounded bg-light border">
                                                <small class="text-muted d-block" style="font-size: 9px;">INSURANCE</small>
                                                <?php $s = getExpiryStatus($v['insurance_expiry']); ?>
                                                <div class="small fw-bold <?= $s['class'] ?>"><?= date('d/m/Y', strtotime($v['insurance_expiry'])) ?></div>
                                                <span class="status-badge <?= $s['bg'] ?>"><?= $s['label'] ?></span>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="p-2 rounded bg-light border">
                                                <small class="text-muted d-block" style="font-size: 9px;">INSPECTION</small>
                                                <?php $s = getExpiryStatus($v['inspection_expiry']); ?>
                                                <div class="small fw-bold <?= $s['class'] ?>"><?= date('d/m/Y', strtotime($v['inspection_expiry'])) ?></div>
                                                <span class="status-badge <?= $s['bg'] ?>"><?= $s['label'] ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn btn-sm btn-success rounded-circle" title="WhatsApp Notification" onclick="sendNotify('WhatsApp', '<?= $v['phone'] ?>', '<?= $v['owner'] ?>')">
                                            <i class="fab fa-whatsapp"></i>
                                        </button>
                                        <button class="btn btn-sm btn-primary rounded-circle" title="SMS Notification" onclick="sendNotify('SMS', '<?= $v['phone'] ?>', '<?= $v['owner'] ?>')">
                                            <i class="fas fa-comment-alt"></i>
                                        </button>
                                        <button class="btn btn-sm btn-info rounded-circle text-white" title="App Push" onclick="sendNotify('Push', '<?= $v['phone'] ?>', '<?= $v['owner'] ?>')">
                                            <i class="fas fa-mobile-alt"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted mt-1 d-block" style="font-size: 10px;">ຍັງບໍ່ເຄີຍແຈ້ງເຕືອນ</small>
                                </td>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-light border btn-sm" type="button" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="road_tax_edit.php?id=<?= $v['id'] ?>"><i class="fas fa-road me-2"></i> ຕໍ່ຄ່າທາງ</a></li>
                                            <li><a class="dropdown-item" href="insurance_sales_report.php"><i class="fas fa-shield-alt me-2"></i> ຕໍ່ປະກັນໄພ</a></li>
                                            <li><a class="dropdown-item" href="inspection_center_add.php"><i class="fas fa-tools me-2"></i> ຕໍ່ກວດເຕັກນິກ</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-primary" href="vehicle_view.php?id=<?= $v['id'] ?>"><i class="fas fa-eye me-2"></i> ເບິ່ງຂໍ້ມູນລົດ</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Advanced Automation Config -->
            <div class="row g-4 mb-4">
                <div class="col-md-7">
                    <div class="alert-card p-4 h-100 shadow-sm">
                        <h6 class="fw-bold mb-4 text-primary"><i class="fas fa-robot me-2"></i>ລະບົບແຈ້ງເຕືອນອັດຕະໂນມັດ (Automation)</h6>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0 py-3">
                                <div>
                                    <div class="fw-bold mb-1">ແຈ້ງເຕືອນກ່ອນໝົດອາຍຸ 30 ວັນ</div>
                                    <div class="text-muted small">ສົ່ງຜ່ານແອັບ MotoGate ແລະ SMS</div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" checked>
                                </div>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0 py-3">
                                <div>
                                    <div class="fw-bold mb-1">ແຈ້ງເຕືອນກ່ອນໝົດອາຍຸ 7 ວັນ</div>
                                    <div class="text-muted small">ສົ່ງຜ່ານ WhatsApp ພ້ອມລິ້ງຊຳລະເງິນ</div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" checked>
                                </div>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0 py-3 border-0">
                                <div>
                                    <div class="fw-bold mb-1">ແຈ້ງເຕືອນຫຼັງໝົດອາຍຸ (Follow-up)</div>
                                    <div class="text-muted small">ສົ່ງທຸກໆ 3 ວັນ ຈົນກວ່າຈະມີການຕໍ່ອາຍຸ</div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="alert-card p-4 h-100 shadow-sm text-center d-flex flex-column justify-content-center border-primary border-dashed">
                        <div class="mb-3">
                            <i class="fas fa-paper-plane fa-3x text-primary opacity-25"></i>
                        </div>
                        <h5 class="fw-bold">ແຈ້ງເຕືອນທັງໝົດໃນຄລິກດຽວ</h5>
                        <p class="text-muted small px-4">ສົ່ງແຈ້ງເຕືອນຫາລູກຄ້າທຸກຄົນທີ່ເອກະສານໝົດອາຍຸແລ້ວໃນມື້ນີ້ ຜ່ານທຸກຊ່ອງທາງທີ່ຕັ້ງຄ່າໄວ້</p>
                        <button class="btn btn-primary px-5 py-2 mx-auto" onclick="bulkNotify()">
                            <i class="fas fa-magic me-2"></i> ສົ່ງດ່ວນ (Bulk Notify)
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal: Send Notification Detail -->
<div class="modal fade" id="notifyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 20px;">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold"><i class="fas fa-paper-plane me-2"></i> ສົ່ງແຈ້ງເຕືອນ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3 p-3 bg-light rounded-3">
                    <div class="small text-muted mb-1">ຜູ້ຮັບ:</div>
                    <div class="fw-bold" id="notifyRecipient"></div>
                    <div class="small text-muted" id="notifyPhone"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">ຊ່ອງທາງ:</label>
                    <select class="form-select border-0 bg-light" id="notifyChannel" style="padding: 12px; border-radius: 10px;">
                        <option value="WhatsApp">WhatsApp Business</option>
                        <option value="SMS">SMS Gateway</option>
                        <option value="Push">App Push Notification</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">ຂໍ້ຄວາມ:</label>
                    <textarea class="form-control border-0 bg-light" rows="4" style="padding: 12px; border-radius: 10px;">ສະບາຍດີ ທ່ານ [ຊື່ລູກຄ້າ], ພາຫານະທະບຽນ [ທະບຽນ] ຂອງທ່ານມີເອກະສານໃກ້ຈະໝົດອາຍຸ. ກະລຸນາຕິດຕໍ່ຕໍ່ອາຍຸໄດ້ທີ່ MotoGate. ຂອບໃຈ.</textarea>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">ຍົກເລີກ</button>
                <button type="button" class="btn btn-primary px-5" onclick="confirmSend()">ຕົກລົງສົ່ງ</button>
            </div>
        </div>
    </div>
</div>

<script>
function filterAlerts() {
    const input = document.getElementById('alertSearch');
    const filter = input.value.toUpperCase();
    const rows = document.querySelectorAll('.alert-row');

    rows.forEach(row => {
        const text = row.dataset.owner.toUpperCase() + ' ' + row.dataset.plate.toUpperCase();
        row.style.display = text.indexOf(filter) > -1 ? '' : 'none';
    });
}

function sendNotify(channel, phone, owner) {
    document.getElementById('notifyRecipient').innerText = owner;
    document.getElementById('notifyPhone').innerText = phone;
    document.getElementById('notifyChannel').value = channel;
    new bootstrap.Modal(document.getElementById('notifyModal')).show();
}

function confirmSend() {
    alert('ລະບົບກຳລັງສົ່ງແຈ້ງເຕືອນ... ສຳເລັດ!');
    bootstrap.Modal.getInstance(document.getElementById('notifyModal')).hide();
}

function bulkNotify() {
    if(confirm('ທ່ານຕ້ອງການສົ່ງແຈ້ງເຕືອນຫາລູກຄ້າທັງໝົດທີ່ໝົດອາຍຸແລ້ວແທ້ຫຼືບໍ່?')) {
        alert('ກຳລັງປະມວນຜົນການສົ່ງແຈ້ງເຕືອນເປັນກຸ່ມ...');
    }
}
</script>

<?php include '../includes/footer.php'; ?>
