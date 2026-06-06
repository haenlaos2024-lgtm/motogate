<?php
session_start();

$page_title = 'ຈັດການຜູ້ໃຊ້ - MotoGate';

// Roles ที่ใช้ในระบบ
$all_roles = ['superadmin', 'admin', 'bank', 'police', 'inspection', 'roadtax'];
$all_perms = ['create' => 'ເພີ່ມ', 'read' => 'ອ່ານ', 'update' => 'ແກ້ໄຂ', 'delete' => 'ລົບ'];

// ข้อมูลตัวอย่างผู้ใช้
$users = [
    ['id' => 1, 'username' => 'superadmin', 'full_name' => 'Super Admin', 'email' => 'super@motogate.la', 'phone' => '+856 20 1111 0000', 'status' => 'active', 'roles' => ['superadmin'], 'perms' => ['create', 'read', 'update', 'delete']],
    ['id' => 2, 'username' => 'admin01', 'full_name' => 'Admin One', 'email' => 'admin@motogate.la', 'phone' => '+856 20 2222 1111', 'status' => 'active', 'roles' => ['admin'], 'perms' => ['create', 'read', 'update']],
    ['id' => 3, 'username' => 'bank01', 'full_name' => 'Bank Staff', 'email' => 'bank@motogate.la', 'phone' => '+856 20 3333 2222', 'status' => 'active', 'roles' => ['bank'], 'perms' => ['read']],
    ['id' => 4, 'username' => 'police01', 'full_name' => 'Police Officer', 'email' => 'police@motogate.la', 'phone' => '+856 20 4444 3333', 'status' => 'inactive', 'roles' => ['police'], 'perms' => ['read', 'update']],
    ['id' => 5, 'username' => 'inspect01', 'full_name' => 'Inspector', 'email' => 'inspect@motogate.la', 'phone' => '+856 20 5555 4444', 'status' => 'active', 'roles' => ['inspection'], 'perms' => ['create', 'read', 'update']],
    ['id' => 6, 'username' => 'road01', 'full_name' => 'Road Tax Staff', 'email' => 'road@motogate.la', 'phone' => '+856 20 6666 5555', 'status' => 'active', 'roles' => ['roadtax'], 'perms' => ['read', 'update']],
];

// Filter
$filter_role = isset($_GET['role']) ? $_GET['role'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$filtered = $users;
if ($filter_role) {
    $filtered = array_filter($filtered, function($u) use ($filter_role) {
        return in_array($filter_role, $u['roles']);
    });
}
if ($filter_status) {
    $filtered = array_filter($filtered, function($u) use ($filter_status) {
        return $u['status'] === $filter_status;
    });
}
if ($search) {
    $filtered = array_filter($filtered, function($u) use ($search) {
        return stripos($u['username'], $search) !== false || stripos($u['full_name'], $search) !== false || stripos($u['email'], $search) !== false;
    });
}

// Badge สี Role
$role_colors = [
    'superadmin'  => '#dc2626',
    'admin'       => '#ea580c',
    'bank'        => '#0891b2',
    'police'      => '#4f46e5',
    'inspection'  => '#16a34a',
    'roadtax'     => '#7c3aed',
];

require_once '../config/db.php';
require_once '../includes/activity_logger.php';

// Handle Actions (Conceptual/Demo Implementation)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;

    if (isset($_POST['username'])) {
        // Add User
        $new_username = $_POST['username'];
        log_activity($conn, $current_user_id, 'create_user', 'Users', "Created new user account: $new_username");
        // header("Location: users.php?success=1"); exit();
    }
    
    if (isset($_POST['user_id']) && !isset($_POST['delete_id'])) {
        // Edit User
        $edit_id = $_POST['user_id'];
        log_activity($conn, $current_user_id, 'edit_user', 'Users', "Updated user account ID: $edit_id");
    }

    if (isset($_POST['delete_id'])) {
        // Delete User
        $del_id = $_POST['delete_id'];
        log_activity($conn, $current_user_id, 'delete_user', 'Users', "Deleted user account ID: $del_id");
    }
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>

        <!-- Main Content -->
        <div class="col-lg-10 p-4">
            <!-- Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div>
                    <h1 class="h3 fw-bold text-dark">
                        <i class="fas fa-users-cog me-2" style="color: #27bc9c;"></i>ຈັດການຜູ້ໃຊ້ລະບົບ
                    </h1>
                    <p class="text-muted small mb-0">ຈັດການຜູ້ໃຊ້ ກຳນົດສິດ ແລະ ບົດບາດ</p>
                </div>
                <button class="btn px-3" data-bs-toggle="modal" data-bs-target="#addUserModal"
                        style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; border: none;">
                    <i class="fas fa-plus me-2"></i>ເພີ່ມຜູ້ໃຊ້
                </button>
            </div>

            <!-- Filters -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-3">
                    <form method="GET" class="row g-2 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label small text-muted mb-1">ຄົ້ນຫາ</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" class="form-control border-start-0" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="ຊື່, username, email...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted mb-1">ບົດບາດ</label>
                            <select class="form-select" name="role">
                                <option value="">-- ທັງຫມົດ --</option>
                                <?php foreach ($all_roles as $r): ?>
                                <option value="<?= $r ?>" <?= $filter_role === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted mb-1">ສະຖານະ</label>
                            <select class="form-select" name="status">
                                <option value="">-- ທັງຫມົດ --</option>
                                <option value="active" <?= $filter_status === 'active' ? 'selected' : '' ?>>ເປີດໃຊ້ງານ</option>
                                <option value="inactive" <?= $filter_status === 'inactive' ? 'selected' : '' ?>>ປິດໃຊ້ງານ</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn w-100" style="background: #27bc9c; color: white;"><i class="fas fa-filter"></i> ກອງ</button>
                            <a href="users.php" class="btn btn-light border w-100" title="ລ້າງ"><i class="fas fa-undo"></i></a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Users Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4" style="width: 50px;">#</th>
                                    <th>ຜູ້ໃຊ້</th>
                                    <th>ບົດບາດ</th>
                                    <th>ສິດທິ</th>
                                    <th>ສະຖານະ</th>
                                    <th class="text-end pe-4" style="width: 160px;">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($filtered as $u): ?>
                                <tr>
                                    <td class="ps-4 text-muted"><?= $u['id'] ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                                 style="width: 40px; height: 40px; background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; font-weight: 600; font-size: 14px;">
                                                <?= strtoupper(substr($u['full_name'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <p class="mb-0 fw-semibold" style="font-size: 14px;"><?= htmlspecialchars($u['full_name']) ?></p>
                                                <small class="text-muted">@<?= htmlspecialchars($u['username']) ?> &middot; <?= htmlspecialchars($u['email']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php foreach ($u['roles'] as $r): ?>
                                        <span class="badge me-1" style="background-color: <?= isset($role_colors[$r]) ? $role_colors[$r] : '#666' ?>; font-size: 11px; padding: 5px 10px;">
                                            <?= ucfirst($r) ?>
                                        </span>
                                        <?php endforeach; ?>
                                    </td>
                                    <td>
                                        <?php foreach ($u['perms'] as $p): ?>
                                        <span class="badge bg-light text-dark border me-1" style="font-size: 10px; padding: 4px 8px;">
                                            <?= isset($all_perms[$p]) ? $all_perms[$p] : $p ?>
                                        </span>
                                        <?php endforeach; ?>
                                    </td>
                                    <td>
                                        <?php if ($u['status'] === 'active'): ?>
                                        <span class="badge" style="background-color: #e6f7f3; color: #16a34a; font-size: 11px; padding: 5px 10px;"><i class="fas fa-check-circle me-1"></i>ເປີດໃຊ້ງານ</span>
                                        <?php else: ?>
                                        <span class="badge" style="background-color: #fef2f2; color: #dc2626; font-size: 11px; padding: 5px 10px;"><i class="fas fa-times-circle me-1"></i>ປິດໃຊ້ງານ</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="pe-4">
                                        <div class="d-flex justify-content-end gap-1">
                                            <button class="btn btn-sm text-white" title="ເບີ່ງ" data-bs-toggle="modal" data-bs-target="#viewUserModal<?= $u['id'] ?>" style="background: #27bc9c; font-size: 12px; border: none; white-space: nowrap;">
                                                <i class="fas fa-eye me-1"></i>ເບີ່ງ
                                            </button>
                                            <button class="btn btn-sm text-white" title="ແກ້ໄຂ" data-bs-toggle="modal" data-bs-target="#editUserModal<?= $u['id'] ?>" style="background: #f6ad55; font-size: 12px; border: none; white-space: nowrap;">
                                                <i class="fas fa-pen me-1"></i>ແກ້ໄຂ
                                            </button>
                                            <button class="btn btn-sm text-white" title="ລົບ" data-bs-toggle="modal" data-bs-target="#delUserModal<?= $u['id'] ?>" style="background: #f56565; font-size: 12px; border: none; white-space: nowrap;">
                                                <i class="fas fa-trash me-1"></i>ລົບ
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($filtered)): ?>
                                <tr><td colspan="6" class="text-center py-5 text-muted">ບໍ່ພົບຂໍ້ມູນຜູ້ໃຊ້</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-2 px-4">
                    <small class="text-muted">ສະແດງ <?= count($filtered) ?> ຈາກ <?= count($users) ?> ລາຍການ</small>
                    <nav>
                        <ul class="pagination pagination-sm mb-0" style="--bs-pagination-active-bg: #27bc9c; --bs-pagination-active-border-color: #27bc9c;">
                            <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-chevron-left"></i></a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODALS ==================== -->

<!-- ADD USER MODAL -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%);">
                <h5 class="modal-title text-white"><i class="fas fa-user-plus me-2"></i>ເພີ່ມຜູ້ໃຊ້ໃໝ່</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ຊື່ຜູ້ໃຊ້ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" required style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ຊື່ ແລະ ນາມສະກຸນ <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="full_name" required style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ອີເມວ</label>
                            <input type="email" class="form-control" name="email" style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ເບີໂທລະສັບ</label>
                            <input type="text" class="form-control" name="phone" style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ລະຫັດຜ່ານ <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" required style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ຢືນຢັນລະຫັດຜ່ານ <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password_confirm" required style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">ບົດບາດ (Role) <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                <?php foreach ($all_roles as $r): ?>
                                <div class="col-4 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="<?= $r ?>" id="role_add_<?= $r ?>"
                                               style="border-color: #27bc9c;">
                                        <label class="form-check-label small" for="role_add_<?= $r ?>" style="font-size: 13px;">
                                            <?= ucfirst($r) ?>
                                        </label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">ສິດທິ (Permissions)</label>
                            <div class="row g-2">
                                <?php foreach ($all_perms as $key => $label): ?>
                                <div class="col-3 col-md-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="perms[]" value="<?= $key ?>" id="perm_add_<?= $key ?>"
                                               style="border-color: #27bc9c;" checked>
                                        <label class="form-check-label small" for="perm_add_<?= $key ?>" style="font-size: 13px;"><?= $label ?></label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ສະຖານະ</label>
                            <select class="form-select" name="status" style="border-color: #e2e8f0;">
                                <option value="active" selected>ເປີດໃຊ້ງານ</option>
                                <option value="inactive">ປິດໃຊ້ງານ</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">ຍົກເລີກ</button>
                    <button type="submit" class="btn px-4" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; border: none;">
                        <i class="fas fa-save me-2"></i>ບັນທຶກ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach ($users as $u): ?>
<!-- EDIT USER MODAL -->
<div class="modal fade" id="editUserModal<?= $u['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #f6ad55 0%, #ea580c 100%);">
                <h5 class="modal-title text-white"><i class="fas fa-pen me-2"></i>ແກ້ໄຂຜູ້ໃຊ້: <?= htmlspecialchars($u['username']) ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ຊື່ຜູ້ໃຊ້</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($u['username']) ?>" readonly style="background: #f8f9fa; border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ຊື່ ແລະ ນາມສະກຸນ</label>
                            <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($u['full_name']) ?>" style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ອີເມວ</label>
                            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($u['email']) ?>" style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ເບີໂທລະສັບ</label>
                            <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($u['phone']) ?>" style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ລະຫັດຜ່ານໃໝ່ (ເວັ້ນວ່າງຖ້າບໍ່ຕ້ອງການປ່ຽນ)</label>
                            <input type="password" class="form-control" name="new_password" style="border-color: #e2e8f0;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">ສະຖານະ</label>
                            <select class="form-select" name="status" style="border-color: #e2e8f0;">
                                <option value="active" <?= $u['status'] === 'active' ? 'selected' : '' ?>>ເປີດໃຊ້ງານ</option>
                                <option value="inactive" <?= $u['status'] === 'inactive' ? 'selected' : '' ?>>ປິດໃຊ້ງານ</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">ບົດບາດ (Role)</label>
                            <div class="row g-2">
                                <?php foreach ($all_roles as $r): ?>
                                <div class="col-4 col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" value="<?= $r ?>" id="role_edit_<?= $u['id'] ?>_<?= $r ?>"
                                            <?= in_array($r, $u['roles']) ? 'checked' : '' ?> style="border-color: #27bc9c;">
                                        <label class="form-check-label small" for="role_edit_<?= $u['id'] ?>_<?= $r ?>" style="font-size: 13px;"><?= ucfirst($r) ?></label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">ສິດທິ (Permissions)</label>
                            <div class="row g-2">
                                <?php foreach ($all_perms as $key => $label): ?>
                                <div class="col-3 col-md-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="perms[]" value="<?= $key ?>" id="perm_edit_<?= $u['id'] ?>_<?= $key ?>"
                                            <?= in_array($key, $u['perms']) ? 'checked' : '' ?> style="border-color: #27bc9c;">
                                        <label class="form-check-label small" for="perm_edit_<?= $u['id'] ?>_<?= $key ?>" style="font-size: 13px;"><?= $label ?></label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">ຍົກເລີກ</button>
                    <button type="submit" class="btn px-4" style="background: linear-gradient(135deg, #f6ad55 0%, #ea580c 100%); color: white; border: none;">
                        <i class="fas fa-save me-2"></i>ບັນທຶກ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- VIEW USER MODAL -->
<div class="modal fade" id="viewUserModal<?= $u['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%);">
                <h5 class="modal-title text-white"><i class="fas fa-user me-2"></i>ຂໍ້ມູນຜູ້ໃຊ້</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center"
                         style="width: 70px; height: 70px; background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; font-weight: 700; font-size: 28px;">
                        <?= strtoupper(substr($u['full_name'], 0, 1)) ?>
                    </div>
                    <h5 class="mt-3 mb-1 fw-bold"><?= htmlspecialchars($u['full_name']) ?></h5>
                    <p class="text-muted mb-0">@<?= htmlspecialchars($u['username']) ?></p>
                </div>
                <div class="row g-3">
                    <div class="col-6"><small class="text-muted">ອີເມວ</small><p class="mb-0 fw-semibold"><?= htmlspecialchars($u['email']) ?></p></div>
                    <div class="col-6"><small class="text-muted">ເບີໂທ</small><p class="mb-0 fw-semibold"><?= htmlspecialchars($u['phone']) ?></p></div>
                    <div class="col-6"><small class="text-muted">ສະຖານະ</small>
                        <p class="mb-0"><?php if ($u['status'] === 'active'): ?><span class="badge" style="background-color: #e6f7f3; color: #16a34a;">ເປີດໃຊ້ງານ</span><?php else: ?><span class="badge" style="background-color: #fef2f2; color: #dc2626;">ປິດໃຊ້ງານ</span><?php endif; ?></p>
                    </div>
                    <div class="col-12"><small class="text-muted">ບົດບາດ</small>
                        <div class="mt-1">
                            <?php foreach ($u['roles'] as $r): ?>
                            <span class="badge me-1" style="background-color: <?= isset($role_colors[$r]) ? $role_colors[$r] : '#666' ?>; font-size: 11px;"><?= ucfirst($r) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-12"><small class="text-muted">ສິດທິ</small>
                        <div class="mt-1">
                            <?php foreach ($u['perms'] as $p): ?>
                            <span class="badge bg-light text-dark border me-1" style="font-size: 10px;"><?= isset($all_perms[$p]) ? $all_perms[$p] : $p ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">ປິດ</button>
            </div>
        </div>
    </div>
</div>

<!-- DELETE CONFIRM MODAL -->
<div class="modal fade" id="delUserModal<?= $u['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-4 text-center">
                <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3"
                     style="width: 60px; height: 60px; background: #fef2f2; color: #f56565;">
                    <i class="fas fa-trash-alt" style="font-size: 24px;"></i>
                </div>
                <h5 class="fw-bold mb-2">ຢືນຢັນການລົບ?</h5>
                <p class="text-muted small mb-4">ຕ້ອງການລົບຜູ້ໃຊ້ <strong><?= htmlspecialchars($u['full_name']) ?></strong> ບໍ່? การດຳເນີນການນີ້ບໍ່ສາມາດເຮັດຄືນໄດ້.</p>
                <form method="POST" action="">
                    <input type="hidden" name="delete_id" value="<?= $u['id'] ?>">
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">ຍົກເລີກ</button>
                        <button type="submit" class="btn px-4" style="background: #f56565; color: white; border: none;">
                            <i class="fas fa-trash me-2"></i>ລົບ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<style>
.form-control:focus, .form-select:focus {
    border-color: #27bc9c;
    box-shadow: 0 0 0 0.2rem rgba(39, 188, 156, 0.15);
}
.form-check-input:checked {
    background-color: #27bc9c;
    border-color: #27bc9c;
}
.table-hover tbody tr:hover {
    background-color: #f0fdf9;
}
.page-item.active .page-link {
    background-color: #27bc9c;
    border-color: #27bc9c;
}
</style>

<?php include '../includes/footer.php'; ?>
