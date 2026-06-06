<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Set default timezone
date_default_timezone_set('Asia/Vientiane');

/**
 * ຂໍ້ມູນຕົວຢ່າງການຊຳລະຄ່າທຳນຽມ Motogate Laos (ລາຍປີ)
 * ອັດຕາຄ່າທຳນຽມ:
 * - ລົດຈັກ: 5,000 ກີບ
 * - ລົດເບົາ (ລົດເກັງ/ກະບະ): 10,000 ກີບ
 */
$fee_data = [
    [
        'id' => 1,
        'plate_no' => 'ກນ 1234',
        'owner_name' => 'ສອນໄຊ ສຸກກະທຳ',
        'vehicle_type' => 'ລົດຈັກ',
        'fee_amount' => 5000,
        'payment_date' => '2024-05-10',
        'expiry_date' => '2025-05-09',
        'transaction_no' => 'MG-2024-0001',
        'status' => 'paid'
    ],
    [
        'id' => 2,
        'plate_no' => 'ກຊ 8888',
        'owner_name' => 'ພອນສະຫວັນ',
        'vehicle_type' => 'ລົດເບົາ',
        'fee_amount' => 10000,
        'payment_date' => '2024-05-11',
        'expiry_date' => '2025-05-10',
        'transaction_no' => 'MG-2024-0002',
        'status' => 'paid'
    ],
    [
        'id' => 3,
        'plate_no' => 'ບຈ 9012',
        'owner_name' => 'ໄວລິດ ພົນສີ',
        'vehicle_type' => 'ລົດເບົາ',
        'fee_amount' => 10000,
        'payment_date' => '2024-05-12',
        'expiry_date' => '2025-05-11',
        'transaction_no' => 'MG-2024-0003',
        'status' => 'paid'
    ],
    [
        'id' => 4,
        'plate_no' => 'ກມ 3456',
        'owner_name' => 'ສົມສີ ຄົມສີ',
        'vehicle_type' => 'ລົດຈັກ',
        'fee_amount' => 5000,
        'payment_date' => '2024-05-13',
        'expiry_date' => '2025-05-12',
        'transaction_no' => 'MG-2024-0004',
        'status' => 'paid'
    ],
    [
        'id' => 5,
        'plate_no' => 'ປກ 7890',
        'owner_name' => 'ບຸນສັດ ແສນສີ',
        'vehicle_type' => 'ລົດເບົາ',
        'fee_amount' => 10000,
        'payment_date' => '2024-05-13',
        'expiry_date' => '2025-05-12',
        'transaction_no' => 'MG-2024-0005',
        'status' => 'paid'
    ],
];

// Filters
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_type = isset($_GET['vehicle_type']) ? $_GET['vehicle_type'] : '';

$filtered = $fee_data;
if ($search) {
    $filtered = array_filter($filtered, function($item) use ($search) {
        $search = strtolower($search);
        return strpos(strtolower($item['plate_no']), $search) !== false ||
               strpos(strtolower($item['owner_name']), $search) !== false;
    });
}
if ($filter_type) {
    $filtered = array_filter($filtered, function($item) use ($filter_type) {
        return $item['vehicle_type'] === $filter_type;
    });
}

// Stats
$total_paid = count($fee_data);
$total_amount = array_sum(array_column($fee_data, 'fee_amount'));
$moto_count = count(array_filter($fee_data, function($i) { return $i['vehicle_type'] === 'ລົດຈັກ'; }));
$car_count = count(array_filter($fee_data, function($i) { return $i['vehicle_type'] === 'ລົດເບົາ'; }));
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
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-receipt me-2"></i>ລາຍງານຄ່າທຳນຽມ Motogate Laos</h4>
                        <p class="text-muted small mb-0">ສະຫຼຸບລາຍງານການຊຳລະຄ່າທຳນຽມພາຫານະປະຈຳປີ ຜ່ານລະບົບ Motogate</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                            <i class="fas fa-print me-1"></i> ພິມລາຍງານ
                        </button>
                        <button class="btn btn-success btn-sm text-white" style="background: #27bc9c; border: none;">
                            <i class="fas fa-file-excel me-1"></i> ສົ່ງອອກ Excel
                        </button>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px; background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white;">
                            <div class="card-body p-4 text-center">
                                <h6 class="small mb-1 opacity-75">ຍອດລວມທັງໝົດ (ກີບ)</h6>
                                <h2 class="fw-bold mb-0"><?= number_format($total_amount, 0, ',', '.') ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-body p-4 text-center">
                                <h6 class="text-muted small mb-1">ຈຳນວນບັດທັງໝົດ</h6>
                                <h3 class="fw-bold mb-0 text-dark"><?= number_format($total_paid) ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-body p-4 text-center">
                                <h6 class="text-muted small mb-1">ລົດຈັກ (5,000₭)</h6>
                                <h3 class="fw-bold mb-0 text-primary"><?= number_format($moto_count) ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-body p-4 text-center">
                                <h6 class="text-muted small mb-1">ລົດເບົາ (10,000₭)</h6>
                                <h3 class="fw-bold mb-0 text-info"><?= number_format($car_count) ?></h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body p-3">
                        <form method="GET" class="row g-2 align-items-center">
                            <div class="col-md-5">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" name="search" class="form-control bg-light border-0" placeholder="ຄົ້ນຫາເລກທະບຽນ ຫຼື ຊື່ເຈົ້າຂອງ..." value="<?= htmlspecialchars($search) ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <select name="vehicle_type" class="form-select bg-light border-0">
                                    <option value="">ປະເພດລົດທັງໝົດ</option>
                                    <option value="ລົດຈັກ" <?= $filter_type === 'ລົດຈັກ' ? 'selected' : '' ?>>ລົດຈັກ (5,000₭)</option>
                                    <option value="ລົດເບົາ" <?= $filter_type === 'ລົດເບົາ' ? 'selected' : '' ?>>ລົດເບົາ (10,000₭)</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-dark w-100" style="border-radius: 8px;">ຄົ້ນຫາ</button>
                            </div>
                            <div class="col-md-2">
                                <a href="vehicle_maintenance.php" class="btn btn-light w-100 border" style="border-radius: 8px;">ລ້າງຟິວເຕີ</a>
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
                                    <th class="border-0 px-4 py-3 small fw-bold">ເລກທະບຽນ/ເຈົ້າຂອງ</th>
                                    <th class="border-0 py-3 small fw-bold">ເລກທຸລະກຳ (Ref)</th>
                                    <th class="border-0 py-3 small fw-bold">ປະເພດລົດ</th>
                                    <th class="border-0 py-3 small fw-bold text-end">ຄ່າທຳນຽມ</th>
                                    <th class="border-0 py-3 small fw-bold text-center">ວັນທີຊຳລະ</th>
                                    <th class="border-0 py-3 small fw-bold text-center">ວັນທີໝົດອາຍຸ</th>
                                    <th class="border-0 py-3 small fw-bold text-center">ສະຖານະ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($filtered)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fas fa-folder-open fa-3x mb-3 d-block"></i>
                                        ບໍ່ພົບຂໍ້ມູນການຊຳລະຄ່າທຳນຽມ
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($filtered as $item): ?>
                                    <tr>
                                        <td class="px-4">
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($item['plate_no']) ?></div>
                                            <div class="small text-muted"><?= htmlspecialchars($item['owner_name']) ?></div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border px-2 py-1 small"><?= $item['transaction_no'] ?></span>
                                        </td>
                                        <td>
                                            <span class="badge <?= $item['vehicle_type'] === 'ລົດຈັກ' ? 'bg-primary-soft text-primary' : 'bg-info-soft text-info' ?> px-3 rounded-pill">
                                                <?= $item['vehicle_type'] ?>
                                            </span>
                                        </td>
                                        <td class="text-end fw-bold text-success">
                                            <?= number_format($item['fee_amount'], 0, ',', '.') ?> ₭
                                        </td>
                                        <td class="text-center small">
                                            <?= date('d/m/Y', strtotime($item['payment_date'])) ?>
                                        </td>
                                        <td class="text-center small">
                                            <?= date('d/m/Y', strtotime($item['expiry_date'])) ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">ຊຳລະແລ້ວ</span>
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

<style>
    body { background-color: #f8f9fa; font-family: 'Noto Sans Lao', sans-serif; }
    .table-hover tbody tr:hover { background-color: #f8fdfc; }
    .bg-primary-soft { background-color: #e8f2ff; }
    .bg-info-soft { background-color: #e0f7fa; }
    .badge { font-weight: 500; }
</style>

<?php require_once '../includes/footer.php'; ?>
