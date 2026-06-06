<?php
// 1. ຕັ້ງຄ່າເຂດເວລາ ແລະ ເຊື່ອມຕໍ່ໄຟລ໌ທີ່ຈຳເປັນ
date_default_timezone_set('Asia/Vientiane');
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// 2. ຂໍ້ມູນສູນກວດກາ (Sample Inspection Centers)
$inspection_centers = [
    ['id' => 1, 'name' => 'ສູນກວດກາເຕັກນິກ ວຽງຈັນ (ຫຼັກ 20)', 'location' => 'ບ້ານດົງໂພສີ, ເມືອງຫາດຊາຍຟອງ'],
    ['id' => 2, 'name' => 'ສູນກວດກາເຕັກນິກ ຫຼວງພະບາງ', 'location' => 'ເມືອງຫຼວງພະບາງ, ແຂວງຫຼວງພະບາງ'],
    ['id' => 3, 'name' => 'ສູນກວດກາເຕັກນິກ ສະຫວັນນະເຂດ', 'location' => 'ເມືອງໄກສອນ ພົມວິຫານ, ແຂວງສະຫວັນນະເຂດ'],
    ['id' => 4, 'name' => 'ສູນກວດກາເຕັກນິກ ຈຳປາສັກ', 'location' => 'ເມືອງປາກເຊ, ແຂວງຈຳປາສັກ'],
];

// 3. ຂໍ້ມູນການບໍລິການ (Sample Inspection Sales Data)
$inspection_sales = [
    ['id' => 1, 'center_id' => 1, 'report_no' => 'INS-2024-001', 'customer_name' => 'ສົມສີ ວົງສາລະວົງ', 'phone' => '020-5551234', 'vehicle_type' => 'ລົດຍົນ', 'plate_no' => '1234', 'plate_type' => 'ກນ', 'province' => 'ນະຄອນຫຼວງວຽງຈັນ', 'fee' => 150000, 'result' => 'passed', 'inspection_date' => '2024-05-10', 'check_in_time' => '08:30', 'status' => 'completed'],
    ['id' => 2, 'center_id' => 1, 'report_no' => 'INS-2024-002', 'customer_name' => 'ບຸນທຸງ ສິນຸດ', 'phone' => '020-5555678', 'vehicle_type' => 'ລົດຈັກ', 'plate_no' => '5678', 'plate_type' => 'ກຊ', 'province' => 'ນະຄອນຫຼວງວຽງຈັນ', 'fee' => 50000, 'result' => 'passed', 'inspection_date' => '2024-05-11', 'check_in_time' => '09:15', 'status' => 'completed'],
    ['id' => 3, 'center_id' => 2, 'report_no' => 'INS-2024-003', 'customer_name' => 'ໄວລິດ ພົນສີ', 'phone' => '020-5559012', 'vehicle_type' => 'ລົດຕູ້', 'plate_no' => '9012', 'plate_type' => 'ບຈ', 'province' => 'ຫຼວງພະບາງ', 'fee' => 180000, 'result' => 'failed', 'inspection_date' => '2024-05-12', 'check_in_time' => '10:45', 'status' => 'completed'],
    ['id' => 4, 'center_id' => 3, 'report_no' => 'INS-2024-004', 'customer_name' => 'ສົມສີ ຄົມສີ', 'phone' => '020-5553456', 'vehicle_type' => 'ລົດຈັກ', 'plate_no' => '3456', 'plate_type' => 'ກມ', 'province' => 'ສະຫວັນນະເຂດ', 'fee' => 50000, 'result' => 'passed', 'inspection_date' => '2024-05-13', 'check_in_time' => '13:20', 'status' => 'completed'],
    ['id' => 5, 'center_id' => 1, 'report_no' => 'INS-2024-005', 'customer_name' => 'ບຸນສັດ ແສນສີ', 'phone' => '020-5557890', 'vehicle_type' => 'ລົດຍົນ', 'plate_no' => '7890', 'plate_type' => 'ປກ', 'province' => 'ນະຄອນຫຼວງວຽງຈັນ', 'fee' => 150000, 'result' => 'passed', 'inspection_date' => '2024-05-13', 'check_in_time' => '15:10', 'status' => 'completed'],
];

// 4. ຮັບຄ່າ Filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$center_id = isset($_GET['center_id']) ? $_GET['center_id'] : '';
$result = isset($_GET['result']) ? $_GET['result'] : '';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '2024-05-01';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '2024-05-31';

// 5. ການຄັດກອງຂໍ້ມູນ
$filtered_data = array_filter($inspection_sales, function($sale) use ($start_date, $end_date, $search, $center_id, $result) {
    $date_match = $sale['inspection_date'] >= $start_date && $sale['inspection_date'] <= $end_date;
    $search_match = empty($search) || 
        stripos($sale['report_no'], $search) !== false ||
        stripos($sale['customer_name'], $search) !== false ||
        stripos($sale['plate_no'], $search) !== false;
    $center_match = empty($center_id) || $sale['center_id'] == $center_id;
    $result_match = empty($result) || $sale['result'] == $result;
    return $date_match && $search_match && $center_match && $result_match;
});
$filtered_data = array_values($filtered_data);

// 6. ຄິດໄລ່ສະຖິຕິ
$total_revenue = 0;
$passed_count = 0;
$center_totals = [];

if (!empty($filtered_data)) {
    foreach ($filtered_data as $sale) {
        $total_revenue += $sale['fee'];
        if ($sale['result'] === 'passed') $passed_count++;
        
        $c_id = $sale['center_id'];
        $center_name = 'ບໍ່ລະບຸ';
        foreach ($inspection_centers as $center) {
            if ($center['id'] == $c_id) {
                $center_name = $center['name'];
                break;
            }
        }
        
        if (!isset($center_totals[$c_id])) {
            $center_totals[$c_id] = [
                'name' => $center_name,
                'count' => 0,
                'revenue' => 0
            ];
        }
        $center_totals[$c_id]['count']++;
        $center_totals[$c_id]['revenue'] += $sale['fee'];
    }
}

// 7. ຟັງຊັນຊ່ວຍເລືອກສີປ້າຍ
function getPlateColorClass($plate_type) {
    switch ($plate_type) {
        case 'ກນ': return 'plate-yellow';
        case 'ກຊ': return 'plate-blue';
        case 'ບຈ': return 'plate-white';
        case 'ກມ': return 'plate-white-lightblue';
        case 'ປກ': return 'plate-red';
        default: return 'plate-yellow';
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
                    <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-file-invoice me-2"></i>ລາຍງານລາຍຮັບການກວດກາ (ແບບໃໝ່)</h4>
                    <p class="text-muted small mb-0">ສະຫຼຸບລາຍຮັບແຍກຕາມສູນກວດກາ ແລະ ຜົນການວິເຄາະ</p>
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
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">ຄົ້ນຫາ</label>
                            <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>" placeholder="ຊື່ລູກຄ້າ ຫຼື ເລກທະບຽນ...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">ສູນກວດກາ</label>
                            <select name="center_id" class="form-select">
                                <option value="">ທັງໝົດ</option>
                                <?php foreach ($inspection_centers as $center): ?>
                                <option value="<?= $center['id'] ?>" <?= $center_id == $center['id'] ? 'selected' : '' ?>><?= $center['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">ຜົນການກວດ</label>
                            <select name="result" class="form-select">
                                <option value="">ທັງໝົດ</option>
                                <option value="passed" <?= $result == 'passed' ? 'selected' : '' ?>>ຜ່ານ</option>
                                <option value="failed" <?= $result == 'failed' ? 'selected' : '' ?>>ບໍ່ຜ່ານ</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">ຊ່ວງວັນທີ</label>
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
                            <h6 class="fw-bold mb-0">ລາຍການທຸລະກຳການກວດກາ</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-muted small">
                                        <tr>
                                            <th>#</th>
                                            <th>ລູກຄ້າ / ເລກທີລາຍງານ</th>
                                            <th>ສູນກວດກາ</th>
                                            <th>ທະບຽນ</th>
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
                                                    <div class="fw-bold"><?= $row['customer_name'] ?></div>
                                                    <div class="small text-muted"><?= $row['report_no'] ?></div>
                                                </td>
                                                <td><div class="small"><?= 
                                                    $c_name = 'ບໍ່ລະບຸ';
                                                    foreach ($inspection_centers as $c) {
                                                        if ($c['id'] == $row['center_id']) { $c_name = $c['name']; break; }
                                                    }
                                                    echo $c_name;
                                                ?></div></td>
                                                <td>
                                                    <div class="plate-badge <?= getPlateColorClass($row['plate_type']) ?>" style="transform: scale(0.8); margin: -5px;">
                                                        <span class="plate-province"><?= $row['province'] ?></span>
                                                        <span class="plate-number"><?= $row['plate_type'] ?> <?= $row['plate_no'] ?></span>
                                                    </div>
                                                </td>
                                                <td class="text-end fw-bold text-success"><?= number_format($row['fee'], 0, ',', '.') ?></td>
                                                <td class="small"><?= date('d/m/Y', strtotime($row['inspection_date'])) ?></td>
                                                <td>
                                                    <?php if ($row['result'] === 'passed'): ?>
                                                        <span class="badge bg-success-soft text-success px-3 rounded-pill small">ຜ່ານ</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger-soft text-danger px-3 rounded-pill small">ບໍ່ຜ່ານ</span>
                                                    <?php endif; ?>
                                                </td>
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
                            <h6 class="fw-bold text-start mb-4">ສັດສ່ວນລາຍຮັບຕາມສູນ</h6>
                            <canvas id="centerChart" style="max-height: 250px;"></canvas>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">ສະຫຼຸບລາຍຮັບແຕ່ລະສູນ</h6>
                            <?php foreach ($center_totals as $ct): ?>
                            <div class="d-flex align-items-center mb-2 pb-2 border-bottom border-light last-child-no-border">
                                <div class="small text-truncate flex-grow-1" title="<?= $ct['name'] ?>"><?= $ct['name'] ?></div>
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

<!-- Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-info-circle me-2 text-primary"></i>ລາຍລະອຽດການກວດກາ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalContent">
                <!-- Content will be loaded here -->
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
    window.location.href = 'inspection_sale_reports_new.php';
}

// 3. Export CSV
function exportData() {
    const data = <?= json_encode($filtered_data) ?>;
    let csv = '\uFEFFເລກທີລາຍງານ,ຊື່ລູກຄ້າ,ທະບຽນ,ຄ່າທຳນຽມ,ຜົນການກວດ,ວັນທີກວດ\n';
    data.forEach(row => {
        csv += `${row.report_no},"${row.customer_name}","${row.plate_type} ${row.plate_no}",${row.fee},${row.result},${row.inspection_date}\n`;
    });
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = "Inspection_Revenue_Report_New.csv";
    link.click();
}

// 4. View Details
function displayProvinceJS(plateType, provinceName) {
    const noProvincePlates = ['ປກສ', 'ກທ', 'ປກ', 'ຂຕ', 'ສປຊ', 'ສປ', 'ສທ'];
    if (noProvincePlates.includes(plateType)) {
        return "";
    }
    return provinceName;
}

function viewDetails(id) {
    const data = <?= json_encode($inspection_sales) ?>;
    const centers = <?= json_encode($inspection_centers) ?>;
    const item = data.find(row => row.id == id);
    
    if (item) {
        const center = centers.find(c => c.id == item.center_id);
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
                        <div class="fw-bold">${item.phone}</div>
                    </div>
                    
                    <div class="col-12 border-top pt-3">
                        <div class="small text-muted mb-1">ສູນກວດກາ</div>
                        <div class="fw-bold">${center ? center.name : 'ບໍ່ລະບຸ'}</div>
                    </div>
                    
                    <div class="col-6 pt-2">
                        <div class="small text-muted mb-1">ປະເພດລົດ</div>
                        <div class="fw-bold">${item.vehicle_type}</div>
                    </div>
                    <div class="col-6 text-end pt-2">
                        <div class="small text-muted mb-1">ເລກທະບຽນ</div>
                        <div class="d-flex justify-content-end">
                            <div class="plate-badge ${item.plate_type === 'ກນ' ? 'plate-yellow' : (item.plate_type === 'ກຊ' ? 'plate-blue' : (item.plate_type === 'ບຈ' ? 'plate-white' : (item.plate_type === 'ກມ' ? 'plate-white-lightblue' : 'plate-red')))}" style="transform: scale(0.9);">
                                ${provDisplay ? `<span class="plate-province">${provDisplay}</span>` : ''}
                                <span class="plate-number">${item.plate_type} ${item.plate_no}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-6 pt-2 border-top">
                        <div class="small text-muted mb-1">ວັນທີ / ເວລາກວດ</div>
                        <div class="fw-bold">
                            ${new Date(item.inspection_date).toLocaleDateString('lo-LA')} 
                            <span class="text-primary ms-1"><i class="far fa-clock me-1"></i>${item.check_in_time}</span>
                        </div>
                    </div>
                    <div class="col-6 text-end pt-2 border-top">
                        <div class="small text-muted mb-1">ຜົນການກວດ</div>
                        <span class="badge ${item.result === 'passed' ? 'bg-success' : 'bg-danger'} px-3 rounded-pill">
                            ${item.result === 'passed' ? 'ຜ່ານ' : 'ບໍ່ຜ່ານ'}
                        </span>
                    </div>
                    
                    <div class="col-12 mt-4 bg-light p-3 rounded-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">ຄ່າທຳນຽມທັງໝົດ:</span>
                            <h4 class="fw-bold text-success mb-0">${item.fee.toLocaleString()} ₭</h4>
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

<style>
    body { background-color: #f8f9fa; font-family: 'Noto Sans Lao', sans-serif; }
    .bg-success-soft { background-color: #e8f5e9; }
    .bg-danger-soft { background-color: #ffebee; }
    .badge { font-weight: 500; }
    .last-child-no-border:last-child { border-bottom: 0 !important; }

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
    .plate-badge.plate-white-lightblue { background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%); border-color: #60a5fa; }
    .plate-badge.plate-white-lightblue .plate-province, .plate-badge.plate-white-lightblue .plate-number { color: #60a5fa; }
    .plate-badge.plate-red { background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); border-color: #7f1d1d; }
    .plate-badge.plate-red .plate-province, .plate-badge.plate-red .plate-number { color: #fff; }
    .plate-province { font-size: 8px; font-weight: bold; display: block; }
    .plate-number { font-size: 13px; font-weight: 900; display: block; }
</style>

<?php require_once '../includes/footer.php'; ?>
es/footer.php'; ?>
