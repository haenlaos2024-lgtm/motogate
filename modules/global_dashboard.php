<?php
date_default_timezone_set('Asia/Vientiane');
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

$page_title = 'Global Dashboard - MotoGate';

// --- 0. Province Filtering Logic ---
$selected_province = isset($_GET['province']) ? $_GET['province'] : 'ທັງໝົດ';

// ============================================
// DATA FETCHING LOGIC (With DB Fallbacks)
// ============================================

// --- 1. Regional Insights (Lao Provinces) ---
$regional_data = [
    ['province' => 'ວຽງຈັນ', 'revenue' => 2250000000, 'users' => 1240, 'policies' => 1100, 'vehicles' => 1800, 'csat' => 97.2],
    ['province' => 'ສະຫວັນນະເຂດ', 'revenue' => 1250000000, 'users' => 850, 'policies' => 750, 'vehicles' => 1200, 'csat' => 96.5],
    ['province' => 'ຈຳປາສັກ', 'revenue' => 1050000000, 'users' => 720, 'policies' => 620, 'vehicles' => 1050, 'csat' => 96.8],
    ['province' => 'ຫຼວງພະບາງ', 'revenue' => 650000000, 'users' => 540, 'policies' => 450, 'vehicles' => 920, 'csat' => 95.9],
    ['province' => 'ອື່ນໆ', 'revenue' => 450000000, 'users' => 450, 'policies' => 320, 'vehicles' => 850, 'csat' => 97.5],
];

// --- 2. Top Level KPIs (Adjust based on selection) ---
if ($selected_province === 'ທັງໝົດ') {
    $total_revenue = array_sum(array_column($regional_data, 'revenue'));
    $active_policies = array_sum(array_column($regional_data, 'policies'));
    $total_vehicles = array_sum(array_column($regional_data, 'vehicles'));
    $customer_satisfaction = round(array_sum(array_column($regional_data, 'csat')) / count($regional_data), 1);
} else {
    $prov_data = array_values(array_filter($regional_data, function($v) use ($selected_province) { return $v['province'] === $selected_province; }))[0];
    $total_revenue = $prov_data['revenue'];
    $active_policies = $prov_data['policies'];
    $total_vehicles = $prov_data['vehicles'];
    $customer_satisfaction = $prov_data['csat'];
}

// --- 3. Service Distribution (Adjust based on selection) ---
$multiplier = ($selected_province === 'ທັງໝົດ') ? 1 : ($total_revenue / 5650000000);
$service_performance = [
    ['name' => 'Insurance', 'revenue' => 2450000000 * $multiplier, 'count' => 1850 * $multiplier, 'color' => '#3498db', 'icon' => 'shield-alt'],
    ['name' => 'Road Tax', 'revenue' => 1250000000 * $multiplier, 'count' => 2450 * $multiplier, 'color' => '#27bc9c', 'icon' => 'road'],
    ['name' => 'Inspection', 'revenue' => 1150000000 * $multiplier, 'count' => 1520 * $multiplier, 'color' => '#f1c40f', 'icon' => 'tools'],
    ['name' => 'Vehicle Fee', 'revenue' => 800000000 * $multiplier, 'count' => 3120 * $multiplier, 'color' => '#e67e22', 'icon' => 'file-invoice-dollar'],
];

// --- 4. Chat Group Stats (Existing) ---
$group_stats = [];
try {
    $stmt = $conn->query("SELECT 
        CASE 
            WHEN assigned_to IN (2, 3) THEN 'Sales'
            WHEN assigned_to IN (5, 6) THEN 'Support'
            WHEN assigned_to = 7 THEN 'Management'
            ELSE 'Other'
        END as group_name,
        COUNT(*) as total_chats,
        AVG(TIMESTAMPDIFF(MINUTE, created_at, first_response_at)) as avg_response_time,
        SUM(CASE WHEN status = 'closed' THEN 1 ELSE 0 END) as closed_chats
        FROM chats 
        WHERE DATE(created_at) >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        GROUP BY group_name");
    $group_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $group_stats = [
        ['group_name' => 'Sales', 'total_chats' => 150, 'avg_response_time' => 5.2, 'closed_chats' => 140],
        ['group_name' => 'Support', 'total_chats' => 200, 'avg_response_time' => 8.5, 'closed_chats' => 180],
        ['group_name' => 'Management', 'total_chats' => 50, 'avg_response_time' => 12.3, 'closed_chats' => 45],
    ];
}

// --- 5. Total Resource Load (Existing) ---
$resource_load = [];
try {
    $stmt = $conn->query("SELECT 
        u.username,
        u.id,
        COUNT(c.id) as active_chats,
        SUM(CASE WHEN c.status = 'pending' THEN 1 ELSE 0 END) as pending_chats
        FROM users u
        LEFT JOIN chats c ON c.assigned_to = u.id AND c.status != 'closed'
        WHERE u.role = 'admin'
        GROUP BY u.id, u.username");
    $resource_load = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $resource_load = [
        ['username' => 'Admin1', 'id' => 2, 'active_chats' => 8, 'pending_chats' => 3],
        ['username' => 'Admin2', 'id' => 3, 'active_chats' => 12, 'pending_chats' => 5],
        ['username' => 'Support1', 'id' => 5, 'active_chats' => 15, 'pending_chats' => 7],
        ['username' => 'Support2', 'id' => 6, 'active_chats' => 10, 'pending_chats' => 4],
    ];
}

// --- 6. SLA Metrics (Existing) ---
$sla_metrics = [];
try {
    $stmt = $conn->query("SELECT 
        DATE(created_at) as date,
        COUNT(*) as total_chats,
        SUM(CASE WHEN TIMESTAMPDIFF(MINUTE, created_at, first_response_at) <= 5 THEN 1 ELSE 0 END) as on_time_chats
        FROM chats 
        WHERE DATE(created_at) >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY DATE(created_at)
        ORDER BY date DESC");
    $sla_metrics = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    for ($i = 29; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $total = rand(80, 120);
        $on_time = rand(60, $total);
        $sla_metrics[] = ['date' => $date, 'total_chats' => $total, 'on_time_chats' => $on_time];
    }
}
?>

<style>
    :root { 
        --primary-color: #27bc9c; 
        --secondary-color: #1e9e82; 
        --accent-color: #3498db;
        --bg-light: #f4f7f6;
        --card-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }
    
    body { background-color: var(--bg-light); font-family: 'Noto Sans Lao', sans-serif; }
    
    /* Layout */
    .dashboard-wrapper { padding: 2rem; }
    .sidebar-col { min-height: 100vh; background: white; border-right: 1px solid #e2e8f0; }
    
    /* Modern Cards */
    .card-modern {
        background: white;
        border: none;
        border-radius: 20px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }
    .card-modern:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
    
    /* KPI Cards */
    .kpi-card {
        padding: 1.5rem;
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
        border: 1px solid #edf2f7;
    }
    .kpi-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-right: 1.25rem;
    }
    .kpi-value { font-size: 1.75rem; font-weight: 800; color: #1a202c; line-height: 1.2; }
    .kpi-label { font-size: 0.85rem; color: #718096; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
    
    /* Gradients */
    .bg-grad-primary { background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; }
    .bg-grad-blue { background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; }
    .bg-grad-orange { background: linear-gradient(135deg, #f39c12 0%, #d35400 100%); color: white; }
    .bg-grad-purple { background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%); color: white; }
    
    /* Section Headers */
    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
    }
    .section-title i { margin-right: 0.75rem; color: var(--primary-color); }

    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #f1f1f1; }
    ::-webkit-scrollbar-thumb { background: #cbd5e0; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #a0aec0; }
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0 sidebar-col">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-10 dashboard-wrapper">
            
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Global Business Intelligence</h3>
                    <p class="text-muted small mb-0"><i class="fas fa-map-marker-alt me-1"></i> MotoGate Central Command Center | <?= $selected_province ?> View</p>
                </div>
                <div class="d-flex gap-3">
                    <div class="input-group shadow-sm" style="width: 250px;">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-map text-muted"></i></span>
                        <select class="form-select border-start-0 ps-0" onchange="location.href='?province=' + encodeURIComponent(this.value)">
                            <option value="ທັງໝົດ" <?= $selected_province === 'ທັງໝົດ' ? 'selected' : '' ?>>ທຸກແຂວງທົ່ວປະເທດ</option>
                            <?php foreach($regional_data as $rd): ?>
                                <option value="<?= $rd['province'] ?>" <?= $selected_province === $rd['province'] ? 'selected' : '' ?>><?= $rd['province'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button class="btn btn-dark px-4 rounded-3 shadow-sm">
                        <i class="fas fa-file-export me-2"></i>ລາຍງານສັງລວມ
                    </button>
                </div>
            </div>

            <!-- Top KPIs Row -->
            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="card-modern kpi-card">
                        <div class="kpi-icon bg-success-subtle text-success">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <div>
                            <div class="kpi-label">ລາຍຮັບລວມ (LAK)</div>
                            <div class="kpi-value text-success"><?= number_format($total_revenue) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-modern kpi-card">
                        <div class="kpi-icon bg-primary-subtle text-primary">
                            <i class="fas fa-file-signature"></i>
                        </div>
                        <div>
                            <div class="kpi-label">ກົມມະທັນທີ່ເຄື່ອນໄຫວ</div>
                            <div class="kpi-value"><?= number_format($active_policies) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-modern kpi-card">
                        <div class="kpi-icon bg-info-subtle text-info">
                            <i class="fas fa-car-side"></i>
                        </div>
                        <div>
                            <div class="kpi-label">ລົດໃນລະບົບທັງໝົດ</div>
                            <div class="kpi-value"><?= number_format($total_vehicles) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-modern kpi-card">
                        <div class="kpi-icon bg-warning-subtle text-warning">
                            <i class="fas fa-star"></i>
                        </div>
                        <div>
                            <div class="kpi-label">ຄວາມເພິ່ງພໍໃຈລູກຄ້າ</div>
                            <div class="kpi-value"><?= $customer_satisfaction ?>%</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <!-- Service Performance -->
                <div class="col-lg-8">
                    <div class="card-modern p-4 h-100">
                        <h6 class="section-title"><i class="fas fa-chart-line"></i>ແນວໂນ້ມການເຕີບໂຕ ແລະ ລາຍຮັບແຍກຕາມພາກສ່ວນ</h6>
                        <div style="height: 350px;">
                            <canvas id="revenueTrendChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Service Distribution -->
                <div class="col-lg-4">
                    <div class="card-modern p-4 h-100">
                        <h6 class="section-title"><i class="fas fa-pie-chart"></i>ອັດຕາສ່ວນການບໍລິການ</h6>
                        <div style="height: 250px;">
                            <canvas id="servicePieChart"></canvas>
                        </div>
                        <div class="mt-4">
                            <?php foreach($service_performance as $s): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="small fw-bold text-muted"><i class="fas fa-<?= $s['icon'] ?> me-2" style="color: <?= $s['color'] ?>;"></i><?= $s['name'] ?></div>
                                <div class="small fw-bold"><?= number_format(($s['revenue'] / $total_revenue) * 100, 1) ?>%</div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <!-- Regional Insights -->
                <div class="col-lg-6">
                    <div class="card-modern p-4">
                        <h6 class="section-title"><i class="fas fa-map"></i>ລາຍຮັບແຍກຕາມແຂວງ (Regional Performance)</h6>
                        <div style="height: 300px;">
                            <canvas id="regionalBarChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Feed -->
                <div class="col-lg-6">
                    <div class="card-modern p-4">
                        <h6 class="section-title"><i class="fas fa-bolt"></i>ກິດຈະກຳລ່າສຸດທົ່ວປະເທດ</h6>
                        <div class="activity-feed" style="max-height: 300px; overflow-y: auto;">
                            <?php 
                            $activities = [
                                ['type' => 'insurance', 'msg' => 'ສົມຊາຍ (ວຽງຈັນ) ຊື້ປະກັນໄພຊັ້ນ 1 ໃໝ່', 'time' => '2 ນາທີກ່ອນ', 'status' => 'success'],
                                ['type' => 'road_tax', 'msg' => 'ບຸນມີ (ສະຫວັນນະເຂດ) ຊຳລະຄ່າທາງ 2024', 'time' => '15 ນາທີກ່ອນ', 'status' => 'info'],
                                ['type' => 'inspection', 'msg' => 'ສູນກວດເຕັກນິກ ຫຼັກ 20 ຢືນຢັນການກວດລົດ 5 ຄັນ', 'time' => '45 ນາທີກ່ອນ', 'status' => 'warning'],
                                ['type' => 'chat', 'msg' => 'Admin Support ຕອບຮັບຂໍ້ຄວາມໃໝ່ຈາກລູກຄ້າ', 'time' => '1 ຊົ່ວໂມງກ່ອນ', 'status' => 'primary'],
                                ['type' => 'insurance', 'msg' => 'ແຈ້ງເຕືອນ: ກົມມະທັນ #POL-098 ຈະໝົດອາຍຸໃນ 7 ວັນ', 'time' => '2 ຊົ່ວໂມງກ່ອນ', 'status' => 'danger'],
                            ];
                            foreach($activities as $act):
                                $color = $act['status'];
                            ?>
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-<?= $color ?>-subtle text-<?= $color ?> rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-circle" style="font-size: 8px;"></i>
                                </div>
                                <div class="flex-grow-1 border-bottom pb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="fw-bold small text-dark"><?= $act['msg'] ?></span>
                                        <span class="text-muted" style="font-size: 0.75rem;"><?= $act['time'] ?></span>
                                    </div>
                                    <span class="badge bg-<?= $color ?>-subtle text-<?= $color ?> border border-<?= $color ?>-subtle" style="font-size: 0.65rem;">
                                        <?= strtoupper($act['type']) ?>
                                    </span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chat & Support Analytics Section -->
            <div class="mb-4">
                <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-headset me-2 text-primary"></i>Support & Chat Performance</h5>
                
                <div class="row g-4">
                    <!-- Chat Group Stats -->
                    <div class="col-lg-8">
                        <div class="card-modern p-4">
                            <h6 class="section-title"><i class="fas fa-users-cog"></i>ປະສິດທິພາບແຍກຕາມກຸ່ມ Admin</h6>
                            <div class="row">
                                <?php foreach($group_stats as $group): ?>
                                <div class="col-md-4 mb-3">
                                    <div class="p-3 bg-light rounded-4 border">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="fw-bold text-dark"><?= $group['group_name'] ?></span>
                                            <span class="badge bg-primary rounded-pill"><?= $group['total_chats'] ?></span>
                                        </div>
                                        <div class="mb-2">
                                            <div class="d-flex justify-content-between small mb-1">
                                                <span class="text-muted">Response</span>
                                                <span class="fw-bold text-success"><?= number_format($group['avg_response_time'], 1) ?> min</span>
                                            </div>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar bg-success" style="width: <?= min(100, (10 / max(1, $group['avg_response_time'])) * 100) ?>%"></div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between small">
                                            <span class="text-muted">Closed Rate</span>
                                            <span class="fw-bold text-primary"><?= number_format(($group['closed_chats'] / max(1, $group['total_chats'])) * 100, 1) ?>%</span>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="mt-4" style="height: 250px;">
                                <canvas id="chatComparisonChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- SLA & Load -->
                    <div class="col-lg-4">
                        <div class="card-modern p-4 mb-4">
                            <h6 class="section-title"><i class="fas fa-tachometer-alt"></i>Service Level (SLA)</h6>
                            <div class="text-center py-3">
                                <?php 
                                    $total_sla = array_sum(array_column($sla_metrics, 'total_chats'));
                                    $on_time_sla = array_sum(array_column($sla_metrics, 'on_time_chats'));
                                    $sla_percent = ($total_sla > 0) ? ($on_time_sla / $total_sla) * 100 : 0;
                                ?>
                                <h2 class="fw-extrabold text-<?= $sla_percent > 90 ? 'success' : ($sla_percent > 80 ? 'warning' : 'danger') ?> mb-1">
                                    <?= number_format($sla_percent, 1) ?>%
                                </h2>
                                <p class="text-muted small">ຕອບສະໜອງພາຍໃນ 5 ນາທີ (30 ວັນ)</p>
                            </div>
                            <div style="height: 120px;">
                                <canvas id="slaMiniChart"></canvas>
                            </div>
                        </div>

                        <div class="card-modern p-4">
                            <h6 class="section-title"><i class="fas fa-user-clock"></i>Top Resource Load</h6>
                            <?php foreach(array_slice($resource_load, 0, 3) as $admin): ?>
                            <div class="mb-3 pb-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small fw-bold"><?= $admin['username'] ?></span>
                                    <span class="badge bg-<?= $admin['active_chats'] > 10 ? 'danger' : 'primary' ?>-subtle text-<?= $admin['active_chats'] > 10 ? 'danger' : 'primary' ?>">
                                        <?= $admin['active_chats'] ?> active
                                    </span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar" style="width: <?= min(100, $admin['active_chats'] * 8) ?>%"></div>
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

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // 1. Revenue Trend Chart
    const revCtx = document.getElementById('revenueTrendChart').getContext('2d');
    new Chart(revCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
            datasets: [
                {
                    label: 'ລາຍຮັບລວມ (M Kip)',
                    data: [450, 520, 610, 580, 720, 850, 910],
                    borderColor: '#27bc9c',
                    backgroundColor: 'rgba(39, 188, 156, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3
                },
                {
                    label: 'ເປົ້າໝາຍ',
                    data: [400, 500, 600, 600, 700, 800, 900],
                    borderColor: '#cbd5e0',
                    borderDash: [5, 5],
                    borderWidth: 2,
                    fill: false,
                    pointRadius: 0
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: {
                y: { grid: { color: 'rgba(0,0,0,0.03)' }, beginAtZero: true },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Service Pie Chart
    const serviceCtx = document.getElementById('servicePieChart').getContext('2d');
    new Chart(serviceCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($service_performance, 'name')) ?>,
            datasets: [{
                data: <?= json_encode(array_column($service_performance, 'revenue')) ?>,
                backgroundColor: <?= json_encode(array_column($service_performance, 'color')) ?>,
                borderWidth: 0,
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: { legend: { display: false } }
        }
    });

    // 3. Regional Bar Chart
    const regionCtx = document.getElementById('regionalBarChart').getContext('2d');
    new Chart(regionCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($regional_data, 'province')) ?>,
            datasets: [{
                label: 'ລາຍຮັບ (M Kip)',
                data: <?= json_encode(array_map(function($v){return $v/1000000;}, array_column($regional_data, 'revenue'))) ?>,
                backgroundColor: '#3498db',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { grid: { color: 'rgba(0,0,0,0.03)' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 4. Chat Comparison
    const chatCtx = document.getElementById('chatComparisonChart').getContext('2d');
    new Chart(chatCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($group_stats, 'group_name')) ?>,
            datasets: [
                {
                    label: 'ແຊັດທັງໝົດ',
                    data: <?= json_encode(array_column($group_stats, 'total_chats')) ?>,
                    backgroundColor: 'rgba(52, 152, 219, 0.7)',
                    borderRadius: 6
                },
                {
                    label: 'ປິດແລ້ວ',
                    data: <?= json_encode(array_column($group_stats, 'closed_chats')) ?>,
                    backgroundColor: 'rgba(39, 188, 156, 0.7)',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // 5. SLA Mini Chart
    const slaMiniCtx = document.getElementById('slaMiniChart').getContext('2d');
    new Chart(slaMiniCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_map(function($i){return '';}, array_slice($sla_metrics, 0, 10))) ?>,
            datasets: [{
                data: <?= json_encode(array_map(function($item){return ($item['on_time_chats']/max(1,$item['total_chats']))*100;}, array_slice($sla_metrics, 0, 10))) ?>,
                borderColor: '#f39c12',
                borderWidth: 2,
                pointRadius: 0,
                fill: true,
                backgroundColor: 'rgba(243, 156, 18, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { display: false, min: 0, max: 100 },
                x: { display: false }
            }
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
