<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

$page_title = 'Inspection Dashboard - MotoGate';

// Set timezone
date_default_timezone_set('Asia/Vientiane');

// ============================================
// Data Fetching Logic (with Fallback Mock Data)
// ============================================

$stats = [];
$upcoming_list = [];
$inspection_trend_data = [];
$center_distribution = [];
$result_stats = [];

// --- Check for Real Data (Conceptual) ---
$has_real_data = false;
try {
    $stmt = $conn->query("SHOW TABLES LIKE 'inspection_reports'");
    $has_real_data = ($stmt->rowCount() > 0);
} catch (PDOException $e) {
    $has_real_data = false;
}

if ($has_real_data) {
    // REAL DATA LOGIC HERE
} else {
    // --- MOCK DATA FOR DEMO ---
    $total_inspections = 1240;
    $passed_count = 1150;
    $failed_count = 90;
    $total_revenue = 186000000; // 186M Kip
    $upcoming_count = 45;

    $stats = [
        ['title' => 'ການກວດກາທັງໝົດ', 'value' => number_format($total_inspections), 'icon' => 'clipboard-check', 'color' => 'primary', 'trend' => '+12%'],
        ['title' => 'ລາຍຮັບທັງໝົດ', 'value' => number_format($total_revenue) . ' ₭', 'icon' => 'money-bill-wave', 'color' => 'success', 'trend' => '+15%'],
        ['title' => 'ກວດຜ່ານ', 'value' => number_format($passed_count), 'icon' => 'check-circle', 'color' => 'info', 'trend' => '92.7%'],
        ['title' => 'ນັດໝາຍໃໝ່', 'value' => $upcoming_count, 'icon' => 'calendar-alt', 'color' => 'warning', 'trend' => 'ມື້ນີ້'],
    ];

    // Upcoming Inspections (Next few days)
    $upcoming_list = [
        ['plate' => 'ກນ 1234', 'owner' => 'ສອນໄຊ ສຸກກະທຳ', 'date' => date('d/m/Y', strtotime('+1 day')), 'center' => 'ສູນຫຼັກ 20', 'status' => 'pending'],
        ['plate' => 'ກຊ 8888', 'owner' => 'ພອນສະຫວັນ', 'date' => date('d/m/Y', strtotime('+1 day')), 'center' => 'ສູນຫຼັກ 20', 'status' => 'confirmed'],
        ['plate' => 'ປກສ 4567', 'owner' => 'ປ້ອງກັນຄວາມສະຫງົບ', 'date' => date('d/m/Y', strtotime('+2 days')), 'center' => 'ສູນຫຼວງພະບາງ', 'status' => 'pending'],
        ['plate' => 'ກທ 0000', 'owner' => 'ປ້ອງກັນປະເທດ', 'date' => date('d/m/Y', strtotime('+2 days')), 'center' => 'ສູນສະຫວັນນະເຂດ', 'status' => 'confirmed'],
    ];

    // Inspection Trend (Last 6 Months)
    $inspection_trend_data = [
        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        'data' => [180, 210, 195, 240, 280, 310]
    ];

    // Distribution by Center
    $center_distribution = [
        ['name' => 'ສູນຫຼັກ 20', 'count' => 650, 'revenue' => 97500000, 'color' => '#27bc9c'],
        ['name' => 'ສູນຫຼວງພະບາງ', 'count' => 210, 'revenue' => 31500000, 'color' => '#3498db'],
        ['name' => 'ສູນສະຫວັນນະເຂດ', 'count' => 280, 'revenue' => 42000000, 'color' => '#f1c40f'],
        ['name' => 'ສູນປາກເຊ', 'count' => 100, 'revenue' => 15000000, 'color' => '#e74c3c'],
    ];

    // Result Stats
    $result_stats = [
        ['label' => 'ຜ່ານ', 'count' => 1150, 'color' => '#10b981'],
        ['label' => 'ບໍ່ຜ່ານ', 'count' => 90, 'color' => '#ef4444'],
    ];
}

/**
 * Helper for plate colors
 */
function GetPlateColorLocal($plate) {
    if (strpos($plate, 'ກນ') !== false) return 'plate-yellow';
    if (strpos($plate, 'ກຊ') !== false) return 'plate-blue';
    if (strpos($plate, 'ປກສ') !== false) return 'plate-red-underline';
    if (strpos($plate, 'ກທ') !== false) return 'plate-red';
    return 'plate-yellow';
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

    .plate-badge-sm {
        border: 1px solid #333;
        border-radius: 4px;
        padding: 2px 6px;
        font-size: 11px;
        font-weight: 800;
        display: inline-block;
        min-width: 65px;
        text-align: center;
    }
    .plate-yellow { background: #ffcc00; color: #000; }
    .plate-blue { background: #1e3a8a; color: #fff; }
    .plate-red { background: #dc2626; color: #fff; }
    .plate-red-underline { background: #dc2626; color: #fff; text-decoration: underline; }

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
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1" style="color: var(--primary-color);">
                        <i class="fas fa-warehouse me-2"></i>Inspection Dashboard
                    </h4>
                    <p class="text-muted small mb-0">ສະຖິຕິການກວດກາເຕັກນິກ ແລະ ພາບລວມການບໍລິການ</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-white border shadow-sm px-3" onclick="window.location.reload()">
                        <i class="fas fa-sync-alt me-2"></i>ຣີເຟຣຊ
                    </button>
                    <a href="inspection_sale_reports.php" class="btn btn-primary shadow-sm px-4" style="background: var(--primary-color); border: none;">
                        <i class="fas fa-file-invoice me-2"></i>ເບິ່ງລາຍງານ
                    </a>
                </div>
            </div>

            <!-- Stats Grid -->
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
                            <span class="stat-trend <?= strpos($stat['trend'], '+') !== false || is_numeric($stat['trend']) ? 'text-success' : 'text-muted' ?>">
                                <?= $stat['trend'] ?> 
                                <?php if(strpos($stat['trend'], '+') !== false): ?><i class="fas fa-caret-up"></i><?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Charts Row -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="chart-card">
                        <div class="chart-title"><i class="fas fa-chart-line"></i>ແນວໂນ້ມການກວດກາ (6 ເດືອນລ່າສຸດ)</div>
                        <div style="height: 350px;">
                            <canvas id="inspectionTrendChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="chart-card">
                        <div class="chart-title"><i class="fas fa-chart-pie"></i>ຜົນການກວດກາ</div>
                        <div style="height: 350px;">
                            <canvas id="resultPieChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Row -->
            <div class="row">
                <!-- Upcoming Schedule -->
                <div class="col-lg-7 mb-4">
                    <div class="data-card">
                        <div class="data-header">
                            <h6 class="data-title">ນັດໝາຍໃໝ່</h6>
                            <a href="upcoming_inspections.php" class="small text-decoration-none">ເບິ່ງທັງໝົດ <i class="fas fa-chevron-right ms-1"></i></a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0 small fw-bold px-4 py-3">ທະບຽນ</th>
                                        <th class="border-0 small fw-bold py-3">ເຈົ້າຂອງ</th>
                                        <th class="border-0 small fw-bold py-3">ວັນທີ</th>
                                        <th class="border-0 small fw-bold py-3">ສູນກວດ</th>
                                        <th class="border-0 small fw-bold px-4 py-3 text-center">ສະຖານະ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($upcoming_list as $item): ?>
                                    <tr>
                                        <td class="px-4">
                                            <span class="plate-badge-sm <?= GetPlateColorLocal($item['plate']) ?>">
                                                <?= $item['plate'] ?>
                                            </span>
                                        </td>
                                        <td><div class="fw-bold small"><?= $item['owner'] ?></div></td>
                                        <td class="small"><?= $item['date'] ?></td>
                                        <td class="small text-muted"><?= $item['center'] ?></td>
                                        <td class="text-center px-4">
                                            <span class="badge rounded-pill bg-<?= $item['status'] === 'confirmed' ? 'success' : 'warning' ?> bg-opacity-10 text-<?= $item['status'] === 'confirmed' ? 'success' : 'warning' ?> px-3">
                                                <?= $item['status'] === 'confirmed' ? 'ຢືນຢັນແລ້ວ' : 'ລໍຖ້າ' ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Center Distribution -->
                <div class="col-lg-5 mb-4">
                    <div class="data-card">
                        <div class="data-header">
                            <h6 class="data-title">ພາບລວມແຍກຕາມສູນ</h6>
                        </div>
                        <div class="p-3">
                            <?php foreach($center_distribution as $center): ?>
                            <div class="mb-3 p-3 rounded" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold small"><?= $center['name'] ?></span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill"><?= $center['count'] ?> ລາຍການ</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="progress flex-grow-1 me-3" style="height: 6px;">
                                        <div class="progress-bar" style="width: <?= ($center['count'] / 650) * 100 ?>%; background-color: <?= $center['color'] ?>;"></div>
                                    </div>
                                    <span class="fw-bold small text-success"><?= number_format($center['revenue']) ?> ₭</span>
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
    // 1. Trend Chart
    const trendCtx = document.getElementById('inspectionTrendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($inspection_trend_data['labels']) ?>,
            datasets: [{
                label: 'ຈຳນວນການກວດກາ',
                data: <?= json_encode($inspection_trend_data['data']) ?>,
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
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Result Pie Chart
    const resultCtx = document.getElementById('resultPieChart').getContext('2d');
    new Chart(resultCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($result_stats, 'label')) ?>,
            datasets: [{
                data: <?= json_encode(array_column($result_stats, 'count')) ?>,
                backgroundColor: <?= json_encode(array_column($result_stats, 'color')) ?>,
                borderWidth: 0,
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
                    labels: { usePointStyle: true, padding: 20, font: { size: 12 } }
                }
            }
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
