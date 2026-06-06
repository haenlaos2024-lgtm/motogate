<?php
date_default_timezone_set('Asia/Vientiane');
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

$page_title = 'ລາຍງານການເງິນ & ບັນຊີ - MotoGate';

// ✅ Filter params
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// ✅ Summary Data Aggregation (Real or Mock)
// In real application, these would be SUM(amount) FROM relevant tables
$summary = [
    'Insurance' => ['amount' => 1475000, 'count' => 12],
    'Road Tax' => ['amount' => 765000, 'count' => 18],
    'Inspection' => ['amount' => 300000, 'count' => 6],
    'Service Fee' => ['amount' => 1000000, 'count' => 5]
];

$grand_total = array_sum(array_column($summary, 'amount'));
$grand_count = array_sum(array_column($summary, 'count'));

// ✅ Mock Detailed Transactions
$transactions = [
    ['date' => '2024-05-20 10:30', 'type' => 'Insurance', 'ref' => 'INS-2024-005', 'customer' => 'ສົມພອນ ວົງສະຫວັນ', 'amount' => 250000, 'bank' => 'BCEL', 'status' => 'Success'],
    ['date' => '2024-05-19 14:15', 'type' => 'Road Tax', 'ref' => 'RT-2024-012', 'customer' => 'ຄຳສີ ພົມມະນີ', 'amount' => 150000, 'bank' => 'LDB', 'status' => 'Success'],
    ['date' => '2024-05-18 09:45', 'type' => 'Service Fee', 'ref' => 'VF-2024-088', 'customer' => 'ວິໄລວັນ ສີປະເສີດ', 'amount' => 200000, 'bank' => 'BCEL', 'status' => 'Success'],
    ['date' => '2024-05-17 11:20', 'type' => 'Inspection', 'ref' => 'INP-2024-001', 'customer' => 'ບຸນທຸງ ສິນຸດ', 'amount' => 50000, 'bank' => 'BCEL', 'status' => 'Success'],
    ['date' => '2024-05-16 16:50', 'type' => 'Insurance', 'ref' => 'INS-2024-004', 'customer' => 'ສົມສີ ວົງສາລະວົງ', 'amount' => 3500000, 'bank' => 'BCEL', 'status' => 'Success']
];
?>

<style>
    :root { --primary-color: #27bc9c; --secondary-color: #1e9e82; }
    body { background-color: #f4f7f6; font-family: 'Noto Sans Lao', sans-serif; }
    .report-card { border-radius: 20px; border: none; transition: transform 0.2s; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    .report-card:hover { transform: translateY(-5px); }
    .stat-icon { width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .bg-soft-primary { background-color: #e0f2fe; color: #0ea5e9; }
    .bg-soft-success { background-color: #dcfce7; color: #16a34a; }
    .bg-soft-warning { background-color: #fef9c3; color: #ca8a04; }
    .bg-soft-info { background-color: #e0f7fa; color: #00acc1; }
    .chart-container { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); height: 100%; }
    .table-container { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    .filter-bar { background: white; border-radius: 15px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .btn-gradient { background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; border: none; border-radius: 10px; }
    .btn-gradient:hover { color: white; opacity: 0.9; }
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
                    <h4 class="fw-bold mb-1" style="color: var(--primary-color);"><i class="fas fa-calculator me-2"></i>ລາຍງານການເງິນ & ບັນຊີ</h4>
                    <p class="text-muted small mb-0">ຕິດຕາມລາຍຮັບ ແລະ ຜົນກຳໄລລວມຂອງລະບົບ</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-white border px-3 shadow-sm" style="border-radius: 10px;" onclick="window.print()"><i class="fas fa-print me-2 text-dark"></i>Print PDF</button>
                    <button class="btn btn-white border px-3 shadow-sm" style="border-radius: 10px;" onclick="exportData()"><i class="fas fa-file-excel me-2 text-success"></i>Export Excel</button>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="filter-bar mb-4 shadow-sm">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="small text-muted fw-bold mb-1">ປະເພດລາຍຮັບ</label>
                        <select name="type" class="form-select border-0 bg-light">
                            <option value="all">ທັງໝົດ</option>
                            <option value="Insurance">ປະກັນໄພ</option>
                            <option value="Road Tax">ຄ່າທາງ</option>
                            <option value="Inspection">ກວດເຕັກນິກ</option>
                            <option value="Service">ຄ່າບໍລິການ</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="small text-muted fw-bold mb-1">ຊ່ວງວັນທີ</label>
                        <div class="input-group">
                            <input type="date" name="start_date" class="form-control border-0 bg-light" value="<?= $start_date ?>">
                            <span class="input-group-text border-0 bg-light">ຫາ</span>
                            <input type="date" name="end_date" class="form-control border-0 bg-light" value="<?= $end_date ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-dark w-100" style="border-radius: 10px;">
                            <i class="fas fa-filter me-2"></i>ກອງຂໍ້ມູນ
                        </button>
                    </div>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="row row-cols-1 row-cols-md-5 g-3 mb-4">
                <div class="col">
                    <div class="card report-card p-3 h-100" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white;">
                        <h6 class="small fw-bold opacity-75 mb-2">ລາຍຮັບລວມທັງໝົດ</h6>
                        <h4 class="fw-bold mb-1"><?= number_format($grand_total) ?></h4>
                        <p class="mb-0 small opacity-75" style="font-size: 11px;"><i class="fas fa-chart-line me-1"></i><?= number_format($grand_count) ?> ທຸລະກຳ</p>
                    </div>
                </div>
                <?php 
                $cards = [
                    'Insurance' => ['icon' => 'shield-alt', 'color' => 'primary', 'label' => 'ປະກັນໄພ'],
                    'Road Tax' => ['icon' => 'road', 'color' => 'success', 'label' => 'ຄ່າທາງ'],
                    'Inspection' => ['icon' => 'clipboard-check', 'color' => 'info', 'label' => 'ກວດກາເຕັກນິກ'],
                    'Service Fee' => ['icon' => 'concierge-bell', 'color' => 'warning', 'label' => 'ຄ່າບໍລິການ']
                ];
                foreach($cards as $key => $conf): ?>
                <div class="col">
                    <div class="card report-card p-3 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="text-muted small fw-bold mb-0"><?= $conf['label'] ?></h6>
                            <div class="stat-icon bg-soft-<?= $conf['color'] ?> shadow-sm" style="width: 32px; height: 32px; font-size: 14px;"><i class="fas fa-<?= $conf['icon'] ?>"></i></div>
                        </div>
                        <h4 class="fw-bold mb-1"><?= number_format($summary[$key]['amount']) ?></h4>
                        <span class="badge bg-soft-<?= $conf['color'] ?> p-1" style="font-size: 10px;"><?= $summary[$key]['count'] ?> ລາຍການ</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Charts Section -->
            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <div class="chart-container shadow-sm">
                        <h6 class="fw-bold mb-4">ການປຽບທຽບລາຍຮັບແຕ່ລະປະເພດ</h6>
                        <canvas id="revenueBarChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="chart-container shadow-sm">
                        <h6 class="fw-bold mb-4">ສັດສ່ວນລາຍຮັບ</h6>
                        <canvas id="revenuePieChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>

            <!-- Detailed Table -->
            <div class="table-container shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-bold mb-0">ລາຍການທຸລະກຳຫຼ້າສຸດ</h6>
                    <div class="input-group w-25">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control bg-light border-0" placeholder="ຄົ້ນຫາ..." id="txSearch">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="txTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 small fw-bold">ວັນທີ/ເວລາ</th>
                                <th class="border-0 small fw-bold">ປະເພດ</th>
                                <th class="border-0 small fw-bold">ເລກອ້າງອີງ</th>
                                <th class="border-0 small fw-bold">ລູກຄ້າ</th>
                                <th class="border-0 small fw-bold">ທະນາຄານ</th>
                                <th class="border-0 small fw-bold text-end">ຈຳນວນເງິນ</th>
                                <th class="border-0 small fw-bold text-center">ສະຖານະ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $tx): ?>
                            <tr>
                                <td class="small text-muted"><?= $tx['date'] ?></td>
                                <td>
                                    <span class="badge px-3 py-2 <?= $tx['type'] == 'Insurance' ? 'bg-soft-primary text-primary' : ($tx['type'] == 'Road Tax' ? 'bg-soft-success text-success' : 'bg-soft-warning text-warning') ?>">
                                        <?= $tx['type'] ?>
                                    </span>
                                </td>
                                <td><code class="small text-dark"><?= $tx['ref'] ?></code></td>
                                <td class="fw-bold small"><?= $tx['customer'] ?></td>
                                <td class="text-muted small"><?= $tx['bank'] ?></td>
                                <td class="text-end fw-bold" style="color: var(--primary-color);"><?= number_format($tx['amount']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Success</span>
                                </td>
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
    // 1. Revenue Bar Chart
    const ctxBar = document.getElementById('revenueBarChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_keys($summary)) ?>,
            datasets: [{
                label: 'ລາຍຮັບ (LAK)',
                data: <?= json_encode(array_values(array_column($summary, 'amount'))) ?>,
                backgroundColor: ['#3498db', '#27bc9c', '#f1c40f', '#e67e22'],
                borderRadius: 8,
                barThickness: 40
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Revenue Pie Chart
    const ctxPie = document.getElementById('revenuePieChart').getContext('2d');
    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_keys($summary)) ?>,
            datasets: [{
                data: <?= json_encode(array_values(array_column($summary, 'amount'))) ?>,
                backgroundColor: ['#3498db', '#27bc9c', '#f1c40f', '#e67e22'],
                borderWidth: 0,
                hoverOffset: 15
            }]
        },
        options: {
            cutout: '70%',
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } }
        }
    });

    // 3. Search Interactivity
    document.getElementById('txSearch').addEventListener('keyup', function() {
        const val = this.value.toLowerCase();
        const rows = document.querySelectorAll("#txTable tbody tr");
        rows.forEach(r => {
            r.style.display = r.innerText.toLowerCase().includes(val) ? '' : 'none';
        });
    });

    function exportData() {
        alert('ລະບົບກຳລັງກະກຽມຂໍ້ມູນການເງິນເພື່ອສົ່ງອອກເປັນ Excel...');
    }
</script>

<?php require_once '../includes/footer.php'; ?>
