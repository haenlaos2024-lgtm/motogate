<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Sample mobile app customer data
$mobile_customers = [
    [
        'id' => 1,
        'first_name' => 'ສົມພອນ',
        'last_name' => 'ວົງສະຫວັນ',
        'gender' => 'male',
        'birth_date' => '1990-05-15',
        'phone' => '020-555-1234',
        'status' => 'active'
    ],
    [
        'id' => 2,
        'first_name' => 'ຄຳສີ',
        'last_name' => 'ພົມມະນີ',
        'gender' => 'female',
        'birth_date' => '1985-08-22',
        'phone' => '030-555-5678',
        'status' => 'active'
    ],
    [
        'id' => 3,
        'first_name' => 'ດວງດີ',
        'last_name' => 'ສຸວັນນະວົງ',
        'gender' => 'male',
        'birth_date' => '1992-03-10',
        'phone' => '021-555-9012',
        'status' => 'inactive'
    ],
    [
        'id' => 4,
        'first_name' => 'ສີສຸດ',
        'last_name' => 'ຈັນທະພົນ',
        'gender' => 'female',
        'birth_date' => '1988-12-05',
        'phone' => '054-555-3456',
        'status' => 'active'
    ],
];

// Filter logic
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$filtered = $mobile_customers;
if ($filter_status) {
    $filtered = array_filter($filtered, function($c) use ($filter_status) {
        return $c['status'] === $filter_status;
    });
}
if ($search) {
    $filtered = array_filter($filtered, function($c) use ($search) {
        $search = strtolower($search);
        return strpos(strtolower($c['first_name'] . ' ' . $c['last_name']), $search) !== false ||
               strpos(strtolower($c['phone']), $search) !== false;
    });
}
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
                <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-mobile-alt me-2"></i>ລູກຄ້າທີ່ສະໝັກໃຊ້ງານຜ່ານແອັບມືຖື</h4>
                <p class="text-muted small mb-0">ຈັດການຂໍ້ມູນລູກຄ້າທີ່ລົງທະບຽນຜ່ານແອັບພລິກເຄຊັນ</p>
            </div>
            <div>
                <button class="btn text-white" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); border: none;">
                    <i class="fas fa-download me-2"></i>ດາວໂຫຼດລາຍງານ
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm" style="border-left: 4px solid #27bc9c;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1">ລູກຄ້າທັງໝົດ</p>
                                <h5 class="fw-bold mb-0"><?= count($mobile_customers) ?></h5>
                            </div>
                            <div class="rounded-circle p-2" style="background: #e6f7f3;">
                                <i class="fas fa-users" style="color: #27bc9c;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm" style="border-left: 4px solid #16a34a;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1">ເປີດໃຊ້ງານ</p>
                                <h5 class="fw-bold mb-0"><?= count(array_filter($mobile_customers, function($c) { return $c['status'] === 'active'; })) ?></h5>
                            </div>
                            <div class="rounded-circle p-2" style="background: #e6f7f3;">
                                <i class="fas fa-check-circle" style="color: #16a34a;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm" style="border-left: 4px solid #dc2626;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1">ປິດໃຊ້ງານ</p>
                                <h5 class="fw-bold mb-0"><?= count(array_filter($mobile_customers, function($c) { return $c['status'] === 'inactive'; })) ?></h5>
                            </div>
                            <div class="rounded-circle p-2" style="background: #fef2f2;">
                                <i class="fas fa-times-circle" style="color: #dc2626;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm" style="border-left: 4px solid #f59e0b;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted small mb-1">ລົງທະບຽນວັນນີ້</p>
                                <h5 class="fw-bold mb-0">2</h5>
                            </div>
                            <div class="rounded-circle p-2" style="background: #fef3c7;">
                                <i class="fas fa-calendar-day" style="color: #f59e0b;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">ຄົ້ນຫາ</label>
                        <input type="text" class="form-control" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="ຊື່, ເບີໂທ, ແຜ່ນປ້າຍ...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">ສະຖານະ</label>
                        <select class="form-select" name="status">
                            <option value="">ທັງໝົດ</option>
                            <option value="active" <?= $filter_status === 'active' ? 'selected' : '' ?>>ເປີດໃຊ້ງານ</option>
                            <option value="inactive" <?= $filter_status === 'inactive' ? 'selected' : '' ?>>ປິດໃຊ້ງານ</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn w-100 text-white" style="background: #27bc9c; border: none;">
                            <i class="fas fa-search me-1"></i>ຄົ້ນຫາ
                        </button>
                    </div>
                    <div class="col-md-3">
                        <a href="customers.php" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-redo me-1"></i>ລ້າງຕົວເລືອກ
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Customer Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>ໂປຣໄຟລ໌</th>
                                <th>ຊື່</th>
                                <th>ນາມສະກຸນ</th>
                                <th>ເພດ</th>
                                <th>ວັນເດືອນປີເກີດ</th>
                                <th>ເບີໂທລະສັບ</th>
                                <th>ສະຖານະ</th>
                                <th class="text-end pe-4">ຈັດການ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($filtered as $c): ?>
                            <tr>
                                <td class="ps-4 fw-semibold"><?= $c['id'] ?></td>
                                <td>
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; font-weight: bold;">
                                        <?= substr($c['first_name'], 0, 1) ?>
                                    </div>
                                </td>
                                <td class="fw-semibold"><?= htmlspecialchars($c['first_name']) ?></td>
                                <td><?= htmlspecialchars($c['last_name']) ?></td>
                                <td>
                                    <?php if ($c['gender'] === 'male'): ?>
                                    <span class="badge" style="background-color: #dbeafe; color: #1e40af;"><i class="fas fa-mars me-1"></i>ຊາຍ</span>
                                    <?php else: ?>
                                    <span class="badge" style="background-color: #fce7f3; color: #be185d;"><i class="fas fa-venus me-1"></i>ຍິງ</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($c['birth_date']) ?></td>
                                <td><?= htmlspecialchars($c['phone']) ?></td>
                                <td>
                                    <?php if ($c['status'] === 'active'): ?>
                                    <span class="badge" style="background-color: #e6f7f3; color: #16a34a; font-size: 11px; padding: 5px 10px;"><i class="fas fa-check-circle me-1"></i>ເປີດໃຊ້ງານ</span>
                                    <?php else: ?>
                                    <span class="badge" style="background-color: #fef2f2; color: #dc2626; font-size: 11px; padding: 5px 10px;"><i class="fas fa-times-circle me-1"></i>ປິດໃຊ້ງານ</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4" style="white-space: nowrap;">
                                    <a href="customers_view.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-info text-white me-1" title="ເບີ່ງ">
                                        <i class="fas fa-eye me-1"></i>ເບີ່ງ
                                    </a>
                                    <a href="customers_edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning text-dark me-1" title="ແກ້ໄຂ">
                                        <i class="fas fa-edit me-1"></i>ແກ້ໄຂ
                                    </a>
                                    <button class="btn btn-sm btn-danger text-white" title="ລົບ" data-bs-toggle="modal" data-bs-target="#delCustomerModal<?= $c['id'] ?>">
                                        <i class="fas fa-trash me-1"></i>ລົບ
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($filtered)): ?>
                            <tr><td colspan="8" class="text-center py-5 text-muted">ບໍ່ພົບຂໍ້ມູນລູກຄ້າ</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php foreach ($mobile_customers as $c): ?>
<!-- DELETE MODAL -->
<div class="modal fade" id="delCustomerModal<?= $c['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0">
            <div class="modal-body text-center p-4">
                <i class="fas fa-trash-alt text-danger mb-3" style="font-size: 50px;"></i>
                <h5 class="fw-bold">ຢືນຢັນການລົບ?</h5>
                <p class="text-muted">ຕ້ອງການລົບລູກຄ້າ <br><span class="text-dark fw-bold"><?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?></span> ບໍ່?</p>
                <div class="d-flex gap-2 mt-4">
                    <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">ຍົກເລີກ</button>
                    <a href="customers.php?del=<?= $c['id'] ?>" class="btn btn-danger w-100">ລົບອອກ</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php require_once '../includes/footer.php'; ?>
