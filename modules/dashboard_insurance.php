<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

$page_title = 'Insurance Dashboard - MotoGate';

// Set timezone
date_default_timezone_set('Asia/Vientiane');

// ============================================
// Data Fetching Logic (with Fallback Mock Data)
// ============================================

$stats = [];
$recent_sales = [];
$sales_trend_data = [];
$company_market_share = [];

// --- ປິດການເຊັກຂໍ້ມູນແທ້ ແລະ ບັງຄັບໃຫ້ໃຊ້ Mock Data 100% ---
$has_real_data = false; 

// try {
//     $stmt = $conn->query("SHOW TABLES LIKE 'insurance_sales'");
//     $has_real_data = ($stmt->rowCount() > 0);
// } catch (PDOException $e) {
//     $has_real_data = false;
// }

if ($has_real_data) {
    // 1. Fetch Stats
    $stmt = $conn->query("SELECT 
        COUNT(*) as total_policies, 
        SUM(premium) as total_premium, 
        SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_policies 
        FROM insurance_sales");
    $db_stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $total_policies = $db_stats['total_policies'] ?: 0;
    $total_premium = $db_stats['total_premium'] ?: 0;
    $active_policies = $db_stats['active_policies'] ?: 0;
    $avg_premium = $total_policies > 0 ? $total_premium / $total_policies : 0;

    $stats = [
        ['title' => 'ກົມມະທັນທັງໝົດ', 'value' => number_format($total_policies, 0, ',', '.'), 'icon' => 'file-contract', 'color' => 'primary', 'trend' => ''],
        ['title' => 'ເບ້ຍປະກັນລວມ', 'value' => number_format($total_premium, 0, ',', '.') . ' ₭', 'icon' => 'coins', 'color' => 'success', 'trend' => ''],
        ['title' => 'ທີ່ມີຜົນຄຸ້ມຄອງ', 'value' => number_format($active_policies, 0, ',', '.'), 'icon' => 'check-circle', 'color' => 'info', 'trend' => ''],
        ['title' => 'ສະເລ່ຍຕໍ່ກົມມະທັນ', 'value' => number_format($avg_premium, 0, ',', '.') . ' ₭', 'icon' => 'calculator', 'color' => 'warning', 'trend' => ''],
    ];

    // 2. Recent Sales
    $stmt = $conn->query("SELECT s.policy_number as policy, s.customer_name as customer, c.name as company, s.premium, s.start_date as date, s.status 
                          FROM insurance_sales s 
                          LEFT JOIN insurance_companies c ON s.company_id = c.id 
                          ORDER BY s.created_at DESC 
                          LIMIT 5");
    $recent_sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($recent_sales as &$sale) {
        $sale['date'] = date('d/m/Y', strtotime($sale['date']));
    }

    // 3. Sales Trend (Last 6 Months)
    $stmt = $conn->query("SELECT DATE_FORMAT(start_date, '%Y-%m') as month, SUM(premium) as revenue 
                          FROM insurance_sales 
                          WHERE start_date >= DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 5 MONTH) 
                          GROUP BY month 
                          ORDER BY month ASC");
    $db_trend = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    $sales_trend_data = ['labels' => [], 'revenue' => []];
    for ($i = 5; $i >= 0; $i--) {
        $month = date('Y-m', strtotime("-$i months"));
        $label = date('M', strtotime("-$i months"));
        $sales_trend_data['labels'][] = $label;
        $sales_trend_data['revenue'][] = (float)(isset($db_trend[$month]) ? $db_trend[$month] : 0);
    }

    // 4. Company Market Share
    $stmt = $conn->query("SELECT c.name, SUM(s.premium) as revenue 
                          FROM insurance_sales s 
                          JOIN insurance_companies c ON s.company_id = c.id 
                          GROUP BY s.company_id 
                          ORDER BY revenue DESC");
    $market_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $colors = ['#27bc9c', '#3498db', '#f1c40f', '#e74c3c', '#9b59b6', '#34495e'];
    $company_market_share = [];
    foreach($market_results as $index => $row) {
        $company_market_share[] = [
            'name' => $row['name'],
            'revenue' => (float)$row['revenue'],
            'color' => $colors[$index % count($colors)]
        ];
    }
} else {
    // =========================================================
    // --- ລະບົບຈະແລ່ນມາເຮັດວຽກຢູ່ບລັອກ MOCK DATA ນີ້ຕະຫຼອດໄປ ---
    // =========================================================
    $total_policies = 845;
    $total_premium = 2150000000; // 2.15B Kip
    $active_policies = 790;
    $avg_premium = $total_policies > 0 ? $total_premium / $total_policies : 0;

    $stats = [
        ['title' => 'ກົມມະທັນທັງໝົດ', 'value' => number_format($total_policies, 0, ',', '.'), 'icon' => 'file-contract', 'color' => 'primary', 'trend' => '+15%'],
        ['title' => 'ເບ້ຍປະກັນລວມ', 'value' => number_format($total_premium, 0, ',', '.') . ' ₭', 'icon' => 'coins', 'color' => 'success', 'trend' => '+22%'],
        ['title' => 'ທີ່ມີຜົນຄຸ້ມຄອງ', 'value' => number_format($active_policies, 0, ',', '.'), 'icon' => 'check-circle', 'color' => 'info', 'trend' => '93.5%'],
        ['title' => 'ສະເລ່ຍຕໍ່ກົມມະທັນ', 'value' => number_format($avg_premium, 0, ',', '.') . ' ₭', 'icon' => 'calculator', 'color' => 'warning', 'trend' => '+5%'],
    ];

    // ຂໍ້ມູນຈຳລອງ ທຸລະກຳການຂາຍລ່າສຸດ (ຄົບ 4 ບໍລິສັດ)
    $recent_sales = [
        ['policy' => 'POL-2026-0519', 'customer' => 'ສົມສີ ວົງສາລະວົງ', 'company' => 'Lao-Viet Insurance', 'premium' => 2500000, 'date' => '19/05/2026', 'status' => 'active'],
        ['policy' => 'POL-2026-0518', 'customer' => 'ທ້າວ ສົມພອນ ແກ້ວມະນີ', 'company' => 'Allianz Insurance', 'premium' => 2500000, 'date' => '18/05/2026', 'status' => 'active'],
        ['policy' => 'POL-2026-0517', 'customer' => 'ນາງ ບຸນທຸງ ສິນຸດ', 'company' => 'Lanexang Assurance', 'premium' => 3200000, 'date' => '17/05/2026', 'status' => 'active'],
        ['policy' => 'POL-2026-0516', 'customer' => 'ທ້າວ ໄວລິດ ພົນສີ', 'company' => 'Tokio Marine', 'premium' => 1800000, 'date' => '16/05/2026', 'status' => 'active'],
        ['policy' => 'POL-2026-0515', 'customer' => 'ນາງ ສົມສີ ຄົມສີ', 'company' => 'Allianz Insurance', 'premium' => 4500000, 'date' => '15/05/2026', 'status' => 'active'],
        ['policy' => 'POL-2026-0514', 'customer' => 'ທ້າວ ບຸນສັດ ແເສນສີ', 'company' => 'Lao-Viet Insurance', 'premium' => 2800000, 'date' => '14/05/2026', 'status' => 'active'],
    ];

    // ຂໍ້ມູນຈຳລອງ ແນວໂນ້ມຍອດຂາຍ 6 ເດືອນ (Jan - Jun)
    $sales_trend_data = [
        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        'revenue' => [250000000, 310000000, 280000000, 350000000, 420000000, 540000000]
    ];

    // ຂໍ້ມູນຈຳລອງ ສ່ວນແບ່ງການຕະຫຼາດຂອງແຕ່ລະບໍລິສັດ (ກຳນົດສີໃຫ້ແຍກກັນຊັດເຈນ)
    $company_market_share = [
        ['name' => 'Lanexang Assurance', 'revenue' => 650000000, 'color' => '#27bc9c'],
        ['name' => 'Lao-Viet Insurance', 'revenue' => 530000000, 'color' => '#e74c3c'],
        ['name' => 'Allianz Insurance', 'revenue' => 700000000, 'color' => '#3498db'],
        ['name' => 'Tokio Marine', 'revenue' => 270000000, 'color' => '#f1c40f'],
    ];
}
?>

<style>
    :root { 
        --primary-color: #27bc9c; 
        --secondary-color: #1e9e82;
        --bg-light: #f8fafc;
    }
    body { background-color: var(--bg-light); font-family: 'Noto Sans Lao', sans-serif; }
    .dashboard-container { padding: 1.5rem; }
    
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        height: 100%;
    }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 1rem;
    }
    .stat-value { font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem; }
    .stat-label { color: #64748b; font-size: 0.875rem; font-weight: 500; }
    .stat-trend { font-size: 0.75rem; font-weight: 600; margin-left: 0.5rem; }

    .chart-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .chart-title { font-size: 1rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; display: flex; align-items: center; }
    .chart-title i { color: var(--primary-color); margin-right: 0.75rem; }

    .data-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        height: 100%;
    }
    .data-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
    .data-title { font-weight: 700; color: #1e293b; margin: 0; }

    .badge-soft-success { background-color: #dcfce7; color: #16a34a; }
    .badge-soft-primary { background-color: #dbeafe; color: #2563eb; }

    .bg-success-light { background-color: #dcfce7; color: #16a34a; }
    .bg-primary-light { background-color: #dbeafe; color: #2563eb; }
    .bg-info-light { background-color: #cffafe; color: #0891b2; }
    .bg-warning-light { background-color: #fef9c3; color: #ca8a04; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0 shadow-sm bg-white" style="min-height: 100vh;">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 dashboard-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1" style="color: var(--primary-color);">
                        <i class="fas fa-shield-alt me-2"></i>Insurance Dashboard (Demo Mode)
                    </h4>
                    <p class="text-muted small mb-0">ສະຖິຕິການຂາຍປະກັນໄພ ແລະ ພາບລວມຕະຫຼາດ (ໂໝດຂໍ້ມູນຈຳລອງ)</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-white border shadow-sm px-3" onclick="window.location.reload()">
                        <i class="fas fa-sync-alt me-2"></i>ຣີເຟຣຊ
                    </button>
                    <a href="insurance_sales_report.php" class="btn btn-primary shadow-sm px-4" style="background: var(--primary-color); border: none;">
                        <i class="fas fa-file-invoice-dollar me-2"></i>ເບິ່ງລາຍງານ
                    </a>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <?php foreach($stats as $stat): ?>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-<?= $stat['color'] ?>-light">
                            <i class="fas fa-<?= $stat['icon'] ?>"></i>
                        </div>
                        <div class="stat-value"><?= $stat['value'] ?></div>
                        <div class="d-flex align-items-center">
                            <span class="stat-label"><?= $stat['title'] ?></span>
                            <span class="stat-trend text-success" style="margin-left: auto;"><?= $stat['trend'] ?> <i class="fas fa-caret-up"></i></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="chart-card" style="height: 100%;">
                        <div class="chart-title"><i class="fas fa-chart-line"></i>ແນວໂນ້ມຍອດຂາຍ (6 ເດືອນລ່າສຸດ)</div>
                        <div style="height: 320px;">
                            <canvas id="salesTrendChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="chart-card" style="height: 100%;">
                        <div class="chart-title"><i class="fas fa-chart-pie"></i>ສ່ວນແບ່ງຕະຫຼາດ (ຕາມລາຍຮັບ)</div>
                        <div style="height: 320px;">
                            <canvas id="marketShareChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="data-card">
                        <div class="data-header">
                            <h6 class="data-title">ທຸລະກຳການຂາຍລ່າສຸດ</h6>
                            <a href="insurance_sales_report.php" class="small text-decoration-none">ເບິ່ງທັງໝົດ <i class="fas fa-chevron-right ms-1"></i></a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0 small fw-bold px-4 py-3">ເລກກົມມະທັນ</th>
                                        <th class="border-0 small fw-bold py-3">ລູກຄ້າ</th>
                                        <th class="border-0 small fw-bold py-3">ບໍລິສັດ</th>
                                        <th class="border-0 small fw-bold py-3 text-end">ເບ້ຍປະກັນ</th>
                                        <th class="border-0 small fw-bold px-4 py-3 text-end">ວັນທີ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($recent_sales as $sale): ?>
                                    <tr>
                                        <td class="px-4"><span class="fw-bold small"><?= htmlspecialchars($sale['policy']) ?></span></td>
                                        <td><div class="small"><?= htmlspecialchars($sale['customer']) ?></div></td>
                                        <td><span class="badge badge-soft-primary px-3 rounded-pill"><?= htmlspecialchars($sale['company']) ?></span></td>
                                        <td class="text-end fw-bold text-success small"><?= number_format($sale['premium']) ?> ₭</td>
                                        <td class="text-end px-4 small text-muted"><?= $sale['date'] ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="data-card">
                        <div class="data-header">
                            <h6 class="data-title">ສະຫຼຸບຕາມບໍລິສັດ</h6>
                        </div>
                        <div class="p-3">
                            <?php foreach($company_market_share as $company): ?>
                            <div class="d-flex align-items-center mb-3 p-3 rounded" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                                <div class="rounded-circle me-3" style="width: 12px; height: 12px; background: <?= $company['color'] ?>;"></div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="fw-bold small"><?= htmlspecialchars($company['name']) ?></span>
                                        <span class="small text-muted"><?= $total_premium > 0 ? number_format(($company['revenue'] / $total_premium) * 100, 1) : 0 ?>%</span>
                                    </div>
                                    <div class="fw-bold text-dark"><?= number_format($company['revenue']) ?> ₭</div>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Sales Trend Chart
    const trendCtx = document.getElementById('salesTrendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($sales_trend_data['labels']) ?>,
            datasets: [{
                label: 'ລາຍຮັບ (ກີບ)',
                data: <?= json_encode($sales_trend_data['revenue']) ?>,
                borderColor: '#27bc9c',
                backgroundColor: 'rgba(39, 188, 156, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#27bc9c',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: { callback: value => (value / 1000000) + 'M' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Market Share Chart
    const marketCtx = document.getElementById('marketShareChart').getContext('2d');
    new Chart(marketCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($company_market_share, 'name')) ?>,
            datasets: [{
                data: <?= json_encode(array_column($company_market_share, 'revenue')) ?>,
                backgroundColor: <?= json_encode(array_column($company_market_share, 'color')) ?>,
                borderWidth: 4,
                borderColor: '#ffffff',
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, padding: 15, font: { size: 11, family: 'Noto Sans Lao' } }
                }
            }
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>