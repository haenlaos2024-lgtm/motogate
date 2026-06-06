<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Set default timezone
date_default_timezone_set('Asia/Vientiane');

// Sample Upcoming Inspections Data
$upcoming_inspections = [
    [
        'id' => 1,
        'plate_no' => '1234',
        'plate_type' => 'ກນ',
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'owner_name' => 'ສອນໄຊ ສຸກກະທຳ',
        'vehicle_type' => 'ລົດຈັກ',
        'inspection_date' => date('Y-m-d', strtotime('+1 day')),
        'center_name' => 'ສູນກວດກາເຕັກນິກ ວຽງຈັນ (ຫຼັກ 20)',
        'status' => 'pending'
    ],
    [
        'id' => 2,
        'plate_no' => '1234',
        'plate_type' => 'ກຊ',
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'owner_name' => 'ກະຊວງການເງິນ',
        'vehicle_type' => 'ລົດເກັງ',
        'inspection_date' => date('Y-m-d', strtotime('+2 days')),
        'center_name' => 'ສູນກວດກາເຕັກນິກ ວຽງຈັນ (ຫຼັກ 20)',
        'status' => 'pending'
    ],
    [
        'id' => 3,
        'plate_no' => '4567',
        'plate_type' => 'ປກສ',
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'owner_name' => 'ກະຊວງປ້ອງກັນຄວາມສະຫງົບ',
        'vehicle_type' => 'ລົດກະບະ',
        'inspection_date' => date('Y-m-d', strtotime('+3 days')),
        'center_name' => 'ສູນກວດກາເຕັກນິກ ຫຼວງພະບາງ',
        'status' => 'confirmed'
    ],
    [
        'id' => 4,
        'plate_no' => '0000',
        'plate_type' => 'ກທ',
        'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
        'owner_name' => 'ກະຊວງປ້ອງກັນປະເທດ',
        'vehicle_type' => 'SUV',
        'inspection_date' => date('Y-m-d', strtotime('+5 days')),
        'center_name' => 'ສູນກວດກາເຕັກນິກ ສະຫວັນນະເຂດ',
        'status' => 'pending'
    ],
];

// Helper functions
function getPlateColorClass($plate_type) {
    switch ($plate_type) {
        case 'ກນ': return 'plate-yellow';
        case 'ກຊ': return 'plate-blue';
        case 'ປກສ': return 'plate-red-underline';
        case 'ກທ': return 'plate-red';
        case 'ບຈ': return 'plate-white';
        default: return 'plate-yellow';
    }
}

function displayProvince($plateType, $provinceName) {
    $noProvincePlates = ['ປກສ', 'ກທ', 'ປກ', 'ຂຕ', 'ສປຊ', 'ສປ', 'ສທ', 'ສກ2', 'ສບທ', 'ສກ', '2ຖ', 'ຖ2', 'ສ1', '1ສ'];
    if (in_array($plateType, $noProvincePlates)) {
        return "";
    }
    return $provinceName;
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$filtered = $upcoming_inspections;
if ($search) {
    $filtered = array_filter($filtered, function($i) use ($search) {
        $search = strtolower($search);
        return strpos(strtolower($i['plate_no']), $search) !== false ||
               strpos(strtolower($i['plate_type']), $search) !== false ||
               strpos(strtolower($i['owner_name']), $search) !== false;
    });
}

$total_pending = count(array_filter($upcoming_inspections, function($i) { return $i['status'] === 'pending'; }));
$total_confirmed = count(array_filter($upcoming_inspections, function($i) { return $i['status'] === 'confirmed'; }));
?>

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
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-car me-2"></i>ລົດທີ່ຈະເຂົ້າມາກວດ</h4>
                        <p class="text-muted small mb-0">ຕິດຕາມລາຍການພາຫານະທີ່ນັດໝາຍເຂົ້າມາກວດກາເຕັກນິກ</p>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm" style="border-left: 4px solid #f6ad55; border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small mb-1">ລໍຖ້າການຢືນຢັນ</p>
                                        <h4 class="fw-bold mb-0 text-warning"><?= $total_pending ?></h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #fffaf0;">
                                        <i class="fas fa-clock fa-lg" style="color: #f6ad55;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm" style="border-left: 4px solid #48bb78; border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small mb-1">ຢືນຢັນແລ້ວ</p>
                                        <h4 class="fw-bold mb-0 text-success"><?= $total_confirmed ?></h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #f0fff4;">
                                        <i class="fas fa-check-circle fa-lg" style="color: #48bb78;"></i>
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
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" name="search" class="form-control bg-light border-0" placeholder="ຄົ້ນຫາເລກທະບຽນ ຫຼື ຊື່ເຈົ້າຂອງ..." value="<?= htmlspecialchars($search) ?>">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-dark w-100" style="border-radius: 8px;">ຄົ້ນຫາ</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 px-4 py-3 small fw-bold">ເລກທະບຽນ</th>
                                    <th class="border-0 py-3 small fw-bold">ເຈົ້າຂອງ</th>
                                    <th class="border-0 py-3 small fw-bold">ປະເພດລົດ</th>
                                    <th class="border-0 py-3 small fw-bold">ວັນທີນັດໝາຍ</th>
                                    <th class="border-0 py-3 small fw-bold">ສູນກວດກາ</th>
                                    <th class="border-0 py-3 small fw-bold text-center">ສະຖານະ</th>
                                    <th class="border-0 px-4 py-3 small fw-bold text-end">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($filtered)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fas fa-calendar-times fa-3x mb-3 d-block"></i>
                                        ບໍ່ພົບຂໍ້ມູນການນັດໝາຍ
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($filtered as $item): ?>
                                    <tr>
                                        <td class="px-4">
                                            <div class="plate-badge <?= getPlateColorClass($item['plate_type']) ?>" style="transform: scale(0.8); margin: -5px;">
                                                <?php $p_display = displayProvince($item['plate_type'], $item['province']); ?>
                                                <?php if (!empty($p_display)): ?>
                                                <span class="plate-province"><?= $p_display ?></span>
                                                <?php endif; ?>
                                                <span class="plate-number"><?= $item['plate_type'] ?> <?= $item['plate_no'] ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($item['owner_name']) ?></div>
                                        </td>
                                        <td><?= htmlspecialchars($item['vehicle_type']) ?></td>
                                        <td>
                                            <div class="small fw-bold text-primary"><i class="fas fa-calendar-alt me-1"></i> <?= date('d/m/Y', strtotime($item['inspection_date'])) ?></div>
                                        </td>
                                        <td>
                                            <div class="small text-muted"><?= htmlspecialchars($item['center_name']) ?></div>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($item['status'] === 'confirmed'): ?>
                                                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">ຢືນຢັນແລ້ວ</span>
                                            <?php else: ?>
                                                <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning px-3">ລໍຖ້າ</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 text-end">
                                            <button type="button" class="btn btn-sm btn-light border text-primary" title="ຢືນຢັນ">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

<style>
    body { font-family: 'Noto Sans Lao', sans-serif; }
    
    /* ===== 10 ປະເພດສີປ້າຍທະບຽນ (ຈາກ vehicle.php) ===== */
    .plate-badge {
        border: 2px solid #333;
        border-radius: 6px;
        padding: 4px 10px;
        display: inline-block;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        min-width: 80px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        line-height: 1.2;
    }
    .plate-badge.plate-yellow { background: linear-gradient(135deg, #ffcc00 0%, #ffdb4d 100%); border-color: #333; }
    .plate-badge.plate-yellow .plate-province, .plate-badge.plate-yellow .plate-number { color: #000; }
    .plate-badge.plate-blue { background: linear-gradient(135deg, #1e3a8a 0%, #1e3a8a 100%); border-color: #1e3a8a; }
    .plate-badge.plate-blue .plate-province, .plate-badge.plate-blue .plate-number { color: #ffffff; }
    .plate-badge.plate-white { background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%); border-color: #333; }
    .plate-badge.plate-white .plate-province, .plate-badge.plate-white .plate-number { color: #000; }
    .plate-badge.plate-red-underline { background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); border-color: #7f1d1d; }
    .plate-badge.plate-red-underline .plate-province, .plate-badge.plate-red-underline .plate-number { color: #fff; text-decoration: underline; }
    .plate-badge.plate-red { background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); border-color: #7f1d1d; }
    .plate-badge.plate-red .plate-province, .plate-badge.plate-red .plate-number { color: #fff; }
    
    .plate-province { font-size: 8px; font-weight: bold; display: block; }
    .plate-number { font-size: 13px; font-weight: 900; display: block; }
</style>
