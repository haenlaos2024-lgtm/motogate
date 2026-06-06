<?php
date_default_timezone_set('Asia/Vientiane');
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// 1. ຮັບຄ່າ ID ຈາກ URL Parameter
$province_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 2. ຖານຂໍ້ມູນຈຳລອງແບບ Key-Value ຂອງທັງ 18 ແຂວງ (ເພື່ອໃຫ້ກົງກັບ ID ທີ່ສົ່ງມາ)
$provinces_data = [
    1 => ['name' => 'ນະຄອນຫຼວງວຽງຈັນ', 'users' => 52400, 'active' => 38100, 'revenue' => 125000000, 'growth' => '+12.5%', 'insurance' => 1250, 'road_tax' => 3400, 'inspect' => 890, 'android' => 65, 'ios' => 35, 'top_service' => 'Insurance'],
    2 => ['name' => 'ຜົ້ງສາລີ', 'users' => 4200, 'active' => 2100, 'revenue' => 8500000, 'growth' => '+5.2%', 'insurance' => 45, 'road_tax' => 120, 'inspect' => 30, 'android' => 85, 'ios' => 15, 'top_service' => 'Road Tax'],
    3 => ['name' => 'ຫຼວງນ້ຳທາ', 'users' => 6800, 'active' => 4500, 'revenue' => 15200000, 'growth' => '+8.1%', 'insurance' => 110, 'road_tax' => 280, 'inspect' => 95, 'android' => 78, 'ios' => 22, 'top_service' => 'Road Tax'],
    4 => ['name' => 'ອຸດົມໄຊ', 'users' => 9500, 'active' => 6200, 'revenue' => 22400000, 'growth' => '+6.7%', 'insurance' => 180, 'road_tax' => 450, 'inspect' => 150, 'android' => 80, 'ios' => 20, 'top_service' => 'Road Tax'],
    5 => ['name' => 'ບໍ່ແກ້ວ', 'users' => 7200, 'active' => 4800, 'revenue' => 18900000, 'growth' => '+10.4%', 'insurance' => 220, 'road_tax' => 310, 'inspect' => 110, 'android' => 70, 'ios' => 30, 'top_service' => 'Insurance'],
    6 => ['name' => 'ຫຼວງພະບາງ', 'users' => 15400, 'active' => 11200, 'revenue' => 45600000, 'growth' => '+9.2%', 'insurance' => 480, 'road_tax' => 950, 'inspect' => 320, 'android' => 60, 'ios' => 40, 'top_service' => 'Road Tax'],
    7 => ['name' => 'ຫົວພັນ', 'users' => 5100, 'active' => 2800, 'revenue' => 7800000, 'growth' => '+3.5%', 'insurance' => 55, 'road_tax' => 180, 'inspect' => 40, 'android' => 88, 'ios' => 12, 'top_service' => 'Road Tax'],
    8 => ['name' => 'ໄຊຍະບູລີ', 'users' => 11200, 'active' => 8400, 'revenue' => 32100000, 'growth' => '+7.8%', 'insurance' => 290, 'road_tax' => 680, 'inspect' => 210, 'android' => 75, 'ios' => 25, 'top_service' => 'Road Tax'],
    9 => ['name' => 'ຊຽງຂວາງ', 'users' => 8400, 'active' => 5600, 'revenue' => 19500000, 'growth' => '+4.9%', 'insurance' => 140, 'road_tax' => 420, 'inspect' => 120, 'android' => 82, 'ios' => 18, 'top_service' => 'Road Tax'],
    10 => ['name' => 'ແຂວງວຽງຈັນ', 'users' => 14200, 'active' => 9800, 'revenue' => 38400000, 'growth' => '+11.2%', 'insurance' => 410, 'road_tax' => 880, 'inspect' => 280, 'android' => 72, 'ios' => 28, 'top_service' => 'Road Tax'],
    11 => ['name' => 'ບໍລິຄຳໄຊ', 'users' => 9100, 'active' => 6500, 'revenue' => 24600000, 'growth' => '+8.5%', 'insurance' => 210, 'road_tax' => 540, 'inspect' => 170, 'android' => 77, 'ios' => 23, 'top_service' => 'Road Tax'],
    12 => ['name' => 'ຄຳມ່ວນ', 'users' => 10500, 'active' => 7200, 'revenue' => 28900000, 'growth' => '+7.1%', 'insurance' => 260, 'road_tax' => 620, 'inspect' => 190, 'android' => 74, 'ios' => 26, 'top_service' => 'Road Tax'],
    13 => ['name' => 'ສະຫວັນນະເຂດ', 'users' => 18200, 'active' => 12400, 'revenue' => 52100000, 'growth' => '+6.8%', 'insurance' => 580, 'road_tax' => 1200, 'inspect' => 450, 'android' => 68, 'ios' => 32, 'top_service' => 'Road Tax'],
    14 => ['name' => 'ສາລະວັນ', 'users' => 8800, 'active' => 5400, 'revenue' => 16700000, 'growth' => '+4.2%', 'insurance' => 130, 'road_tax' => 410, 'inspect' => 110, 'android' => 84, 'ios' => 16, 'top_service' => 'Road Tax'],
    15 => ['name' => 'ເຊກອງ', 'users' => 3500, 'active' => 1800, 'revenue' => 5400000, 'growth' => '+2.1%', 'insurance' => 35, 'road_tax' => 90, 'inspect' => 25, 'android' => 90, 'ios' => 10, 'top_service' => 'Road Tax'],
    16 => ['name' => 'ຈຳປາສັກ', 'users' => 15600, 'active' => 10800, 'revenue' => 48200000, 'growth' => '+9.1%', 'insurance' => 490, 'road_tax' => 1050, 'inspect' => 380, 'android' => 65, 'ios' => 35, 'top_service' => 'Road Tax'],
    17 => ['name' => 'ອັດຕະປື', 'users' => 4800, 'active' => 2500, 'revenue' => 9200000, 'growth' => '+5.5%', 'insurance' => 65, 'road_tax' => 190, 'inspect' => 45, 'android' => 86, 'ios' => 14, 'top_service' => 'Road Tax'],
    18 => ['name' => 'ໄຊສົມບູນ', 'users' => 2500, 'active' => 1200, 'revenue' => 3800000, 'growth' => '+1.5%', 'insurance' => 20, 'road_tax' => 60, 'inspect' => 15, 'android' => 92, 'ios' => 8, 'top_service' => 'Road Tax'],
];

// 3. ກວດສອບ Validation ວ່າ ID ທີ່ສົ່ງມາມີໃນລະບົບແທ້ບໍ່
if (!array_key_exists($province_id, $provinces_data)) {
    echo "<div class='container mt-5'><div class='alert alert-danger text-center fw-bold'>❌ ບໍ່ພົບຂໍ້ມູນແຂວງທີ່ທ່ານເລືອກ ຫຼື ID ບໍ່ຖືກຕ້ອງ!</div></div>";
    require_once '../includes/footer.php';
    exit;
}

$current_province = $provinces_data[$province_id];
$page_title = 'ລາຍລະອຽດ ແຂວງ ' . $current_province['name'] . ' - MotoGate';

// [ເພີ່ມການຄິດໄລ່] ສົມມຸດຄ່າສະເລ່ຍ: 10,000 ກີບ = 1 ລາຍການຄ່າທຳນຽມ
$avg_service_fee_transactions = round($current_province['revenue'] / 10000);
?>

<style>
    body { background-color: #f4f7f6; font-family: 'Noto Sans Lao', sans-serif; }
    .report-card { border-radius: 20px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .chart-container { position: relative; height: 260px; width: 100%; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <a href="reports_national.php" class="btn btn-outline-secondary btn-sm mb-2 px-3" style="border-radius: 10px;">
                        <i class="fas fa-arrow-left me-1"></i> ຍ້ອນກັບໜ້າຫຼັກ
                    </a>
                    <h3 class="fw-bold mb-1 text-dark">
                        <i class="fas fa-map-marker-alt me-2" style="color: #0ea5e9;"></i>
                        ລາຍລະອຽດ: ແຂວງ <?= $current_province['name'] ?>
                    </h3>
                    <p class="text-muted mb-0"><b>ຂໍ້ມູນເຈາະເລິກລະດັບພື້ນທີ່ສະເພາະແຂວງ</b></p>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card report-card p-3 h-100">
                        <h6 class="text-muted small fw-bold">ຖານຜູ້ໃຊ້ໃນແຂວງ</h6>
                        <h3 class="fw-bold mb-1"><?= number_format($current_province['users']) ?></h3>
                        <p class="text-muted small mb-0">Active: <?= number_format($current_province['active']) ?> (<?= round(($current_province['active']/$current_province['users'])*100, 1) ?>%)</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card report-card p-3 h-100">
                        <h6 class="text-muted small fw-bold">ລາຍຮັບລວມປະຈຳແຂວງ</h6>
                        <h3 class="fw-bold text-primary mb-1"><?= number_format($current_province['revenue']) ?> ກີບ</h3>
                        <p class="text-success small mb-0"><i class="fas fa-arrow-up me-1"></i><?= $current_province['growth'] ?> Growth</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card report-card p-3 h-100">
                        <h6 class="text-muted small fw-bold">ບໍລິການຍອດນິຍົມ</h6>
                        <h3 class="fw-bold text-success mb-1"><?= $current_province['top_service'] ?></h3>
                        <p class="text-muted small mb-0">ມີການເຮັດທຸລະກຳຫຼາຍທີ່ສຸດ</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card report-card p-3 h-100">
                        <h6 class="text-muted small fw-bold">ສັດສ່ວນ OS ຜູ້ໃຊ້</h6>
                        <h5 class="fw-bold mb-0 mt-2">
                            <i class="fab fa-android text-success me-1"></i> <?= $current_province['android'] ?>% 
                            | <i class="fab fa-apple text-dark ms-2 me-1"></i> <?= $current_province['ios'] ?>%
                        </h5>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card report-card p-4 h-100">
                        <h6 class="fw-bold mb-4">ສັດສ່ວນການໃຊ້ບໍລິການ (ລາຍການ)</h6>
                        <div class="chart-container">
                            <canvas id="provinceServiceChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card report-card p-4 h-100">
                        <h6 class="fw-bold mb-4">ສະຫຼຸບຈຳນວນທຸລະກຳແຍກຕາມ Core Service</h6>
                        <ul class="list-group list-group-flush mt-2">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
    <span><i class="fas fa-money-bill-wave text-dark me-2 fs-5" style="color: #0ea5e9 !important;"></i> ຄ່າທຳນຽມ (Service Fee)</span>
    <span class="fw-bold fs-6 text-dark"><?= number_format($avg_service_fee_transactions) ?> ລາຍການ</span>
</li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                <span><i class="fas fa-shield-alt text-secondary me-2 fs-5" style="color: #6366f1 !important;"></i> ປະກັນໄພ (Insurance)</span>
                                <span class="fw-bold fs-6"><?= number_format($current_province['insurance']) ?> ລາຍການ</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                <span><i class="fas fa-money-check-alt text-success me-2 fs-5"></i> ຊຳລະຄ່າທາງ (Road Tax)</span>
                                <span class="fw-bold fs-6"><?= number_format($current_province['road_tax']) ?> ລາຍການ</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                <span><i class="fas fa-wrench text-warning me-2 fs-5"></i> ກວດກາເຕັກນິກ (Inspection)</span>
                                <span class="fw-bold fs-6"><?= number_format($current_province['inspect']) ?> ລາຍການ</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctxService = document.getElementById('provinceServiceChart').getContext('2d');
    new Chart(ctxService, {
        type: 'pie',
        data: {
            labels: ['ຄ່າທຳນຽມ', 'ປະກັນໄພ', 'ຄ່າທາງ', 'ກວດກາເຕັກນິກ'],
            datasets: [{
                data: [
                    // [ປ່ຽນແປງ] ສົ່ງຄ່າຕົວແປທີ່ຫານສະເລ່ຍແລ້ວໄປໃຫ້ Chart.js 
                    <?= $avg_service_fee_transactions ?>,
                    <?= $current_province['insurance'] ?>, 
                    <?= $current_province['road_tax'] ?>, 
                    <?= $current_province['inspect'] ?>
                ],
                backgroundColor: ['#0ea5e9', '#6366f1', '#16a34a', '#ca8a04'],
                borderWidth: 0
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>