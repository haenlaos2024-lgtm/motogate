<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Set default timezone
date_default_timezone_set('Asia/Vientiane');

// Get ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Sample fetching logic (In real app, fetch from DB)
$company = [
    'id' => $id,
    'name' => ($id == 1) ? 'Lao-Viet Insurance' : 'Allianz Insurance Laos',
    'logo' => 'https://via.placeholder.com/120',
    'status' => 'active',
    'description' => '<div>ບໍລິສັດ ປະກັນໄພຊັ້ນນຳໃນ ສປປ ລາວ ໃຫ້ບໍລິການປະກັນໄພຄົບວົງຈອນ ດ້ວຍປະສົບການຫຼາຍກວ່າ 20 ປີ.</div>'
];

$packages = [
    [
        'name' => 'Standard Package',
        'min_cc' => 0,
        'max_cc' => 1000,
        'type' => 'Motorcycle',
        'price' => 150000,
        'status' => 'active',
        'detail' => 'ຄຸ້ມຄອງອຸປະຕິເຫດ ວົງເງິນ 50,000,000 ກີບ'
    ],
    [
        'name' => 'Premium Car',
        'min_cc' => 1001,
        'max_cc' => 3000,
        'type' => 'Vehicle',
        'price' => 1200000,
        'status' => 'inactive',
        'detail' => 'ຄຸ້ມຄອງທຸກກໍລະນີ ລວມທັງໄຟໄໝ້ ແລະ ນ້ຳຖ້ວມ'
    ]
];
?>

<!-- ເພີ່ມ CSS ສຳລັບ Trix Editor -->
<link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
<style>
    trix-toolbar .trix-button-row { border-bottom: 1px solid #eee; padding-bottom: 5px; margin-bottom: 10px; }
    trix-editor { background: #f8f9fa !important; border: 1px solid #eee !important; border-radius: 12px; min-height: 250px; padding: 15px !important; }
    body { background-color: #f4f7f6; }
    .table td { padding: 10px 5px; }
    .form-control:focus, .form-select:focus { box-shadow: none; background: #eef2f7 !important; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <form id="mainForm">
                <input type="hidden" name="id" value="<?= $company['id'] ?>">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-edit me-2"></i>ແກ້ໄຂຂໍ້ມູນບໍລິສັດປະກັນໄພ</h4>
                        <p class="text-muted small mb-0">ປັບປຸງຂໍ້ມູນບໍລິສັດ ແລະ ແພັກເກັດປະກັນໄພໃຫ້ເປັນປັດຈຸບັນ</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="insurance_companies.php" class="btn btn-light px-4 border" style="border-radius: 8px;">ຍົກເລີກ</a>
                        <button type="submit" class="btn text-white px-4" style="background: #27bc9c; border-radius: 8px;">ບັນທຶກການແກ້ໄຂ</button>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- ຝັ່ງຊ້າຍ: ຂໍ້ມູນບໍລິສັດ ແລະ ລາຍລະອຽດ -->
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
                            <h6 class="fw-bold mb-4 text-dark"><i class="fas fa-building me-2 text-primary"></i>ຂໍ້ມູນບໍລິສັດ</h6>
                            
                            <div class="mb-4 text-center">
                                <label class="form-label d-block small fw-bold mb-3">ຮູບໂລໂກ້ບໍລິສັດ</label>
                                <div class="image-preview mx-auto mb-3" id="imagePreview" style="width: 120px; height: 120px; background: #f8f9fa; border: 2px dashed #ddd; border-radius: 20px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                    <img src="<?= $company['logo'] ?>" style="width: 100%; height: 100%; object-fit: contain;">
                                </div>
                                <input type="file" name="logo" class="form-control form-control-sm border-0 bg-light" id="logoInput" accept="image/*">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">ຊື່ບໍລິສັດ</label>
                                <input type="text" name="name" class="form-control bg-light border-0 py-2" style="border-radius: 8px;" placeholder="ລະບຸຊື່ບໍລິສັດ..." value="<?= htmlspecialchars($company['name']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold d-block">ສະຖານະບໍລິສັດ</label>
                                <div class="btn-group w-100 shadow-sm" role="group" style="border-radius: 10px; overflow: hidden; border: 1px solid #eee;">
                                    <button type="button" class="btn <?= $company['status'] === 'active' ? 'btn-success' : 'btn-light text-muted' ?> btn-status py-2" data-status="active">ເປີດໃຊ້ງານ</button>
                                    <button type="button" class="btn <?= $company['status'] === 'inactive' ? 'btn-danger' : 'btn-light text-muted' ?> btn-status py-2" data-status="inactive">ປິດໃຊ້ງານ</button>
                                    <input type="hidden" name="status" value="<?= $company['status'] ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Trix Editor -->
                        <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                            <h6 class="fw-bold mb-3 text-dark"><i class="fas fa-file-alt me-2 text-primary"></i>ລາຍລະອຽດບໍລິສັດ</h6>
                            <input id="company_desc_edit" type="hidden" name="description" value="<?= htmlspecialchars($company['description']) ?>">
                            <trix-editor input="company_desc_edit" placeholder="ລະບຸຂໍ້ມູນລາຍລະອຽດບໍລິສັດ..."></trix-editor>
                        </div>
                    </div>

                    <!-- ຝັ່ງຂວາ: ແພັກເກັດ -->
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-box-open me-2 text-primary"></i>ແພັກເກັດ ປະກັນໄພ</h6>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="addPackageBtn" style="border-radius: 8px;">
                                    <i class="fas fa-plus me-1"></i> ເພີ່ມແພັກເກັດ
                                </button>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table align-middle" id="packageTable">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="small fw-bold border-0">ຊື່ແພັກເກັດ</th>
                                            <th class="small fw-bold border-0" style="width: 100px;">ຊີຊີຕໍ່າສຸດ</th>
                                            <th class="small fw-bold border-0" style="width: 100px;">ຊີຊີສູງສຸດ</th>
                                            <th class="small fw-bold border-0">ປະເພດພາຫານະ</th>
                                            <th class="small fw-bold border-0">ລາຄາ</th>
                                            <th class="small fw-bold border-0">ສະຖານະ</th>
                                            <th class="small fw-bold border-0" style="width: 40px;"></th>
                                        </tr>
                                    </thead>
                                    <?php foreach ($packages as $pkg): ?>
                                    <tbody class="package-group border-bottom">
                                        <tr>
                                            <td><input type="text" class="form-control form-control-sm border-0 bg-light" name="p_name[]" placeholder="ຊື່ແພັກເກັດ" value="<?= htmlspecialchars($pkg['name']) ?>" required></td>
                                            <td><input type="number" class="form-control form-control-sm border-0 bg-light" name="p_min_cc[]" placeholder="0" value="<?= $pkg['min_cc'] ?>"></td>
                                            <td><input type="number" class="form-control form-control-sm border-0 bg-light" name="p_max_cc[]" placeholder="1000" value="<?= $pkg['max_cc'] ?>"></td>
                                            <td>
                                                <select class="form-select form-select-sm border-0 bg-light" name="p_type[]">
                                                    <option value="Vehicle" <?= $pkg['type'] === 'Vehicle' ? 'selected' : '' ?>>ລົດຍົນ</option>
                                                    <option value="Motorcycle" <?= $pkg['type'] === 'Motorcycle' ? 'selected' : '' ?>>ລົດຈັກ</option>
                                                    <option value="Truck" <?= $pkg['type'] === 'Truck' ? 'selected' : '' ?>>ລົດບັນທຸກ</option>
                                                </select>
                                            </td>
                                            <td><input type="number" class="form-control form-control-sm border-0 bg-light" name="p_price[]" placeholder="ລາຄາ" value="<?= $pkg['price'] ?>"></td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm shadow-sm" role="group" style="border-radius: 8px; overflow: hidden; border: 1px solid #eee;">
                                                    <button type="button" class="btn <?= $pkg['status'] === 'active' ? 'btn-success' : 'btn-light text-muted' ?> btn-status py-1 px-2" data-status="active" style="font-size: 11px; min-width: 45px;">ເປີດ</button>
                                                    <button type="button" class="btn <?= $pkg['status'] === 'inactive' ? 'btn-danger' : 'btn-light text-muted' ?> btn-status py-1 px-2" data-status="inactive" style="font-size: 11px; min-width: 45px;">ປິດ</button>
                                                    <input type="hidden" name="p_status[]" value="<?= $pkg['status'] ?>">
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-outline-danger btn-sm border-0 remove-row" style="border-radius: 8px;">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="7" class="border-0 pt-0 pb-3">
                                                <div class="small fw-bold mb-1 text-muted ms-1"><i class="fas fa-info-circle me-1"></i>ລາຍລະອຽດຄວາມຄຸ້ມຄອງ (ສະແດງໃນ App)</div>
                                                <textarea class="form-control form-control-sm border-0 bg-light" name="p_detail[]" rows="2" style="border-radius: 8px;" placeholder="ລະບຸລາຍລະອຽດຄວາມຄຸ້ມຄອງ..."><?= htmlspecialchars($pkg['detail']) ?></textarea>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ເພີ່ມ JS ສຳລັບ Trix Editor ແລະ ຟັງຊັນຕາຕະລາງ -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

<script>
$(document).ready(function() {
    // Preview ຮູບໂລໂກ້
    $('#logoInput').change(function() {
        const file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(event) {
                $('#imagePreview').html(`<img src="${event.target.result}" style="width: 100%; height: 100%; object-fit: contain;">`);
            }
            reader.readAsDataURL(file);
        }
    });

    // ເພີ່ມແຖວແພັກເກັດ (Template same as Add page)
    $('#addPackageBtn').click(function() {
        const newGroup = `
            <tbody class="package-group border-bottom">
                <tr>
                    <td><input type="text" class="form-control form-control-sm border-0 bg-light" name="p_name[]" placeholder="ຊື່ແພັກເກັດ" required></td>
                    <td><input type="number" class="form-control form-control-sm border-0 bg-light" name="p_min_cc[]" placeholder="0"></td>
                    <td><input type="number" class="form-control form-control-sm border-0 bg-light" name="p_max_cc[]" placeholder="1000"></td>
                    <td>
                        <select class="form-select form-select-sm border-0 bg-light" name="p_type[]">
                            <option value="Vehicle">ລົດຍົນ</option>
                            <option value="Motorcycle">ລົດຈັກ</option>
                            <option value="Truck">ລົດບັນທຸກ</option>
                        </select>
                    </td>
                    <td><input type="number" class="form-control form-control-sm border-0 bg-light" name="p_price[]" placeholder="ລາຄາ"></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm shadow-sm" role="group" style="border-radius: 8px; overflow: hidden; border: 1px solid #eee;">
                            <button type="button" class="btn btn-success btn-status py-1 px-2" data-status="active" style="font-size: 11px; min-width: 45px;">ເປີດ</button>
                            <button type="button" class="btn btn-light text-muted btn-status py-1 px-2" data-status="inactive" style="font-size: 11px; min-width: 45px;">ປິດ</button>
                            <input type="hidden" name="p_status[]" value="active">
                        </div>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm border-0 remove-row" style="border-radius: 8px;">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
                <tr>
                    <td colspan="7" class="border-0 pt-0 pb-3">
                        <div class="small fw-bold mb-1 text-muted ms-1"><i class="fas fa-info-circle me-1"></i>ລາຍລະອຽດຄວາມຄຸ້ມຄອງ (ສະແດງໃນ App)</div>
                        <textarea class="form-control form-control-sm border-0 bg-light" name="p_detail[]" rows="2" style="border-radius: 8px;" placeholder="ລະບຸລາຍລະອຽດຄວາມຄຸ້ມຄອງ..."></textarea>
                    </td>
                </tr>
            </tbody>
        `;
        $('#packageTable').append(newGroup);
    });

    // ຈັດການປ່ຽນແປງສະຖານະ (Green/Red Buttons)
    $(document).on('click', '.btn-status', function() {
        const group = $(this).closest('.btn-group');
        const status = $(this).data('status');
        group.find('input[type="hidden"]').val(status);
        group.find('.btn-status').removeClass('btn-success btn-danger').addClass('btn-light text-muted');
        if (status === 'active') {
            $(this).removeClass('btn-light text-muted').addClass('btn-success');
        } else {
            $(this).removeClass('btn-light text-muted').addClass('btn-danger');
        }
    });

    // ລົບແຖວແພັກເກັດ
    $(document).on('click', '.remove-row', function() {
        if($('.package-group').length > 1) {
            $(this).closest('tbody').remove();
        }
    });

    // ບັນທຶກຂໍ້ມູນ
    $('#mainForm').submit(function(e) {
        e.preventDefault();
        alert('ລະບົບກຳລັງບັນທຶກການແກ້ໄຂຂໍ້ມູນ (Demo)...');
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
