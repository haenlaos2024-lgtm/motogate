<?php
date_default_timezone_set('Asia/Vientiane');
require_once '../includes/header.php';
require_once '../includes/navbar.php';
// require_once '../config/db.php'; // Bypass DB for mockup

$page_title = 'Support Dashboard - MotoGate';

// --- Chat Statistics (FORCED MOCKUP) ---
$chat_stats = [
    'total_chats' => 450,
    'pending_chats' => 35,
    'open_chats' => 120,
    'closed_chats' => 295,
    'avg_response_time' => 6.8,
    'unread_chats' => 45
];

// --- Chat Volume by Day (FORCED MOCKUP) ---
$chat_volume = [];
for ($i = 29; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chat_volume[] = ['date' => $date, 'count' => rand(10, 50)];
}

// --- Top Performing Agents (FORCED MOCKUP) ---
$top_agents = [
    ['username' => 'Admin1', 'total_chats' => 45, 'avg_response_time' => 4.2, 'closed_chats' => 42],
    ['username' => 'Admin2', 'total_chats' => 38, 'avg_response_time' => 5.8, 'closed_chats' => 35],
    ['username' => 'Support1', 'total_chats' => 52, 'avg_response_time' => 7.5, 'closed_chats' => 48],
    ['username' => 'Support2', 'total_chats' => 41, 'avg_response_time' => 6.2, 'closed_chats' => 38],
    ['username' => 'Manager', 'total_chats' => 25, 'avg_response_time' => 10.3, 'closed_chats' => 22],
];

// --- Status Distribution (FORCED MOCKUP) ---
$status_distribution = [
    ['status' => 'pending', 'count' => 35],
    ['status' => 'open', 'count' => 120],
    ['status' => 'closed', 'count' => 295],
];
?>

<style>
    :root { --primary-color: #27bc9c; --secondary-color: #1e9e82; --accent-color: #f59e0b; }
    body { background-color: #f4f7f6; }
    .btn-gradient { background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; border: none; transition: all 0.3s; }
    .btn-gradient:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(39, 188, 156, 0.3); color: white; }
    .card { border-radius: 16px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    .stat-card { background: white; border-radius: 16px; padding: 24px; border: 1px solid #e2e8f0; transition: all 0.25s ease; }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 24px rgba(0, 0, 0, 0.06); }
    .stat-value { font-size: 2rem; font-weight: 700; color: #1e293b; }
    .stat-label { font-size: 0.85rem; color: #64748b; font-weight: 500; }
    .progress-custom { height: 8px; border-radius: 4px; background-color: #e2e8f0; }
    .agent-avatar { 
        width: 45px; 
        height: 45px; 
        border-radius: 50%; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-weight: bold; 
        font-size: 1.1rem;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0 shadow-sm bg-white" style="min-height: 100vh;">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <div class="container-fluid">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: var(--primary-color);"><i class="fas fa-comments me-2"></i>Support Dashboard</h4>
                        <p class="text-muted small mb-0">ສະຖິຕິແລະການວິເຄาະການແຊັດ - 7 ວັນລ່າສຸດ</p>
                    </div>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" style="width: 150px;">
                            <option selected>7 ວັນລ່າສຸດ</option>
                            <option>30 ວັນລ່າສຸດ</option>
                            <option>90 ວັນລ่าສຸດ</option>
                        </select>
                        <button class="btn btn-gradient px-4" style="border-radius: 10px;">
                            <i class="fas fa-download me-2"></i>ສົ່ງອອກ
                        </button>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-value"><?= number_format($chat_stats['total_chats']) ?></div>
                                    <div class="stat-label">ແຊັດທັງໝົດ</div>
                                </div>
                                <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-comments"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-value text-warning"><?= number_format($chat_stats['pending_chats']) ?></div>
                                    <div class="stat-label">ລໍຖ້າຕອບ</div>
                                </div>
                                <div class="bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-value text-success"><?= number_format($chat_stats['closed_chats']) ?></div>
                                    <div class="stat-label">ປິດແຊັດແລ้ວ</div>
                                </div>
                                <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-value text-info"><?= number_format($chat_stats['avg_response_time'], 1) ?></div>
                                    <div class="stat-label">ເວລາຕອບສະເລ່ຍ (ນາທີ)</div>
                                </div>
                                <div class="bg-info-subtle text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-tachometer-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Chat Volume Chart -->
                    <div class="col-lg-8 mb-4">
                        <div class="card">
                            <div class="card-header bg-white border-0 py-3">
                                <h6 class="fw-bold mb-0"><i class="fas fa-chart-line me-2" style="color: var(--primary-color);"></i>ປະລິມານແຊັດ (30 ວັນລ່າສຸດ)</h6>
                            </div>
                            <div class="card-body">
                                <div style="height: 300px;">
                                    <canvas id="chatVolumeChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status Distribution -->
                    <div class="col-lg-4 mb-4">
                        <div class="card">
                            <div class="card-header bg-white border-0 py-3">
                                <h6 class="fw-bold mb-0"><i class="fas fa-chart-pie me-2" style="color: var(--primary-color);"></i>ການແຈກຢາຍສະຖານະ</h6>
                            </div>
                            <div class="card-body">
                                <div style="height: 300px;">
                                    <canvas id="statusChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Performing Agents -->
                <div class="card mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="fw-bold mb-0"><i class="fas fa-trophy me-2" style="color: var(--primary-color);"></i>Admin ປະສິດທິພາບດີທີ່ສຸດ</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach($top_agents as $index => $agent): ?>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                    <div class="agent-avatar bg-primary text-white me-3">
                                        <?= mb_substr($agent['username'], 0, 1) ?>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="fw-bold mb-0"><?= htmlspecialchars($agent['username']) ?></h6>
                                            <span class="badge bg-success rounded-pill">
                                                <?= number_format($agent['closed_chats']) ?> ປິດແຊັດ
                                            </span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="text-muted">ເວລາຕອບສະເລ່ຍ</small>
                                            <small class="fw-bold"><?= number_format($agent['avg_response_time'], 1) ?> ນາທີ</small>
                                        </div>
                                        <div class="progress progress-custom">
                                            <div class="progress-bar <?= $agent['avg_response_time'] <= 5 ? 'bg-success' : ($agent['avg_response_time'] <= 10 ? 'bg-warning' : 'bg-danger') ?>" 
                                                 style="width: <?= min(100, $agent['avg_response_time'] * 8) ?>%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Unread Chats Alert -->
                <?php if($chat_stats['unread_chats'] > 0): ?>
                <div class="alert alert-warning d-flex align-items-center" style="border-radius: 12px;">
                    <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                    <div>
                        <strong>ມີ <?= number_format($chat_stats['unread_chats']) ?> แซัดບໍ່ອ່ານ</strong>
                        <p class="mb-0 small">ກະລຸນາກວດສອບແຊັດທີ່ລໍຖ້າຕອບ</p>
                    </div>
                    <a href="support_list.php" class="btn btn-warning ms-auto" style="border-radius: 8px;">ໄປທີ່ Support List</a>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(document).ready(function() {
    function initCharts() {
        if (typeof Chart === 'undefined') {
            setTimeout(initCharts, 100);
            return;
        }
        
        // Chat Volume Chart
        const volumeCtx = document.getElementById('chatVolumeChart');
        if (volumeCtx) {
            const volumeLabels = <?= json_encode(array_map(function($item) { return date('d/m', strtotime($item['date'])); }, array_reverse($chat_volume))) ?>;
            const volumeData = <?= json_encode(array_map(function($item) { return $item['count']; }, array_reverse($chat_volume))) ?>;
            
            new Chart(volumeCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: volumeLabels,
                    datasets: [{
                        label: 'ຈຳນວນແຊັດ',
                        data: volumeData,
                        borderColor: '#27bc9c',
                        backgroundColor: 'rgba(39, 188, 156, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }

        // Status Distribution Chart
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            const statusLabels = <?= json_encode(array_map(function($item) { return ucfirst($item['status']); }, $status_distribution)) ?>;
            const statusData = <?= json_encode(array_column($status_distribution, 'count')) ?>;
            
            new Chart(statusCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusData,
                        backgroundColor: ['#f59e0b', '#27bc9c', '#10b981']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%'
                }
            });
        }
    }
    initCharts();
});
</script>

<?php require_once '../includes/footer.php'; ?>