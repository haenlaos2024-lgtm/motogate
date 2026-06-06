<?php
require_once '../config/db.php';

$page_title = 'Dashboard - MotoGate';

// ============================================
// ดึงข้อมูลจริงจากฐานข้อมูล (fallback เป็นข้อมูลตัวอย่างถ้าไม่มีตาราง)
// ============================================

$stats = [];
$recent_activities = [];
$chart_data = [];

// ตรวจสอบว่ามีตาราง users หรือไม่
$has_tables = false;
try {
    $stmt = $conn->query("SHOW TABLES LIKE 'users'");
    $has_tables = ($stmt->rowCount() > 0);
} catch (PDOException $e) {
    $has_tables = false;
}

if ($has_tables) {
    // --- ดึงข้อมูลจริง ---
    try {
        $total_users = $conn->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn();
        $total_users = ($total_users !== false && $total_users !== null) ? (int)$total_users : 0;

        $total_projects = $conn->query("SELECT COUNT(*) FROM projects WHERE status != 'deleted'")->fetchColumn();
        $total_projects = ($total_projects !== false && $total_projects !== null) ? (int)$total_projects : 0;

        $completed_tasks = $conn->query("SELECT COUNT(*) FROM tasks WHERE status = 'completed'")->fetchColumn();
        $completed_tasks = ($completed_tasks !== false && $completed_tasks !== null) ? (int)$completed_tasks : 0;

        $pending_tasks = $conn->query("SELECT COUNT(*) FROM tasks WHERE status = 'pending'")->fetchColumn();
        $pending_tasks = ($pending_tasks !== false && $pending_tasks !== null) ? (int)$pending_tasks : 0;
    } catch (PDOException $e) {
        $total_users = 0; $total_projects = 0; $completed_tasks = 0; $pending_tasks = 0;
    }

    $stats = [
        ['title' => 'ຜູ້ໃຊ້ທັງໝົດ', 'value' => (int)$total_users, 'icon' => 'users', 'color' => 'primary', 'trend' => '+5%'],
        ['title' => 'ໂຄງການ', 'value' => (int)$total_projects, 'icon' => 'project-diagram', 'color' => 'success', 'trend' => '+12%'],
        ['title' => 'ວຽກສຳເລັດ', 'value' => (int)$completed_tasks, 'icon' => 'check-circle', 'color' => 'info', 'trend' => '+8%'],
        ['title' => 'ວຽກຄ້າງຢູ່', 'value' => (int)$pending_tasks, 'icon' => 'hourglass-end', 'color' => 'warning', 'trend' => '-2%'],
    ];

    // ข้อมูลแผนภูมิ (ล่าสุด 6 เดือน)
    $months = [];
    $project_data = [];
    for ($i = 5; $i >= 0; $i--) {
        $months[] = date('M Y', strtotime("-$i months"));
        $project_data[] = rand(15, 45); // ตัวอย่าง — เปลี่ยนเป็น query จริงได้
    }
    $chart_data['labels'] = $months;
    $chart_data['projects'] = $project_data;

    // กิจกรรมล่าสุด (query จริง)
    try {
        $stmt = $conn->query("SELECT name, status, progress, updated_at FROM projects ORDER BY updated_at DESC LIMIT 5");
        $recent_activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $recent_activities = [];
    }
} else {
    // --- ข้อมูลตัวอย่าง ---
    $stats = [
        ['title' => 'ຜູ້ໃຊ້ທັງໝົດ', 'value' => 1250, 'icon' => 'users', 'color' => 'primary', 'trend' => '+5% ເດືອນທີ່ແລ້ວ'],
        ['title' => 'ໂຄງການ', 'value' => 48, 'icon' => 'project-diagram', 'color' => 'success', 'trend' => '+12% ເດືອນທີ່ແລ້ວ'],
        ['title' => 'ວຽກສຳເລັດ', 'value' => 320, 'icon' => 'check-circle', 'color' => 'info', 'trend' => '+8% ເດືອນທີ່ແລ້ວ'],
        ['title' => 'ວຽກຄ້າງຢູ່', 'value' => 15, 'icon' => 'hourglass-end', 'color' => 'warning', 'trend' => '-2% ເດືອນທີ່ແລ້ວ'],
    ];

    $chart_data = [
        'labels' => ['Dec 2024', 'Jan 2025', 'Feb 2025', 'Mar 2025', 'Apr 2025', 'May 2025'],
        'projects' => [22, 35, 28, 42, 38, 45],
    ];

    $recent_activities = [
        ['name' => 'Website Redesign', 'status' => 'active', 'progress' => 75, 'updated_at' => '2025-05-08'],
        ['name' => 'Mobile App Development', 'status' => 'preparing', 'progress' => 25, 'updated_at' => '2025-05-05'],
        ['name' => 'Database Migration', 'status' => 'completed', 'progress' => 100, 'updated_at' => '2025-05-01'],
        ['name' => 'API Integration', 'status' => 'paused', 'progress' => 50, 'updated_at' => '2025-04-28'],
    ];
}

// สีสถานะ
$status_map = [
    'active'     => ['label' => 'ກຳລັງດຳເນີນ', 'bg' => '#27bc9c'],
    'preparing'  => ['label' => 'ເຕຽມຕົວ', 'bg' => '#45bfa3'],
    'completed'  => ['label' => 'ສຳເລັດ', 'bg' => '#1e9e82'],
    'paused'     => ['label' => 'ຢຸດຊົ່ວຄາວ', 'bg' => '#f56565'],
    'pending'    => ['label' => 'ຄ້າງຢູ່', 'bg' => '#f6ad55'],
];

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <aside class="dashboard-sidebar d-none d-lg-block">
        <?php include '../includes/sidebar.php'; ?>
    </aside>

    <!-- Main Content -->
    <main class="dashboard-main">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-title">
                <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
                <p class="text-muted">ຍິນດີຕ້ອນຮັບກັບມາ, <?= htmlspecialchars(isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin') ?>!</p>
            </div>
            <div class="page-actions">
                <button class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-sync-alt"></i> ຣີເຟຣຊ
                </button>
                <button class="btn btn-primary btn-sm">
                    <i class="fas fa-download"></i> ສົ່ງອອກ
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <?php foreach ($stats as $stat): 
                $trend_up = strpos($stat['trend'], '+') !== false;
                $trend_color = $trend_up ? 'text-success' : 'text-danger';
                $trend_icon = $trend_up ? 'fa-arrow-up' : 'fa-arrow-down';
            ?>
            <div class="stat-card">
                <div class="stat-card-body">
                    <div class="stat-info">
                        <span class="stat-label"><?= htmlspecialchars($stat['title']) ?></span>
                        <span class="stat-value"><?= number_format($stat['value']) ?></span>
                        <span class="stat-trend <?= $trend_color ?>">
                            <i class="fas <?= $trend_icon ?> me-1"></i><?= $stat['trend'] ?>
                        </span>
                    </div>
                    <div class="stat-icon bg-<?= $stat['color'] ?>-light">
                        <i class="fas fa-<?= $stat['icon'] ?> text-<?= $stat['color'] ?>"></i>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Charts Section -->
        <div class="charts-row">
            <div class="chart-card chart-large">
                <div class="chart-header">
                    <h5><i class="fas fa-chart-area me-2"></i>ຄວາມສຳເລັດຂອງໂຄງການ (6 ເດືອນລ່າສຸດ)</h5>
                </div>
                <div class="chart-body">
                    <canvas id="projectChart"></canvas>
                </div>
            </div>

            <div class="chart-card chart-small">
                <div class="chart-header">
                    <h5><i class="fas fa-pie-chart me-2"></i>ສະຖານະວຽກ</h5>
                </div>
                <div class="chart-body">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Activities Table -->
        <div class="data-card">
            <div class="data-card-header">
                <h5><i class="fas fa-list me-2"></i>ກິດຈະກຳລ່າສຸດ</h5>
                <a href="#" class="btn btn-sm btn-link">ເບິ່ງທັງໝົດ</a>
            </div>
            <div class="data-card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ຊື່ໂຄງການ</th>
                                <th>ສະຖານະ</th>
                                <th>ຄວາມຄືບຫນ້າ</th>
                                <th>ວັນທີ່ອັບເດດ</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_activities as $act): 
                                $status = isset($status_map[$act['status']]) ? $status_map[$act['status']] : ['label' => $act['status'], 'bg' => '#6c757d'];
                                $progress = isset($act['progress']) ? (int)$act['progress'] : 0;
                                $progress_class = $progress >= 100 ? 'bg-success' : ($progress >= 50 ? 'bg-primary' : 'bg-warning');
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($act['name']) ?></strong></td>
                                <td><span class="badge-custom" style="background-color:<?= $status['bg'] ?>"><?= $status['label'] ?></span></td>
                                <td style="width: 180px;">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar <?= $progress_class ?>" style="width: <?= $progress ?>%"></div>
                                    </div>
                                    <small class="text-muted"><?= $progress ?>%</small>
                                </td>
                                <td><?= htmlspecialchars($act['updated_at']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
// กราฟเส้น: ความสำเร็จของโปรเจกต์
const ctx1 = document.getElementById('projectChart').getContext('2d');
new Chart(ctx1, {
    type: 'line',
    data: {
        labels: <?= json_encode($chart_data['labels']) ?>,
        datasets: [{
            label: 'ໂຄງການສຳເລັດ',
            data: <?= json_encode($chart_data['projects']) ?>,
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
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,0.05)' }
            },
            x: {
                grid: { display: false }
            }
        }
    }
});

// กราฟวงกลม: สถานะงาน
const ctx2 = document.getElementById('statusChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: ['ສຳເລັດ', 'ກຳລັງດຳເນີນ', 'ຄ້າງຢູ່', 'ຢຸດຊົ່ວຄາວ'],
        datasets: [{
            data: [320, 48, 15, 5],
            backgroundColor: ['#1e9e82', '#27bc9c', '#f6ad55', '#f56565'],
            borderWidth: 0,
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { usePointStyle: true, padding: 15 }
            }
        }
    }
});
</script>

<style>
/* ===== Layout ===== */
.dashboard-wrapper {
    display: flex;
    min-height: calc(100vh - 56px); /* หัก navbar */
    background-color: #f1f5f9;
}

.dashboard-sidebar {
    width: 260px;
    flex-shrink: 0;
    background: #fff;
    border-right: 1px solid #e2e8f0;
    overflow-y: auto;
}

.dashboard-main {
    flex: 1;
    padding: 28px 32px;
    overflow-x: hidden;
}

/* ===== Page Header ===== */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 12px;
}

.page-title h1 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 4px;
}

.page-title h1 i {
    color: #27bc9c;
    margin-right: 10px;
}

.page-title p {
    margin: 0;
    font-size: 0.9rem;
}

.page-actions {
    display: flex;
    gap: 8px;
}

.page-actions .btn-outline-secondary {
    border-color: #cbd5e1;
    color: #64748b;
}

.page-actions .btn-outline-secondary:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
}

.page-actions .btn-primary {
    background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%);
    border: none;
}

.page-actions .btn-primary:hover {
    background: linear-gradient(135deg, #24ab8e 0%, #1b8f75 100%);
}

/* ===== Stats Grid ===== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 28px;
}

.stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    border: 1px solid #e2e8f0;
    transition: all 0.25s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.06);
    border-color: #cbd5e1;
}

.stat-card-body {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.stat-info {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.stat-label {
    font-size: 0.82rem;
    color: #64748b;
    font-weight: 500;
}

.stat-value {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1e293b;
    line-height: 1.2;
}

.stat-trend {
    font-size: 0.8rem;
    font-weight: 600;
    white-space: nowrap;
}

.stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
}

/* สีพื้นหลังไอคอน */
.bg-primary-light { background-color: #dbeafe; }
.bg-success-light { background-color: #dcfce7; }
.bg-info-light    { background-color: #cffafe; }
.bg-warning-light { background-color: #fef9c3; }
.bg-danger-light  { background-color: #fee2e2; }

.text-primary { color: #2563eb !important; }
.text-success { color: #16a34a !important; }
.text-info    { color: #0891b2 !important; }
.text-warning { color: #ca8a04 !important; }

/* ===== Charts Row ===== */
.charts-row {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    margin-bottom: 28px;
}

@media (max-width: 991px) {
    .charts-row { grid-template-columns: 1fr; }
}

.chart-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    overflow: hidden;
}

.chart-header {
    padding: 18px 22px;
    border-bottom: 1px solid #f1f5f9;
}

.chart-header h5 {
    font-size: 0.95rem;
    font-weight: 600;
    color: #334155;
    margin: 0;
}

.chart-body {
    padding: 20px 22px;
    height: 300px;
}

/* ===== Data Card (Table) ===== */
.data-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    overflow: hidden;
}

.data-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 22px;
    border-bottom: 1px solid #f1f5f9;
}

.data-card-header h5 {
    font-size: 0.95rem;
    font-weight: 600;
    color: #334155;
    margin: 0;
}

.data-card-header .btn-link {
    color: #27bc9c;
    font-size: 0.85rem;
    font-weight: 500;
    text-decoration: none;
}

.data-card-header .btn-link:hover {
    color: #1e9e82;
    text-decoration: underline;
}

.data-card-body {
    padding: 0;
}

.data-card-body .table thead th {
    background: #f8fafc;
    color: #64748b;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 14px 22px;
    border-bottom: 1px solid #e2e8f0;
}

.data-card-body .table tbody td {
    padding: 14px 22px;
    color: #475569;
    font-size: 0.9rem;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
}

.data-card-body .table tbody tr:last-child td {
    border-bottom: none;
}

.data-card-body .table tbody tr:hover {
    background-color: #f8fafc;
}

.badge-custom {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    color: #fff;
}

.progress {
    background-color: #e2e8f0;
    border-radius: 3px;
}

/* Responsive */
@media (max-width: 767px) {
    .dashboard-main { padding: 16px; }
    .page-header { flex-direction: column; }
    .stats-grid { grid-template-columns: 1fr; }
}
</style>

<?php include '../includes/footer.php'; ?>
