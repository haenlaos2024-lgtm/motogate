<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Set default timezone
date_default_timezone_set('Asia/Vientiane');

// 1. Fetch Inspection Centers from Database
$db_error = false;
try {
    $stmt = $conn->prepare("SELECT * FROM inspection_centers ORDER BY id DESC");
    $stmt->execute();
    $inspection_centers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $db_error = true;
    $inspection_centers = []; // No mockup data fallback
}

// Filter logic
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$filtered = $inspection_centers;
if ($filter_status) {
    $filtered = array_filter($filtered, function($c) use ($filter_status) {
        return $c['status'] === $filter_status;
    });
}
if ($search) {
    $filtered = array_filter($filtered, function($c) use ($search) {
        $search = strtolower($search);
        return strpos(strtolower($c['name']), $search) !== false ||
               strpos(strtolower($c['location']), $search) !== false;
    });
}

// Stats
$total_centers = count($inspection_centers);
$active_centers = count(array_filter($inspection_centers, function($c) { return $c['status'] === 'active'; }));
$inactive_centers = $total_centers - $active_centers;
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-10 p-4">
            <?php if ($db_error): ?>
            <div class="alert alert-warning border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="d-flex">
                    <div class="me-3">
                        <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">ກວດພົບຂໍ້ຜິດພາດໃນການເຊື່ອມຕໍ່ຖານຂໍ້ມູນ!</h6>
                        <p class="small mb-2">ລະບົບກຳລັງສະແດງ "ຂໍ້ມູນສົມມຸດ" (Mockup) ເນື່ອງຈາກບໍ່ທັນມີ Table ໃນ Database ຂອງທ່ານ.</p>
                        <a href="../install_inspection_db.php" class="btn btn-sm btn-warning fw-bold" style="border-radius: 6px;">
                            <i class="fas fa-tools me-1"></i> ກົດບ່ອນນີ້ເພື່ອຕິດຕັ້ງ Table
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="container-fluid">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-warehouse me-2"></i>ສູນກວດກາເຕັກນິກ</h4>
                        <p class="text-muted small mb-0">ບໍລິຫານຈັດການຂໍ້ມູນສູນກວດກາເຕັກນິກທົ່ວປະເທດ</p>
                    </div>
                    <div>
                        <a href="inspection_center_add.php" class="btn btn-primary" style="background: #27bc9c; border: none; border-radius: 8px;">
                            <i class="fas fa-plus me-1"></i> ເພີ່ມສູນກວດກາເຕັກນິກ
                        </a>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm" style="border-left: 4px solid #27bc9c; border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small mb-1">ສູນທັງໝົດ</p>
                                        <h4 class="fw-bold mb-0"><?= $total_centers ?></h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #e6f7f3;">
                                        <i class="fas fa-warehouse fa-lg" style="color: #27bc9c;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm" style="border-left: 4px solid #16a34a; border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small mb-1">ເປີດບໍລິການ</p>
                                        <h4 class="fw-bold mb-0 text-success"><?= $active_centers ?></h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #f0fdf4;">
                                        <i class="fas fa-check-circle fa-lg" style="color: #16a34a;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm" style="border-left: 4px solid #dc2626; border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small mb-1">ປິດບໍລິການ</p>
                                        <h4 class="fw-bold mb-0 text-danger"><?= $inactive_centers ?></h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #fef2f2;">
                                        <i class="fas fa-times-circle fa-lg" style="color: #dc2626;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters & Search -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body p-3">
                        <form method="GET" class="row g-2 align-items-center">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" name="search" class="form-control bg-light border-0" placeholder="ຄົ້ນຫາຊື່ ຫຼື ທີ່ຕັ້ງ..." value="<?= htmlspecialchars($search) ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-select bg-light border-0">
                                    <option value="">ສະຖານະທັງໝົດ</option>
                                    <option value="active" <?= $filter_status === 'active' ? 'selected' : '' ?>>ເປີດບໍລິການ</option>
                                    <option value="inactive" <?= $filter_status === 'inactive' ? 'selected' : '' ?>>ປິດບໍລິການ</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-dark w-100" style="border-radius: 8px;">ຄົ້ນຫາ</button>
                            </div>
                            <?php if ($search || $filter_status): ?>
                            <div class="col-md-2">
                                <a href="inspection_centers.php" class="btn btn-light w-100 border" style="border-radius: 8px;">ລ້າງຟິວເຕີ</a>
                            </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 px-4 py-3 small fw-bold">ຊື່ສູນ</th>
                                    <th class="border-0 py-3 small fw-bold">ທີ່ຕັ້ງ</th>
                                    <th class="border-0 py-3 small fw-bold">ເບີໂທລະສັບ</th>
                                    <th class="border-0 py-3 small fw-bold">ຮອງຮັບ/ວັນ</th>
                                    <th class="border-0 py-3 small fw-bold text-center">ສະຖານະ</th>
                                    <th class="border-0 px-4 py-3 small fw-bold text-end">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($filtered)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="fas fa-folder-open fa-3x mb-3 d-block"></i>
                                        ບໍ່ພົບຂໍ້ມູນສູນກວດກາເຕັກນິກ
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($filtered as $center): ?>
                                    <tr>
                                        <td class="px-4">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded bg-light me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; overflow: hidden;">
                                                    <img src="<?= $center['logo'] ?: 'https://via.placeholder.com/40' ?>" alt="logo" style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark"><?= htmlspecialchars($center['name']) ?></div>
                                                    <div class="small text-muted">ID: #<?= str_pad($center['id'], 4, '0', STR_PAD_LEFT) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small text-truncate" style="max-width: 250px;"><i class="fas fa-map-marker-alt text-danger me-1"></i> <?= htmlspecialchars($center['location']) ?></div>
                                        </td>
                                        <td>
                                            <div class="small"><i class="fas fa-phone-alt text-success me-1"></i> <?= htmlspecialchars($center['phone']) ?></div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-info bg-opacity-10 text-info px-3">
                                                <i class="fas fa-car me-1"></i> <?= $center['capacity_per_day'] ?> ຄັນ
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($center['status'] === 'active'): ?>
                                                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">ເປີດບໍລິການ</span>
                                            <?php else: ?>
                                                <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3">ປິດບໍລິການ</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 text-end">
                                            <div class="btn-group">
                                                <a href="inspection_center_edit.php?id=<?= $center['id'] ?>" class="btn btn-sm btn-light border me-1" title="ແກ້ໄຂ" style="border-radius: 6px;">
                                                    <i class="fas fa-edit text-primary"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-light border text-danger" title="ລົບ" onclick="deleteCenter(<?= $center['id'] ?>, '<?= addslashes($center['name']) ?>')" style="border-radius: 6px;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination (Dummy) -->
                    <div class="card-footer bg-white border-0 p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small text-muted">ສະແດງ <?= count($filtered) ?> ຈາກ <?= $total_centers ?> ລາຍການ</span>
                            <nav>
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item disabled"><a class="page-link border-0" href="#"><i class="fas fa-chevron-left"></i></a></li>
                                    <li class="page-item active"><a class="page-link border-0" style="background: #27bc9c; color: white;" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link border-0 text-dark" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link border-0 text-dark" href="#"><i class="fas fa-chevron-right"></i></a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8f9fa; font-family: 'Noto Sans Lao', sans-serif; }
    .pagination .page-link:focus { box-shadow: none; }
    .btn-group .btn:hover { background-color: #f0f0f0; }
    .table-hover tbody tr:hover { background-color: #f8fdfc; }
</style>

<script>
function deleteCenter(id, name) {
    if (confirm('ທ່ານຕ້ອງການລົບຂໍ້ມູນສູນ "' + name + '" ແທ້ຫຼືບໍ່?')) {
        // In real app, redirect to delete action or use AJAX
        alert('ຟັງຊັນລົບຂໍ້ມູນ ID: ' + id + ' (' + name + ') ຍັງບໍ່ທັນເປີດໃຊ້ງານໃນ Demo');
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
