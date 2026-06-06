<?php
// Customer data (same as customers.php and customers_view.php)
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

// Handle form submission
$success_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real application, you would update the database here
    $success_message = 'ບັນທຶກຂໍ້ມູນສຳເລັດ!';
}

$page_title = 'ແກ້ໄຂຂໍ້ມູນລູກຄ້າ: ' . $customer['first_name'] . ' ' . $customer['last_name'];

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
            <form method="POST" action="">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #f6ad55;">
                            <i class="fas fa-pen me-2"></i>ແກ້ໄຂຂໍ້ມູນລູກຄ້າ
                        </h4>
                        <p class="text-muted small mb-0">ແກ້ໄຂຂໍ້ມູນລູກຄ້າໃນລະບົບ</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="customers_view.php?id=<?= $customer['id'] ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>ກັບຄືນ
                        </a>
                        <button type="submit" class="btn text-white" style="background: linear-gradient(135deg, #f6ad55 0%, #ea580c 100%); border: none;">
                            <i class="fas fa-save me-2"></i>ບັນທຶກ
                        </button>
                        <a href="customers_view.php?id=<?= $customer['id'] ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>ຍົກເລີກ
                        </a>
                    </div>
                </div>

                <?php if ($success_message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success_message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                <div class="row g-4">
                    <!-- Profile Card -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4 text-center">
                                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; background: linear-gradient(135deg, #f6ad55 0%, #ea580c 100%); color: white; font-size: 48px; font-weight: bold;">
                                    <?= substr($customer['first_name'], 0, 1) ?>
                                </div>
                                <h5 class="fw-bold mb-3">ຮູບໂປຣໄຟລ໌</h5>
                                <div class="mb-3">
                                    <input type="file" class="form-control" name="profile_image" accept="image/*">
                                </div>
                                <div class="mb-3">
                                    <label class="text-muted small d-block mb-2">ສະຖານະ</label>
                                    <div class="btn-group w-100" role="group">
                                        <input type="radio" class="btn-check" name="status" id="statusActive" value="active" <?= $customer['status'] === 'active' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-success" for="statusActive">
                                            <i class="fas fa-check-circle me-1"></i>ເປີດໃຊ້ງານ
                                        </label>
                                        <input type="radio" class="btn-check" name="status" id="statusInactive" value="inactive" <?= $customer['status'] === 'inactive' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-danger" for="statusInactive">
                                            <i class="fas fa-times-circle me-1"></i>ປິດໃຊ້ງານ
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ID Card Image -->
                        <div class="card border-0 shadow-sm mt-4">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-3"><i class="fas fa-id-card me-2" style="color: #27bc9c;"></i>ຮູບບັດປະຈຳຕົວ</h6>
                                <div class="mb-3">
                                    <input type="file" class="form-control" name="id_card_image" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <!-- Driver License Image -->
                        <div class="card border-0 shadow-sm mt-4">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-3"><i class="fas fa-drivers-license me-2" style="color: #27bc9c;"></i>ຮູບໃບຂັບຂີ່</h6>
                                <div class="mb-3">
                                    <input type="file" class="form-control" name="license_image" accept="image/*">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Form -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2" style="color: #f6ad55;"></i>ຂໍ້ມູນສ່ວນຕົວ</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">ຊື່ <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="first_name" value="<?= htmlspecialchars($customer['first_name']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">ນາມສະກຸນ <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="last_name" value="<?= htmlspecialchars($customer['last_name']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">ເພດ</label>
                                        <select class="form-select" name="gender">
                                            <option value="male" <?= $customer['gender'] === 'male' ? 'selected' : '' ?>>ຊາຍ</option>
                                            <option value="female" <?= $customer['gender'] === 'female' ? 'selected' : '' ?>>ຍິງ</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">ວັນເດືອນປີເກີດ</label>
                                        <input type="text" class="form-control" name="birth_date" value="<?= htmlspecialchars($customer['birth_date']) ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">ອາຊີບ</label>
                                        <input type="text" class="form-control" name="occupation" value="<?= htmlspecialchars($customer['occupation']) ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">ເລກບັດປະຈຳຕົວ</label>
                                        <input type="text" class="form-control font-monospace" name="id_card" value="<?= htmlspecialchars($customer['id_card']) ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">ເລກໃບຂັບຂີ່</label>
                                        <input type="text" class="form-control font-monospace" name="driver_license" value="<?= htmlspecialchars($customer['driver_license']) ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Info -->
                        <div class="card border-0 shadow-sm mt-4">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="mb-0 fw-bold"><i class="fas fa-address-book me-2" style="color: #f6ad55;"></i>ຂໍ້ມູນຕິດຕໍ່</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">ເບີໂທລະສັບ <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($customer['phone']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">ອີເມລ</label>
                                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($customer['email']) ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold small">ບ້ານ</label>
                                        <input type="text" class="form-control" name="village" value="<?= htmlspecialchars($customer['address']['village']) ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold small">ເມືອງ</label>
                                        <input type="text" class="form-control" name="district" value="<?= htmlspecialchars($customer['address']['district']) ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold small">ແຂວງ</label>
                                        <input type="text" class="form-control" name="province" value="<?= htmlspecialchars($customer['address']['province']) ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
