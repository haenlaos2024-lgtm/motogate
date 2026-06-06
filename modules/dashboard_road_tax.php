<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

$page_title = 'Road Tax Dashboard - MotoGate';

// Set timezone
date_default_timezone_set('Asia/Vientiane');

// ============================================
// Data Fetching Logic (with Fallback Mock Data)
// ============================================

$stats = [];
$recent_transactions = [];
$revenue_chart_data = [];
$type_stats = [];

// --- Check if tables exist (Conceptual) ---
$has_real_data = false;
try {
    // Check for a transaction table (adjust name if you find the real one later)
    $stmt = $conn->query("SHOW TABLES LIKE 'road_tax_transactions'");
    $has_real_data = ($stmt->rowCount() > 0);
} catch (PDOException $e) {
    $has_real_data = false;
}

if ($has_real_data) {
    // REAL DATA LOGIC HERE
    // (To be implemented when database schema is finalized)
} else {
    // --- MOCK DATA FOR DEMO ---
    $total_revenue = 12500000; // 12.5M Kip
    $total_transactions = 158;
    $avg_transaction = $total_transactions > 0 ? $total_revenue / $total_transactions : 0;
    $active_years = 2; // e.g., 2024, 2025

    $stats = [
        ['title' => 'ລາຍຮັບທັງໝົດ', 'value' => number_format($total_revenue) . ' ₭', 'icon' => 'money-bill-wave', 'color' => 'success', 'trend' => '+15%'],
        ['title' => 'ທຸລະກຳທັງໝົດ', 'value' => number_format($total_transactions), 'icon' => 'receipt', 'color' => 'primary', 'trend' => '+8%'],
        ['title' => 'ສະເລ່ຍຕໍ່ລາຍການ', 'value' => number_format($avg_transaction) . ' ₭', 'icon' => 'calculator', 'color' => 'info', 'trend' => '+2%'],
        ['title' => 'ປີທີ່ເປີດໃຊ້ງານ', 'value' => $active_years, 'icon' => 'calendar-check', 'color' => 'warning', 'trend' => 'ຄົງທີ່'],
    ];

    // Mock Recent Transactions
    $recent_transactions = [
        ['plate_no' => 'ກນ 1234', 'owner' => 'ສອນໄຊ ສຸກກະທຳ', 'type' => 'ລົດຈັກ', 'amount' => 50000, 'date' => '2024-05-18 10:30', 'status' => 'completed'],
        ['plate_no' => 'ກຊ 8888', 'owner' => 'ພອນສະຫວັນ', 'type' => 'ລົດເກັງ', 'amount' => 150000, 'date' => '2024-05-18 09:15', 'status' => 'completed'],
        ['plate_no' => 'ບຈ 9012', 'owner' => 'ໄວລິດ ພົນສີ', 'type' => 'ລົດຕູ້', 'amount' => 250000, 'date' => '2024-05-17 16:45', 'status' => 'completed'],
        ['plate_no' => 'ກມ 3456', 'owner' => 'ສົມສີ ຄົມສີ', 'type' => 'ລົດຈັກ', 'amount' => 50000, 'date' => '2024-05-17 14:20', 'status' => 'completed'],
        ['plate_no' => 'ປກ 7890', 'owner' => 'ບຸນສັດ ແສນສີ', 'type' => 'ລົດຍົນ', 'amount' => 150000, 'date' => '2024-05-17 11:05', 'status' => 'completed'],
    ];

    // Mock Revenue Trend (Last 7 Days)
    $revenue_chart_data = [
        'labels' => ['12/05', '13/05', '14/05', '15/05', '16/05', '17/05', '18/05'],
        'data' => [1200000, 1500000, 1100000, 1800000, 2200000, 1900000, 2800000]
    ];

    // Mock Type Stats
    $type_stats = [
        ['type' => 'ລົດຈັກ', 'count' => 85, 'amount' => 4250000, 'color' => '#27bc9c'],
        ['type' => 'ລົດເກັງ', 'count' => 42, 'amount' => 6300000, 'color' => '#3498db'],
        ['type' => 'ລົດຕູ້', 'count' => 21, 'amount' => 1575000, 'color' => '#f1c40f'],
        ['type' => 'ລົດຍົນ', 'count' => 10, 'amount' => 375000, 'color' => '#e74c3c'],
    ];
}

/**
 * Helper to get plate color class (Simulated from other modules)
 */
function GetPlateColorClassLocal($plateNo) {
    $parts = explode(' ', $plateNo);
    $type = $parts[0];
    switch ($type) {
        case 'ກນ': return 'plate-yellow';
        case 'ກຊ': return 'plate-blue';
        case 'ບຈ': return 'plate-yellow-blue';
        case 'ກມ': return 'plate-white-lightblue';
        case 'ປກ': return 'plate-red';
        default: return 'plate-yellow';
    }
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
    
    /* Stats Cards */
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
    
    /* Charts */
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
    
    /* Tables */
    .data-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .data-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
    .data-title { font-weight: 700; color: #1e293b; margin: 0; }
    
    /* Plate Badge (Simplified) */
    .plate-badge-sm {
        border: 1px solid #333;
        border-radius: 4px;
        padding: 2px 6px;
        font-size: 11px;
        font-weight: 800;
        display: inline-block;
        min-width: 60px;
        text-align: center;
    }
    .plate-yellow { background: #ffcc00; color: #000; }
    .plate-blue { background: #1e3a8a; color: #fff; }
    .plate-red { background: #dc2626; color: #fff; }
    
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
                        <i class="fas fa-chart-line me-2"></i>Road Tax Dashboard
                    </h4>
                    <p class="text-muted small mb-0">ສະຖິຕິການເສຍຄ່າທາງ ແລະ ພາບລວມການຂາຍ</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-white border shadow-sm px-3" onclick="window.location.reload()">
                        <i class="fas fa-sync-alt me-2"></i>ຣີເຟຣຊ
                    </button>
                    <a href="road_tax_report.php" class="btn btn-primary shadow-sm px-4" style="background: var(--primary-color); border: none;">
                        <i class="fas fa-file-invoice-dollar me-2"></i>ເບິ່ງລາຍງານ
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
                            <?php if($stat['trend'] != 'ຄົງທີ່'): ?>
                            <span class="stat-trend text-success"><?= $stat['trend'] ?> <i class="fas fa-caret-up"></i></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Charts Row -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="chart-card">
                        <div class="chart-title"><i class="fas fa-chart-area"></i>ແນວໂນ້ມລາຍຮັບ (7 ວັນລ່າສຸດ)</div>
                        <div style="height: 350px;">
                            <canvas id="revenueTrendChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="chart-card">
                        <div class="chart-title"><i class="fas fa-pie-chart"></i>ສັດສ່ວນຕາມປະເພດລົດ</div>
                        <div style="height: 350px;">
                            <canvas id="vehicleTypeChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Row -->
            <div class="row">
                <!-- Recent Transactions -->
                <div class="col-lg-8 mb-4">
                    <div class="data-card">
                        <div class="data-header">
                            <h6 class="data-title">ທຸລະກຳລ່າສຸດ</h6>
                            <a href="road_tax_report.php" class="small text-decoration-none">ເບິ່ງທັງໝົດ <i class="fas fa-chevron-right ms-1"></i></a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0 small fw-bold px-4 py-3">ທະບຽນ</th>
                                        <th class="border-0 small fw-bold py-3">ເຈົ້າຂອງ</th>
                                        <th class="border-0 small fw-bold py-3">ປະເພດ</th>
                                        <th class="border-0 small fw-bold py-3 text-end">ຈຳນວນເງິນ</th>
                                        <th class="border-0 small fw-bold px-4 py-3 text-end">ວັນທີ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($recent_transactions as $tx): ?>
                                    <tr>
                                        <td class="px-4">
                                            <span class="plate-badge-sm <?= GetPlateColorClassLocal($tx['plate_no']) ?>">
                                                <?= $tx['plate_no'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="fw-bold small"><?= $tx['owner'] ?></div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border fw-normal"><?= $tx['type'] ?></span></td>
                                        <td class="text-end fw-bold text-success"><?= number_format($tx['amount']) ?> ₭</td>
                                        <td class="text-end px-4 small text-muted"><?= $tx['date'] ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Type Summary -->
                <div class="col-lg-4 mb-4">
                    <div class="data-card">
                        <div class="data-header">
                            <h6 class="data-title">ສະຫຼຸບຕາມປະເພດພາຫານະ</h6>
                        </div>
                        <div class="p-3">
                            <?php foreach($type_stats as $type): ?>
                            <div class="d-flex align-items-center mb-3 p-3 rounded" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                                <div class="rounded-circle me-3" style="width: 12px; height: 12px; background: <?= $type['color'] ?>;"></div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="fw-bold small"><?= $type['type'] ?></span>
                                        <span class="small text-muted"><?= $type['count'] ?> ລາຍການ</span>
                                    </div>
                                    <div class="fw-bold text-dark"><?= number_format($type['amount']) ?> ₭</div>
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
    // 1. Revenue Trend Chart
    const trendCtx = document.getElementById('revenueTrendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($revenue_chart_data['labels']) ?>,
            datasets: [{
                label: 'ລາຍຮັບ (ກີບ)',
                data: <?= json_encode($revenue_chart_data['data']) ?>,
                borderColor: '#27bc9c',
                backgroundColor: 'rgba(39, 188, 156, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#27bc9c',
                pointRadius: 4,
                pointHoverRadius: 6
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
                    ticks: { callback: value => value.toLocaleString() }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Vehicle Type Chart
    const typeCtx = document.getElementById('vehicleTypeChart').getContext('2d');
    new Chart(typeCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($type_stats, 'type')) ?>,
            datasets: [{
                data: <?= json_encode(array_column($type_stats, 'amount')) ?>,
                backgroundColor: <?= json_encode(array_column($type_stats, 'color')) ?>,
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
