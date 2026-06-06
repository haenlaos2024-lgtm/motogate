<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Set default timezone
date_default_timezone_set('Asia/Vientiane');

// Sample Insurance Companies Data
$insurance_companies = [
    [
        'id' => 1,
        'logo' => 'https://via.placeholder.com/50',
        'name' => 'Lao-Viet Insurance',
        'description' => 'ບໍລິສັດ ປະກັນໄພ ລາວ-ຫວຽດ',
        'status' => 'active',
        'packages_count' => 12,
        'created_at' => '2023-01-15'
    ],
    [
        'id' => 2,
        'logo' => 'https://via.placeholder.com/50',
        'name' => 'Allianz Insurance Laos',
        'description' => 'ບໍລິສັດ ອາລິອັນຊ໌ ປະກັນໄພ ລາວ',
        'status' => 'active',
        'packages_count' => 8,
        'created_at' => '2023-02-20'
    ],
    [
        'id' => 3,
        'logo' => 'https://via.placeholder.com/50',
        'name' => 'Tokio Marine Insurance',
        'description' => 'ບໍລິສັດ ໂຕກຽວ ມາຣິນ ປະກັນໄພ',
        'status' => 'active',
        'packages_count' => 5,
        'created_at' => '2023-03-10'
    ],
    [
        'id' => 4,
        'logo' => 'https://via.placeholder.com/50',
        'name' => 'MSH Insurance',
        'description' => 'ບໍລິສັດ ເອັມເອັສເອັສ ປະກັນໄພ',
        'status' => 'inactive',
        'packages_count' => 0,
        'created_at' => '2023-04-05'
    ],
];

/* 
// Example of fetching from database
try {
    $stmt = $conn->prepare("SELECT * FROM insurance_companies ORDER BY id DESC");
    $stmt->execute();
    $insurance_companies = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // error_log($e->getMessage());
}
*/

// Filter logic
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$filtered = $insurance_companies;
if ($filter_status) {
    $filtered = array_filter($filtered, function($c) use ($filter_status) {
        return $c['status'] === $filter_status;
    });
}
if ($search) {
    $filtered = array_filter($filtered, function($c) use ($search) {
        $search = strtolower($search);
        return strpos(strtolower($c['name']), $search) !== false ||
               strpos(strtolower($c['description']), $search) !== false;
    });
}

// Stats
$total_companies = count($insurance_companies);
$active_companies = count(array_filter($insurance_companies, function($c) { return $c['status'] === 'active'; }));
$inactive_companies = $total_companies - $active_companies;
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-10 p-4">
            <div class="container-fluid">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-building me-2"></i>ຈັດການບໍລິສັດປະກັນໄພ</h4>
                        <p class="text-muted small mb-0">ບໍລິຫານຈັດການຂໍ້ມູນບໍລິສັດປະກັນໄພ ແລະ ແພັກເກັດຕ່າງໆ</p>
                    </div>
                    <div>
                        <a href="insurance_company_add.php" class="btn text-white" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); border: none; border-radius: 8px;">
                            <i class="fas fa-plus me-2"></i>ເພີ່ມບໍລິສັດໃໝ່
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
                                        <p class="text-muted small mb-1">ບໍລິສັດທັງໝົດ</p>
                                        <h4 class="fw-bold mb-0"><?= $total_companies ?></h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #e6f7f3;">
                                        <i class="fas fa-building fa-lg" style="color: #27bc9c;"></i>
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
                                        <p class="text-muted small mb-1">ເປີດໃຊ້ງານ</p>
                                        <h4 class="fw-bold mb-0 text-success"><?= $active_companies ?></h4>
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
                                        <p class="text-muted small mb-1">ປິດໃຊ້ງານ</p>
                                        <h4 class="fw-bold mb-0 text-danger"><?= $inactive_companies ?></h4>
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
                                    <input type="text" name="search" class="form-control bg-light border-0" placeholder="ຄົ້ນຫາຊື່ບໍລິສັດ..." value="<?= htmlspecialchars($search) ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-select bg-light border-0">
                                    <option value="">ສະຖານະທັງໝົດ</option>
                                    <option value="active" <?= $filter_status === 'active' ? 'selected' : '' ?>>ເປີດໃຊ້ງານ</option>
                                    <option value="inactive" <?= $filter_status === 'inactive' ? 'selected' : '' ?>>ປິດໃຊ້ງານ</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-dark w-100" style="border-radius: 8px;">ຄົ້ນຫາ</button>
                            </div>
                            <?php if ($search || $filter_status): ?>
                            <div class="col-md-2">
                                <a href="insurance_companies.php" class="btn btn-light w-100 border" style="border-radius: 8px;">ລ້າງຟິວເຕີ</a>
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
                                    <th class="border-0 px-4 py-3 small fw-bold">ໂລໂກ້</th>
                                    <th class="border-0 py-3 small fw-bold">ຊື່ບໍລິສັດ</th>
                                    <th class="border-0 py-3 small fw-bold">ແພັກເກັດ</th>
                                    <th class="border-0 py-3 small fw-bold">ວັນທີເພີ່ມ</th>
                                    <th class="border-0 py-3 small fw-bold text-center">ສະຖານະ</th>
                                    <th class="border-0 px-4 py-3 small fw-bold text-end">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($filtered)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="fas fa-folder-open fa-3x mb-3 d-block"></i>
                                        ບໍ່ພົບຂໍ້ມູນບໍລິສັດປະກັນໄພ
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($filtered as $company): ?>
                                    <tr>
                                        <td class="px-4">
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; overflow: hidden;">
                                                <img src="<?= $company['logo'] ?>" alt="logo" style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($company['name']) ?></div>
                                            <div class="small text-muted"><?= htmlspecialchars($company['description']) ?></div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-info bg-opacity-10 text-info px-3">
                                                <i class="fas fa-box-open me-1"></i> <?= $company['packages_count'] ?> ແພັກເກັດ
                                            </span>
                                        </td>
                                        <td class="small text-muted">
                                            <?= date('d/m/Y', strtotime($company['created_at'])) ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($company['status'] === 'active'): ?>
                                                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">ເປີດໃຊ້ງານ</span>
                                            <?php else: ?>
                                                <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3">ປິດໃຊ້ງານ</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 text-end">
                                            <div class="btn-group">
                                                <a href="insurance_company_edit.php?id=<?= $company['id'] ?>" class="btn btn-sm btn-light border me-1" title="ແກ້ໄຂ">
                                                    <i class="fas fa-edit text-primary"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-light border text-danger" title="ລົບ" onclick="deleteCompany(<?= $company['id'] ?>, '<?= $company['name'] ?>')">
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
                            <span class="small text-muted">ສະແດງ <?= count($filtered) ?> ຈາກ <?= $total_companies ?> ລາຍການ</span>
                            <nav>
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item disabled"><a class="page-link border-0" href="#"><i class="fas fa-chevron-left"></i></a></li>
                                    <li class="page-item active"><a class="page-link border-0" style="background: #27bc9c;" href="#">1</a></li>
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
function deleteCompany(id, name) {
    if (confirm('ທ່ານຕ້ອງການລົບຂໍ້ມູນບໍລິສັດ "' + name + '" ແທ້ຫຼືບໍ່?')) {
        // In real app, redirect to delete action
        // window.location.href = 'insurance_company_delete.php?id=' + id;
        alert('ຟັງຊັນລົບຂໍ້ມູນ: ' + name);
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
