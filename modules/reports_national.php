<?php
date_default_timezone_set('Asia/Vientiane');
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

$page_title = 'ລາຍງານຜູ້ໃຊ້ທົ່ວປະເທດ (18 ແຂວງ) - MotoGate';

// 18 Provinces Data
$provinces_data = [
    ['id' => 1, 'name' => 'ນະຄອນຫຼວງວຽງຈັນ', 'users' => 52400, 'active' => 38100, 'revenue' => 125000000, 'growth' => '+12.5%', 'insurance' => 1250, 'road_tax' => 3400, 'inspect' => 890, 'android' => 65, 'ios' => 35, 'top_service' => 'Insurance'],
    ['id' => 2, 'name' => 'ຜົ້ງສາລີ', 'users' => 4200, 'active' => 2100, 'revenue' => 8500000, 'growth' => '+5.2%', 'insurance' => 45, 'road_tax' => 120, 'inspect' => 30, 'android' => 85, 'ios' => 15, 'top_service' => 'Road Tax'],
    ['id' => 3, 'name' => 'ຫຼວງນ້ຳທາ', 'users' => 6800, 'active' => 4500, 'revenue' => 15200000, 'growth' => '+8.1%', 'insurance' => 110, 'road_tax' => 280, 'inspect' => 95, 'android' => 78, 'ios' => 22, 'top_service' => 'Road Tax'],
    ['id' => 4, 'name' => 'ອຸດົມໄຊ', 'users' => 9500, 'active' => 6200, 'revenue' => 22400000, 'growth' => '+6.7%', 'insurance' => 180, 'road_tax' => 450, 'inspect' => 150, 'android' => 80, 'ios' => 20, 'top_service' => 'Road Tax'],
    ['id' => 5, 'name' => 'ບໍ່ແກ້ວ', 'users' => 7200, 'active' => 4800, 'revenue' => 18900000, 'growth' => '+10.4%', 'insurance' => 220, 'road_tax' => 310, 'inspect' => 110, 'android' => 70, 'ios' => 30, 'top_service' => 'Insurance'],
    ['id' => 6, 'name' => 'ຫຼວງພະບາງ', 'users' => 15400, 'active' => 11200, 'revenue' => 45600000, 'growth' => '+9.2%', 'insurance' => 480, 'road_tax' => 950, 'inspect' => 320, 'android' => 60, 'ios' => 40, 'top_service' => 'Road Tax'],
    ['id' => 7, 'name' => 'ຫົວພັນ', 'users' => 5100, 'active' => 2800, 'revenue' => 7800000, 'growth' => '+3.5%', 'insurance' => 55, 'road_tax' => 180, 'inspect' => 40, 'android' => 88, 'ios' => 12, 'top_service' => 'Road Tax'],
    ['id' => 8, 'name' => 'ໄຊຍະບູລີ', 'users' => 11200, 'active' => 8400, 'revenue' => 32100000, 'growth' => '+7.8%', 'insurance' => 290, 'road_tax' => 680, 'inspect' => 210, 'android' => 75, 'ios' => 25, 'top_service' => 'Road Tax'],
    ['id' => 9, 'name' => 'ຊຽງຂວາງ', 'users' => 8400, 'active' => 5600, 'revenue' => 19500000, 'growth' => '+4.9%', 'insurance' => 140, 'road_tax' => 420, 'inspect' => 120, 'android' => 82, 'ios' => 18, 'top_service' => 'Road Tax'],
    ['id' => 10, 'name' => 'ແຂວງວຽງຈັນ', 'users' => 14200, 'active' => 9800, 'revenue' => 38400000, 'growth' => '+11.2%', 'insurance' => 410, 'road_tax' => 880, 'inspect' => 280, 'android' => 72, 'ios' => 28, 'top_service' => 'Road Tax'],
    ['id' => 11, 'name' => 'ບໍລິຄຳໄຊ', 'users' => 9100, 'active' => 6500, 'revenue' => 24600000, 'growth' => '+8.5%', 'insurance' => 210, 'road_tax' => 540, 'inspect' => 170, 'android' => 77, 'ios' => 23, 'top_service' => 'Road Tax'],
    ['id' => 12, 'name' => 'ຄຳມ່ວນ', 'users' => 10500, 'active' => 7200, 'revenue' => 28900000, 'growth' => '+7.1%', 'insurance' => 260, 'road_tax' => 620, 'inspect' => 190, 'android' => 74, 'ios' => 26, 'top_service' => 'Road Tax'],
    ['id' => 13, 'name' => 'ສະຫວັນນະເຂດ', 'users' => 18200, 'active' => 12400, 'revenue' => 52100000, 'growth' => '+6.8%', 'insurance' => 580, 'road_tax' => 1200, 'inspect' => 450, 'android' => 68, 'ios' => 32, 'top_service' => 'Road Tax'],
    ['id' => 14, 'name' => 'ສາລະວັນ', 'users' => 8800, 'active' => 5400, 'revenue' => 16700000, 'growth' => '+4.2%', 'insurance' => 130, 'road_tax' => 410, 'inspect' => 110, 'android' => 84, 'ios' => 16, 'top_service' => 'Road Tax'],
    ['id' => 15, 'name' => 'ເຊກອງ', 'users' => 3500, 'active' => 1800, 'revenue' => 5400000, 'growth' => '+2.1%', 'insurance' => 35, 'road_tax' => 90, 'inspect' => 25, 'android' => 90, 'ios' => 10, 'top_service' => 'Road Tax'],
    ['id' => 16, 'name' => 'ຈຳປາສັກ', 'users' => 15600, 'active' => 10800, 'revenue' => 48200000, 'growth' => '+9.1%', 'insurance' => 490, 'road_tax' => 1050, 'inspect' => 380, 'android' => 65, 'ios' => 35, 'top_service' => 'Road Tax'],
    ['id' => 17, 'name' => 'ອັດຕະປື', 'users' => 4800, 'active' => 2500, 'revenue' => 9200000, 'growth' => '+5.5%', 'insurance' => 65, 'road_tax' => 190, 'inspect' => 45, 'android' => 86, 'ios' => 14, 'top_service' => 'Road Tax'],
    ['id' => 18, 'name' => 'ໄຊສົມບູນ', 'users' => 2500, 'active' => 1200, 'revenue' => 3800000, 'growth' => '+1.5%', 'insurance' => 20, 'road_tax' => 60, 'inspect' => 15, 'android' => 92, 'ios' => 8, 'top_service' => 'Road Tax'],
];

$total_users = array_sum(array_column($provinces_data, 'users'));
$total_active = array_sum(array_column($provinces_data, 'active'));
$total_revenue = array_sum(array_column($provinces_data, 'revenue'));
?>

<style>
    body { background-color: #f4f7f6; font-family: 'Noto Sans Lao', sans-serif; }
    .report-card { border-radius: 20px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .stat-icon { width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .table-container { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    .province-row:hover { background-color: #f8fafc; cursor: pointer; }
    .progress { border-radius: 10px; height: 8px !important; }
    .chart-container { position: relative; height: 300px; width: 100%; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1 text-dark"><i class="fas fa-globe-asia me-2" style="color: #27bc9c;"></i>ວິເຄາະຜູ້ໃຊ້ທົ່ວປະເທດ</h3>
                    <p class="text-muted mb-0">ຂໍ້ມູນລະອຽດລະດັບ Micro-Data ທັງໝົດ 18 ແຂວງ</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-dark px-4" style="border-radius: 10px;"><i class="fas fa-cloud-download-alt me-2"></i>Export</button>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card report-card p-3 h-100">
                        <h6 class="text-muted small fw-bold">ຖານຜູ້ໃຊ້ທົ່ວປະເທດ</h6>
                        <h3 class="fw-bold mb-1"><?= number_format($total_users) ?></h3>
                        <p class="text-success small mb-0"><i class="fas fa-arrow-up me-1"></i>+8.4% ອາທິດນີ້</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card report-card p-3 h-100">
                        <h6 class="text-muted small fw-bold">Active Users ທົ່ວປະទេດ</h6>
                        <h3 class="fw-bold mb-1"><?= number_format($total_active) ?></h3>
                        <p class="text-success small mb-0"><i class="fas fa-check-circle me-1"></i><?= round(($total_active/$total_users)*100, 1) ?>% Rate</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card report-card p-3 h-100">
                        <h6 class="text-muted small fw-bold">ລາຍຮັບລວມ (18 ແຂວງ)</h6>
                        <h3 class="fw-bold text-primary"><?= number_format($total_revenue) ?> ກີບ</h3>
                        <p class="text-success small mb-0"><i class="fas fa-trending-up me-1"></i>+15.2% Growth</p>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <div class="card report-card p-4">
                        <h6 class="fw-bold mb-4">ແນວໂນ້ມລາຍຮັບແຍກຕາມແຂວງ</h6>
                        <div class="chart-container">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card report-card p-4 h-100">
                        <h6 class="fw-bold mb-4">Device Distribution</h6>
                        <div class="chart-container" style="height: 200px;">
                            <canvas id="deviceChart"></canvas>
                        </div>
                        <div class="mt-3 text-center small">
                            <span class="me-3"><i class="fab fa-android text-success"></i> Android 72%</span>
                            <span><i class="fab fa-apple text-dark"></i> iOS 28%</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-container">
                <h5 class="fw-bold mb-4">ສະຖິຕິແຍກຕາມແຂວງ (18 ແຂວງ)</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 small fw-bold">ແຂວງ</th>
                                <th class="border-0 small fw-bold text-end">ຜູ້ໃຊ້ (Active/Total)</th>
                                <th class="border-0 small fw-bold text-center">ຄ່າທຳນຽມ</th>
                                <th class="border-0 small fw-bold text-center">ປະກັນໄພ</th>
                                <th class="border-0 small fw-bold text-center">ຄ່າທາງ</th>
                                <th class="border-0 small fw-bold text-center">ກວດສະພາບ</th>
                                <th class="border-0 small fw-bold text-end">ລາຍຮັບລວມ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($provinces_data as $p): 
                                // ຄິດໄລ່ຫາຈຳນວນລາຍການຂອງຄ່າທຳນຽມ ໂດຍສະເລ່ຍ 10,000 ກີບ = 1 ລາຍການ
                                $service_fee_transactions = round($p['revenue'] / 10000);
                            ?>
                            <tr class="province-row" data-id="<?= $p['id'] ?>">
                                <td class="fw-bold"><?= $p['name'] ?></td>
                                <td class="text-end">
                                    <?= number_format($p['active']) ?> / <?= number_format($p['users']) ?>
                                    <div class="progress mt-1">
                                        <div class="progress-bar bg-success" style="width: <?= ($p['active']/$p['users'])*100 ?>%"></div>
                                    </div>
                                </td>
                                <td class="text-center"><?= number_format($service_fee_transactions) ?></td>
                                <td class="text-center"><?= number_format($p['insurance']) ?></td>
                                <td class="text-center"><?= number_format($p['road_tax']) ?></td>
                                <td class="text-center"><?= number_format($p['inspect']) ?></td>
                                <td class="text-end fw-bold text-primary"><?= number_format($p['revenue']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctxRevenue, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($provinces_data, 'name')) ?>,
            datasets: [{
                label: 'ລາຍຮັບ (ກີບ)',
                data: <?= json_encode(array_column($provinces_data, 'revenue')) ?>,
                backgroundColor: '#27bc9c',
                borderRadius: 5
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    const ctxDevice = document.getElementById('deviceChart').getContext('2d');
    new Chart(ctxDevice, {
        type: 'doughnut',
        data: {
            labels: ['Android', 'iOS'],
            datasets: [{
                data: [72, 28],
                backgroundColor: ['#28a745', '#343a40'],
                borderWidth: 0
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    const rows = document.querySelectorAll('.province-row');
    rows.forEach(row => {
        row.addEventListener('click', function() {
            const provinceId = this.getAttribute('data-id');
            window.location.href = `report_province_detail.php?id=${provinceId}`;
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>