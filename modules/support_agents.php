<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ensure columns exist (One-time check/migration)
try {
    $conn->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS is_online BOOLEAN DEFAULT FALSE");
    $conn->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS chat_limit INT DEFAULT 10");
} catch(PDOException $e) {
    // Columns might already exist or IF NOT EXISTS not supported in some versions
}

// Handle Settings Update
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_settings') {
    $agent_id = (int)$_POST['agent_id'];
    $limit = (int)$_POST['chat_limit'];
    $status = $_POST['status'];
    
    try {
        $stmt = $conn->prepare("UPDATE users SET chat_limit = ?, status = ? WHERE id = ?");
        $stmt->execute([$limit, $status, $agent_id]);
        $message = "ອັບເດດການຕັ້ງຄ່າສຳເລັດ";
    } catch(PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Fetch Agents with real stats
$agents = [];
try {
    $sql = "SELECT u.id, u.username, u.full_name, u.role, u.status, u.is_online, u.chat_limit,
            (SELECT COUNT(*) FROM chats WHERE assigned_admin_id = u.id AND status != 'closed') as active_chats,
            (SELECT COUNT(*) FROM chats WHERE assigned_admin_id = u.id) as total_chats
            FROM users u 
            ORDER BY u.role ASC, u.full_name ASC";
    $agents = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log($e->getMessage());
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<style>
    body { background-color: #f4f7f6; }
    .agent-card { border-radius: 20px; border: none; transition: all 0.3s; height: 100%; }
    .agent-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    .avatar-large { width: 70px; height: 80px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: bold; }
    .status-indicator { width: 12px; height: 12px; border-radius: 50%; display: inline-block; margin-right: 5px; border: 2px solid white; }
    .status-online { background-color: #27bc9c; box-shadow: 0 0 0 2px rgba(39, 188, 156, 0.2); }
    .status-offline { background-color: #94a3b8; }
    .progress { height: 6px; border-radius: 10px; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <?php if ($message): ?>
                <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius: 12px;">
                    <i class="fas fa-info-circle me-2"></i> <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-user-tie me-2"></i>ຈັດການທີມແອດມິນ (Chat Agents)</h4>
                    <p class="text-muted small mb-0">ກວດສອບສະຖານະ ແລະ ຈັດການສິດຂອງທີມງານທີ່ຕອບແຊັດ</p>
                </div>
            </div>

            <div class="row g-4">
                <?php foreach ($agents as $agent): 
                    $usage_pct = $agent['chat_limit'] > 0 ? round(($agent['active_chats'] / $agent['chat_limit']) * 100) : 0;
                    $progress_class = $usage_pct > 80 ? 'bg-danger' : ($usage_pct > 50 ? 'bg-warning' : 'bg-success');
                ?>
                <div class="col-md-4 col-xl-3">
                    <div class="card agent-card p-4 shadow-sm text-center">
                        <div class="position-relative d-inline-block mx-auto mb-3">
                            <div class="avatar-large <?= $agent['role'] === 'admin' ? 'bg-soft-danger text-danger' : 'bg-soft-primary text-primary' ?>">
                                <?= mb_substr($agent['full_name'] ?: $agent['username'], 0, 1) ?>
                            </div>
                            <span class="status-indicator <?= $agent['is_online'] ? 'status-online' : 'status-offline' ?> position-absolute" style="bottom: 5px; right: 5px;"></span>
                        </div>
                        
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($agent['full_name'] ?: $agent['username']) ?></h6>
                        <p class="text-muted small mb-3">@<?= htmlspecialchars($agent['username']) ?></p>
                        
                        <div class="d-flex justify-content-center gap-2 mb-3">
                            <span class="badge <?= $agent['role'] === 'admin' ? 'bg-danger' : 'bg-primary' ?> bg-opacity-10 <?= $agent['role'] === 'admin' ? 'text-danger' : 'text-primary' ?> rounded-pill px-3 text-uppercase" style="font-size: 10px;">
                                <?= $agent['role'] ?>
                            </span>
                            <span class="badge <?= $agent['is_online'] ? 'bg-success' : 'bg-secondary' ?> bg-opacity-10 <?= $agent['is_online'] ? 'text-success' : 'text-secondary' ?> rounded-pill px-3" style="font-size: 10px;">
                                <?= $agent['is_online'] ? 'Online' : 'Offline' ?>
                            </span>
                        </div>
                        
                        <div class="text-start mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-muted">Chat Load</small>
                                <small class="fw-bold"><?= $agent['active_chats'] ?> / <?= $agent['chat_limit'] ?></small>
                            </div>
                            <div class="progress">
                                <div class="progress-bar <?= $progress_class ?>" style="width: <?= min($usage_pct, 100) ?>%"></div>
                            </div>
                        </div>

                        <div class="border-top pt-3 mt-2">
                            <div class="d-flex justify-content-around">
                                <div class="text-center">
                                    <h6 class="fw-bold mb-0"><?= number_format($agent['total_chats']) ?></h6>
                                    <small class="text-muted" style="font-size: 10px;">ທັງໝົດ</small>
                                </div>
                                <div class="text-center">
                                    <h6 class="fw-bold mb-0"><?= $agent['status'] === 'active' ? 'Active' : 'Inactive' ?></h6>
                                    <small class="text-muted" style="font-size: 10px;">ສະຖານະ</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3 d-flex gap-2">
                            <a href="chat_archives.php?search=<?= urlencode($agent['username']) ?>" class="btn btn-sm btn-light w-100 border" style="border-radius: 8px;">ປະຫວັດ</a>
                            <button class="btn btn-sm btn-outline-primary" style="border-radius: 8px;" onclick='openSettings(<?= json_encode($agent) ?>)'><i class="fas fa-cog"></i></button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <div class="col-md-4 col-xl-3">
                    <a href="users.php" class="text-decoration-none h-100">
                        <div class="card agent-card p-4 shadow-sm text-center border-dashed d-flex flex-column align-items-center justify-content-center h-100" style="border: 2px dashed #ddd; background: transparent; min-height: 320px;">
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-plus text-muted fa-lg"></i>
                            </div>
                            <h6 class="text-muted fw-bold">ເພີ່ມແອດມິນໃໝ່</h6>
                            <p class="small text-muted">ຈັດການຜ່ານລະບົບຜູ້ໃຊ້</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Settings Modal -->
<div class="modal fade" id="agentSettingsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">ຕັ້ງຄ່າແອດມິນ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_settings">
                    <input type="hidden" name="agent_id" id="setting_agent_id">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ຊື່ແອດມິນ</label>
                        <input type="text" id="setting_agent_name" class="form-control bg-light border-0" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">ຂີດຈຳກັດການແຊັດ (Chat Limit)</label>
                        <input type="number" name="chat_limit" id="setting_chat_limit" class="form-control" min="1" max="50" required>
                        <small class="text-muted">ຈຳນວນແຊັດສູງສຸດທີ່ແອດມິນສາມາດຮັບໄດ້ພ້ອມກັນ</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">ສະຖານະການເຮັດວຽກ</label>
                        <select name="status" id="setting_status" class="form-select">
                            <option value="active">Active (ພ້ອມຮັບວຽກ)</option>
                            <option value="inactive">Inactive (ປິດຮັບວຽກຊົ່ວຄາວ)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">ຍົກເລີກ</button>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm" style="background: #27bc9c; border: none; border-radius: 8px;">ບັນທຶກການຕັ້ງຄ່າ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openSettings(agent) {
    document.getElementById('setting_agent_id').value = agent.id;
    document.getElementById('setting_agent_name').value = agent.full_name || agent.username;
    document.getElementById('setting_chat_limit').value = agent.chat_limit;
    document.getElementById('setting_status').value = agent.status;
    new bootstrap.Modal(document.getElementById('agentSettingsModal')).show();
}
</script>

<?php require_once '../includes/footer.php'; ?>

