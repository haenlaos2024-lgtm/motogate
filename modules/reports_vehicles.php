<?php
date_default_timezone_set('Asia/Vientiane');
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

$page_title = 'ລາຍງານສະຖິຕິພາຫະນະ - MotoGate';

// ຂໍ້ມູນ Mockup ລະອຽດ (ໃນອະນາຄົດ ໃຫ້ດຶງຈາກ DB)
$vehicle_stats = [
    ['brand' => 'HONDA', 'motorcycle' => 12400, 'sedan' => 150, 'suv' => 50, 'pickup' => 20, 'van' => 10, 'bus' => 5, 'ev' => 150],
    ['brand' => 'TOYOTA', 'motorcycle' => 50, 'sedan' => 4200, 'suv' => 2100, 'pickup' => 1800, 'van' => 400, 'bus' => 50, 'ev' => 200],
    ['brand' => 'BYD', 'motorcycle' => 0, 'sedan' => 800, 'suv' => 400, 'pickup' => 0, 'van' => 0, 'bus' => 0, 'ev' => 1200],
    ['brand' => 'ISUZU', 'motorcycle' => 0, 'sedan' => 0, 'suv' => 400, 'pickup' => 4800, 'van' => 100, 'bus' => 10, 'ev' => 100],
    ['brand' => 'HYUNDAI', 'motorcycle' => 0, 'sedan' => 500, 'suv' => 300, 'pickup' => 200, 'van' => 800, 'bus' => 150, 'ev' => 80]
];

// ຄຳນວນສະຖິຕິລວມ
$totals = [
    'motorcycle' => 0, 'sedan' => 0, 'suv' => 0, 'pickup' => 0, 'van' => 0, 'bus' => 0, 'ev' => 0
];

foreach ($vehicle_stats as $v) {
    foreach ($totals as $key => $val) {
        $totals[$key] += $v[$key];
    }
}
$grand_total = array_sum($totals);

// Filter params
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-01-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
?>

<style>
    :root { --primary-color: #27bc9c; --secondary-color: #1e9e82; }
    body { background-color: #f4f7f6; font-family: 'Noto Sans Lao', sans-serif; }
    .report-card { border-radius: 20px; border: none; transition: transform 0.2s; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); height: 100%; }
    .report-card:hover { transform: translateY(-5px); }
    .stat-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    .bg-soft-primary { background-color: #e0f2fe; color: #0ea5e9; }
    .bg-soft-success { background-color: #dcfce7; color: #16a34a; }
    .bg-soft-info { background-color: #e0f7fa; color: #00acc1; }
    .bg-soft-warning { background-color: #fef9c3; color: #ca8a04; }
    .bg-soft-danger { background-color: #fee2e2; color: #dc2626; }
    .chart-container { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    .table-container { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
    .btn-export { background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; border: none; border-radius: 10px; padding: 10px 20px; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1" style="color: var(--primary-color);"><i class="fas fa-chart-line me-2"></i>ລາຍງານສະຖິຕິພາຫະນະແບບລະອຽດ</h4>
                    <p class="text-muted small mb-0">ສະຫຼຸບຂໍ້ມູນພາຫະນະທຸກປະເພດໃນລະບົບ</p>
                </div>
                <button class="btn btn-export shadow-sm"><i class="fas fa-file-excel me-2"></i>ສົ່ງອອກລາຍງານ</button>
            </div>

            <!-- Summary Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4 col-xl-2">
                    <div class="card report-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon bg-soft-primary"><i class="fas fa-car-side"></i></div>
                            <div>
                                <h6 class="text-muted small fw-bold mb-0">ທັງໝົດ</h6>
                                <h4 class="fw-bold mb-0"><?= number_format($grand_total) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                $card_types = [
                    'motorcycle' => ['icon' => 'motorcycle', 'label' => 'ລົດຈັກ', 'color' => 'success'],
                    'sedan' => ['icon' => 'car', 'label' => 'ລົດເກັງ', 'color' => 'info'],
                    'suv' => ['icon' => 'shuttle-van', 'label' => 'SUV', 'color' => 'primary'],
                    'pickup' => ['icon' => 'truck-pickup', 'label' => 'ລົດກະບະ', 'color' => 'warning'],
                    'ev' => ['icon' => 'bolt', 'label' => 'ລົດໄຟຟ້າ', 'color' => 'success']
                ];
                foreach($card_types as $key => $conf): ?>
                <div class="col-md-4 col-xl-2">
                    <div class="card report-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon bg-soft-<?= $conf['color'] ?>"><i class="fas fa-<?= $conf['icon'] ?>"></i></div>
                            <div>
                                <h6 class="text-muted small fw-bold mb-0"><?= $conf['label'] ?></h6>
                                <h4 class="fw-bold mb-0"><?= number_format($totals[$key]) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Charts Section -->
            <div class="row g-4 mb-4">
                <div class="col-lg-5">
                    <div class="chart-container shadow-sm">
                        <h6 class="fw-bold mb-4">ສັດສ່ວນປະເພດພາຫະນະ</h6>
                        <canvas id="typeChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="chart-container shadow-sm text-center">
                        <h6 class="fw-bold text-start mb-4">ຍອດນິຍົມແຍກຕາມຍີ່ຫໍ້</h6>
                        <canvas id="brandChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="table-container shadow-sm">
                <h6 class="fw-bold mb-4">ລາຍລະອຽດແຍກຕາມຍີ່ຫໍ້ ແລະ ປະເພດ</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 px-3">ຍີ່ຫໍ້</th>
                                <th class="border-0 text-center">ລົດຈັກ</th>
                                <th class="border-0 text-center">ລົດເກັງ</th>
                                <th class="border-0 text-center">SUV</th>
                                <th class="border-0 text-center">ລົດກະບະ</th>
                                <th class="border-0 text-center">ລົດໄຟຟ້າ</th>
                                <th class="border-0 text-center">ລວມ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vehicle_stats as $row): 
                                $row_sum = array_sum(array_slice($row, 1));
                            ?>
                            <tr>
                                <td class="px-3 fw-bold"><?= $row['brand'] ?></td>
                                <td class="text-center"><?= number_format($row['motorcycle']) ?></td>
                                <td class="text-center"><?= number_format($row['sedan']) ?></td>
                                <td class="text-center"><?= number_format($row['suv']) ?></td>
                                <td class="text-center"><?= number_format($row['pickup']) ?></td>
                                <td class="text-center text-success fw-bold"><?= number_format($row['ev']) ?></td>
                                <td class="text-center"><span class="badge bg-light text-dark border px-3"><?= number_format($row_sum) ?></span></td>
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
    // 1. Doughnut Chart for Types
    new Chart(document.getElementById('typeChart'), {
        type: 'doughnut',
        data: {
            labels: ['ລົດຈັກ', 'ລົດເກັງ', 'SUV', 'ລົດກະບະ', 'ລົດໄຟຟ້າ'],
            datasets: [{
                data: [<?= $totals['motorcycle'] ?>, <?= $totals['sedan'] ?>, <?= $totals['suv'] ?>, <?= $totals['pickup'] ?>, <?= $totals['ev'] ?>],
                backgroundColor: ['#27bc9c', '#3498db', '#f1c40f', '#e67e22', '#16a34a'],
                borderWidth: 0
            }]
        },
        options: { cutout: '75%', plugins: { legend: { position: 'bottom' } } }
    });

    // 2. Bar Chart for Brands
    new Chart(document.getElementById('brandChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($vehicle_stats, 'brand')) ?>,
            datasets: [{
                label: 'ຈຳນວນລວມ',
                data: <?= json_encode(array_map(function($r){ return array_sum(array_slice($r, 1)); }, $vehicle_stats)) ?>,
                backgroundColor: 'rgba(39, 188, 156, 0.2)',
                borderColor: '#27bc9c',
                borderWidth: 2,
                borderRadius: 10
            }]
        },
        options: {
            scales: { y: { beginAtZero: true, grid: { display: false } }, x: { grid: { display: false } } },
            plugins: { legend: { display: false } }
        }
    });
</script>

<?php require_once '../includes/footer.php'; ?>
