<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Set default timezone
date_default_timezone_set('Asia/Vientiane');

// --- DATABASE & MOCKUP LOGIC ---
$brands = [];
$total_brands = 0;
$active_brands = 0;
$error = '';

try {
    // Check if table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'vehicle_brands'");
    $has_table = ($table_check->rowCount() > 0);

    if ($has_table) {
        // Handle Delete
        if (isset($_GET['delete'])) {
            $id = intval($_GET['delete']);
            $stmt = $conn->prepare("DELETE FROM vehicle_brands WHERE id = ?");
            $stmt->execute([$id]);
            header("Location: vehicle_brands.php?msg=deleted");
            exit();
        }

        // Filter logic
        $filter_status = isset($_GET['status']) ? $_GET['status'] : '';
        $search = isset($_GET['search']) ? $_GET['search'] : '';

        $query = "SELECT * FROM vehicle_brands WHERE 1=1";
        $params = [];

        if ($filter_status) {
            $query .= " AND status = ?";
            $params[] = $filter_status;
        }
        if ($search) {
            $query .= " AND name LIKE ?";
            $params[] = "%$search%";
        }
        $query .= " ORDER BY id DESC";

        $stmt = $conn->prepare($query);
        $stmt->execute($params);
        $brands = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Stats
        $total_brands = $conn->query("SELECT COUNT(*) FROM vehicle_brands")->fetchColumn();
        $active_brands = $conn->query("SELECT COUNT(*) FROM vehicle_brands WHERE status = 'active'")->fetchColumn();
    } else {
        throw new Exception("Table 'vehicle_brands' not found");
    }
} catch (Exception $e) {
    // --- DATA MOCKUP FOR DEMO ---
    $filter_status = isset($_GET['status']) ? $_GET['status'] : '';
    $search = isset($_GET['search']) ? $_GET['search'] : '';

    $brands = [
        ['id' => 1, 'name' => 'TOYOTA', 'status' => 'active'],
        ['id' => 2, 'name' => 'HONDA', 'status' => 'active'],
        ['id' => 3, 'name' => 'MAZDA', 'status' => 'active'],
        ['id' => 4, 'name' => 'MITSUBISHI', 'status' => 'active'],
        ['id' => 5, 'name' => 'ISUZU', 'status' => 'active'],
        ['id' => 6, 'name' => 'FORD', 'status' => 'active'],
        ['id' => 7, 'name' => 'HYUNDAI', 'status' => 'active'],
        ['id' => 8, 'name' => 'KIA', 'status' => 'inactive'],
        ['id' => 9, 'name' => 'BYD', 'status' => 'active'],
        ['id' => 10, 'name' => 'GWM', 'status' => 'active'],
    ];
    
    // Filter Mockup Data
    if ($filter_status) {
        $brands = array_filter($brands, function($b) use ($filter_status) { return $b['status'] === $filter_status; });
    }
    if ($search) {
        $brands = array_filter($brands, function($b) use ($search) { 
            return stripos($b['name'], $search) !== false; 
        });
    }

    $total_brands = 10;
    $active_brands = 9;
    $error = "(DEMO)";
}

$page_title = 'ຍີ່ຫໍ້ລົດ - MotoGate';
?>

<style>
.brand-logo {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    object-fit: cover;
    background: #f8fafc;
}
.status-badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.status-active { background: #dcfce7; color: #16a34a; }
.status-inactive { background: #fee2e2; color: #dc2626; }
.data-table th {
    background: #f8fafc;
    font-weight: 600;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 12px 15px;
}
.data-table td {
    padding: 12px 15px;
    vertical-align: middle;
    font-size: 14px;
}
.info-card {
    background: white;
    border-radius: 12px;
    padding: 15px;
    border-left: 4px solid #27bc9c;
}
.origin-flag {
    display: inline-block;
    padding: 3px 10px;
    background: #f1f5f9;
    border-radius: 15px;
    font-size: 12px;
    color: #64748b;
}
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-10 p-4">
            <div class="container-fluid">
                
                <?php if ($error): ?>
                    <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius: 12px; background-color: #e0f2fe; color: #0369a1;">
                        <i class="fas fa-info-circle me-2"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-trademark me-2"></i>ຍີ່ຫໍ້ລົດ</h4>
                        <p class="text-muted small mb-0">ຊື່ຍີ່ຫໍ້</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="vehicle.php" class="btn btn-outline-secondary">
                            <i class="fas fa-car me-2"></i>ໜ້າຈັດການພາຫະນະ
                        </a>
                        
                        <!-- Dropdown Button -->
<div class="dropdown d-inline-block">
    <button class="btn text-white dropdown-toggle" type="button" id="vehicleActions" data-bs-toggle="dropdown" aria-expanded="false" 
            style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); border: none; border-radius: 8px; padding: 8px 20px;">
        <i class="fas fa-plus-circle me-2"></i>ຈັດການຂໍ້ມູນລົດ
    </button>
    
    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="vehicleActions" style="border-radius: 10px; border: none; overflow: hidden;">
        <li>
            <a class="dropdown-item py-2" href="vehicle_brand_add.php">
                <i class="fas fa-car me-2 text-success"></i>ເພີ່ມຍີ່ຫໍ້ໃໝ່
            </a>
        </li>
        <li>
            <a class="dropdown-item py-2" href="vehicle_type_add.php">
                <i class="fas fa-layer-group me-2 text-success"></i>ເພີ່ມ Type/Category
            </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <a class="dropdown-item py-2" href="vehicle_color_add.php">
                <i class="fas fa-palette me-2 text-success"></i>ເພີ່ມ Color
            </a>
        </li>
        <li>
            <a class="dropdown-item py-2" href="vehicle_plate_add.php">
                <i class="fas fa-id-card me-2 text-success"></i>ສີປ້າຍທະບຽນ
            </a>
        </li>
        <li>
            <a class="dropdown-item py-2" href="vehicle_usage_add.php">
                <i class="fas fa-tasks me-2 text-success"></i>ປະເພດການນຳໃຊ້
            </a>
        </li>
    </ul>
</div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="info-card" style="border-left-color: #27bc9c;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted small mb-1">ຍີ່ຫໍ້ທັງໝົດ</p>
                                    <h5 class="fw-bold mb-0"><?= $total_brands ?></h5>
                                </div>
                                <div class="rounded-circle p-2" style="background: #e6f7f3;">
                                    <i class="fas fa-trademark fa-lg" style="color: #27bc9c;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-card" style="border-left-color: #16a34a;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted small mb-1">ຍີ່ຫໍ້ທີ່ໃຊ້ງານ</p>
                                    <h5 class="fw-bold mb-0 text-success"><?= $active_brands ?></h5>
                                </div>
                                <div class="rounded-circle p-2" style="background: #f0fdf4;">
                                    <i class="fas fa-check-circle fa-lg text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-card" style="border-left-color: #dc2626;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted small mb-1">ຍີ່ຫໍ້ທີ່ປິດໃຊ້ງານ</p>
                                    <h5 class="fw-bold mb-0 text-danger"><?= $total_brands - $active_brands ?></h5>
                                </div>
                                <div class="rounded-circle p-2" style="background: #fef2f2;">
                                    <i class="fas fa-times-circle fa-lg text-danger"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body p-3">
                        <form method="GET" class="row g-2 align-items-end">
                            <div class="col-md-4">
                                <label class="small text-muted mb-1">ຄົ້ນຫາ</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" name="search" class="form-control bg-light border-0" placeholder="ຊື່ຍີ່ຫໍ້..." value="<?= htmlspecialchars($search) ?>">
                                </div>
                            </div>
                           
                            <div class="col-md-3">
                                <label class="small text-muted mb-1">ສະຖານະ</label>
                                <select name="status" class="form-select bg-light border-0">
                                    <option value="">ທັງໝົດ</option>
                                    <option value="active" <?= $filter_status === 'active' ? 'selected' : '' ?>>ເປີດໃຊ້ງານ</option>
                                    <option value="inactive" <?= $filter_status === 'inactive' ? 'selected' : '' ?>>ປິດໃຊ້ງານ</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-dark w-100" style="border-radius: 8px;">
                                    <i class="fas fa-filter me-2"></i>ກອງ
                                </button>
                                <?php if ($search || $filter_status): ?>
                                <a href="vehicle_brands.php" class="btn btn-light w-100 border mt-2" style="border-radius: 8px;">ລ້າງ</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table data-table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 60px;">#</th>
                                        <th>ຊື່ຍີ່ຫໍ້</th>
                                        <th>ສະຖານະ</th>
                                        <th class="text-center">ຈັດການ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; foreach ($brands as $brand):
                                        $status_info = [
                                            'active' => ['class' => 'status-active', 'label' => 'ເປີດໃຊ້ງານ'],
                                            'inactive' => ['class' => 'status-inactive', 'label' => 'ປິດໃຊ້ງານ']
                                        ];
                                        $s = isset($status_info[$brand['status']]) ? $status_info[$brand['status']] : $status_info['active'];
                                    ?>
                                    <tr>
                                        <td class="text-muted"><?= $i++ ?></td>
                                        <td>
                                            <strong style="font-size: 16px;"><?= $brand['name'] ?></strong>
                                        </td>
                                        <td>
                                            <span class="status-badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="vehicle_brand_view.php?id=<?= $brand['id'] ?>" class="btn btn-sm btn-outline-primary" title="ເບິ່ງ">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="vehicle_brand_edit.php?id=<?= $brand['id'] ?>" class="btn btn-sm btn-outline-success" title="ແກ້ໄຂ">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="btn btn-sm btn-outline-danger" title="ລົບ" onclick="confirmDelete(<?= $brand['id'] ?>, '<?= htmlspecialchars($brand['name']) ?>')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <i class="fas fa-exclamation-triangle text-danger" style="font-size: 50px;"></i>
                <h5 class="fw-bold mt-3">ຢືນຢັນການລົບ?</h5>
                <p class="text-muted">ທ່ານແນ່ໃຈບໍ່ວ່າຕ້ອງການລົບຍີ່ຫໍ້ <strong id="deleteBrandName"></strong>?<br>
                <small class="text-danger">ການກະທຳນີ້ບໍ່ສາມາດຍົກເລີກໄດ້</small></p>
                <div class="d-flex gap-2 justify-content-center mt-4">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">ຍົກເລີກ</button>
                    <a href="#" id="deleteLink" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>ຢືນຢັນລົບ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, name) {
    document.getElementById('deleteBrandName').textContent = name;
    document.getElementById('deleteLink').href = 'vehicle_brands.php?delete=' + id;
    var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>

<?php include '../includes/footer.php'; ?>
