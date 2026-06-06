<?php
// Garage Center Module
// This file contains the garage center functionality

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Set default timezone
date_default_timezone_set('Asia/Vientiane');

// Mockup Data Fallback
$mockup_garages = [
    [
        'id' => 1,
        'name' => 'ອູ່ສ້ອມແປງລົດ ໄຊຊະນະ',
        'location' => 'ບ້ານສີຫອມ, ເມືອງຈັນທະບູລີ, ນະຄອນຫຼວງວຽງຈັນ',
        'phone' => '020 55123456',
        'owner_name' => 'ທ່ານ ໄຊຊະນະ',
        'status' => 'active',
        'rating' => 4.5
    ],
    [
        'id' => 2,
        'name' => 'ສູນບໍລິການສ້ອມແປງ ມິດຕະພາບ',
        'location' => 'ບ້ານດົງໂດກ, ເມືອງໄຊທານີ, ນະຄອນຫຼວງວຽງຈັນ',
        'phone' => '020 22334455',
        'owner_name' => 'ທ່ານ ສົມພອນ',
        'status' => 'active',
        'rating' => 4.8
    ],
    [
        'id' => 3,
        'name' => 'ອູ່ສ້ອມແປງດ່ວນ ຫຼັກ 5',
        'location' => 'ບ້ານທົ່ງກາງ, ເມືອງສີສັດຕະນາກ, ນະຄອນຫຼວງວຽງຈັນ',
        'phone' => '020 99887766',
        'owner_name' => 'ທ່ານ ຄຳໃສ',
        'status' => 'inactive',
        'rating' => 4.2
    ]
];

// 1. Fetch Garage Centers from Database
$db_error = false;
try {
    $stmt = $conn->prepare("SELECT * FROM garage_centers ORDER BY id DESC");
    $stmt->execute();
    $garage_centers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // If table exists but no data, we could still use mockup for demo
    if (empty($garage_centers)) {
        $garage_centers = $mockup_garages;
    }
} catch(PDOException $e) {
    $db_error = true;
    $garage_centers = $mockup_garages; // Fallback to mockup on error
}

// Filter logic
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$filtered = $garage_centers;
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
$total_centers = count($garage_centers);
$active_centers = count(array_filter($garage_centers, function($c) { return $c['status'] === 'active'; }));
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
                        <p class="small mb-2">ລະບົບກຳລັງສະແດງ "ຂໍ້ມູນສົມມຸດ" (Mockup) ເນື່ອງຈາກບໍ່ທັນມີ Table `garage_centers` ໃນ Database ຂອງທ່ານ.</p>
                        <a href="../install_garage_db.php" class="btn btn-sm btn-warning fw-bold" style="border-radius: 6px;">
                            <i class="fas fa-tools me-1"></i> ກົດບ່ອນນີ້ເພື່ອຕິດຕັ້ງ Table ສູນສ້ອມແປງ
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="container-fluid">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-tools me-2"></i>ສູນສ້ອມແປງລົດ</h4>
                        <p class="text-muted small mb-0">ບໍລິຫານຈັດການຂໍ້ມູນສູນສ້ອມແປງລົດ (ອູ່ສ້ອມແປງ) ໃນລະບົບ</p>
                    </div>
                    <div>
                        <a href="garage_center_add.php" class="btn btn-primary" style="background: #27bc9c; border: none; border-radius: 8px;">
                            <i class="fas fa-plus me-1"></i> ເພີ່ມສູນສ້ອມແປງ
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
                        <div class="card border-0 shadow-sm" style="border-left: 4px solid #28a745; border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small mb-1">ເປີດບໍລິການ</p>
                                        <h4 class="fw-bold mb-0 text-success"><?= $active_centers ?></h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #e8f5e9;">
                                        <i class="fas fa-check-circle fa-lg text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm" style="border-left: 4px solid #dc3545; border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small mb-1">ປິດບໍລິການ</p>
                                        <h4 class="fw-bold mb-0 text-danger"><?= $inactive_centers ?></h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #ffebee;">
                                        <i class="fas fa-times-circle fa-lg text-danger"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search and Filter -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                    <div class="card-body p-3">
                        <form method="GET" class="row g-2">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" name="search" class="form-control border-start-0" placeholder="ຄົ້ນຫາຊື່ສູນ ຫຼື ສະຖານທີ່..." value="<?= htmlspecialchars($search) ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select name="status" class="form-select">
                                    <option value="">ທຸກສະຖານະ</option>
                                    <option value="active" <?= $filter_status === 'active' ? 'selected' : '' ?>>ເປີດບໍລິການ</option>
                                    <option value="inactive" <?= $filter_status === 'inactive' ? 'selected' : '' ?>>ປິດບໍລິການ</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-light w-100 fw-bold border">ກອງຂໍ້ມູນ</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Centers Table -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4 py-3 border-0">ຊື່ສູນສ້ອມແປງ</th>
                                    <th class="py-3 border-0">ສະຖານທີ່</th>
                                    <th class="py-3 border-0">ເບີໂທລະສັບ</th>
                                    <th class="py-3 border-0">ສະຖານະ</th>
                                    <th class="py-3 border-0 text-center">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($filtered)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="fas fa-folder-open fa-3x text-muted mb-3 d-block"></i>
                                        <p class="text-muted">ບໍ່ພົບຂໍ້ມູນສູນສ້ອມແປງ</p>
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($filtered as $center): ?>
                                    <tr>
                                        <td class="px-4">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-light p-2 me-3">
                                                    <i class="fas fa-tools text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold"><?= htmlspecialchars($center['name']) ?></div>
                                                    <div class="text-muted small">ID: #<?= $center['id'] ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($center['location']) ?></td>
                                        <td><?= htmlspecialchars($center['phone']) ?></td>
                                        <td>
                                            <?php if ($center['status'] === 'active'): ?>
                                                <span class="badge bg-success-soft text-success px-3 py-2" style="border-radius: 20px;">ເປີດບໍລິການ</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-soft text-danger px-3 py-2" style="border-radius: 20px;">ປິດບໍລິການ</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="garage_center_edit.php?id=<?= $center['id'] ?>" class="btn btn-sm btn-outline-primary" style="border-radius: 6px;">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="btn btn-sm btn-outline-danger ms-1" style="border-radius: 6px;" onclick="confirmDelete(<?= $center['id'] ?>)">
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
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-success-soft { background-color: #e8f5e9; }
    .bg-danger-soft { background-color: #ffebee; }
    .table thead th { font-weight: 600; color: #475569; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; }
    .btn-outline-primary:hover { background-color: #27bc9c; border-color: #27bc9c; color: white; }
</style>

<script>
function confirmDelete(id) {
    if (confirm('ທ່ານແນ່ໃຈບໍ່ວ່າຕ້ອງການລຶບສູນສ້ອມແປງນີ້?')) {
        // Logic for deletion
        window.location.href = 'garage_center_delete.php?id=' + id;
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
