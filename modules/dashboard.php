<?php
require_once '../config/db.php';

// ป้องกัน Cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

$page_title = 'Master Dashboard - MotoGate';

// ============================================
// Master Data Fetching Logic (Unified reports)
// ============================================

// --- Helper for DB checks ---
function TableExistsLocal($conn, $tableName) {
    try {
        $stmt = $conn->query("SHOW TABLES LIKE '$tableName'");
        return ($stmt->rowCount() > 0);
    } catch (PDOException $e) { return false; }
}

// Stats & Data Containers
$stats = [];
$sector_summary = [];
$revenue_trend = [];
$chat_analytics = [];
$recent_activities = [];

// --- MOCK DATA FOR MASTER OVERVIEW ---
// (Gracefully switch to real queries when tables are detected)

$total_revenue = 4250000000; // 4.25B Kip
$total_transactions = 8940;
$total_customers = 2450;
$unread_chats = 12;

$stats = [
    ['title' => 'ລາຍຮັບລວມທັງໝົດ', 'value' => number_format($total_revenue) . ' ₭', 'icon' => 'wallet', 'color' => 'success', 'trend' => '+18.5%', 'trend_up' => true, 'compare_label' => 'ທຽບກັບເດືອນແລ້ວ', 'link' => '#'],
    ['title' => 'ທຸລະກຳທັງໝົດ', 'value' => number_format($total_transactions), 'icon' => 'exchange-alt', 'color' => 'primary', 'trend' => '+12.3%', 'trend_up' => true, 'compare_label' => 'ທຽບກັບເດືອນແລ້ວ', 'link' => '#'],
    ['title' => 'ລູກຄ້າທັງໝົດ', 'value' => number_format($total_customers), 'icon' => 'users', 'color' => 'info', 'trend' => '+5.2%', 'trend_up' => true, 'compare_label' => 'ທຽບກັບເດືອນແລ້ວ', 'link' => 'customers.php'],
    ['title' => 'ແຊັດທີ່ຍັງບໍ່ອ່ານ', 'value' => $unread_chats, 'icon' => 'comments', 'color' => 'warning', 'trend' => 'ມາໃໝ່', 'trend_up' => true, 'compare_label' => 'ຕ້ອງການການຕອບຮັບ', 'link' => 'chat_list.php'],
];

// Product Sector Performance
$sector_summary = [
    ['name' => 'ປະກັນໄພ (Insurance)', 'revenue' => 1850000000, 'count' => 1240, 'color' => '#3498db', 'link' => 'dashboard_insurance.php', 'icon' => 'shield-alt'],
    ['name' => 'ເສຍຄ່າທາງ (Road Tax)', 'revenue' => 950000000, 'count' => 2850, 'color' => '#27bc9c', 'link' => 'dashboard_road_tax.php', 'icon' => 'road'],
    ['name' => 'ກວດເຕັກນິກ (Inspection)', 'revenue' => 650000000, 'count' => 1730, 'color' => '#f1c40f', 'link' => 'dashboard_inspection.php', 'icon' => 'tools'],
    ['name' => 'ຄ່າທຳນຽມລົດ (Vehicle Fee)', 'revenue' => 800000000, 'count' => 3120, 'color' => '#e67e22', 'link' => '#', 'icon' => 'file-invoice-dollar'],
];

// Revenue Trend (Combined)
$revenue_trend = [
    'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
    'data' => [450000000, 520000000, 480000000, 610000000, 750000000, 820000000]
];

// Chat Analytics
$chat_analytics = [
    'avg_response' => '4.2 ນາທີ',
    'satisfaction' => '98.5%',
    'peak_hour' => '10:00 - 11:00',
    'status_data' => [12, 45, 120] // Pending, Open, Closed
];

// Recent System Activities
$recent_activities = [
    ['sector' => 'Insurance', 'desc' => 'ຂາຍກົມມະທັນໃໝ່ #POL-2024-001', 'amount' => 2500000, 'time' => '5 ນາທີກ່ອນ', 'status' => 'success'],
    ['sector' => 'Road Tax', 'desc' => 'ຊຳລະຄ່າທາງ ກນ 1234', 'amount' => 50000, 'time' => '15 ນາທີກ່ອນ', 'status' => 'success'],
    ['sector' => 'Chat', 'desc' => 'ມີຂໍ້ຄວາມໃໝ່ຈາກລູກຄ້າ ສົມສີ', 'amount' => 0, 'time' => '20 ນາທີກ່ອນ', 'status' => 'warning'],
    ['sector' => 'Inspection', 'desc' => 'ຢືນຢັນການນັດໝາຍ ສູນຫຼັກ 20', 'amount' => 0, 'time' => '45 ນາທີກ່ອນ', 'status' => 'info'],
];

include '../includes/header.php';
include '../includes/navbar.php';
?>

<style>
    :root { 
        --primary-color: #27bc9c; 
        --secondary-color: #1e9e82;
        --bg-light: #f8fafc;
    }
    body { background-color: var(--bg-light); font-family: 'Noto Sans Lao', sans-serif; }
    
    .dashboard-container { padding: 1.5rem; }
    
    /* Stats Cards */
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    .stat-icon {
        width: 54px;
        height: 54px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .stat-value { font-size: 1.6rem; font-weight: 700; color: #1e293b; margin: 0.25rem 0; }
    .stat-label { color: #64748b; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
    .stat-trend { font-size: 0.75rem; font-weight: 700; }

    /* Chart Cards */
    .chart-card {
        background: white;
        border-radius: 24px;
        border: 1px solid #e2e8f0;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
    .chart-title { font-size: 1rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; margin: 0; }
    .chart-title i { color: var(--primary-color); margin-right: 0.75rem; }

    /* Sector Navigation Grid */
    .sector-nav-card {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        display: block;
        transition: all 0.2s;
        height: 100%;
    }
    .sector-nav-card:hover { background: #f0fdfa; border-color: var(--primary-color); transform: scale(1.02); }
    
    /* Activity Stream */
    .activity-item {
        padding: 1.25rem 0;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: flex-start;
    }
    .activity-item:last-child { border-bottom: none; }
    .activity-dot { width: 10px; height: 10px; border-radius: 50%; margin-top: 6px; margin-right: 1rem; flex-shrink: 0; }
    
    .bg-success-light { background-color: #dcfce7; color: #16a34a; }
    .bg-primary-light { background-color: #dbeafe; color: #2563eb; }
    .bg-info-light { background-color: #cffafe; color: #0891b2; }
    .bg-warning-light { background-color: #fef9c3; color: #ca8a04; }
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0 shadow-sm bg-white" style="min-height: 100vh;">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-10 dashboard-container">
            <!-- Global Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1">Master Dashboard</h3>
                    <p class="text-muted small mb-0">ສູນລວມການບໍລິຫານຈັດການທຸກລະບົບຂອງ MotoGate</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-white border shadow-sm px-3" onclick="window.location.reload()">
                        <i class="fas fa-sync-alt me-2"></i>ຣີເຟຣຊ
                    </button>
                    <a href="global_dashboard.php" class="btn btn-dark shadow-sm px-4">
                        <i class="fas fa-globe me-2"></i>ພາບລວມທົ່ວປະເທດ
                    </a>
                </div>
            </div>

            <!-- Top KPIs -->
            <div class="row g-4 mb-4">
                <?php foreach($stats as $stat): ?>
                <div class="col-md-3">
                    <a href="<?= $stat['link'] ?>" class="text-decoration-none">
                        <div class="stat-card">
                            <div>
                                <div class="stat-label text-truncate"><?= $stat['title'] ?></div>
                                <div class="stat-value"><?= $stat['value'] ?></div>
                                <div class="stat-trend <?= $stat['trend_up'] ? 'text-success' : 'text-danger' ?> small fw-bold">
                                    <?= $stat['trend'] ?> <i class="fas fa-caret-<?= $stat['trend_up'] ? 'up' : 'down' ?> me-1"></i>
                                    <span class="text-muted fw-normal" style="font-size: 0.7rem;"><?= $stat['compare_label'] ?></span>
                                </div>
                            </div>
                            <div class="stat-icon bg-<?= $stat['color'] ?>-light">
                                <i class="fas fa-<?= $stat['icon'] ?>"></i>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Product Sectors Overview -->
            <div class="row g-4 mb-4">
                <?php foreach($sector_summary as $sector): ?>
                <div class="col-md-3">
                    <a href="<?= $sector['link'] ?>" class="sector-nav-card">
                        <div class="d-flex align-items-center mb-3">
                            <div class="stat-icon bg-light text-dark rounded-circle me-3" style="width: 45px; height: 45px; font-size: 1.1rem;">
                                <i class="fas fa-<?= $sector['icon'] ?>"></i>
                            </div>
                            <h6 class="fw-bold mb-0"><?= $sector['name'] ?></h6>
                        </div>
                        <div class="row align-items-end">
                            <div class="col-7">
                                <div class="text-muted small mb-1">ລາຍຮັບລວມ</div>
                                <h5 class="fw-bold mb-0 text-success"><?= number_format($sector['revenue']) ?> ₭</h5>
                            </div>
                            <div class="col-5 text-end">
                                <div class="text-muted small mb-1">ຈຳນວນ</div>
                                <div class="fw-bold"><?= number_format($sector['count']) ?> ລາຍການ</div>
                            </div>
                        </div>
                        <div class="progress mt-3" style="height: 6px; border-radius: 10px;">
                            <div class="progress-bar" style="width: <?= ($sector['revenue'] / 1850000000) * 100 ?>%; background-color: <?= $sector['color'] ?>;"></div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="row">
                <!-- Trend & Chat Row -->
                <div class="col-lg-8">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h6 class="chart-title"><i class="fas fa-chart-line"></i>ແນວໂນ້ມການເຕີບໂຕລາຍຮັບ (6 ເດືອນ)</h6>
                            <a href="#" class="small text-decoration-none">ເບິ່ງລາຍລະອຽດ</a>
                        </div>
                        <div style="height: 350px;">
                            <canvas id="masterRevenueChart"></canvas>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="chart-card" style="height: calc(100% - 1.5rem);">
                                <div class="chart-header">
                                    <h6 class="chart-title"><i class="fas fa-comments"></i>ປະສິດທິພາບການແຊັດ</h6>
                                </div>
                                <div class="p-2">
                                    <div class="d-flex justify-content-between mb-3 p-3 bg-light rounded-4">
                                        <div class="text-center">
                                            <div class="small text-muted mb-1">ເວລາຕອບສະເລ່ຍ</div>
                                            <div class="fw-bold text-primary"><?= $chat_analytics['avg_response'] ?></div>
                                        </div>
                                        <div class="text-center border-start border-end px-4">
                                            <div class="small text-muted mb-1">ຄວາມເພິ່ງພໍໃຈ</div>
                                            <div class="fw-bold text-success"><?= $chat_analytics['satisfaction'] ?></div>
                                        </div>
                                        <div class="text-center">
                                            <div class="small text-muted mb-1">ຊ່ວງເວລາ Peak</div>
                                            <div class="fw-bold text-warning"><?= $chat_analytics['peak_hour'] ?></div>
                                        </div>
                                    </div>
                                    <div style="height: 180px;">
                                        <canvas id="chatStatusPie"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="chart-card" style="height: calc(100% - 1.5rem);">
                                <div class="chart-header">
                                    <h6 class="chart-title"><i class="fas fa-history"></i>ກິດຈະກຳລ່າສຸດ</h6>
                                </div>
                                <div class="activity-stream">
                                    <?php foreach($recent_activities as $act): ?>
                                    <div class="activity-item">
                                        <div class="activity-dot bg-<?= $act['status'] ?>"></div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between">
                                                <span class="small fw-bold"><?= $act['desc'] ?></span>
                                                <span class="small text-success fw-bold"><?= $act['amount'] > 0 ? '+'.number_format($act['amount']).' ₭' : '' ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between mt-1">
                                                <span class="text-muted" style="font-size: 0.7rem;"><?= $act['sector'] ?></span>
                                                <span class="text-muted" style="font-size: 0.7rem;"><?= $act['time'] ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar (Customers & Quick Links) -->
                <div class="col-lg-4">
                    <div class="chart-card">
                        <div class="chart-header">
                            <h6 class="chart-title"><i class="fas fa-users"></i>ສະຖິຕິລູກຄ້າໃໝ່</h6>
                        </div>
                        <div style="height: 250px;">
                            <canvas id="customerGrowthChart"></canvas>
                        </div>
                        <div class="text-center mt-3">
                            <h4 class="fw-bold mb-0">+245</h4>
                            <p class="text-muted small">ລູກຄ້າໃໝ່ໃນເດືອນນີ້</p>
                        </div>
                    </div>

                    <div class="chart-card">
                        <div class="chart-header">
                            <h6 class="chart-title"><i class="fas fa-link"></i>ລິ້ງດ່ວນ (Quick Access)</h6>
                        </div>
                        <div class="list-group list-group-flush">
                            <a href="insurance_sales_report.php" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-file-invoice text-primary me-2"></i> ລາຍງານການຂາຍປະກັນໄພ</div>
                                <i class="fas fa-chevron-right small text-muted"></i>
                            </a>
                            <a href="road_tax_report.php" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-road text-success me-2"></i> ລາຍງານເສຍຄ່າທາງ</div>
                                <i class="fas fa-chevron-right small text-muted"></i>
                            </a>
                            <a href="inspection_sale_reports.php" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-tools text-warning me-2"></i> ລາຍງານການກວດເຕັກນິກ</div>
                                <i class="fas fa-chevron-right small text-muted"></i>
                            </a>
                            <a href="feedback_report.php" class="list-group-item list-group-item-action border-0 px-0 d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-comment-alt text-info me-2"></i> ລາຍງານ Feedback ລູກຄ້າ</div>
                                <i class="fas fa-chevron-right small text-muted"></i>
                            </a>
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
    // 1. Master Revenue Trend
    new Chart(document.getElementById('masterRevenueChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: <?= json_encode($revenue_trend['labels']) ?>,
            datasets: [{
                label: 'ລາຍຮັບ (ກີບ)',
                data: <?= json_encode($revenue_trend['data']) ?>,
                borderColor: '#27bc9c',
                backgroundColor: 'rgba(39, 188, 156, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#27bc9c',
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { callback: v => (v / 1000000) + 'M' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Chat Status Pie
    new Chart(document.getElementById('chatStatusPie').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['ລໍຖ້າ', 'ກຳລັງເປີດ', 'ປິດແລ້ວ'],
            datasets: [{
                data: <?= json_encode($chat_analytics['status_data']) ?>,
                backgroundColor: ['#f59e0b', '#3498db', '#10b981'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: { legend: { position: 'right', labels: { usePointStyle: true, font: { size: 10 } } } }
        }
    });

    // 3. Customer Growth Chart
    new Chart(document.getElementById('customerGrowthChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['M1', 'M2', 'M3', 'M4', 'M5', 'M6'],
            datasets: [{
                label: 'ລູກຄ້າໃໝ່',
                data: [120, 150, 180, 210, 230, 245],
                backgroundColor: '#27bc9c',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { display: false },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
