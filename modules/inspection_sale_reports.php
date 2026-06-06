<?php
// 1. ຕັ້ງຄ່າເຂດເວລາ ແລະ ເຊື່ອມຕໍ່ໄຟລ໌ທີ່ຈຳເປັນ
date_default_timezone_set('Asia/Vientiane');
require_once '../includes/header.php';
require_once '../includes/navbar.php';
// require_once '../config/db.php'; // ປິດການເຊື່ອມຕໍ່ DB ຊົ່ວຄາວ

// 2. ປິດການດຶງຂໍ້ມູນສູນກວດກາຈາກ Database -> ປ່ຽນເປັນ Mockup
/*
try {
    $stmt_centers = $conn->query("SELECT id, name FROM inspection_centers WHERE status = 'active' ORDER BY name ASC");
    $inspection_centers = $stmt_centers->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $inspection_centers = [];
}
*/
$inspection_centers = [
    ['id' => 1, 'name' => 'ສູນກວດກາເຕັກນິກ ວັງວຽງ'],
    ['id' => 2, 'name' => 'ສູນກວດກາເຕັກນິກ ທົ່ງປົ່ງ'],
    ['id' => 3, 'name' => 'ສູນກວດກາເຕັກນິກ ຫົວນາ'],
    ['id' => 4, 'name' => 'ສູນກວດກາເຕັກນິກ ປາກເຊ']
];

// 4. ຮັບຄ່າ Filter (ຍັງເກັບຄ່າໄວ້ເພື່ອບໍ່ໃຫ້ໂຄ້ດສ່ວນອື່ນພັງ)
$search = isset($_GET['search']) ? $_GET['search'] : '';
$center_id = isset($_GET['center_id']) ? $_GET['center_id'] : '';
$result_filter = isset($_GET['result']) ? $_GET['result'] : '';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');


// ==========================================
// 5. ສ້າງຂໍ້ມູນຈຳລອງ (MOCKUP DATA) ທົດແທນ Database
// ==========================================
$mockup_data = [
    [
        'id' => 1,
        'report_no' => 'INS-2026-0001',
        'customer_name' => 'ສອນໄຊ ສຸກກະທຳ',
        'phone' => '+856 20 1234 5678',
        'center_id' => 2,
        'center_name' => 'ສູນກວດກາເຕັກນິກ ທົ່ງປົ່ງ',
        'vehicle_type' => 'ລົດຈັກ (HONDA Click)',
        'plate_no' => '1234',
        'plate_type' => 'ກນ', // ປ້າຍເຫຼືອງ
        'province' => 'ນະຄອນຫຼວງ',
        'fee' => 50000,
        'inspection_date' => '2026-05-20',
        'check_in_time' => '09:15',
        'result' => 'passed'
    ],
    [
        'id' => 2,
        'report_no' => 'INS-2026-0002',
        'customer_name' => 'John Doe',
        'phone' => '+856 20 9999 8888',
        'center_id' => 2,
        'center_name' => 'ສູນກວດກາເຕັກນິກ ທົ່ງປົ່ງ',
        'vehicle_type' => 'ລົດກະບະ (TOYOTA Hilux)',
        'plate_no' => '8888',
        'plate_type' => 'ບຈ', // ປ້າຍຂາວ ຕົວດຳ
        'province' => 'ນະຄອນຫຼວງ',
        'fee' => 150000,
        'inspection_date' => '2026-05-19',
        'check_in_time' => '10:30',
        'result' => 'passed'
    ],
    [
        'id' => 3,
        'report_no' => 'INS-2026-0003',
        'customer_name' => 'ທ່ານ ສົມພອນ ແກ້ວມະນີ',
        'phone' => '+856 20 5555 2211',
        'center_id' => 1,
        'center_name' => 'ສູນກວດກາເຕັກນິກ ວັງວຽງ',
        'vehicle_type' => 'ລົດເກ໋ງ (TOYOTA Camry)',
        'plate_no' => '0555',
        'plate_type' => 'ກຊ', // ປ້າຍຟ້າ
        'province' => 'ນະຄອນຫຼວງ',
        'fee' => 120000,
        'inspection_date' => '2026-05-18',
        'check_in_time' => '14:00',
        'result' => 'failed'
    ],
    [
        'id' => 4,
        'report_no' => 'INS-2026-0004',
        'customer_name' => 'ມານິດ ພອນປະເສີດ',
        'phone' => '+856 20 5555 4444',
        'center_id' => 3,
        'center_name' => 'ສູນກວດກາເຕັກນິກ ຫົວນາ',
        'vehicle_type' => 'ລົດໄຟຟ້າ (BYD Atto 3)',
        'plate_no' => '7777',
        'plate_type' => 'ຮນ', // ປ້າຍຂາວ ຕົວຟ້າເຂັ້ມ
        'province' => 'ນະຄອນຫຼວງ',
        'fee' => 120000,
        'inspection_date' => '2026-05-17',
        'check_in_time' => '08:45',
        'result' => 'passed'
    ],
    [
        'id' => 5,
        'report_no' => 'INS-2026-0005',
        'customer_name' => 'ກອງບັນຊາການ ປກສ',
        'phone' => '+856 21 212121',
        'center_id' => 2,
        'center_name' => 'ສູນກວດກາເຕັກນິກ ທົ່ງປົ່ງ',
        'vehicle_type' => 'ລົດກະບະ (ISUZU D-Max)',
        'plate_no' => '1122',
        'plate_type' => 'ປກສ', // ປ້າຍແດງ ມີຂີດກ້ອງ ປກສ
        'province' => '',
        'fee' => 150000,
        'inspection_date' => '2026-05-15',
        'check_in_time' => '11:00',
        'result' => 'passed'
    ],
    [
        'id' => 6,
        'report_no' => 'INS-2026-0006',
        'customer_name' => 'ທ້າວ ອານຸສອນ ໄຊຍະວົງ',
        'phone' => '+856 20 7788 9900',
        'center_id' => 4,
        'center_name' => 'ສູນກວດກາເຕັກນິກ ປາກເຊ',
        'vehicle_type' => 'ລົດ SUV (FORD Everest)',
        'plate_no' => '9999',
        'plate_type' => 'ປກ', // ປ້າຍແດງ ຕຳຫຼວດ/ກອງທັບ
        'province' => '',
        'fee' => 200000,
        'inspection_date' => '2026-05-14',
        'check_in_time' => '15:30',
        'result' => 'failed'
    ]
];

// ປິດສ່ວນດຶງຂໍ້ມູນຈາກ DB ຈິງ
/*
$sql = "SELECT r.*, c.name as center_name ...";
try { ... } catch (PDOException $e) { ... }
*/

// ນຳເອົາຂໍ້ມູນ Mockup ມາໃສ່ຕົວແປຫຼັກເພື່ອໃຫ້ລະບົບທຳງານຕໍ່ໄດ້
$filtered_data = $mockup_data;


// 6. ຄິດໄລ່ສະຖິຕິຈາກຂໍ້ມູນ Mockup
$total_revenue = 0;
$passed_count = 0;
$center_totals = [];

if (!empty($filtered_data)) {
    foreach ($filtered_data as $sale) {
        $total_revenue += $sale['fee'];
        if ($sale['result'] === 'passed') $passed_count++;
        
        $c_id = $sale['center_id'];
        $c_name = $sale['center_name'] ?: 'Unknown';
        
        if (!isset($center_totals[$c_id])) {
            $center_totals[$c_id] = [
                'id' => $c_id,
                'name' => $c_name,
                'count' => 0,
                'revenue' => 0
            ];
        }
        $center_totals[$c_id]['count']++;
        $center_totals[$c_id]['revenue'] += $sale['fee'];
    }
}

// 7. ຟັງຊັນຊ່ວຍເລືອກສີປ້າຍ (ດຶງມາຈາກ vehicle.php 100%)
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
        case 'ປທສ':
        case 'ສສ': return 'plate-red-temp';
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

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-file-invoice me-2"></i><span class="badge bg-warning text-dark me-2">MOCKUP MODE</span>ລາຍງານລາຍຮັບການກວດກາ</h4>
                    <p class="text-muted small mb-0">ສະຫຼຸບລາຍຮັບແຍກຕາມສູນກວດກາ ແລະ ຜົນການວິເຄາະ (ທົດສອບ UI)</p>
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
                            <i class="fas fa-car fa-2x mb-3 text-primary"></i>
                            <h6 class="text-muted small mb-1">ຈຳນວນລົດທັງໝົດ</h6>
                            <h3 class="fw-bold mb-0"><?= number_format(count($filtered_data)) ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-center">
                            <i class="fas fa-money-bill-wave fa-2x mb-3 text-success"></i>
                            <h6 class="text-muted small mb-1">ລາຍຮັບລວມ (ກີບ)</h6>
                            <h3 class="fw-bold mb-0"><?= number_format($total_revenue, 0, ',', '.') ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-center">
                            <i class="fas fa-check-circle fa-2x mb-3 text-info"></i>
                            <h6 class="text-muted small mb-1">ກວດຜ່ານ</h6>
                            <h3 class="fw-bold mb-0"><?= number_format($passed_count) ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-center">
                            <i class="fas fa-times-circle fa-2x mb-3 text-danger"></i>
                            <h6 class="text-muted small mb-1">ກວດບໍ່ຜ່ານ</h6>
                            <h3 class="fw-bold mb-0"><?= number_format(count($filtered_data) - $passed_count) ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="card-body">
                    <form method="GET" class="row g-3" onsubmit="event.preventDefault(); alert('ໝາຍເຫດ: ລະບົບ Filter ຖືກປິດຊົ່ວຄາວໃນໂຫມດ Mockup');">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">ຄົ້ນຫາ</label>
                            <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="ຊື່ລູກຄ້າ ຫຼື ເለກທະບຽນ...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">ສູນກວດກາ</label>
                            <select name="center_id" class="form-select">
                                <option value="">ທັງໝົດ</option>
                                <?php foreach ($inspection_centers as $center): ?>
                                <option value="<?= $center['id'] ?>" <?= $center_id == $center['id'] ? 'selected' : '' ?>><?= htmlspecialchars($center['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">ຜົນການກວດ</label>
                            <select name="result" class="form-select">
                                <option value="">ທັງໝົດ</option>
                                <option value="passed" <?= $result_filter == 'passed' ? 'selected' : '' ?>>ຜ່ານ</option>
                                <option value="failed" <?= $result_filter == 'failed' ? 'selected' : '' ?>>ບໍ່ຜ່ານ</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">ช່ວງວັນທີ</label>
                            <div class="input-group">
                                <input type="date" name="start_date" class="form-control" value="<?= $start_date ?>">
                                <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>">
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-dark w-100"><i class="fas fa-search me-2"></i>ຄົ້ນຫາ</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                        <div class="card-header bg-white border-0 py-3">
                            <h6 class="fw-bold mb-0">ລາຍການທຸລະກຳການກວດກາ (Mockup)</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-muted small">
                                        <tr>
                                            <th>#</th>
                                            <th>ລູກຄ້າ / ເເລກທີລາຍງານ</th>
                                            <th>ສູນກວດກາ</th>
                                            <th class="text-center">ທະບຽນ</th>
                                            <th class="text-end">ຄ່າທຳນຽມ</th>
                                            <th>ວັນທີກວດ</th>
                                            <th>ຜົນການກວດ</th>
                                            <th class="text-end">ຈັດການ</th>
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
                                                    <div class="small text-muted" style="font-size: 11px;"><?= htmlspecialchars($row['report_no']) ?></div>
                                                </td>
                                                <td><div class="small"><?= htmlspecialchars($row['center_name']) ?></div></td>
                                                <td class="text-center">
                                                    <div class="plate-badge <?= getPlateColorClass($row['plate_type']) ?>">
                                                        <?php $p_display = displayProvince($row['plate_type'], $row['province']); ?>
                                                        <?php if (!empty($p_display)): ?>
                                                        <span class="plate-province"><?= htmlspecialchars($p_display) ?></span>
                                                        <?php endif; ?>
                                                        <span class="plate-number"><?= htmlspecialchars($row['plate_type'] . ' ' . $row['plate_no']) ?></span>
                                                    </div>
                                                </td>
                                                <td class="text-end fw-bold text-success small"><?= number_format($row['fee'], 0, ',', '.') ?> ₭</td>
                                                <td class="small"><?= date('d/m/Y', strtotime($row['inspection_date'])) ?></td>
                                                <td>
                                                    <?php if ($row['result'] === 'passed'): ?>
                                                        <span class="badge bg-success-soft text-success px-2.5 py-1 rounded-pill small">ຜ່ານ</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger-soft text-danger px-2.5 py-1 rounded-pill small">ບໍ່ຜ່ານ</span>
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
                            <h6 class="fw-bold text-start mb-4">ສັດສ່ວນລາຍຮັບຕາມສູນ</h6>
                            <canvas id="centerChart" style="max-height: 250px;"></canvas>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">ສະຫຼຸບລາຍຮັບແຕ່ລະສູນ</h6>
                            <?php foreach ($center_totals as $ct): ?>
                            <div class="d-flex align-items-center mb-2 pb-2 border-bottom border-light last-child-no-border">
                                <div class="small text-truncate flex-grow-1" title="<?= htmlspecialchars($ct['name']) ?>"><?= htmlspecialchars($ct['name']) ?></div>
                                <div class="ms-2">
                                    <span class="badge bg-info rounded-pill text-center" style="min-width: 85px;"><?= $ct['count'] ?> ລາຍການ</span>
                                </div>
                                <div class="text-end fw-bold small ms-3" style="min-width: 125px;">
                                    <?= number_format($ct['revenue'], 0, ',', '.') ?> <span class="text-muted fw-normal">₭</span>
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
    <div class="modal-dialog modal-md">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-info-circle me-2 text-primary"></i>ລາຍລະອຽດການກວດກາ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalContent">
                </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal" style="border-radius: 8px;">ປິດ</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// 1. Chart
const chartData = <?= json_encode(array_values($center_totals)) ?>;
if (chartData.length > 0) {
    new Chart(document.getElementById('centerChart'), {
        type: 'doughnut',
        data: {
            labels: chartData.map(d => d.name),
            datasets: [{
                data: chartData.map(d => d.revenue),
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

// 2. Clear Filters
function clearFilters() {
    window.location.href = 'inspection_sale_reports.php';
}

// 3. Export CSV
function exportData() {
    const data = <?= json_encode($filtered_data) ?>;
    if(!data || data.length === 0) {
        alert('ບໍ່ມີຂໍ້ມູນເພື່ອສົ່ງອອກ');
        return;
    }
    let csv = '\uFEFFເລກທີລາຍງານ,ຊື່ລູກຄ້າ,ທະບຽນ,ຄ່າທຳນຽມ,ຜົນການກວດ,ວັນທີກວດ\n';
    data.forEach(row => {
        csv += `${row.report_no},"${row.customer_name}","${row.plate_type} ${row.plate_no}",${row.fee},${row.result},${row.inspection_date}\n`;
    });
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = "Inspection_Revenue_Report.csv";
    link.click();
}

// 4. View Details
function displayProvinceJS(plateType, provinceName) {
    const noProvincePlates = ['ປກສ', 'ກທ', 'ປກ', 'ຕ', 'ສປຊ', 'ສປ', 'ສທ', 'ສກ2', 'ສບທ', 'ສກ', '2ຖ', 'ຖ2', 'ສ1'];
    if (noProvincePlates.includes(plateType)) {
        return "";
    }
    return provinceName || 'ນະຄອນຫຼວງ';
}

function viewDetails(id) {
    const data = <?= json_encode($filtered_data) ?>;
    const item = data.find(row => row.id == id);
    
    if (item) {
        const provDisplay = displayProvinceJS(item.plate_type, item.province);
        const modalContent = `
            <div class="p-2">
                <div class="text-center mb-4">
                    <div class="small text-muted mb-1">ເລກທີລາຍງານ</div>
                    <h5 class="fw-bold text-primary">${item.report_no}</h5>
                </div>
                
                <div class="row g-3">
                    <div class="col-6">
                        <div class="small text-muted mb-1">ຊື່ລູກຄ້າ</div>
                        <div class="fw-bold">${item.customer_name}</div>
                    </div>
                    <div class="col-6 text-end">
                        <div class="small text-muted mb-1">ເບີໂທຕິດຕໍ່</div>
                        <div class="fw-bold">${item.phone || ''}</div>
                    </div>
                    
                    <div class="col-12 border-top pt-3">
                        <div class="small text-muted mb-1">ສູນກວດກາ</div>
                        <div class="fw-bold">${item.center_name || 'ບໍ່ລະບຸ'}</div>
                    </div>
                    
                    <div class="col-6 pt-2">
                        <div class="small text-muted mb-1">ປະເພດລົດ</div>
                        <div class="fw-bold">${item.vehicle_type}</div>
                    </div>
                    <div class="col-6 text-end pt-2 d-flex flex-column align-items-end">
                        <div class="small text-muted mb-2">ເລກທະບຽນ</div>
                        <div class="plate-badge \${getPlateClassJS(item.plate_type)}\">
                            \${provDisplay ? `<span class="plate-province">\${provDisplay}</span>` : ''}
                            <span class="plate-number">\${item.plate_type} \${item.plate_no}</span>
                        </div>
                    </div>
                    
                    <div class="col-6 pt-2 border-top">
                        <div class="small text-muted mb-1">ວັນທີ / ເວລາກວດ</div>
                        <div class="fw-bold">
                            \${new Date(item.inspection_date).toLocaleDateString('lo-LA')} 
                            <span class="text-primary ms-1"><i class="far fa-clock me-1"></i>\${item.check_in_time || ''}</span>
                        </div>
                    </div>
                    <div class="col-6 text-end pt-2 border-top">
                        <div class="small text-muted mb-1">ຜົນການກວດ</div>
                        <span class="badge \${item.result === 'passed' ? 'bg-success' : 'bg-danger'} px-3 rounded-pill">
                            \${item.result === 'passed' ? 'ຜ່ານ' : 'ບໍ່ຜ່ານ'}
                        </span>
                    </div>
                    
                    <div class="col-12 mt-4 bg-light p-3 rounded-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">ຄ່າທຳນຽມທັງໝົດ:</span>
                            <h4 class="fw-bold text-success mb-0">\${(parseInt(item.fee) || 0).toLocaleString()} ₭</h4>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('modalContent').innerHTML = modalContent;
        new bootstrap.Modal(document.getElementById('detailsModal')).show();
    }
}

function getPlateClassJS(type) {
    switch(type) {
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
</script>

<style>
    body { background-color: #f8f9fa; font-family: 'Noto Sans Lao', sans-serif; }
    .bg-success-soft { background-color: #dcfce7; color: #15803d; }
    .bg-danger-soft { background-color: #ffebee; color: #b91c1c; }
    .badge { font-weight: 500; }
    .last-child-no-border:last-child { border-bottom: 0 !important; }

    /* ==========================================================================
       CSS ປ້າຍທະບຽນລົດ (ດຶງມາຈາກ vehicle.php ເພື່ອຄວາມສວຍງາມ ແລະ ຄົບຖ້ວນ)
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

<?php require_once '../includes/footer.php'; ?>