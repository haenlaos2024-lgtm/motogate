<?php
// 1. ຕັ້ງຄ່າເຂດເວລາ ແລະ ເຊື່ອມຕໍ່ໄຟລ໌ທີ່ຈຳເປັນ
date_default_timezone_set('Asia/Vientiane');
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// 2. ຮັບຄ່າ Filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$vehicle_type_filter = isset($_GET['vehicle_type']) ? $_GET['vehicle_type'] : '';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// 3. ດຶງຂໍ້ມູນການຊຳລະຄ່າທາງຈາກ Database
$where = ["payment_date BETWEEN :start AND :end"];
$params = [':start' => $start_date, ':end' => $end_date];

if ($search) {
    $where[] = "(plate_no LIKE :search OR owner_name LIKE :search OR sticker_no LIKE :search)";
    $params[':search'] = "%$search%";
}
if ($vehicle_type_filter) {
    $where[] = "vehicle_type = :vehicle_type";
    $params[':vehicle_type'] = $vehicle_type_filter;
}

$sql = "SELECT * FROM road_tax_payments WHERE " . implode(' AND ', $where) . " ORDER BY payment_date DESC";

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $filtered_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $filtered_data = [];
}

/**
 * ຟັງຊັນກໍານົດສີປ້າຍທະບຽນຕາມປະເພດ
 */
function GetPlateColorClass($plateType) {
    switch ($plateType) {
        case 'ຂ':
        case 'ຂໍ':
        case 'ກນ': return 'plate-yellow';
        case 'ກຄ':
        case 'ກຍ':
        case 'ກດ':
        case 'ກບ':
        case 'ກປ':
        case 'ດຂ':
        case 'ດຄ':
        case 'ດຍ':
        case 'ດດ':
        case 'ດທ': return 'plate-yellow-green';
        case 'ກຊ': return 'plate-blue';
        case 'ບຈ':
        case 'ກກ': return 'plate-yellow-blue';
        case 'ຂຕ': return 'plate-white-darkblue';
        case 'ກມ': return 'plate-white-lightblue';
        case 'ຕຊ':
        case 'ສຕ': return 'plate-blue';
        case 'ບສ':
        case 'ບຈ': return 'plate-white';
        case 'ປກສ': return 'plate-red-underline';
        case 'ປກ':
        case 'ປຕ':
        case 'ກສ':
        case 'ກທ': return 'plate-red';
        case 'ປທສ':
        case 'ສສ': return 'plate-red-temp';
        case '2ຖ':
        case 'ຖ2': return 'plate-white-blue';
        case 'ສ1':
        case '1ສ': return 'plate-white-1percent';
        case 'ສບທ':
        case 'ສກ': return 'plate-asean';
        case 'ສທ':
        case 'ສປຊ': return 'plate-diplomat';
        default: return 'plate-yellow';
    }
}

function DisplayProvince($plateType, $provinceName = 'ນະຄອນຫຼວງ') {
    // ປ້າຍທີ່ບໍ່ຕ້ອງສະແດງຊື່ແຂວງ (ລັດຖະບານ, ທີ່ການ, ຕຳຫຼວດ, ກອງທັບ, ສາກົນ)
    $noProvincePlates = ['ປກສ', 'ກທ', 'ປກ', 'ປຕ', 'ກສ', 'ຂຕ', 'ສປຊ', 'ສປ', 'ສທ', 'ສກ2', 'ສບທ', 'ສກ', '2ຖ', 'ຖ2', 'ສ1', '1ສ', 'ປທສ', 'ສສ'];
    
    if (in_array($plateType, $noProvincePlates)) {
        return "";
    }
    return $provinceName ?: 'ນະຄອນຫຼວງ';
}

// 5. ຄິດໄລ່ສະຖິຕິ
$total_revenue = 0;
$type_stats = [];

if (!empty($filtered_data)) {
    foreach ($filtered_data as $sale) {
        $total_revenue += $sale['amount'];
        
        $type = $sale['vehicle_type'] ?: 'ບໍ່ລະບຸ';
        if (!isset($type_stats[$type])) {
            $type_stats[$type] = [
                'count' => 0,
                'amount' => 0
            ];
        }
        $type_stats[$type]['count']++;
        $type_stats[$type]['amount'] += $sale['amount'];
    }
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
                    <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-chart-line me-2"></i>ລາຍງານການເສຍຄ່າທາງ</h4>
                    <p class="text-muted small mb-0">ສະຫຼຸບລາຍຮັບ ແລະ ສະຖິຕິການຊຳລະຄ່າທາງພາຫານະ</p>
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
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-center">
                            <i class="fas fa-receipt fa-2x mb-3 text-primary"></i>
                            <h6 class="text-muted small mb-1">ຈຳນວນທຸລະກຳ</h6>
                            <h3 class="fw-bold mb-0"><?= number_format(count($filtered_data)) ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-center">
                            <i class="fas fa-money-bill-wave fa-2x mb-3 text-success"></i>
                            <h6 class="text-muted small mb-1">ລາຍຮັບລວມ (ກີບ)</h6>
                            <h3 class="fw-bold mb-0"><?= number_format($total_revenue, 0, ',', '.') ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-center">
                            <i class="fas fa-calculator fa-2x mb-3 text-info"></i>
                            <h6 class="text-muted small mb-1">ສະເລ່ຍຕໍ່ລາຍການ</h6>
                            <h3 class="fw-bold mb-0"><?= number_format(count($filtered_data) > 0 ? $total_revenue / count($filtered_data) : 0, 0, ',', '.') ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">ຄົ້ນຫາ</label>
                            <input type="text" name="search" class="form-control" value="<?php echo htmlspecialchars($search); ?>" placeholder="ທະບຽນ, ຊື່ເຈົ້າຂອງ, ເລກສະຕິກເກີ...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">ປະເພດລົດ</label>
                            <select name="vehicle_type" class="form-select">
                                <option value="">ທັງໝົດ</option>
                                <option value="ລົດຈັກ" <?= $vehicle_type_filter === 'ລົດຈັກ' ? 'selected' : '' ?>>ລົດຈັກ</option>
                                <option value="ລົດເກັງ" <?= $vehicle_type_filter === 'ລົດເກັງ' ? 'selected' : '' ?>>ລົດເກັງ</option>
                                <option value="ລົດກະບະ" <?= $vehicle_type_filter === 'ລົດກະບະ' ? 'selected' : '' ?>>ລົດກະບະ</option>
                                <option value="ລົດຕູ້" <?= $vehicle_type_filter === 'ລົດຕູ້' ? 'selected' : '' ?>>ລົດຕູ້</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">ຊ່ວງວັນທີຊຳລະ</label>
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
                            <h6 class="fw-bold mb-0">ລາຍການຊຳລະຄ່າທາງ</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-muted small">
                                        <tr>
                                            <th>#</th>
                                            <th>ເລກທະບຽນ / ເຈົ້າຂອງ</th>
                                            <th>ເລກສະຕິກເກີ</th>
                                            <th>ປະເພດລົດ</th>
                                            <th class="text-end">ຈຳນວນເງິນ</th>
                                            <th>ວັນທີຊຳລະ</th>
                                            <th class="text-end">ຈັດການ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($filtered_data)): ?>
                                            <tr><td colspan="7" class="text-center py-4">ບໍ່ພົບຂໍ້ມູນລາຍງານ</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($filtered_data as $index => $row): ?>
                                            <?php 
                                                $plate_parts = explode(' ', trim($row['plate_no'] ?: ''));
                                                $plate_type = isset($plate_parts[0]) ? $plate_parts[0] : '';
                                                $plate_num = isset($plate_parts[1]) ? $plate_parts[1] : '';
                                                $plateColorClass = GetPlateColorClass($plate_type);
                                            ?>
                                            <tr>
                                                <td><?= $index + 1 ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="plate-badge <?= $plateColorClass ?> me-3" style="transform: scale(0.85); transform-origin: left center;">
                                                            <span class="plate-province"><?= DisplayProvince($plate_type) ?></span>
                                                            <span class="plate-number">
                                                                <?= htmlspecialchars($row['plate_no']) ?>
                                                            </span>
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold text-dark" style="font-size: 14px;"><?= htmlspecialchars($row['owner_name']) ?></div>
                                                            <div class="small text-muted" style="font-size: 11px;">ເຈົ້າຂອງພາຫານະ</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['sticker_no']) ?></span></td>
                                                <td><div class="small"><?= htmlspecialchars($row['vehicle_type']) ?></div></td>
                                                <td class="text-end fw-bold text-success"><?= number_format($row['amount'], 0, ',', '.') ?></td>
                                                <td class="small"><?= date('d/m/Y', strtotime($row['payment_date'])) ?></td>
                                                <td class="text-end">
                                                    <button class="btn btn-sm btn-light border" onclick="viewDetails(<?= $row['id'] ?>)">
                                                        <i class="fas fa-eye text-primary"></i>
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
                            <h6 class="fw-bold text-start mb-4">ສັດສ່ວນລາຍຮັບຕາມປະເພດລົດ</h6>
                            <canvas id="typeChart" style="max-height: 250px;"></canvas>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">ສະຫຼຸບຕາມປະເພດພາຫານະ</h6>
                            <?php foreach ($type_stats as $type => $stat): ?>
                            <div class="d-flex align-items-center mb-2 pb-2 border-bottom border-light last-child-no-border">
                                <div class="small fw-bold flex-grow-1 text-truncate" title="<?= $type ?>"><?= $type ?></div>
                                <div class="ms-2">
                                    <span class="badge bg-info rounded-pill text-center" style="min-width: 85px;"><?= $stat['count'] ?> ລາຍການ</span>
                                </div>
                                <div class="text-end fw-bold small ms-3" style="min-width: 125px;">
                                    <?= number_format($stat['amount'], 0, ',', '.') ?> <span class="text-muted fw-normal">₭</span>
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

<!-- Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">ລາຍລະອຽດການເສຍຄ່າທາງ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal" style="border-radius: 8px;">ປິດ</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// 1. Chart Data
const typeStats = <?php echo json_encode($type_stats); ?>;
const labels = Object.keys(typeStats);
const dataValues = Object.values(typeStats).map(s => s.amount);

if (labels.length > 0) {
    new Chart(document.getElementById('typeChart'), {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: dataValues,
                backgroundColor: ['#27bc9c', '#3498db', '#f1c40f', '#e74c3c', '#9b59b6'],
                borderWidth: 0
            }]
        },
        options: {
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } },
            cutout: '70%'
        }
    });
}

// 2. Clear Filters
function clearFilters() {
    window.location.href = 'road_tax_report.php';
}

// 3. Export CSV
function exportData() {
    const data = <?php echo json_encode($filtered_data); ?>;
    let csv = '\uFEFFເລກທະບຽນ,ຊື່ເຈົ້າຂອງ,ປະເພດລົດ,ຈຳນວນເງິນ,ເລກສະຕິກເກີ,ວັນທີຊຳລະ\n';
    data.forEach(row => {
        csv += `"${row.plate_no}","${row.owner_name}","${row.vehicle_type}",${row.amount},"${row.sticker_no}","${row.payment_date}"\n`;
    });
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = "Road_Tax_Report.csv";
    link.click();
}

function GetPlateColorClassJS(plateType) {
    const yellowPlates = ['ຂ', 'ຂໍ', 'ກນ'];
    const yellowGreenPlates = ['ກຄ', 'ກຍ', 'ກດ', 'ກບ', 'ກປ', 'ດຂ', 'ດຄ', 'ດຍ', 'ດດ', 'ດທ'];
    const bluePlates = ['ກຊ', 'ຕຊ', 'ສຕ'];
    const whitePlates = ['ບສ', 'ບຈ'];
    
    if (yellowPlates.includes(plateType)) return 'plate-yellow';
    if (yellowGreenPlates.includes(plateType)) return 'plate-yellow-green';
    if (bluePlates.includes(plateType)) return 'plate-blue';
    if (whitePlates.includes(plateType)) return 'plate-white';
    if (plateType === 'ກມ') return 'plate-white-lightblue';
    if (plateType === 'ຂຕ') return 'plate-white-darkblue';
    if (plateType === 'ປກສ') return 'plate-red-underline';
    
    return 'plate-yellow';
}

function DisplayProvinceJS(plateType) {
    const noProvincePlates = ['ປກສ', 'ກທ', 'ປກ', 'ປຕ', 'ກສ', 'ຂຕ', 'ສປຊ', 'ສປ', 'ສທ', 'ສກ2', 'ສບທ', 'ສກ', '2ຖ', 'ຖ2', 'ສ1', '1ສ', 'ປທສ', 'ສສ'];
    if (noProvincePlates.includes(plateType)) {
        return "";
    }
    return 'ນະຄອນຫຼວງ';
}

// 4. View Details
function viewDetails(id) {
    const data = <?php echo json_encode($filtered_data); ?>;
    const item = data.find(row => row.id == id);
    if (item) {
        const plateParts = (item.plate_no || '').split(' ');
        const plateType = plateParts[0];
        const plateColorClass = GetPlateColorClassJS(plateType);
        const province = DisplayProvinceJS(plateType);

        const content = `
            <div class="p-2">
                <div class="text-center mb-4">
                    <div class="plate-badge ${plateColorClass} mx-auto mb-2" style="transform: scale(1.2); width: fit-content;">
                        <span class="plate-province" style="font-size: 10px;">${province}</span>
                        <span class="plate-number" style="font-size: 18px;">${item.plate_no || ''}</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <span class="text-muted">ເຈົ້າຂອງ:</span>
                    <span class="fw-bold">${item.owner_name || ''}</span>
                </div>
                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <span class="text-muted">ປະເພດລົດ:</span>
                    <span class="fw-bold">${item.vehicle_type || ''}</span>
                </div>
                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <span class="text-muted">ເລກສະຕິກເກີ:</span>
                    <span class="fw-bold text-primary">${item.sticker_no || ''}</span>
                </div>
                <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                    <span class="text-muted">ວັນທີຊຳລະ:</span>
                    <span class="fw-bold">${item.payment_date || ''}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">ມູນຄ່າທັງໝົດ:</span>
                    <h4 class="fw-bold text-success">${(item.amount || 0).toLocaleString()} ₭</h4>
                </div>
            </div>
        `;
        document.getElementById('modalContent').innerHTML = content;
        new bootstrap.Modal(document.getElementById('detailsModal')).show();
    }
}
</script>

<style>
    body { background-color: #f8f9fa; font-family: 'Noto Sans Lao', sans-serif; }
    .badge { font-weight: 500; }

    /* Plate Badge Styles from vehicle.php */
    .plate-badge {
        border: 2px solid #333;
        border-radius: 8px;
        padding: 4px 10px;
        display: inline-block;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        min-width: 80px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        line-height: 1;
    }
    .plate-badge.plate-yellow { background: linear-gradient(135deg, #ffcc00 0%, #ffdb4d 100%); border-color: #333; }
    .plate-badge.plate-yellow .plate-province, .plate-badge.plate-yellow .plate-number { color: #000; }
    .plate-badge.plate-yellow-green { background: linear-gradient(135deg, #ffcc00 0%, #ffdb4d 100%); border-color: #333; }
    .plate-badge.plate-yellow-green .plate-province { color: #000; }
    .plate-badge.plate-yellow-green .plate-number { color: #16a34a; }
    .plate-badge.plate-yellow-blue { background: linear-gradient(135deg, #ffcc00 0%, #ffdb4d 100%); border-color: #60a5fa; }
    .plate-badge.plate-yellow-blue .plate-province, .plate-badge.plate-yellow-blue .plate-number { color: #60a5fa; }
    .plate-badge.plate-blue { background: #1e3a8a; border-color: #1e3a8a; }
    .plate-badge.plate-blue .plate-province, .plate-badge.plate-blue .plate-number { color: #ffffff; }
    .plate-badge.plate-white { background: #ffffff; border-color: #333; }
    .plate-badge.plate-white .plate-province, .plate-badge.plate-white .plate-number { color: #000; }
    .plate-badge.plate-white-darkblue { background: #ffffff; border-color: #1e3a8a; }
    .plate-badge.plate-white-darkblue .plate-province, .plate-badge.plate-white-darkblue .plate-number { color: #1e3a8a; }
    .plate-badge.plate-white-lightblue { background: #ffffff; border-color: #60a5fa; }
    .plate-badge.plate-white-lightblue .plate-province, .plate-badge.plate-white-lightblue .plate-number { color: #60a5fa; }
    .plate-badge.plate-red-underline { background: #dc2626; border-color: #7f1d1d; }
    .plate-badge.plate-red-underline .plate-province, .plate-badge.plate-red-underline .plate-number { color: #fff; text-decoration: underline; }
    .plate-badge.plate-red { background: #dc2626; border-color: #7f1d1d; }
    .plate-badge.plate-red .plate-province, .plate-badge.plate-red .plate-number { color: #fff; }
    .plate-badge.plate-red-temp { background: #dc2626; border-color: #7f1d1d; border-style: dashed; }
    .plate-badge.plate-red-temp .plate-province, .plate-badge.plate-red-temp .plate-number { color: #fff; }
    .plate-badge.plate-white-blue { background: #ffffff; border: 2px solid #2563eb; }
    .plate-badge.plate-white-blue .plate-province, .plate-badge.plate-white-blue .plate-number { color: #000; }
    .plate-badge.plate-white-1percent { background: #2563eb; border-color: #2563eb; }
    .plate-badge.plate-white-1percent .plate-province, .plate-badge.plate-white-1percent .plate-number { color: #fff; }
    .plate-badge.plate-asean { background: linear-gradient(to right, #ffffff 50%, #2563eb 50%); border-color: #333; }
    .plate-badge.plate-asean .plate-province { color: #000; background: #fff; padding: 1px 3px; border-radius: 2px; margin-bottom: 1px; }
    .plate-badge.plate-asean .plate-number { color: #fff; }
    .plate-badge.plate-diplomat { background: #ffffff; border: 2px solid #2563eb; }
    .plate-badge.plate-diplomat .plate-province, .plate-badge.plate-diplomat .plate-number { color: #2563eb; }

    .plate-province { font-size: 8px; font-weight: bold; display: block; margin-bottom: 1px; }
    .plate-number { font-size: 13px; font-weight: 900; display: block; letter-spacing: 0.5px; }
</style>

<?php require_once '../includes/footer.php'; ?>