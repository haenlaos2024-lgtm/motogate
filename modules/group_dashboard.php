<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

$page_title = 'Group Dashboard - MotoGate';

// Get current user's group
$current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 2;
$user_group = 'Sales'; // Default, in real system get from DB

// --- Agent Performance Data ---
$agent_performance = [];
try {
    $stmt = $conn->query("SELECT 
        u.username,
        u.id,
        COUNT(c.id) as total_chats,
        AVG(TIMESTAMPDIFF(MINUTE, c.created_at, c.first_response_at)) as avg_response_time,
        SUM(CASE WHEN c.status = 'closed' THEN 1 ELSE 0 END) as closed_chats,
        SUM(CASE WHEN c.status = 'closed' AND TIMESTAMPDIFF(MINUTE, c.created_at, c.first_response_at) <= 5 THEN 1 ELSE 0 END) as fast_responses
        FROM users u
        LEFT JOIN chats c ON c.assigned_to = u.id AND DATE(c.created_at) >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        WHERE u.role = 'admin' AND u.id IN (2, 3, 5, 6, 7)
        GROUP BY u.id, u.username
        ORDER BY closed_chats DESC");
    $agent_performance = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Fallback sample data
    $agent_performance = [
        ['username' => 'Admin1', 'id' => 2, 'total_chats' => 45, 'avg_response_time' => 4.2, 'closed_chats' => 42, 'fast_responses' => 38],
        ['username' => 'Admin2', 'id' => 3, 'total_chats' => 38, 'avg_response_time' => 5.8, 'closed_chats' => 35, 'fast_responses' => 30],
        ['username' => 'Support1', 'id' => 5, 'total_chats' => 52, 'avg_response_time' => 7.5, 'closed_chats' => 48, 'fast_responses' => 35],
        ['username' => 'Support2', 'id' => 6, 'total_chats' => 41, 'avg_response_time' => 6.2, 'closed_chats' => 38, 'fast_responses' => 32],
        ['username' => 'Manager', 'id' => 7, 'total_chats' => 25, 'avg_response_time' => 10.3, 'closed_chats' => 22, 'fast_responses' => 15],
    ];
}

// --- Group Queue Data ---
$group_queue = [];
try {
    $stmt = $conn->query("SELECT 
        CASE 
            WHEN assigned_to IN (2, 3) THEN 'Sales'
            WHEN assigned_to IN (5, 6) THEN 'Support'
            WHEN assigned_to = 7 THEN 'Management'
            ELSE 'Other'
        END as group_name,
        COUNT(*) as waiting_chats,
        AVG(TIMESTAMPDIFF(MINUTE, created_at, NOW())) as avg_wait_time
        FROM chats 
        WHERE status = 'pending' OR assigned_to IS NULL
        GROUP BY group_name");
    $group_queue = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Fallback sample data
    $group_queue = [
        ['group_name' => 'Sales', 'waiting_chats' => 8, 'avg_wait_time' => 12.5],
        ['group_name' => 'Support', 'waiting_chats' => 15, 'avg_wait_time' => 18.3],
        ['group_name' => 'Management', 'waiting_chats' => 3, 'avg_wait_time' => 25.0],
    ];
}

// --- Peak Hours per Group ---
$peak_hours = [];
try {
    $stmt = $conn->query("SELECT 
        CASE 
            WHEN assigned_to IN (2, 3) THEN 'Sales'
            WHEN assigned_to IN (5, 6) THEN 'Support'
            WHEN assigned_to = 7 THEN 'Management'
            ELSE 'Other'
        END as group_name,
        HOUR(created_at) as hour,
        COUNT(*) as chat_count
        FROM chats 
        WHERE DATE(created_at) >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        GROUP BY group_name, hour
        ORDER BY group_name, hour");
    $peak_hours = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Fallback sample data
    $peak_hours = [];
    $groups = ['Sales', 'Support', 'Management'];
    foreach ($groups as $group) {
        for ($i = 0; $i < 24; $i++) {
            $count = 0;
            if ($group === 'Sales' && $i >= 9 && $i <= 17) $count = rand(10, 25);
            if ($group === 'Support' && ($i >= 8 && $i <= 12 || $i >= 14 && $i <= 18)) $count = rand(15, 30);
            if ($group === 'Management' && $i >= 10 && $i <= 16) $count = rand(5, 15);
            $peak_hours[] = ['group_name' => $group, 'hour' => $i, 'chat_count' => $count];
        }
    }
}
?>

<style>
    :root { --primary-color: #27bc9c; --secondary-color: #1e9e82; --accent-color: #f59e0b; }
    body { background-color: #f4f7f6; }
    .btn-gradient { background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; border: none; transition: all 0.3s; }
    .btn-gradient:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(39, 188, 156, 0.3); color: white; }
    .card { border-radius: 16px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    .stat-card { background: white; border-radius: 16px; padding: 20px; border: 1px solid #e2e8f0; transition: all 0.25s ease; }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 24px rgba(0, 0, 0, 0.06); }
    .rank-badge { 
        width: 32px; 
        height: 32px; 
        border-radius: 50%; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-weight: bold; 
        font-size: 0.9rem;
    }
    .rank-1 { background: linear-gradient(135deg, #ffd700 0%, #ffb700 100%); color: white; }
    .rank-2 { background: linear-gradient(135deg, #c0c0c0 0%, #a8a8a8 100%); color: white; }
    .rank-3 { background: linear-gradient(135deg, #cd7f32 0%, #b87333 100%); color: white; }
    .rank-other { background: #e2e8f0; color: #64748b; }
    .performance-bar { height: 6px; border-radius: 3px; background-color: #e2e8f0; }
    .performance-bar-fill { border-radius: 3px; transition: width 0.5s ease; }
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
                        <h4 class="fw-bold mb-1" style="color: var(--primary-color);"><i class="fas fa-users-cog me-2"></i>Group Dashboard</h4>
                        <p class="text-muted small mb-0">ການສະແດງຜົນລາຍລັດລະອຽດພາຍໃນທີມ - ສຳລັບ Team Leader</p>
                    </div>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" style="width: 150px;">
                            <option selected>Sales Group</option>
                            <option>Support Group</option>
                            <option>Management Group</option>
                        </select>
                        <button class="btn btn-gradient px-4" style="border-radius: 10px;">
                            <i class="fas fa-sync-alt me-2"></i>ຣີເຟຣຊ
                        </button>
                    </div>
                </div>

                <!-- Group Queue Status -->
                <div class="row mb-4">
                    <?php foreach($group_queue as $queue): ?>
                    <div class="col-md-4 mb-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="fw-bold mb-1"><?= htmlspecialchars($queue['group_name']) ?></h6>
                                    <small class="text-muted">ກຸ່ມ</small>
                                </div>
                                <span class="badge <?= $queue['waiting_chats'] > 10 ? 'bg-danger' : 'bg-success' ?> rounded-pill px-3 py-2">
                                    <?= $queue['waiting_chats'] ?> ລໍຖ້າ
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">ເວລາລໍຖ້າເສລີ່ຍ</small>
                                <small class="fw-bold text-warning"><?= number_format($queue['avg_wait_time'], 1) ?> ນາທີ</small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Agent Performance Table -->
                <div class="card mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="fw-bold mb-0"><i class="fas fa-trophy me-2" style="color: var(--primary-color);"></i>Agent Performance Ranking</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0 px-4 py-3 small fw-bold">ອັນດັບ</th>
                                        <th class="border-0 py-3 small fw-bold">Admin</th>
                                        <th class="border-0 py-3 small fw-bold">ແຊັດທັງໝົດ</th>
                                        <th class="border-0 py-3 small fw-bold">ປິດແຊັດ</th>
                                        <th class="border-0 py-3 small fw-bold">ເວລາຕອບສະເລ່ຍ</th>
                                        <th class="border-0 py-3 small fw-bold">ຕອບໄວ (<5ນາທີ)</th>
                                        <th class="border-0 py-3 small fw-bold text-end">ປະສິດທິພາບ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($agent_performance as $index => $agent): ?>
                                    <tr>
                                        <td class="px-4">
                                            <div class="rank-badge rank-<?= $index + 1 ?>"><?= $index + 1 ?></div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">
                                                    <?= mb_substr($agent['username'], 0, 1) ?>
                                                </div>
                                                <div class="fw-bold"><?= htmlspecialchars($agent['username']) ?></div>
                                            </div>
                                        </td>
                                        <td><?= number_format($agent['total_chats']) ?></td>
                                        <td><?= number_format($agent['closed_chats']) ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="me-2 small"><?= number_format($agent['avg_response_time'], 1) ?> ນາທີ</span>
                                                <div class="performance-bar" style="width: 60px;">
                                                    <div class="performance-bar-fill <?= $agent['avg_response_time'] <= 5 ? 'bg-success' : ($agent['avg_response_time'] <= 10 ? 'bg-warning' : 'bg-danger') ?>" 
                                                         style="width: <?= min(100, $agent['avg_response_time'] * 8) ?>%"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="me-2 small"><?= number_format($agent['fast_responses']) ?></span>
                                                <div class="performance-bar" style="width: 60px;">
                                                    <div class="performance-bar-fill bg-primary" 
                                                         style="width: <?= ($agent['fast_responses'] / $agent['total_chats']) * 100 ?>%"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge <?= ($agent['closed_chats'] / $agent['total_chats']) >= 0.9 ? 'bg-success' : (($agent['closed_chats'] / $agent['total_chats']) >= 0.7 ? 'bg-warning' : 'bg-danger') ?> rounded-pill px-3 py-2">
                                                <?= number_format(($agent['closed_chats'] / $agent['total_chats']) * 100, 1) ?>%
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Peak Hours per Group -->
                <div class="card">
                    <div class="card-header bg-white border-0 py-3">
                        <h6 class="fw-bold mb-0"><i class="fas fa-clock me-2" style="color: var(--primary-color);"></i>Peak Hours per Group</h6>
                    </div>
                    <div class="card-body">
                        <div style="height: 350px;">
                            <canvas id="peakHoursChart"></canvas>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(document).ready(function() {
    // Prepare peak hours data by group
    const groups = ['Sales', 'Support', 'Management'];
    const hours = Array.from({length: 24}, (_, i) => i);
    const datasets = groups.map((group, index) => {
        const colors = ['#27bc9c', '#f59e0b', '#6366f1'];
        const groupData = hours.map(hour => {
            const found = <?= json_encode($peak_hours) ?>.find(item => item.group_name === group && item.hour === hour);
            return found ? found.chat_count : 0;
        });
        
        return {
            label: group,
            data: groupData,
            borderColor: colors[index],
            backgroundColor: colors[index] + '20',
            borderWidth: 2,
            tension: 0.4,
            fill: true,
            pointRadius: 0,
            pointHoverRadius: 6
        };
    });

    // Peak Hours Chart
    const peakCtx = document.getElementById('peakHoursChart').getContext('2d');
    new Chart(peakCtx, {
        type: 'line',
        data: {
            labels: hours.map(h => h + ':00'),
            datasets: datasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { position: 'bottom' },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: 'rgba(0,0,0,0.05)' } 
                },
                x: { 
                    grid: { display: false },
                    ticks: {
                        maxTicksLimit: 12
                    }
                }
            },
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            }
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
