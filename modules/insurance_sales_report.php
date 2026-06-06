<?php
// 1. ຕັ້ງຄ່າເຂດເວລາ ແລະ ເຊື່ອມຕໍ່ໄຟລ໌ທີ່ຈຳເປັນ
date_default_timezone_set('Asia/Vientiane');
require_once '../includes/header.php';
require_once '../includes/navbar.php';
// require_once '../config/db.php'; // ປິດການເຊື່ອມຕໍ່ DB ຊົ່ວຄາວເພື່ອໃຊ້ Mockup

// 2. ຂໍ້ມູນຈຳລອງບໍລິສັດປະກັນໄພ (Mockup Companies)
$insurance_companies = [
    ['id' => 1, 'name' => 'ລານຊ້າງ ປະກັນໄພ (Lanexang)'],
    ['id' => 2, 'name' => 'ອາລິອັນສ໌ ປະກັນໄພ (APA)'],
    ['id' => 3, 'name' => 'ໂຕໂກລາວ ປະກັນໄພ (Toko)'],
    ['id' => 4, 'name' => 'ພົງສະຫວັນ ປະກັນໄພ (Phongsavanh)']
];

// 3. ຮັບຄ່າ Filter (ເກັບໄວ້ເພື່ອໂຄງສ້າງລະບົບ)
$search = isset($_GET['search']) ? $_GET['search'] : '';
$company_id = isset($_GET['company_id']) ? $_GET['company_id'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');


// ==========================================
// 4. ສ້າງຂໍ້ມູນຈຳລອງ (MOCKUP DATA) ທົດແທນ Database
// ==========================================
$mockup_data = [
    [
        'id' => 1,
        'policy_number' => 'MOTO-2026-0001',
        'customer_name' => 'ສອນໄຊ ສຸກກະທຳ',
        'phone' => '+856 20 1234 5678',
        'address' => 'ບ້ານ ທົ່ງປົ່ງ, ເມືອງ ສີໂຄດຕະບອງ, ນະຄອນຫຼວງວຽນຈັນ',
        'company_id' => 1,
        'company_name' => 'ລານຊ້າງ ປະກັນໄພ (Lanexang)',
        'coverage_type' => 'ປະກັນໄພພាកບັງຄັບ (ປະເພດ 3)',
        'vehicle_type' => 'ລົດຈັກ (HONDA Click)',
        'vehicle_plate' => 'ກນ 1234 ນະຄອນຫຼວງ', // ປ້າຍເຫຼືອງ
        'chassis_number' => 'MCH1234567890',
        'engine_number' => 'ENG9876543210',
        'vehicle_color' => 'ຂາວ-ດຳ',
        'vehicle_capacity' => '125',
        'premium' => 75000,
        'start_date' => '2026-05-20',
        'end_date' => '2027-05-20',
        'created_at' => '2026-05-20 09:00:00',
        'status' => 'active'
    ],
    [
        'id' => 2,
        'policy_number' => 'MOTO-2026-0002',
        'customer_name' => 'John Doe',
        'phone' => '+856 20 9999 8888',
        'address' => 'ບ້ານ ໂພນສີນວນ, ເມືອງ ສີສັດຕະນາກ, ນະຄອນຫຼວງວຽນຈັນ',
        'company_id' => 2,
        'company_name' => 'ອາລິອັນສ໌ ປະກັນໄພ (APA)',
        'coverage_type' => 'ປະກັນໄພພາກສະໝັກໃຈ (ປະເພດ 1)',
        'vehicle_type' => 'ລົດກະບະ (TOYOTA Hilux)',
        'vehicle_plate' => 'ບຈ 8888 ນະຄອນຫຼວງ', // ປ້າຍຂາວ
        'chassis_number' => 'TTE9998887776',
        'engine_number' => '2GD-1234567',
        'vehicle_color' => 'ເທົາ',
        'vehicle_capacity' => '2400',
        'premium' => 4200000,
        'start_date' => '2026-05-19',
        'end_date' => '2027-05-19',
        'created_at' => '2026-05-19 10:30:00',
        'status' => 'active'
    ],
    [
        'id' => 3,
        'policy_number' => 'MOTO-2026-0003',
        'customer_name' => 'ທ່ານ ສົມພອນ ແກ້ວມະນີ',
        'phone' => '+856 20 5555 2211',
        'address' => 'ບ້ານ ວັງວຽງ, ເມືອງ ວັງວຽງ, ແຂວງ ວຽນຈັນ',
        'company_id' => 1,
        'company_name' => 'ລານຊ້າງ ປະກັນໄພ (Lanexang)',
        'coverage_type' => 'ປະກັນໄພພាកບັງຄັບ (ປະເພດ 3)',
        'vehicle_type' => 'ລົດເກ໋ງ (TOYOTA Camry)',
        'vehicle_plate' => 'ກຊ 0555 ນະຄອນຫຼວງ', // ປ້າຍຟ້າ
        'chassis_number' => '4X4888222111',
        'engine_number' => 'AR-555444',
        'vehicle_color' => 'ດຳ',
        'vehicle_capacity' => '2500',
        'premium' => 180000,
        'start_date' => '2025-05-18',
        'end_date' => '2026-05-18',
        'created_at' => '2025-05-18 14:00:00',
        'status' => 'expired'
    ],
    [
        'id' => 4,
        'policy_number' => 'MOTO-2026-0004',
        'customer_name' => 'ມານິດ ພອນປະເສີດ',
        'phone' => '+856 20 5555 4444',
        'address' => 'ບ້ານ ວັດໄຕ, ເມືອງ ສີໂຄດຕະບອງ, ນະຄອນຫຼວງວຽນຈັນ',
        'company_id' => 3,
        'company_name' => 'ໂຕໂກລາວ ປະກັນໄພ (Toko)',
        'coverage_type' => 'ປະກັນໄພພາກສະໝັກໃຈ (ປະເພດ 1)',
        'vehicle_type' => 'ລົດໄຟຟ້າ (BYD Atto 3)',
        'vehicle_plate' => 'ຮນ 7777 ນະຄອນຫຼວງ', // ປ້າຍຂາວ ຕົວຟ້າເຂັ້ມ
        'chassis_number' => 'BYD99911122233',
        'engine_number' => 'EM-777888',
        'vehicle_color' => 'ຟ້າ',
        'vehicle_capacity' => '0',
        'premium' => 3500000,
        'start_date' => '2026-05-17',
        'end_date' => '2027-05-17',
        'created_at' => '2026-05-17 08:45:00',
        'status' => 'active'
    ],
    [
        'id' => 5,
        'policy_number' => 'MOTO-2026-0005',
        'customer_name' => 'ກອງບັນຊາການ ປກສ',
        'phone' => '+856 21 212121',
        'address' => 'ຫ້ອງການກົມໃຫຍ່, ນະຄອນຫຼວງວຽນຈັນ',
        'company_id' => 4,
        'company_name' => 'ພົງສະຫວັນ ປະກັນໄພ (Phongsavanh)',
        'coverage_type' => 'ປະກັນໄພພាកບັງຄັບ (ປະເພດ 3)',
        'vehicle_type' => 'ລົດກະບະ (ISUZU D-Max)',
        'vehicle_plate' => 'ປກສ 1122', // ປ້າຍແດງ ປກສ
        'chassis_number' => 'ISZ5554443322',
        'engine_number' => '4JJ1-999888',
        'vehicle_color' => 'ແດງ',
        'vehicle_capacity' => '3000',
        'premium' => 250000,
        'start_date' => '2026-05-15',
        'end_date' => '2027-05-15',
        'created_at' => '2026-05-15 11:00:00',
        'status' => 'active'
    ]
];

// ຜູກຂໍ້ມູນ Mockup ໃສ່ຕົວແປຫຼັກ
$filtered_data = $mockup_data;

// 5. ຄິດໄລ່ສະຖິຕິ ແລະ ກຽມຂໍ້ມູນ Chart ຈາກ Mockup
$total_premium = 0;
$active_count = 0;
$company_totals = [];

foreach ($filtered_data as $sale) {
    $total_premium += $sale['premium'];
    if ($sale['status'] === 'active') $active_count++;
    
    $c_id = $sale['company_id'];
    $c_name = $sale['company_name'] ?: 'Unknown';
    if (!isset($company_totals[$c_id])) {
        $company_totals[$c_id] = [
            'name' => $c_name,
            'policies' => 0,
            'premium' => 0
        ];
    }
    $company_totals[$c_id]['policies']++;
    $company_totals[$c_id]['premium'] += $sale['premium'];
}

// ==========================================================================
// 6. ຟັງຊັນຊ່ວຍຈັດການປ້າຍທະບຽນ (ດຶງມາຈາກ vehicle.php 100%)
// ==========================================================================
function parsePlateDetails($plate_text) {
    if (!$plate_text) return ['type' => 'ກນ', 'number' => '', 'province' => 'ນະຄອນຫຼວງ'];
    
    $plate_text = preg_replace('/\s+/', ' ', trim($plate_text));
    $parts = explode(' ', $plate_text);
    
    $type = $parts[0];
    $number = isset($parts[1]) ? $parts[1] : '';
    $province = isset($parts[2]) ? $parts[2] : 'ນະຄອນຫຼວງ';
    
    if (empty($number)) {
        if (preg_match('/^([^\d]+)(\d+)/u', $type, $matches)) {
            $type = $matches[1];
            $number = $matches[2];
        }
    }
    
    return ['type' => $type, 'number' => $number, 'province' => $province];
}

function getPlateColorClass($plate_type) {
    switch ($plate_type) {
        case 'ກນ': return 'plate-yellow';
        case 'ກຊ': return 'plate-blue';
        case 'ບຈ': return 'plate-white';
        case 'ຮນ': return 'plate-white-darkblue'; 
        case 'ກມ': return 'plate-white-lightblue';
        case 'ປກສ': return 'plate-red-underline';
        case 'ປກ':
        case 'ປຕ':
        case 'ກສ':
        case 'ກທ': return 'plate-red';
        case '2ຖ':
        case 'ຖ2': return 'plate-white-blue';
        default: return 'plate-yellow';
    }
}

function displayProvince($plateType, $provinceName) {
    $noProvincePlates = ['ປກສ', 'ກທ', 'ປກ', 'ຕ', 'ສປຊ', 'ສປ', 'ສທ', 'ສກ2', 'ສບທ', 'ສກ', '2ຖ', 'ຖ2', 'ສ1', '1ສ'];
    if (in_array($plateType, $noProvincePlates)) {
        return "";
    }
    return $provinceName ?: 'ນະຄອນຫຼວງ';
}
?>

<style>
    body { background-color: #f8f9fa; font-family: 'Noto Sans Lao', sans-serif; }
    .bg-success-soft { background-color: #e8f5e9; color: #2e7d32; }
    .bg-danger-soft { background-color: #ffebee; color: #c62828; }
    .badge { font-weight: 500; padding: 0.5em 0.8em; }
    .last-child-no-border:last-child { border-bottom: 0 !important; }

    /* ==========================================================================
       CSS ປ້າຍທະບຽນລົດມາດຕະຖານ (ໃຫ້ມີມິຕິ ແລະ ຂະໜາດພໍດີ ບໍ່ຫົດ ບໍ່ເບີດ)
       ========================================================================== */
    .plate-badge {
        border: 2px solid #333;
        border-radius: 6px;
        padding: 3px 6px;
        display: inline-flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        line-height: 1.1;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        width: 110px;
        height: 42px;
        margin: 0 auto;
    }
    .plate-badge.plate-yellow { background: linear-gradient(135deg, #ffcc00 0%, #ffdb4d 100%); border-color: #333; }
    .plate-badge.plate-yellow .plate-province, .plate-badge.plate-yellow .plate-number { color: #000 !important; }
    
    .plate-badge.plate-blue { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); border-color: #1e3a8a; }
    .plate-badge.plate-blue .plate-province, .plate-badge.plate-blue .plate-number { color: #ffffff !important; }
    
    .plate-badge.plate-white { background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%); border-color: #333; }
    .plate-badge.plate-white .plate-province, .plate-badge.plate-white .plate-number { color: #000 !important; }
    
    .plate-badge.plate-white-darkblue { background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%); border-color: #1e3a8a; }
    .plate-badge.plate-white-darkblue .plate-province, .plate-badge.plate-white-darkblue .plate-number { color: #1e3a8a !important; }
    
    .plate-badge.plate-white-lightblue { background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%); border-color: #3b82f6; }
    .plate-badge.plate-white-lightblue .plate-province, .plate-badge.plate-white-lightblue .plate-number { color: #3b82f6 !important; }
    
    .plate-badge.plate-red { background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%); border-color: #991b1b; }
    .plate-badge.plate-red .plate-province, .plate-badge.plate-red .plate-number { color: #ffffff !important; }
    
    .plate-badge.plate-red-underline { background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%); border-color: #991b1b; border-bottom: 4px double #ffffff; }
    .plate-badge.plate-red-underline .plate-province, .plate-badge.plate-red-underline .plate-number { color: #ffffff !important; }

    .plate-province { font-size: 9px !important; font-weight: bold; display: block; margin-bottom: 1px; }
    .plate-number { font-size: 13px !important; font-weight: 900; display: block; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-file-invoice-dollar me-2"></i>ລາຍງານການຂາຍປະກັນໄພ</h4>
                    <p class="text-muted small mb-0">ສະຫຼຸບຍອດຂາຍ ແລະ ການເຮັດທຸລະກຳທັງໝົດ</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary" onclick="clearFilters()">
                        <i class="fas fa-sync-alt me-2"></i>ລ້າງການຄັດກອງ
                    </button>
                    <button class="btn btn-success text-white" onclick="exportData()">
                        <i class="fas fa-download me-2"></i>ສົ່ງອອກ CSV
                    </button>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-center">
                            <i class="fas fa-file-contract fa-2x mb-3 text-primary"></i>
                            <h6 class="text-muted small mb-1">ກົມມະທັນທັງໝົດ</h6>
                            <h3 class="fw-bold mb-0"><?= number_format(count($filtered_data)) ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-center">
                            <i class="fas fa-coins fa-2x mb-3 text-success"></i>
                            <h6 class="text-muted small mb-1">ມູນຄ່າລວມ (ກີບ)</h6>
                            <h3 class="fw-bold mb-0"><?= number_format($total_premium, 0, ',', '.') ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-center">
                            <i class="fas fa-check-circle fa-2x mb-3 text-info"></i>
                            <h6 class="text-muted small mb-1">ທີ່ມີຜົນຄຸ້ມຄອງ</h6>
                            <h3 class="fw-bold mb-0"><?= number_format($active_count) ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-center">
                            <i class="fas fa-chart-line fa-2x mb-3 text-warning"></i>
                            <h6 class="text-muted small mb-1">ສະເລ່ຍຕໍ່ບັດ</h6>
                            <h3 class="fw-bold mb-0"><?= number_format(count($filtered_data) > 0 ? $total_premium / count($filtered_data) : 0, 0, ',', '.') ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="card-body">
                    <form method="GET" class="row g-3" onsubmit="event.preventDefault(); alert('ໝາຍເຫດ: ລະບົບ Filter ຖືກປິດຊົ່ວຄາວໃນໂຫມດ Mockup');">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">ຄົ້ນຫາ</label>
                            <input type="text" name="search" class="form-control" value="<?php echo htmlspecialchars($search); ?>" placeholder="ຊື່ລູກຄ້າ ຫຼື ເລກກົມມະທັນ...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">ບໍລິສັດ</label>
                            <select name="company_id" class="form-select">
                                <option value="">ທັງໝົດ</option>
                                <?php foreach ($insurance_companies as $company): ?>
                                <option value="<?= $company['id'] ?>"><?= $company['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">ສະຖານະ</label>
                            <select name="status" class="form-select">
                                <option value="">ທັງໝົດ</option>
                                <option value="active">ທີ່ມີຜົນ</option>
                                <option value="expired">ໝົດອາຍຸ</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">ວັນທີ</label>
                            <div class="input-group">
                                <input type="date" name="start_date" class="form-control" value="<?= $start_date ?>">
                                <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>">
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-2"></i>ຄົ້ນຫາ</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                        <div class="card-header bg-white border-0 py-3">
                            <h6 class="fw-bold mb-0">ລາຍການທຸລະກຳ</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-muted small">
                                        <tr>
                                            <th>#</th>
                                            <th>ລູກຄ້າ / ເລກກົມມະທັນ</th>
                                            <th>ບໍລິສັດ</th>
                                            <th class="text-center">ທະບຽນ</th>
                                            <th class="text-end">ມູນຄ່າ</th>
                                            <th>ວັນທີເລີ່ມ</th>
                                            <th>ສະຖານະ</th>
                                            <th class="text-end">ລາຍລະອຽດ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($filtered_data)): ?>
                                            <tr><td colspan="8" class="text-center py-4">ບໍ່ພົບຂໍ້ມູນ</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($filtered_data as $index => $row): ?>
                                            <tr>
                                                <td><?= $index + 1 ?></td>
                                                <td>
                                                    <div class="fw-bold small"><?= htmlspecialchars($row['customer_name']) ?></div>
                                                    <div class="small text-muted" style="font-size: 11px;"><?= htmlspecialchars($row['policy_number']) ?></div>
                                                </td>
                                                <td><div class="small"><?= htmlspecialchars($row['company_name']) ?></div></td>
                                                <td class="text-center">
                                                    <?php 
                                                        $plate = parsePlateDetails($row['vehicle_plate']); 
                                                        $p_display = displayProvince($plate['type'], $plate['province']);
                                                    ?>
                                                    <div class="plate-badge <?= getPlateColorClass($plate['type']) ?>">
                                                        <?php if (!empty($p_display)): ?>
                                                        <span class="plate-province"><?= htmlspecialchars($p_display) ?></span>
                                                        <?php endif; ?>
                                                        <span class="plate-number"><?= htmlspecialchars($plate['type'] . ' ' . $plate['number']) ?></span>
                                                    </div>
                                                </td>
                                                <td class="text-end fw-bold text-success small"><?= number_format($row['premium'], 0, ',', '.') ?> ₭</td>
                                                <td class="small"><?= date('d/m/Y', strtotime($row['start_date'])) ?></td>
                                                <td>
                                                    <?php if ($row['status'] === 'active'): ?>
                                                        <span class="badge bg-success-soft text-success rounded-pill small"><i class="fas fa-check me-1"></i>ທີ່ມີຜົນ</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger-soft text-danger rounded-pill small"><i class="fas fa-history me-1"></i>ໝົດອາຍຸ</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end">
                                                    <button class="btn btn-sm btn-light border text-primary" onclick="viewDetails(<?= $row['id'] ?>)">
                                                        <i class="fas fa-eye"></i>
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

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                        <div class="card-body text-center p-4">
                            <h6 class="fw-bold text-start mb-4">ຍອດຂາຍແຍກຕາມບໍລິສັດ</h6>
                            <canvas id="companyChart" style="max-height: 250px;"></canvas>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">ສະຫຼຸບລາຍຮັບ</h6>
                            <?php foreach ($company_totals as $ct): ?>
                            <div class="d-flex align-items-center mb-2 pb-2 border-bottom border-light last-child-no-border">
                                <div class="small text-truncate flex-grow-1" title="<?= htmlspecialchars($ct['name']) ?>"><?= htmlspecialchars($ct['name']) ?></div>
                                <div class="ms-2">
                                    <span class="badge bg-info rounded-pill text-center" style="min-width: 85px;"><?= $ct['policies'] ?> ລາຍການ</span>
                                </div>
                                <div class="text-end fw-bold small ms-3" style="min-width: 125px;">
                                    <?= number_format($ct['premium'], 0, ',', '.') ?> <span class="text-muted fw-normal">₭</span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-info-circle me-2 text-primary"></i>ລາຍລະອຽດຂໍ້ມູນການຂາຍ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalContent">
                </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal" style="border-radius: 8px;">ປິດ</button>
                <button type="button" class="btn btn-primary px-4" onclick="window.open('insurance_certificate.php', '_blank')" style="border-radius: 8px;">ເບິ່ງລາຍລະອຽດກ່ອນພິມ</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// 1. ກຽມຂໍ້ມູນ Chart
const chartData = <?php echo json_encode(array_values($company_totals)); ?>;
if (chartData.length > 0) {
    new Chart(document.getElementById('companyChart'), {
        type: 'doughnut',
        data: {
            labels: chartData.map(d => d.name),
            datasets: [{
                data: chartData.map(d => d.premium),
                backgroundColor: ['#27bc9c', '#3498db', '#f1c40f', '#e74c3c'],
                borderWidth: 0
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            cutout: '70%'
        }
    });
}

// 2. ຟັງຊັນລ້າງ Filter
function clearFilters() {
    window.location.href = 'insurance_sales_report.php';
}

// 3. ຟັງຊັນສົ່ງອອກ CSV (ຮອງຮັບພາສາລາວ)
function exportData() {
    const data = <?php echo json_encode($filtered_data); ?>;
    let csv = '\uFEFFເລກກົມມະທັນ,ຊື່ລູກຄ້າ,ທະບຽນ,ມູນຄ່າ,ວັນທີເລີ່ມ\n';
    data.forEach(row => {
        csv += `${row.policy_number},"${row.customer_name}","${row.vehicle_plate}",${row.premium},${row.start_date}\n`;
    });
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = "Insurance_Sales_Report.csv";
    link.click();
}

// 4. ຟັງຊັນຈັດການເລືອກປ້າຍໃນ JavaScript ສໍາລັບ Modal
function parsePlateJS(plateText) {
    if (!plateText) return { type: 'ກນ', number: '', province: 'ນະຄອນຫຼວງ' };
    const parts = plateText.trim().replace(/\s+/g, ' ').split(' ');
    let type = parts[0];
    let number = parts[1] || '';
    let province = parts[2] || 'ນະຄອນຫຼວງ';
    
    if (!number) {
        const match = type.match(/^([^\d]+)(\d+)/);
        if (match) {
            type = match[1];
            number = match[2];
        }
    }
    return { type, number, province };
}

function getPlateColorJS(plateType) {
    switch (plateType) {
        case 'ກນ': return 'plate-yellow';
        case 'ກຊ': return 'plate-blue';
        case 'ບຈ': return 'plate-white';
        case 'ຮນ': return 'plate-white-darkblue';
        case 'ກມ': return 'plate-white-lightblue';
        case 'ປກສ': return 'plate-red-underline';
        case 'ປກ': case 'ກທ': return 'plate-red';
        default: return 'plate-yellow';
    }
}

function displayProvinceJS(plateType, provinceName) {
    const noProvincePlates = ['ປກສ', 'ກທ', 'ປກ', 'ຕ', 'ສປຊ', 'ສປ', 'ສທ', 'ສກ2', 'ສບທ', 'ສກ', '2ຖ', 'ຖ2', 'ສ1'];
    if (noProvincePlates.includes(plateType)) return "";
    return provinceName || 'ນະຄອນຫຼວງ';
}

function formatDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    if (isNaN(date.getTime())) return dateString;
    const day = date.getDate().toString().padStart(2, '0');
    const month = (date.getMonth() + 1).toString().padStart(2, '0');
    const year = date.getFullYear();
    return `${day}/${month}/${year}`;
}

// 5. ສະແດງຜົນໃນ Modal
function viewDetails(id) {
    const data = <?php echo json_encode($filtered_data); ?>;
    const item = data.find(row => row.id == id);
    
    if (item) {
        const plate = parsePlateJS(item.vehicle_plate);
        const provDisplay = displayProvinceJS(plate.type, plate.province);
        
        const modalContent = `
            <div class="p-2">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold border-bottom pb-2 text-primary"><i class="fas fa-user me-2"></i>ข้อมูลລູກຄ້າ</h6>
                        <table class="table table-sm table-borderless fs-7">
                            <tr><td class="text-muted" style="width: 110px;">ເລກກົມມະທັນ:</td><td><strong>${item.policy_number || ''}</strong></td></tr>
                            <tr><td class="text-muted">ຊື່ລູກຄ້າ:</td><td><strong>${item.customer_name || ''}</strong></td></tr>
                            <tr><td class="text-muted">ເບີໂທຕິດຕໍ່:</td><td><strong>${item.phone || ''}</strong></td></tr>
                            <tr><td class="text-muted">ທີ່ຢູ່:</td><td><strong>${item.address || ''}</strong></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold border-bottom pb-2 text-primary"><i class="fas fa-car me-2"></i>ข้อมูลຂອງລົດ</h6>
                        <table class="table table-sm table-borderless fs-7">
                            <tr><td class="text-muted" style="width: 110px;">ປະເພດລົດ:</td><td><strong>${item.vehicle_type || ''}</strong></td></tr>
                            <tr><td class="text-muted">ເລກທະບຽນ:</td><td>
                                <div class="plate-badge ${getPlateColorJS(plate.type)}">
                                    ${provDisplay ? `<span class="plate-province">${provDisplay}</span>` : ''}
                                    <span class="plate-number">${plate.type} ${plate.number}</span>
                                </div>
                            </td></tr>
                            <tr><td class="text-muted">ເລກຈັກ/ເລກຖັງ:</td><td><span class="badge bg-light text-dark border small">${item.chassis_number || ''}</span> / <span class="badge bg-light text-dark border small">${item.engine_number || ''}</span></td></tr>
                            <tr><td class="text-muted">ສີລົດ / ຄວາມແຮງ:</td><td>${item.vehicle_color || ''} / ${item.vehicle_capacity || ''} cc</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6 border-top pt-3">
                        <h6 class="fw-bold border-bottom pb-2 text-primary"><i class="fas fa-shield-alt me-2"></i>ข้อมูลການຂາຍ</h6>
                        <table class="table table-sm table-borderless fs-7">
                            <tr><td class="text-muted" style="width: 110px;">ບໍລິສັດ:</td><td><strong>${item.company_name || ''}</strong></td></tr>
                            <tr><td class="text-muted">ປະເພດປະກັນ:</td><td><span class="badge bg-secondary rounded-pill small">${item.coverage_type || ''}</span></td></tr>
                            <tr><td class="text-muted">ສະຖານະ:</td><td><span class="badge ${item.status === 'active' ? 'bg-success' : 'bg-danger'} rounded-pill small">${item.status === 'active' ? 'ທີ່ມີຜົນ' : 'ໝົດອາຍຸ'}</span></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6 border-top pt-3">
                        <h6 class="fw-bold border-bottom pb-2 text-primary"><i class="fas fa-calendar-alt me-2"></i>ວັນທີຄຸ້ມຄອງ</h6>
                        <table class="table table-sm table-borderless fs-7">
                            <tr><td class="text-muted" style="width: 110px;">ວັນທີເລີ່ມ:</td><td><strong>${formatDate(item.start_date)}</strong></td></tr>
                            <tr><td class="text-muted">ວັນທີໝົດອາຍຸ:</td><td><strong>${formatDate(item.end_date)}</strong></td></tr>
                            <tr><td class="text-muted">ວັນທີສ້າງ:</td><td>${formatDate(item.created_at)}</td></tr>
                        </table>
                    </div>
                    <div class="col-12 mt-3 bg-light p-3 rounded-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold"><i class="fas fa-money-check-alt me-2 text-success"></i>ມູນຄ່າປະກັນທັງໝົດ:</span>
                            <h4 class="fw-bold text-success mb-0">${(parseInt(item.premium) || 0).toLocaleString('lo-LA')} ₭</h4>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('modalContent').innerHTML = modalContent;
        new bootstrap.Modal(document.getElementById('detailsModal')).show();
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>