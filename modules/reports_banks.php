<?php
date_default_timezone_set('Asia/Vientiane');
require_once '../includes/header.php';
require_once '../includes/navbar.php';
// require_once '../config/db.php'; // ປິດການເຊື່ອມຕໍ່ DB ຊົ່ວຄາວເພື່ອໃຊ້ Mockup

$page_title = 'ລາຍງານຊຳລະຜ່ານທະນາຄານ - MotoGate';

$selected_bank = isset($_GET['bank']) ? $_GET['bank'] : 'all';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

$banks_list = ['BCEL', 'LDB', 'JDB', 'APB', 'LVB'];

// ==========================================
// MOCKUP DATA - ຂໍ້ມູນຈຳລອງ (ປິດການເຊື່ອມຕໍ່ DB ຊົ່ວຄາວ)
// ==========================================
$bank_fees = ['BCEL' => 1, 'LDB' => 1, 'APB' => 1, 'JDB' => 1, 'LVB' => 1];
$prev_total = 8500000;

$transactions = [
    ['type' => 'Insurance', 'customer_name' => 'ສອນໄຊ ສຸກກະທຳ', 'plate' => 'ກນ 1234 ນະຄອນຫຼວງ', 'amount' => 250000, 'date_val' => '2026-05-20 10:30:00', 'ref' => 'INS-2026-005', 'bank' => 'BCEL', 'source' => 'API Sync', 'verified_at' => '2026-05-20 10:35:00', 'verified_by' => 'System'],
    ['type' => 'Road Tax', 'customer_name' => 'ຄຳສີ ພົມມະນີ', 'plate' => 'ບຈ 8888 ນະຄອນຫຼວງ', 'amount' => 150000, 'date_val' => '2026-05-19 14:15:00', 'ref' => 'RT-2026-012', 'bank' => 'LDB', 'source' => 'System', 'verified_at' => '', 'verified_by' => ''],
    ['type' => 'Service Fee', 'customer_name' => 'ວິໄລວັນ ສີປະເສີດ', 'plate' => 'ກຊ 0555 ນະຄອນຫຼວງ', 'amount' => 200000, 'date_val' => '2026-05-18 09:45:00', 'ref' => 'VF-2026-088', 'bank' => 'BCEL', 'source' => 'System', 'verified_at' => '2026-05-18 09:50:00', 'verified_by' => 'Admin'],
    ['type' => 'Inspection', 'customer_name' => 'ບຸນທຸງ ສິນຸດ', 'plate' => 'ກນ 5678 ນະຄອນຫຼວງ', 'amount' => 50000, 'date_val' => '2026-05-17 11:20:00', 'ref' => 'INP-2026-001', 'bank' => 'APB', 'source' => 'API Sync', 'verified_at' => '', 'verified_by' => ''],
    ['type' => 'Insurance', 'customer_name' => 'ສົມສີ ວົງສາລະວົງ', 'plate' => 'ກນ 9999 ນະຄອນຫຼວງ', 'amount' => 3500000, 'date_val' => '2026-05-16 16:50:00', 'ref' => 'INS-2026-004', 'bank' => 'BCEL', 'source' => 'API Sync', 'verified_at' => '2026-05-16 17:00:00', 'verified_by' => 'System'],
    ['type' => 'Road Tax', 'customer_name' => 'John Doe', 'plate' => 'ຮນ 7777 ນະຄອນຫຼວງ', 'amount' => 420000, 'date_val' => '2026-05-15 08:30:00', 'ref' => 'RT-2026-011', 'bank' => 'LDB', 'source' => 'System', 'verified_at' => '2026-05-15 08:35:00', 'verified_by' => 'System'],
    ['type' => 'Inspection', 'customer_name' => 'ທ່ານ ສົມພອນ ແກ້ວມະນີ', 'plate' => 'ກມ 3333 ນະຄອນຫຼວງ', 'amount' => 75000, 'date_val' => '2026-05-14 13:00:00', 'ref' => 'INP-2026-002', 'bank' => 'JDB', 'source' => 'API Sync', 'verified_at' => '', 'verified_by' => ''],
    ['type' => 'Service Fee', 'customer_name' => 'ມານິດ ພອນປະເສີດ', 'plate' => 'ກນ 2468 ນະຄອນຫຼວງ', 'amount' => 180000, 'date_val' => '2026-05-13 10:00:00', 'ref' => 'VF-2026-087', 'bank' => 'APB', 'source' => 'System', 'verified_at' => '2026-05-13 10:05:00', 'verified_by' => 'Admin'],
];

// Database queries disabled - using mockup data instead
/*
try {
    // 0. Fetch Bank Settings (Fees)
    $bank_settings_stmt = $conn->query("SELECT bank_code, fee_percent FROM bank_settings");
    $bank_fees = $bank_settings_stmt->fetchAll(PDO::FETCH_KEY_PAIR);

    // Fetch Previous Month Stats for Growth Comparison
    $prev_start = date('Y-m-d', strtotime('first day of last month'));
    $prev_end = date('Y-m-d', strtotime('last day of last month'));

    $prev_summary_sql = "SELECT COALESCE(SUM(total), 0) as total FROM (
                    SELECT SUM(premium) as total FROM insurance_sales WHERE DATE(created_at) BETWEEN :pstart AND :pend
                    UNION ALL
                    SELECT SUM(amount) as total FROM road_tax_payments WHERE DATE(created_at) BETWEEN :pstart AND :pend
                    UNION ALL
                    SELECT SUM(fee) as total FROM inspection_results WHERE DATE(created_at) BETWEEN :pstart AND :pend
                    UNION ALL
                    SELECT SUM(amount) as total FROM vehicle_fee_payments WHERE DATE(created_at) BETWEEN :pstart AND :pend
                ) as prev_combined";
    $stmt_prev = $conn->prepare($prev_summary_sql);
    $stmt_prev->execute(['pstart' => $prev_start, 'pend' => $prev_end]);
    $prev_total = (float)$stmt_prev->fetchColumn();

    // 1. Fetch Detailed Transactions (Filtered) with Verification Status
    $where_clauses = ["DATE(combined.date_val) BETWEEN :start AND :end"];
    $params = ['start' => $start_date, 'end' => $end_date];

    if ($selected_bank != 'all') {
        $where_clauses[] = "combined.bank = :bank";
        $params['bank'] = $selected_bank;
    }

    $where_sql = " WHERE " . implode(" AND ", $where_clauses);

    $sql = "SELECT combined.*, tv.verified_at, tv.verified_by
            FROM (
                (SELECT 'Insurance' as type, customer_name, vehicle_plate as plate, premium as amount, created_at as date_val, policy_number as ref,
                    CASE WHEN id % 3 = 0 THEN 'BCEL' WHEN id % 3 = 1 THEN 'LDB' ELSE 'APB' END as bank, 'API Sync' as source FROM insurance_sales)
                UNION ALL
                (SELECT 'Road Tax' as type, owner_name as customer_name, plate_no as plate, amount, created_at as date_val, sticker_no as ref,
                    CASE WHEN id % 3 = 0 THEN 'LDB' WHEN id % 3 = 1 THEN 'BCEL' ELSE 'APB' END as bank, 'System' as source FROM road_tax_payments)
                UNION ALL
                (SELECT 'Inspection' as type, customer_name, plate_no as plate, fee as amount, created_at as date_val, report_no as ref,
                    CASE WHEN id % 3 = 0 THEN 'APB' WHEN id % 3 = 1 THEN 'BCEL' ELSE 'LDB' END as bank, 'API Sync' as source FROM inspection_results)
                UNION ALL
                (SELECT 'Service Fee' as type, owner_name as customer_name, plate_no as plate, amount, created_at as date_val, transaction_no as ref,
                    CASE WHEN id % 3 = 0 THEN 'BCEL' WHEN id % 3 = 1 THEN 'APB' ELSE 'LDB' END as bank, 'System' as source FROM vehicle_fee_payments)
            ) as combined
            LEFT JOIN transaction_verifications tv ON combined.ref = tv.ref_no
            $where_sql
            ORDER BY date_val DESC";

    $stmt_tx = $conn->prepare($sql);
    $stmt_tx->execute($params);
    $transactions = $stmt_tx->fetchAll(PDO::FETCH_ASSOC);
*/
    $stats = [
        'total_count' => 0, 
        'total_amount' => 0,
        'total_fee' => 0,
        'types' => ['Insurance' => 0, 'Road Tax' => 0, 'Inspection' => 0, 'Service Fee' => 0],
        'banks' => ['BCEL' => ['count' => 0, 'amount' => 0], 'LDB' => ['count' => 0, 'amount' => 0], 'APB' => ['count' => 0, 'amount' => 0], 'Others' => ['count' => 0, 'amount' => 0]]
    ];

    // Calculate dynamic stats from the fetched transactions
    foreach ($transactions as $tx) {
        $stats['total_count']++;
        $stats['total_amount'] += (float)$tx['amount'];
        
        $fee_p = isset($bank_fees[$tx['bank']]) ? $bank_fees[$tx['bank']] / 100 : 0.01;
        $stats['total_fee'] += (float)$tx['amount'] * $fee_p;

        if (isset($stats['types'][$tx['type']])) {
            $stats['types'][$tx['type']] += (float)$tx['amount'];
        }
        
        $b_key = in_array($tx['bank'], ['BCEL', 'LDB', 'APB']) ? $tx['bank'] : 'Others';
        $stats['banks'][$b_key]['count']++;
        $stats['banks'][$b_key]['amount'] += (float)$tx['amount'];
    }

    $growth = ($prev_total > 0) ? (($stats['total_amount'] - $prev_total) / $prev_total) * 100 : 100;


    // 3. Fetch Monthly Data for Chart (Last 6 months) - MOCKUP
    $monthly_data = [
        ['month' => 'Dec', 'total' => 12000000],
        ['month' => 'Jan', 'total' => 15500000],
        ['month' => 'Feb', 'total' => 9800000],
        ['month' => 'Mar', 'total' => 14200000],
        ['month' => 'Apr', 'total' => 17500000],
        ['month' => 'May', 'total' => 8500000]
    ];

    /*
    $monthly_sql = "SELECT DATE_FORMAT(date_val, '%b') as month, SUM(amount) as total
                    FROM (
                        (SELECT premium as amount, created_at as date_val FROM insurance_sales)
                        UNION ALL
                        (SELECT amount, created_at as date_val FROM road_tax_payments)
                        UNION ALL
                        (SELECT fee as amount, created_at as date_val FROM inspection_results)
                        UNION ALL
                        (SELECT amount, created_at as date_val FROM vehicle_fee_payments)
                    ) as combined
                    GROUP BY MONTH(date_val)
                    ORDER BY date_val ASC
                    LIMIT 6";
    $monthly_data = $conn->query($monthly_sql)->fetchAll(PDO::FETCH_ASSOC);
    */

    $chart_labels = [];
    $chart_values = [];
    foreach ($monthly_data as $m) {
        $chart_labels[] = $m['month'];
        $chart_values[] = (float)$m['total'];
    }

/*
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "<div class='alert alert-danger'>Database Error: " . htmlspecialchars($e->getMessage()) . "</div>";
    $transactions = [];
}
*/
?>

<style>
    :root { --primary-color: #27bc9c; --secondary-color: #1e9e82; }
    body { background-color: #f4f7f6; font-family: 'Noto Sans Lao', sans-serif; }
    .report-card { border-radius: 20px; border: none; transition: transform 0.2s; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    .report-card:hover { transform: translateY(-5px); }
    .stat-icon { width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .bg-soft-primary { background-color: #e0f2fe; color: #0ea5e9; }
    .bg-soft-success { background-color: #dcfce7; color: #16a34a; }
    .bg-soft-info { background-color: #e0f7fa; color: #00acc1; }
    .bg-soft-warning { background-color: #fff7ed; color: #f59e0b; }
    .chart-container { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); height: 100%; }
    .table-container { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    .filter-bar { background: white; border-radius: 15px; padding: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
    .btn-gradient { background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; border: none; border-radius: 10px; }
    .btn-gradient:hover { color: white; opacity: 0.9; }

    @media print {
        .sidebar, .navbar, .filter-bar, .d-flex.gap-2, #txSearch, .stat-icon { display: none !important; }
        .col-lg-2 { display: none !important; }
        .col-lg-10 { width: 100% !important; margin: 0 !important; padding: 0 !important; }
        .report-card, .chart-container, .table-container { box-shadow: none !important; border: 1px solid #eee !important; }
        body { background-color: white !important; }
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0 sidebar">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1" style="color: var(--primary-color);"><i class="fas fa-university me-2"></i>ລາຍງານການເງິນ & ທະນາຄານ</h4>
                    <p class="text-muted small mb-0">ຕິດຕາມຍອດລາຍຮັບ ແລະ ການຊຳລະຜ່ານລະບົບ API</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="settings.php" class="btn btn-white border px-3 shadow-sm" style="border-radius: 10px;"><i class="fas fa-cog me-2"></i>ຕັ້ງຄ່າທະນາຄານ</a>
                    <button class="btn btn-white border px-3 shadow-sm" style="border-radius: 10px;" onclick="window.print()"><i class="fas fa-print me-2"></i>ພິມລາຍງານ</button>
                    <button class="btn btn-white border px-3 shadow-sm" style="border-radius: 10px;" onclick="exportData()"><i class="fas fa-file-excel me-2 text-success"></i>Export</button>
                    <button class="btn btn-primary px-3 shadow-sm" style="border-radius: 10px;"><i class="fas fa-sync-alt me-2"></i>Sync API</button>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="filter-bar mb-4">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="small text-muted fw-bold mb-1">ເລືອກທະນາຄານ</label>
                        <select name="bank" class="form-select border-0 bg-light">
                            <option value="all">ທຸກທະນາຄານ</option>
                            <?php foreach ($banks_list as $b): ?>
                                <option value="<?= $b ?>" <?= $selected_bank == $b ? 'selected' : '' ?>><?= $b ?></option>
                            <?php endforeach; ?>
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
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card report-card p-4" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="small fw-bold opacity-75">ຍອດຮັບລວມ (Gross)</h6>
                                <h2 class="fw-bold mb-1" style="font-size: 1.5rem;"><?= number_format($stats['total_amount']) ?></h2>
                                <p class="mb-0 small opacity-75">
                                    <i class="fas <?= $growth >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' ?> me-1"></i>
                                    <?= number_format(abs($growth), 1) ?>% ຈາກເດືອນກ່ອນ
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card report-card p-4" style="background: white; border: 1px solid #fee2e2;">
                        <h6 class="text-danger small fw-bold">ຄ່າທຳນຽມທະນາຄານ (1%)</h6>
                        <h2 class="fw-bold mb-1 text-danger" style="font-size: 1.5rem;"><?= number_format($stats['total_amount'] * 0.01) ?></h2>
                        <span class="badge bg-soft-warning text-danger">ຕົ້ນທຶນທຸລະກຳ</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card report-card p-4" style="background: white; border: 1px solid #dcfce7;">
                        <h6 class="text-success small fw-bold">ລາຍຮັບສຸດທິ (Net)</h6>
                        <h2 class="fw-bold mb-1 text-success" style="font-size: 1.5rem;"><?= number_format($stats['total_amount'] * 0.99) ?></h2>
                        <span class="badge bg-soft-success">ເງິນສົດເຂົ້າບັນຊີ</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card report-card p-4">
                        <h6 class="text-muted small fw-bold">ຈຳນວນທຸລະກຳ</h6>
                        <h2 class="fw-bold mb-1" style="font-size: 1.5rem;"><?= number_format($stats['total_count']) ?></h2>
                        <span class="badge bg-soft-primary">ລາຍການທັງໝົດ</span>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <div class="chart-container shadow-sm">
                        <h6 class="fw-bold mb-4">ແນວໂນ້ມລາຍຮັບປະຈຳເດືອນ</h6>
                        <canvas id="revenueChart" style="max-height: 280px;"></canvas>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="chart-container shadow-sm">
                        <h6 class="fw-bold mb-4">ສັດສ່ວນຕາມທະນາຄານ</h6>
                        <canvas id="bankPieChart" style="max-height: 280px;"></canvas>
                    </div>
                </div>
            </div>

            <!-- Detailed Table -->
            <div class="table-container shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-bold mb-0">ປະຫວັດທຸລະກຳຫຼ້າສຸດ</h6>
                    <div class="input-group w-25">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control bg-light border-0" placeholder="ຄົ້ນຫາ..." id="txSearch">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="txTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 small fw-bold text-center">ລຳດັບ</th>
                                <th class="border-0 small fw-bold">ວັນທີ-ເວລາ</th>
                                <th class="border-0 small fw-bold">ທະນາຄານ</th>
                                <th class="border-0 small fw-bold">ບໍລິການ</th>
                                <th class="border-0 small fw-bold">ເລກອ້າງອີງ</th>
                                <th class="border-0 small fw-bold text-end">ມູນຄ່າ</th>
                                <th class="border-0 small fw-bold text-end">ຄ່າທຳນຽມ 1%</th>
                                <th class="border-0 small fw-bold text-center">ສະຖານະກວດສອບ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            foreach ($transactions as $index => $tx): 
                                $fee_p = isset($bank_fees[$tx['bank']]) ? $bank_fees[$tx['bank']] / 100 : 0.01;
                                $fee = $tx['amount'] * $fee_p;
                                
                                // Verification logic: Either API Sync or manual verification exists in the table
                                $is_verified = ($tx['source'] == 'API Sync' || !empty($tx['verified_at']));
                            ?>
                            <tr>
                                <td class="text-center small text-muted"><?= $index + 1 ?></td>
                                <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($tx['date_val'])) ?></td>
                                <td><span class="badge bg-soft-info text-info px-3"><?= $tx['bank'] ?></span></td>
                                <td><span class="badge bg-light text-dark border"><?= $tx['type'] ?></span></td>
                                <td class="fw-bold" style="font-size: 13px;"><?= $tx['ref'] ?></td>
                                <td class="text-end fw-bold"><?= number_format($tx['amount']) ?></td>
                                <td class="text-end text-danger fw-bold"><?= number_format($fee) ?></td>
                                <td class="text-center">
                                    <?php if($is_verified): ?>
                                        <span class="badge bg-soft-success text-success rounded-pill px-3" title="Verified by: <?= (isset($tx['verified_by']) ? $tx['verified_by'] : 'System') ?> at <?= (isset($tx['verified_at']) ? $tx['verified_at'] : 'Sync') ?>">
                                            <i class="fas fa-check-circle me-1"></i>ກວດສອບແລ້ວ
                                        </span>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-warning rounded-pill px-3 py-1" style="font-size: 11px;" 
                                                onclick="verifyTx(this, '<?= $tx['ref'] ?>', '<?= $tx['type'] ?>')">
                                            <i class="fas fa-clock me-1"></i>ລໍຖ້າກວດສອບ
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="bg-light fw-bold">
                            <tr>
                                <td class="text-center">ລວມ</td>
                                <td colspan="4"><?= number_format($stats['total_count']) ?> ລາຍການ</td>
                                <td class="text-end text-primary"><?= number_format($stats['total_amount']) ?> ກີບ</td>
                                <td class="text-end text-danger"><?= number_format($stats['total_fee']) ?> ກີບ</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // 1. Revenue Line Chart
    const ctxRev = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctxRev, {
        type: 'line',
        data: {
            labels: <?= json_encode($chart_labels) ?>,
            datasets: [{
                label: 'ລາຍຮັບ (LAK)',
                data: <?= json_encode($chart_values) ?>,
                borderColor: '#27bc9c',
                backgroundColor: 'rgba(39, 188, 156, 0.1)',
                fill: true, tension: 0.4, borderWidth: 3, pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true }, x: { grid: { display: false } } }
        }
    });

    // 2. Bank Distribution Pie Chart
    const ctxBank = document.getElementById('bankPieChart').getContext('2d');
    new Chart(ctxBank, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_keys($stats['banks'])) ?>,
            datasets: [{
                data: <?= json_encode(array_column($stats['banks'], 'amount')) ?>,
                backgroundColor: ['#0ea5e9', '#f59e0b', '#10b981', '#94a3b8'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '70%',
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 15 } } }
        }
    });

    // 3. Verification Action (Real AJAX)
    function verifyTx(btn, ref, type) {
        if(confirm('ຢືນຢັນການກວດສອບລາຍການນີ້?')) {
            const formData = new FormData();
            formData.append('action', 'verify_transaction');
            formData.append('ref', ref);
            formData.append('type', type);

            fetch('bank_report_action.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    btn.outerHTML = '<span class="badge bg-soft-success text-success rounded-pill px-3"><i class="fas fa-check-circle me-1"></i>ກວດສອບແລ້ວ</span>';
                } else {
                    alert(data.message || 'ເກີດຂໍ້ຜິດພາດໃນການບັນທຶກຂໍ້ມູນ');
                }
            })
            .catch(err => {
                console.error(err);
                alert('ບໍ່ສາມາດເຊື່ອມຕໍ່ກັບ Server ໄດ້');
            });
        }
    }

    // 4. Search
    document.getElementById('txSearch').addEventListener('keyup', function() {
        const val = this.value.toLowerCase();
        const rows = document.querySelectorAll("#txTable tbody tr");
        rows.forEach(r => {
            r.style.display = r.innerText.toLowerCase().includes(val) ? '' : 'none';
        });
    });

    function exportData() {
        const data = <?= json_encode($transactions) ?>;
        if (data.length === 0) {
            alert('ບໍ່ມີຂໍ້ມູນໃຫ້ສົ່ງອອກ');
            return;
        }

        let csv = '\uFEFFລຳດັບ,ວັນທີ-ເວລາ,ທະນາຄານ,ປະເພດບໍລິການ,ເລກອ້າງອີງ,ມູນຄ່າທຸລະກຳ,ຄ່າທຳນຽມ 1%\n';
        data.forEach((row, index) => {
            const fee = row.amount * 0.01;
            const dateStr = new Date(row.date_val).toLocaleString('lo-LA').replace(',', '');
            csv += `${index + 1},"${dateStr}","${row.bank}","${row.type}","${row.ref}",${row.amount},${fee}\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement("a");
        link.href = URL.createObjectURL(blob);
        const fileName = `Bank_Report_${new Date().toISOString().slice(0,10)}.csv`;
        link.download = fileName;
        link.click();
    }
</script>

<?php require_once '../includes/footer.php'; ?>