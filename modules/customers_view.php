<?php
// Customer data (same as customers.php)
$mobile_customers = [
    [
        'id' => 1,
        'title' => 'ທ້າວ',
        'first_name' => 'ສົມພອນ',
        'last_name' => 'ວົງສະຫວັນ',
        'gender' => 'male',
        'birth_date' => '1990-05-15',
        'phone' => '020-555-1234',
        'status' => 'active',
        'occupation' => 'ພະນັກງານ',
        'id_card' => '856010319900515',
        'driver_license' => '1234567',
        'email' => 'customer1@gmail.com',
        'address' => ['village' => 'ໂພນໄຊ', 'district' => 'ໄຊເສດຖາ', 'province' => 'ນະຄອນຫຼວງວຽງຈັນ']
    ],
    [
        'id' => 2,
        'title' => 'ນາງ',
        'first_name' => 'ຄຳສີ',
        'last_name' => 'ພົມມະນີ',
        'gender' => 'female',
        'birth_date' => '1985-08-22',
        'phone' => '030-555-5678',
        'status' => 'active',
        'occupation' => 'ຄ້າຂາຍ',
        'id_card' => '856010319850822',
        'driver_license' => '2345678',
        'email' => 'customer2@gmail.com',
        'address' => ['village' => 'ທ່າລາດ', 'district' => 'ຈັນທະບູລີ', 'province' => 'ນະຄອນຫຼວງວຽງຈັນ']
    ],
    [
        'id' => 3,
        'title' => 'ທ້າວ',
        'first_name' => 'ດວງດີ',
        'last_name' => 'ສຸວັນນະວົງ',
        'gender' => 'male',
        'birth_date' => '1992-03-10',
        'phone' => '021-555-9012',
        'status' => 'inactive',
        'occupation' => 'ຊ່າງ',
        'id_card' => '856010319920310',
        'driver_license' => '3456789',
        'email' => 'customer3@gmail.com',
        'address' => ['village' => 'ສີສະຫວາດ', 'district' => 'ສີສະຫວາດ', 'province' => 'ນະຄອນຫຼວງວຽງຈັນ']
    ],
    [
        'id' => 4,
        'title' => 'ນາງ',
        'first_name' => 'ສີສຸດ',
        'last_name' => 'ຈັນທະພົນ',
        'gender' => 'female',
        'birth_date' => '1988-12-05',
        'phone' => '054-555-3456',
        'status' => 'active',
        'occupation' => 'ຄູອາຈານ',
        'id_card' => '856010319881205',
        'driver_license' => '4567890',
        'email' => 'customer4@gmail.com',
        'address' => ['village' => 'ບຶງຂະຫຍອງ', 'district' => 'ສີໂຄດຕະບອງ', 'province' => 'ນະຄອນຫຼວງວຽງຈັນ']
    ],
    [
        'id' => 87,
        'title' => 'ທ້າວ',
        'first_name' => 'ທິນນະກອນ',
        'last_name' => 'ສົມໄຊຜົນ',
        'gender' => 'male',
        'birth_date' => '29/07/1997',
        'phone' => '+8562091875239',
        'status' => 'active',
        'occupation' => 'ພະນັກງານ',
        'id_card' => '856010319970196',
        'driver_license' => '0852584',
        'email' => 'vviengaloun20@gmail.com',
        'address' => ['village' => 'ໂພນໄຊ', 'district' => 'ໄຊເສດຖາ', 'province' => 'ນະຄອນຫຼວງວຽງຈັນ'],
        'vehicles' => [
            [
                'id' => 1,
                'brand' => 'HONDA',
                'model' => 'Click',
                'type' => 'ລົດຈັກ',
                'plate_no' => 'ດຂ 5977',
                'province' => 'ນະຄອນຫຼວງວຽງຈັນ',
                'exp_status' => 'confirm',
                'pay_status' => 'pending'
            ]
        ]
    ],
];

// Get customer ID from URL
$customer_id = isset($_GET['id']) ? $_GET['id'] : 0;

// Find customer by ID
$customer = null;
foreach ($mobile_customers as $c) {
    if ($c['id'] == $customer_id) {
        $customer = $c;
        break;
    }
}

// If customer not found, redirect back (BEFORE any output)
if (!$customer) {
    header('Location: customers.php');
    exit;
}

$page_title = 'ຂໍ້ມູນລູກຄ້າ: ' . $customer['first_name'] . ' ' . $customer['last_name'];

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-10 p-4">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1" style="color: #27bc9c;">
                        <i class="fas fa-user me-2"></i>ຂໍ້ມູນລູກຄ້າ
                    </h4>
                    <p class="text-muted small mb-0">ລາຍລະອຽດຂໍ້ມູນລູກຄ້າໃນລະບົບ</p>
                </div>
                <div>
                    <a href="customers.php" class="btn btn-outline-secondary me-2">
                        <i class="fas fa-arrow-left me-2"></i>ກັບຄືນ
                    </a>
                    <a href="customers_edit.php?id=<?= $customer['id'] ?>" class="btn text-white" style="background: linear-gradient(135deg, #1fb807bd 0%, #1fb807bd 100%); border: none;">
                        <i class="fas fa-edit me-2"></i>ແກ້ໄຂ
                    </a>
                </div>
            </div>

            <div class="row g-4">
                <!-- Profile Card -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 text-center">
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); color: white; font-size: 48px; font-weight: bold;">
                                <?= substr($customer['first_name'], 0, 1) ?>
                            </div>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']) ?></h5>
                            <p class="text-muted small mb-3">
                                <?php if ($customer['status'] === 'active'): ?>
                                <span class="badge" style="background-color: #e6f7f3; color: #16a34a;">
                                    <i class="fas fa-check-circle me-1"></i>ເປີດໃຊ້ງານ
                                </span>
                                <?php else: ?>
                                <span class="badge" style="background-color: #fef2f2; color: #dc2626;">
                                    <i class="fas fa-times-circle me-1"></i>ປິດໃຊ້ງານ
                                </span>
                                <?php endif; ?>
                            </p>
                            <div class="text-start small text-muted">
                                <p class="mb-1"><i class="fas fa-id-card me-2" style="color: #27bc9c;"></i>ID: <?= htmlspecialchars($customer['id']) ?></p>
                                <p class="mb-1"><i class="fas fa-phone me-2" style="color: #27bc9c;"></i><?= htmlspecialchars($customer['phone']) ?></p>
                                <p class="mb-0"><i class="fas fa-envelope me-2" style="color: #27bc9c;"></i><?= htmlspecialchars($customer['email']) ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- ID Card Image -->
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-id-card me-2" style="color: #27bc9c;"></i>ຮູບບັດປະຈຳຕົວ</h6>
                        </div>
                        <div class="card-body p-4 text-center">
                            <?php if (isset($customer['id_card_image']) && $customer['id_card_image']): ?>
                                <img src="<?= htmlspecialchars($customer['id_card_image']) ?>" class="img-fluid rounded" style="max-height: 200px;" alt="ID Card">
                            <?php else: ?>
                                <div class="text-muted py-4">
                                    <i class="fas fa-id-card" style="font-size: 48px; opacity: 0.3;"></i>
                                    <p class="mt-2 mb-0">ບໍ່ມີຮູບບັດປະຈຳຕົວ</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Driver License Image -->
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-drivers-license me-2" style="color: #27bc9c;"></i>ຮູບໃບຂັບຂີ່</h6>
                        </div>
                        <div class="card-body p-4 text-center">
                            <?php if (isset($customer['driver_license_image']) && $customer['driver_license_image']): ?>
                                <img src="<?= htmlspecialchars($customer['driver_license_image']) ?>" class="img-fluid rounded" style="max-height: 200px;" alt="Driver License">
                            <?php else: ?>
                                <div class="text-muted py-4">
                                    <i class="fas fa-drivers-license" style="font-size: 48px; opacity: 0.3;"></i>
                                    <p class="mt-2 mb-0">ບໍ່ມີຮູບໃບຂັບຂີ່</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Details -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2" style="color: #27bc9c;"></i>ຂໍ້ມູນສ່ວນຕົວ</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="text-muted small">ຊື່</label>
                                    <div class="fw-semibold fs-5"><?= htmlspecialchars($customer['title'] . ' ' . $customer['first_name']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">ນາມສະກຸນ</label>
                                    <div class="fw-semibold fs-5"><?= htmlspecialchars($customer['last_name']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">ເພດ</label>
                                    <div class="fw-semibold">
                                        <?php if ($customer['gender'] === 'male'): ?>
                                        <span class="badge" style="background-color: #dbeafe; color: #1e40af;"><i class="fas fa-mars me-1"></i>ຊາຍ</span>
                                        <?php else: ?>
                                        <span class="badge" style="background-color: #fce7f3; color: #be185d;"><i class="fas fa-venus me-1"></i>ຍິງ</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">ວັນເດືອນປີເກີດ</label>
                                    <div class="fw-semibold"><?= htmlspecialchars($customer['birth_date']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">ອາຊີບ</label>
                                    <div class="fw-semibold"><?= htmlspecialchars($customer['occupation']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">ເລກບັດປະຈຳຕົວ</label>
                                    <div class="fw-semibold font-monospace"><?= htmlspecialchars($customer['id_card']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">ເລກໃບຂັບຂີ່</label>
                                    <div class="fw-semibold font-monospace"><?= htmlspecialchars($customer['driver_license']) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-address-book me-2" style="color: #27bc9c;"></i>ຂໍ້ມູນຕິດຕໍ່</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="text-muted small">ເບີໂທລະສັບ</label>
                                    <div class="fw-semibold"><i class="fas fa-phone me-2 text-success"></i><?= htmlspecialchars($customer['phone']) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-muted small">ອີເມລ</label>
                                    <div class="fw-semibold"><i class="fas fa-envelope me-2 text-primary"></i><?= htmlspecialchars($customer['email']) ?></div>
                                </div>
                                <div class="col-12">
                                    <label class="text-muted small">ທີ່ຢູ່</label>
                                    <div class="fw-semibold">
                                        <i class="fas fa-map-marker-alt me-2 text-danger"></i>
                                        ບ້ານ <?= htmlspecialchars($customer['address']['village']) ?>, 
                                        ເມືອງ <?= htmlspecialchars($customer['address']['district']) ?>, 
                                        ແຂວງ <?= htmlspecialchars($customer['address']['province']) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vehicles Section -->
            <?php if (isset($customer['vehicles']) && !empty($customer['vehicles'])): ?>
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-car me-2" style="color: #27bc9c;"></i>ພາຫະນະ</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>ຮູບ</th>
                                    <th>ຍີ່ຫໍ້</th>
                                    <th>ລຸ້ນ</th>
                                    <th>ປະເພດ</th>
                                    <th>ເລກທະບຽນ</th>
                                    <th>ສະຖານະ</th>
                                    <th>ການຊຳລະ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($customer['vehicles'] as $v): ?>
                                <tr>
                                    <td class="fw-semibold"><?= $v['id'] ?></td>
                                    <td><img src="https://via.placeholder.com/45" class="rounded-circle" alt="vehicle"></td>
                                    <td><?= htmlspecialchars($v['brand']) ?></td>
                                    <td><?= htmlspecialchars($v['model']) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($v['type']) ?></span></td>
                                    <td>
                                        <div class="plate-card" style="background: #ffcc00; border: 2px solid #333; border-radius: 10px; padding: 5px; width: 140px; text-align: center;">
                                            <span style="font-size: 11px; font-weight: bold; color: #000; display: block;"><?= htmlspecialchars($v['province']) ?></span>
                                            <span style="font-size: 18px; font-weight: 900; color: #000; display: block;"><?= htmlspecialchars($v['plate_no']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge" style="background-color: #d1e7dd; color: #198754; border-radius: 20px; padding: 5px 15px; font-size: 12px;">
                                            <i class="fas fa-check-circle me-1"></i>ຢືນຢັນແລ້ວ
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge" style="background-color: #dc3545; color: white; border-radius: 20px; padding: 4px 15px; font-size: 12px;">ລໍຖ້າການຊຳລະ</span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>

<?php require_once '../includes/footer.php'; ?>
