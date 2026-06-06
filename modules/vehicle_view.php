<?php
/**
 * MotoGate - Detailed Vehicle Lifecycle View
 * This module provides a comprehensive overview of a vehicle's data and history.
 */
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Set default timezone
date_default_timezone_set('Asia/Vientiane');

// 1. Fetch Vehicle Data (Hybrid: DB + Mock)
$id = isset($_GET['id']) ? intval($_GET['id']) : 101;

// Mock Data for the prototype
$v = [
    'id' => $id,
    'brand' => 'HONDA',
    'model' => 'Click 125i',
    'color' => 'ດຳ-ແດງ',
    'cc' => '125',
    'plate_no' => 'ກນ 1234',
    'plate_type' => 'ເອກະຊົນ (ປ້າຍເຫຼືອງ)',
    'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
    'engine_no' => 'JF59E-123456',
    'chassis_no' => 'MLHJC51-987654',
    'year' => '2023',
    'use_type' => 'ສ່ວນບຸກຄົນ',
    'owner' => 'ທ້າວ ວັດທະຈັກ ເອກະລາດ',
    'owner_phone' => '020 555 1234',
    'sub_owner' => '-',
    'status' => 'confirm',
    'reg_date' => '2023-03-15',
    'exp_date' => '2026-03-15',
    'image_reg' => '../assets/images/motogate.png', // Placeholder
    'image_front' => '',
    'image_back' => ''
];

// 2. Mock History Data
$insurance_history = [
    ['id' => 1, 'start' => '2024-03-15', 'end' => '2025-03-14', 'company' => 'Allianz', 'policy' => 'POL-88990', 'premium' => 2500000, 'status' => 'expired', 'payment' => 'Paid'],
    ['id' => 2, 'start' => '2025-03-15', 'end' => '2026-03-14', 'company' => 'Allianz', 'policy' => 'POL-99001', 'premium' => 2500000, 'status' => 'active', 'payment' => 'Paid'],
];

$inspection_history = [
    ['id' => 1, 'date' => '2024-03-10', 'center' => 'ສູນວຽງຈັນ 01', 'expiry' => '2025-03-10', 'cost' => 150000, 'status' => 'expired'],
    ['id' => 2, 'date' => '2025-03-12', 'center' => 'ສູນວຽງຈັນ 01', 'expiry' => '2026-03-12', 'cost' => 150000, 'status' => 'active'],
];

$tax_history = [
    ['id' => 1, 'date' => '2024-01-20', 'year' => '2024', 'amount' => 50000, 'expiry' => '2024-12-31', 'status' => 'expired'],
    ['id' => 2, 'date' => '2025-02-05', 'year' => '2025', 'amount' => 50000, 'expiry' => '2025-12-31', 'status' => 'active'],
];

?>

<style>
    :root { --primary-color: #27bc9c; --bg-light: #f1f5f9; }
    body { background-color: var(--bg-light); font-family: 'Noto Sans Lao', sans-serif; }
    
    .view-card { background: #ffffff; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: none; }
    .label-title { color: #94a3b8; font-size: 11px; text-transform: uppercase; font-weight: 700; margin-bottom: 4px; letter-spacing: 0.05em; }
    .label-value { color: #1e293b; font-weight: 600; font-size: 15px; margin-bottom: 20px; }
    
    .plate-badge {
        background: linear-gradient(135deg, #ffcc00 0%, #ffdb4d 100%);
        border: 2px solid #000; border-radius: 10px;
        padding: 6px 15px; display: inline-block; text-align: center; line-height: 1.2;
        box-shadow: 0 4px 10px rgba(255, 204, 0, 0.3);
    }
    .plate-badge .prov { font-size: 10px; font-weight: 800; display: block; color: #000; text-transform: uppercase; }
    .plate-badge .num { font-size: 20px; font-weight: 900; display: block; color: #000; }

    .section-header { 
        font-size: 16px; font-weight: 800; color: #1e293b; 
        padding: 20px 0; border-bottom: 2px solid #f1f5f9; margin-bottom: 20px;
        display: flex; align-items: center;
    }
    .section-header i { color: var(--primary-color); margin-right: 10px; }

    .table-history { width: 100%; border-collapse: collapse; }
    .table-history th { color: #64748b; font-weight: 600; font-size: 12px; padding: 12px; border-bottom: 1px solid #f1f5f9; text-align: left; }
    .table-history td { padding: 15px 12px; color: #334155; border-bottom: 1px solid #f8fafc; font-size: 14px; }
    
    .status-pill { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
    .status-active { background: #dcfce7; color: #16a34a; }
    .status-expired { background: #fee2e2; color: #dc2626; }

    .doc-preview {
        width: 100%; height: 120px; background: #f8fafc; border: 2px dashed #e2e8f0;
        border-radius: 12px; display: flex; align-items: center; justify-content: center;
        flex-direction: column; color: #94a3b8; cursor: pointer; transition: all 0.2s;
    }
    .doc-preview:hover { border-color: var(--primary-color); color: var(--primary-color); background: #f0fdfa; }
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10 p-4">
            
            <!-- Page Action Bar -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item"><a href="vehicle.php" class="text-decoration-none">ພາຫານະ</a></li>
                            <li class="breadcrumb-item active">ລາຍລະອຽດ</li>
                        </ol>
                    </nav>
                    <h4 class="fw-bold m-0 text-dark">ຂໍ້ມູນພາຫານະ: <?= $v['plate_no'] ?></h4>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-dark btn-sm px-3 shadow-sm" onclick="window.print()">
                        <i class="fas fa-print me-1"></i> ພິມຂໍ້ມູນ
                    </button>
                    <a href="vehicle_edit.php?id=<?= $v['id'] ?>" class="btn btn-primary btn-sm px-3 shadow-sm border-0">
                        <i class="fas fa-edit me-1"></i> ແກ້ໄຂຂໍ້ມູນ
                    </a>
                    <button type="button" class="btn btn-danger btn-sm px-3 shadow-sm border-0" data-bs-toggle="modal" data-bs-target="#delViewModal">
                        <i class="fas fa-trash me-1"></i> ລົບລົດ
                    </button>
                    <a href="vehicle.php" class="btn btn-light border btn-sm px-3 shadow-sm text-muted">
                        <i class="fas fa-arrow-left me-1"></i> ກັບຄືນ
                    </a>
                </div>
            </div>

            <!-- Vehicle Summary Top Card -->
            <div class="view-card p-4 mb-4">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <div class="plate-badge mb-3">
                            <span class="prov"><?= $v['province'] ?></span>
                            <span class="num"><?= $v['plate_no'] ?></span>
                        </div>
                        <div class="badge status-pill status-active w-100">ສະຖານະ: ຢືນຢັນແລ້ວ</div>
                    </div>
                    <div class="col-md-10">
                        <div class="row px-4">
                            <div class="col-md-3">
                                <div class="label-title">ຍີ່ຫໍ້ & ລຸ້ນ</div>
                                <div class="label-value"><?= $v['brand'] ?> - <?= $v['model'] ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="label-title">ເຈົ້າຂອງພາຫານະ</div>
                                <div class="label-value text-primary"><?= $v['owner'] ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="label-title">ເບີໂທລະສັບ</div>
                                <div class="label-value"><?= $v['owner_phone'] ?></div>
                            </div>
                            <div class="col-md-3 text-end">
                                <div class="label-title">ວັນໝົດອາຍຸເອກະສານ</div>
                                <div class="label-value text-danger"><?= date('d/m/Y', strtotime($v['exp_date'])) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Specifications Card -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="view-card p-4 mb-4 h-100">
                        <div class="section-header"><i class="fas fa-info-circle"></i>ລາຍລະອຽດເຕັກນິກ & ຂໍ້ມູນທົ່ວໄປ</div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="label-title">ເລກຈັກ (Engine No.)</div>
                                <div class="label-value"><?= $v['engine_no'] ?></div>
                                <div class="label-title">ສີພາຫານະ</div>
                                <div class="label-value"><?= $v['color'] ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="label-title">ເລກຖັງ (Chassis No.)</div>
                                <div class="label-value"><?= $v['chassis_no'] ?></div>
                                <div class="label-title">ຂະໜາດຈັກ (CC)</div>
                                <div class="label-value"><?= $v['cc'] ?> CC</div>
                            </div>
                            <div class="col-md-4">
                                <div class="label-title">ປີຜະລິດ</div>
                                <div class="label-value"><?= $v['year'] ?></div>
                                <div class="label-title">ປະເພດການນຳໃຊ້</div>
                                <div class="label-value"><?= $v['use_type'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="view-card p-4 mb-4 h-100">
                        <div class="section-header"><i class="fas fa-file-image"></i>ເອກະສານປະກອບ</div>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="label-title">ຮູບທະບຽນລົດ</div>
                                <div class="doc-preview">
                                    <i class="fas fa-file-alt fa-2x mb-2"></i>
                                    <span class="small">ເບິ່ງຮູບ</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="label-title">ປຶ້ມຕິດຕາມ (ໜ້າ)</div>
                                <div class="doc-preview">
                                    <i class="fas fa-image fa-2x mb-2"></i>
                                    <span class="small">ເບິ່ງຮູບ</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="label-title">ປຶ້ມຕິດຕາມ (ຫຼັງ)</div>
                                <div class="doc-preview">
                                    <i class="fas fa-image fa-2x mb-2"></i>
                                    <span class="small">ເບິ່ງຮູບ</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History Tabs -->
            <div class="view-card p-4 mt-4">
                <ul class="nav nav-pills mb-4 gap-2" id="pills-tab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#pills-insurance">ປະກັນໄພ</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#pills-tech">ກວດເຕັກນິກ</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link rounded-pill px-4" data-bs-toggle="pill" data-bs-target="#pills-tax">ອາກອນທາງ</button>
                    </li>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    <!-- Insurance History -->
                    <div class="tab-pane fade show active" id="pills-insurance">
                        <div class="table-responsive">
                            <table class="table-history">
                                <thead>
                                    <tr>
                                        <th>ວັນທີເລີ່ມ - ສິ້ນສຸດ</th>
                                        <th>ບໍລິສັດ / ສັນຍາ</th>
                                        <th>ມູນຄ່າ (₭)</th>
                                        <th>ສະຖານະ</th>
                                        <th>ການຊຳລະ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($insurance_history as $ins): ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($ins['start'])) ?> - <?= date('d/m/Y', strtotime($ins['end'])) ?></td>
                                        <td>
                                            <div class="fw-bold"><?= $ins['company'] ?></div>
                                            <div class="small text-muted"><?= $ins['policy'] ?></div>
                                        </td>
                                        <td class="fw-bold"><?= number_format($ins['premium'] ) ?></td>
                                        <td><span class="status-pill status-<?= $ins['status'] ?>"><?= $ins['status'] === 'active' ? 'ຍັງໃຊ້ໄດ້' : 'ໝົດອາຍຸ' ?></span></td>
                                        <td><i class="fas fa-check-circle text-success me-1"></i> <?= $ins['payment'] ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tech Inspection History -->
                    <div class="tab-pane fade" id="pills-tech">
                        <div class="table-responsive">
                            <table class="table-history">
                                <thead>
                                    <tr>
                                        <th>ວັນທີກວດ</th>
                                        <th>ສູນກວດກາ</th>
                                        <th>ວັນໝົດອາຍຸ</th>
                                        <th>ຄ່າທຳນຽມ (₭)</th>
                                        <th>ສະຖານະ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($inspection_history as $insp): ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($insp['date'])) ?></td>
                                        <td class="fw-bold"><?= $insp['center'] ?></td>
                                        <td><?= date('d/m/Y', strtotime($insp['expiry'])) ?></td>
                                        <td class="fw-bold"><?= number_format($insp['cost']) ?></td>
                                        <td><span class="status-pill status-<?= $insp['status'] ?>"><?= $insp['status'] === 'active' ? 'ຍັງໃຊ້ໄດ້' : 'ໝົດອາຍຸ' ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tax History -->
                    <div class="tab-pane fade" id="pills-tax">
                        <div class="table-responsive">
                            <table class="table-history">
                                <thead>
                                    <tr>
                                        <th>ວັນທີຊຳລະ</th>
                                        <th>ປະຈຳປີ</th>
                                        <th>ມູນຄ່າ (₭)</th>
                                        <th>ໝົດອາຍຸ</th>
                                        <th>ສະຖານະ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($tax_history as $tax): ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($tax['date'])) ?></td>
                                        <td class="fw-bold">ປີ <?= $tax['year'] ?></td>
                                        <td class="fw-bold"><?= number_format($tax['amount']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($tax['expiry'])) ?></td>
                                        <td><span class="status-pill status-<?= $tax['status'] ?>"><?= $tax['status'] === 'active' ? 'ຍັງໃຊ້ໄດ້' : 'ໝົດອາຍຸ' ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div class="modal fade" id="delViewModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                        <div class="modal-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-exclamation-circle text-danger" style="font-size: 50px;"></i>
                            </div>
                            <h5 class="fw-bold mb-2">ຢືນຢັນການລົບ?</h5>
                            <p class="text-muted small">ທ່ານຕ້ອງການລົບພາຫະນະນີ້ແທ້ຫຼືບໍ່? ຂໍ້ມູນທັງໝົດຈະບໍ່ສາມາດກູ້ຄືນໄດ້.</p>
                            <div class="d-flex gap-2 mt-4">
                                <button type="button" class="btn btn-light border w-100" data-bs-dismiss="modal">ຍົກເລີກ</button>
                                <a href="vehicle_delete_action.php?id=<?= $v['id'] ?>" class="btn btn-danger w-100 shadow-sm">ຢືນຢັນລົບ</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .nav-pills .nav-link { color: #64748b; font-weight: 600; border: 1px solid #e2e8f0; transition: all 0.2s; }
    .nav-pills .nav-link.active { background-color: var(--primary-color); border-color: var(--primary-color); color: white; box-shadow: 0 4px 12px rgba(39, 188, 156, 0.2); }
    @media print { .sidebar, .navbar, .btn, .nav-pills, .breadcrumb { display: none !important; } .col-lg-10 { width: 100% !important; margin: 0 !important; } .view-card { box-shadow: none !important; border: 1px solid #eee !important; } }
</style>

<?php require_once '../includes/footer.php'; ?>