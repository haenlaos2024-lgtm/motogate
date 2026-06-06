<?php
/**
 * MotoGate - Vehicle Brand Detail View
 * This module provides a comprehensive overview of a vehicle brand and its models.
 */
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Set default timezone
date_default_timezone_set('Asia/Vientiane');

// 1. Fetch Brand Data from DB or Mockup
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$brand = null;
$models = [];
$error = '';

if ($id <= 0) {
    header("Location: vehicle_brands.php");
    exit();
}

try {
    // Check if table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'vehicle_brands'");
    if ($table_check->rowCount() > 0) {
        $stmt = $conn->prepare("SELECT * FROM vehicle_brands WHERE id = ?");
        $stmt->execute([$id]);
        $brand = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($brand) {
            // Fetch Models Data from DB
            $stmtModels = $conn->prepare("SELECT * FROM vehicle_models WHERE brand_id = ?");
            $stmtModels->execute([$id]);
            $models = $stmtModels->fetchAll(PDO::FETCH_ASSOC);
        }
    }
} catch (Exception $e) {
    $brand = null;
}

// Fallback to Mockup Data if not found in DB
if (!$brand && $id <= 10) {
    $mock_brands = [
        1 => 'TOYOTA', 2 => 'HONDA', 3 => 'MAZDA', 4 => 'MITSUBISHI', 5 => 'ISUZU',
        6 => 'FORD', 7 => 'HYUNDAI', 8 => 'KIA', 9 => 'BYD', 10 => 'GWM'
    ];
    
    if (isset($mock_brands[$id])) {
        $brand = [
            'id' => $id,
            'name' => $mock_brands[$id],
            'status' => ($id == 8) ? 'inactive' : 'active',
            'created_at' => date('Y-m-d H:i:s', strtotime('-1 month'))
        ];
        
        // Mockup Models
        $models = [
            ['id' => 1, 'level' => 'Model X1', 'type' => 'ລົດເກັງ', 'status' => 'active', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 2, 'level' => 'Model X2', 'type' => 'SUV', 'status' => 'active', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 3, 'level' => 'Model M1', 'type' => 'ລົດຈັກ', 'status' => 'active', 'created_at' => date('Y-m-d H:i:s')],
        ];
        $error = "ໝາຍເຫດ: ກຳລັງສະແດງຂໍ້ມູນຈຳລອງ (Mockup Data)";
    }
}

if (!$brand) {
    header("Location: vehicle_brands.php");
    exit();
}

// 3. Statistics
$total_models = count($models);
$active_models = count(array_filter($models, function($m) { return $m['status'] === 'active'; }));
$motorcycle_count = count(array_filter($models, function($m) { return $m['type'] === 'ລົດຈັກ'; }));
$car_count = count(array_filter($models, function($m) { return in_array($m['type'], ['ລົດເກັງ', 'SUV', 'Van', 'ລົດກະບະ']); }));

?>

<style>
    :root { --primary-color: #27bc9c; --bg-light: #f1f5f9; }
    body { background-color: var(--bg-light); font-family: 'Noto Sans Lao', sans-serif; }
    
    .view-card { background: #ffffff; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: none; }
    .label-title { color: #94a3b8; font-size: 11px; text-transform: uppercase; font-weight: 700; margin-bottom: 4px; letter-spacing: 0.05em; }
    .label-value { color: #1e293b; font-weight: 600; font-size: 15px; margin-bottom: 20px; }
    
    .brand-logo {
        width: 120px; height: 120px; border-radius: 20px;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .section-header { 
        font-size: 16px; font-weight: 800; color: #1e293b; 
        padding: 20px 0; border-bottom: 2px solid #f1f5f9; margin-bottom: 20px;
        display: flex; align-items: center;
    }
    .section-header i { color: var(--primary-color); margin-right: 10px; }

    .table-models { width: 100%; border-collapse: collapse; }
    .table-models th { color: #64748b; font-weight: 600; font-size: 12px; padding: 12px; border-bottom: 1px solid #f1f5f9; text-align: left; }
    .table-models td { padding: 15px 12px; color: #334155; border-bottom: 1px solid #f8fafc; font-size: 14px; }
    
    .status-pill { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
    .status-active { background: #dcfce7; color: #16a34a; }
    .status-inactive { background: #fee2e2; color: #dc2626; }

    .model-type-badge {
        padding: 4px 10px; border-radius: 8px; font-size: 11px; font-weight: 600;
    }
    .type-motorcycle { background: #dbeafe; color: #2563eb; }
    .type-car { background: #fef3c7; color: #d97706; }
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10 p-4">
            
            <?php if ($error): ?>
                <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius: 12px; background-color: #e0f2fe; color: #0369a1;">
                    <i class="fas fa-info-circle me-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <!-- Page Action Bar -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item"><a href="vehicle_brands.php" class="text-decoration-none">ຍີ່ຫໍ້ລົດ</a></li>
                            <li class="breadcrumb-item active">ລາຍລະອຽດ</li>
                        </ol>
                    </nav>
                    <h4 class="fw-bold m-0 text-dark">ຂໍ້ມູນຍີ່ຫໍ້: <?= htmlspecialchars($brand['name']) ?></h4>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-dark btn-sm px-3 shadow-sm" onclick="window.print()">
                        <i class="fas fa-print me-1"></i> ພິມຂໍ້ມູນ
                    </button>
                    <a href="vehicle_brand_edit.php?id=<?= $brand['id'] ?>" class="btn btn-primary btn-sm px-3 shadow-sm border-0">
                        <i class="fas fa-edit me-1"></i> ແກ້ໄຂຂໍ້ມູນ
                    </a>
                    <button type="button" class="btn btn-danger btn-sm px-3 shadow-sm border-0" data-bs-toggle="modal" data-bs-target="#delModal">
                        <i class="fas fa-trash me-1"></i> ລົບຍີ່ຫໍ້
                    </button>
                    <a href="vehicle_brands.php" class="btn btn-light border btn-sm px-3 shadow-sm text-muted">
                        <i class="fas fa-arrow-left me-1"></i> ກັບຄືນ
                    </a>
                </div>
            </div>

            <!-- Brand Summary Top Card -->
            <div class="view-card p-4 mb-4">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <div class="brand-logo mb-3 mx-auto">
                            <i class="fas fa-car fa-3x text-primary"></i>
                        </div>
                        <div class="badge status-pill status-<?= $brand['status'] ?> w-100">ສະຖານະ: <?= $brand['status'] === 'active' ? 'ເປີດໃຊ້ງານ' : 'ປິດໃຊ້ງານ' ?></div>
                    </div>
                    <div class="col-md-10">
                        <div class="row px-4">
                            <div class="col-md-4">
                                <div class="label-title">ຊື່ຍີ່ຫໍ້</div>
                                <div class="label-value"><?= htmlspecialchars($brand['name']) ?></div>
                                <div class="label-title">ວັນທີເພີ່ມ</div>
                                <div class="label-value text-primary"><?= date('d/m/Y H:i', strtotime($brand['created_at'])) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="label-title">ລຸ້ນທັງໝົດ</div>
                                <div class="label-value"><?= $total_models ?> ລຸ້ນ</div>
                                <div class="label-title">ລຸ້ນທີ່ໃຊ້ງານ</div>
                                <div class="label-value text-success"><?= $active_models ?> ລຸ້ນ</div>
                            </div>
                            <div class="col-md-4">
                                <div class="label-title">ປະເພດລົດຈັກ</div>
                                <div class="label-value"><?= $motorcycle_count ?> ລາຍການ</div>
                                <div class="label-title">ປະເພດລົດອື່ນໆ</div>
                                <div class="label-value text-warning"><?= $car_count ?> ລາຍການ</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="view-card p-4 text-center">
                        <i class="fas fa-motorcycle fa-2x mb-3 text-primary"></i>
                        <h6 class="text-muted small mb-1">ລົດຈັກ</h6>
                        <h3 class="fw-bold mb-0"><?= $motorcycle_count ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="view-card p-4 text-center">
                        <i class="fas fa-car fa-2x mb-3 text-warning"></i>
                        <h6 class="text-muted small mb-1">ລົດອື່ນໆ</h6>
                        <h3 class="fw-bold mb-0"><?= $car_count ?></h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="view-card p-4 text-center">
                        <i class="fas fa-check-circle fa-2x mb-3 text-success"></i>
                        <h6 class="text-muted small mb-1">ລຸ້ນທີ່ໃຊ້ງານ</h6>
                        <h3 class="fw-bold mb-0"><?= $active_models ?></h3>
                    </div>
                </div>
            </div>

            <!-- Models List Card -->
            <div class="view-card p-4">
                <div class="section-header"><i class="fas fa-list"></i>ລາຍການລຸ້ນລົດຂອງຍີ່ຫໍ້</div>
                <div class="table-responsive">
                    <table class="table-models">
                        <thead>
                            <tr>
                                <th>ຊື່ລຸ້ນ</th>
                                <th>ປະເພດ</th>
                                <th>ສະຖານະ</th>
                                <th class="text-end">ວັນທີເພີ່ມ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($models)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">ບໍ່ພົບຂໍ້ມູນລຸ້ນລົດ</p>
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach($models as $model): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($model['level']) ?></div>
                                </td>
                                <td>
                                    <span class="model-type-badge <?= $model['type'] === 'ລົດຈັກ' ? 'type-motorcycle' : 'type-car' ?>">
                                        <?= htmlspecialchars($model['type']) ?>
                                    </span>
                                </td>
                                <td><span class="status-pill status-<?= $model['status'] ?>"><?= $model['status'] === 'active' ? 'ໃຊ້ງານ' : 'ປິດໃຊ້' ?></span></td>
                                <td class="text-end"><?= date('d/m/Y', strtotime($model['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div class="modal fade" id="delModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                        <div class="modal-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-exclamation-circle text-danger" style="font-size: 50px;"></i>
                            </div>
                            <h5 class="fw-bold mb-2">ຢືນຢັນການລົບ?</h5>
                            <p class="text-muted small">ທ່ານຕ້ອງການລົບຍີ່ຫໍ້ນີ້ແທ້ຫຼືບໍ່? ຂໍ້ມູນທັງໝົດຈະບໍ່ສາມາດກູ້ຄືນໄດ້.</p>
                            <div class="d-flex gap-2 mt-4">
                                <button type="button" class="btn btn-light border w-100" data-bs-dismiss="modal">ຍົກເລີກ</button>
                                <a href="vehicle_brands.php?delete=<?= $brand['id'] ?>" class="btn btn-danger w-100 shadow-sm">ຢືນຢັນລົບ</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    @media print { 
        .sidebar, .navbar, .btn, .breadcrumb { display: none !important; } 
        .col-lg-10 { width: 100% !important; margin: 0 !important; } 
        .view-card { box-shadow: none !important; border: 1px solid #eee !important; } 
    }
</style>

<?php require_once '../includes/footer.php'; ?>