<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';
require_once '../includes/activity_logger.php';

$page_title = 'Activity Logs - MotoGate';

// Set timezone
date_default_timezone_set('Asia/Vientiane');

// ============================================
// Data Fetching Logic (with Fallback Mock Data)
// ============================================

$logs = [];
$has_table = false;
try {
    $stmt = $conn->query("SHOW TABLES LIKE 'activity_logs'");
    $has_table = ($stmt->rowCount() > 0);
} catch (PDOException $e) { $has_table = false; }

if ($has_table) {
    // REAL DATA LOGIC
    $filter_user = isset($_GET['user_id']) ? $_GET['user_id'] : '';
    $filter_module = isset($_GET['module']) ? $_GET['module'] : '';
    $search = isset($_GET['search']) ? $_GET['search'] : '';

    $query = "SELECT l.*, u.username, u.full_name 
              FROM activity_logs l 
              LEFT JOIN users u ON l.user_id = u.id 
              WHERE 1=1";
    $params = [];

    if ($filter_user) { $query .= " AND l.user_id = :uid"; $params[':uid'] = $filter_user; }
    if ($filter_module) { $query .= " AND l.module = :mod"; $params[':mod'] = $filter_module; }
    if ($search) { $query .= " AND l.description LIKE :search"; $params[':search'] = "%$search%"; }

    $query .= " ORDER BY l.created_at DESC LIMIT 100";
    
    try {
        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) { $logs = []; }
} else {
    // --- MOCK DATA FOR DEMO ---
    $logs = [
        ['id' => 1, 'username' => 'superadmin', 'full_name' => 'Super Admin', 'action' => 'login', 'module' => 'Auth', 'description' => 'User logged into the system', 'ip_address' => '192.168.1.1', 'created_at' => date('Y-m-d H:i:s')],
        ['id' => 2, 'username' => 'admin01', 'full_name' => 'Admin One', 'action' => 'edit_vehicle', 'module' => 'Vehicle', 'description' => 'Updated details for vehicle กນ 1234', 'ip_address' => '192.168.1.5', 'created_at' => date('Y-m-d H:i:s', strtotime('-15 minutes'))],
        ['id' => 3, 'username' => 'road01', 'full_name' => 'Road Tax Staff', 'action' => 'add_payment', 'module' => 'Road Tax', 'description' => 'Recorded road tax payment for ກຊ 8888', 'ip_address' => '10.0.0.12', 'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour'))],
        ['id' => 4, 'username' => 'superadmin', 'full_name' => 'Super Admin', 'action' => 'delete_user', 'module' => 'Users', 'description' => 'Deleted user account: police02', 'ip_address' => '192.168.1.1', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))],
        ['id' => 5, 'username' => 'inspect01', 'full_name' => 'Inspector', 'action' => 'pass_inspection', 'module' => 'Inspection', 'description' => 'Passed inspection for vehicle ປກສ 4567', 'ip_address' => '172.16.0.45', 'created_at' => date('Y-m-d H:i:s', strtotime('-3 hours'))],
    ];
}

$modules = ['Auth', 'Users', 'Vehicle', 'Insurance', 'Road Tax', 'Inspection', 'Chat'];
?>

<style>
    :root { 
        --primary-color: #27bc9c; 
        --secondary-color: #1e9e82;
        --bg-light: #f8fafc;
    }
    body { background-color: var(--bg-light); font-family: 'Noto Sans Lao', sans-serif; }
    .logs-container { padding: 1.5rem; }
    
    .log-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .log-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
    
    .action-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 20px;
        text-transform: uppercase;
    }
    .module-badge {
        font-size: 10px;
        font-weight: 600;
        background: #f1f5f9;
        color: #475569;
        padding: 2px 8px;
        border-radius: 4px;
        margin-right: 8px;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0 shadow-sm bg-white" style="min-height: 100vh;">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-10 logs-container">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1" style="color: var(--primary-color);">
                        <i class="fas fa-history me-2"></i>Activity Logs / Audit Trail
                    </h4>
                    <p class="text-muted small mb-0">ຕິດຕາມການເຄື່ອນໄຫວ ແລະ ປະຫວັດການໃຊ້ງານລະບົບ</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-white border shadow-sm px-3" onclick="window.location.reload()">
                        <i class="fas fa-sync-alt me-2"></i>ຣີເຟຣຊ
                    </button>
                    <?php if(!$has_table): ?>
                    <div class="alert alert-info py-2 px-3 mb-0 small" style="border-radius: 10px;">
                        <i class="fas fa-info-circle me-1"></i> Mode: Demo (No DB Table Found)
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Filters -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                <div class="card-body p-3">
                    <form method="GET" class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small text-muted mb-1">ຄົ້ນຫາ</label>
                            <input type="text" name="search" class="form-control" placeholder="ລາຍລະອຽດ..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted mb-1">ໂມດູນ</label>
                            <select name="module" class="form-select">
                                <option value="">ທັງໝົດ</option>
                                <?php foreach($modules as $m): ?>
                                <option value="<?= $m ?>" <?= (isset($_GET['module']) && $_GET['module'] === $m) ? 'selected' : '' ?>><?= $m ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted mb-1">ວັນທີ</label>
                            <input type="date" class="form-control" name="date" value="<?= isset($_GET['date']) ? $_GET['date'] : '' ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-dark w-100"><i class="fas fa-filter me-1"></i>ກອງ</button>
                        </div>
                        <div class="col-md-1">
                            <a href="activity_logs.php" class="btn btn-light border w-100" title="ລ້າງ"><i class="fas fa-undo"></i></a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Logs Table -->
            <div class="log-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 small fw-bold px-4 py-3">ເວລາ</th>
                                <th class="border-0 small fw-bold py-3">ຜູ້ໃຊ້</th>
                                <th class="border-0 small fw-bold py-3">ການກະທຳ</th>
                                <th class="border-0 small fw-bold py-3">ລາຍລະອຽດ</th>
                                <th class="border-0 small fw-bold px-4 py-3 text-end">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($logs as $log): ?>
                            <tr>
                                <td class="px-4 small text-muted">
                                    <div class="fw-bold text-dark"><?= date('H:i:s', strtotime($log['created_at'])) ?></div>
                                    <?= date('d/m/Y', strtotime($log['created_at'])) ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-size: 12px; font-weight: 600;">
                                            <?= mb_substr($log['full_name'], 0, 1) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold small"><?= $log['full_name'] ?></div>
                                            <div class="text-muted" style="font-size: 11px;">@<?= $log['username'] ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="module-badge"><?= $log['module'] ?></span>
                                    <?php 
                                        $action_color = 'bg-secondary';
                                        if(strpos($log['action'], 'login') !== false) $action_color = 'bg-success';
                                        if(strpos($log['action'], 'delete') !== false) $action_color = 'bg-danger';
                                        if(strpos($log['action'], 'edit') !== false || strpos($log['action'], 'update') !== false) $action_color = 'bg-warning text-dark';
                                        if(strpos($log['action'], 'add') !== false || strpos($log['action'], 'create') !== false) $action_color = 'bg-info text-dark';
                                    ?>
                                    <span class="badge action-badge <?= $action_color ?>"><?= $log['action'] ?></span>
                                </td>
                                <td class="small"><?= $log['description'] ?></td>
                                <td class="text-end px-4">
                                    <code class="small text-muted"><?= $log['ip_address'] ?></code>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 py-3 px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted">ສະແດງ <?= count($logs) ?> ລາຍການລ່າສຸດ</span>
                        <nav>
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-chevron-left"></i></a></li>
                                <li class="page-item active"><a class="page-link" style="background: var(--primary-color); border-color: var(--primary-color);" href="#">1</a></li>
                                <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Database Setup Script (Hidden Comment) -->
            <!-- 
            CREATE TABLE activity_logs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT,
                action VARCHAR(50),
                module VARCHAR(50),
                description TEXT,
                ip_address VARCHAR(45),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
            );
            -->
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
