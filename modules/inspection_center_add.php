<?php
require_once '../config/db.php';
require_once '../includes/activity_logger.php';

// Handle POST Request for saving data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    header('Content-Type: application/json');
    $response = ['success' => false, 'message' => ''];

    try {
        $conn->beginTransaction();

        // 1. Handle Logo Upload
        $logo_path = '';
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../assets/uploads/logos/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            $file_ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            $new_name = 'center_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
            $target_file = $upload_dir . $new_name;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $target_file)) {
                $logo_path = 'assets/uploads/logos/' . $new_name;
            }
        }

        // 2. Insert Center Info
        $stmt = $conn->prepare("INSERT INTO inspection_centers (name, description, logo, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $_POST['name'],
            $_POST['description'],
            $logo_path,
            $_POST['status']
        ]);
        $center_id = $conn->lastInsertId();

        // 3. Insert Inspection Items (Packages)
        if (isset($_POST['p_name']) && is_array($_POST['p_name'])) {
            $stmt_item = $conn->prepare("INSERT INTO inspection_services (center_id, name, min_cc, max_cc, vehicle_type, price, status, detail) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            foreach ($_POST['p_name'] as $key => $val) {
                if (!empty($val)) {
                    $stmt_item->execute([
                        $center_id,
                        $val,
                        $_POST['p_min_cc'][$key] ?: 0,
                        $_POST['p_max_cc'][$key] ?: 10000,
                        $_POST['p_type'][$key],
                        $_POST['p_price'][$key] ?: 0,
                        $_POST['p_status'][$key],
                        $_POST['p_detail'][$key]
                    ]);
                }
            }
        }

        // 4. Log Activity
        $current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;
        log_activity($conn, $current_user_id, 'add_inspection_center', 'Inspection', "Added center: " . $_POST['name']);

        $conn->commit();
        $response['success'] = true;
        $response['message'] = 'บันທຶກຂໍ້ມູນສຳເລັດແລ້ວ';
    } catch (Exception $e) {
        $conn->rollBack();
        $response['message'] = 'ເກີດຂໍ້ຜິດພາດ: ' . $e->getMessage();
    }
    
    echo json_encode($response);
    exit;
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<!-- SweetAlert2 & Trix -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
<style>
    trix-toolbar .trix-button-row { border-bottom: 1px solid #eee; padding-bottom: 5px; margin-bottom: 10px; }
    trix-editor { background: #f8f9fa !important; border: 1px solid #eee !important; border-radius: 12px; min-height: 200px; padding: 15px !important; }
    body { background-color: #f4f7f6; font-family: 'Noto Sans Lao', sans-serif; }
    .table td { padding: 10px 5px; }
    .form-control:focus, .form-select:focus { box-shadow: none; background: #eef2f7 !important; }
    .btn-status.active { z-index: 2; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <form id="mainForm" enctype="multipart/form-data">
                <input type="hidden" name="action" value="save">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-plus-circle me-2"></i>ເພີ່ມສູນກວດກາເຕັກນິກໃໝ່</h4>
                        <p class="text-muted small mb-0">ກະລຸນາລະບຸຂໍ້ມູນສູນກວດກາເຕັກນິກ ແລະ ລາຍການບໍລິການໃຫ້ຄົບຖ້ວນ</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="inspection_centers.php" class="btn btn-light px-4 border" style="border-radius: 8px;">ຍົກເລີກ</a>
                        <button type="submit" class="btn text-white px-4" id="saveBtn" style="background: #27bc9c; border-radius: 8px;">
                            <i class="fas fa-save me-2"></i>ບັນທຶກທັງໝົດ
                        </button>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- ຝັ່ງຊ້າຍ: ຂໍ້ມູນສູນ -->
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
                            <h6 class="fw-bold mb-4 text-dark"><i class="fas fa-warehouse me-2 text-primary"></i>ຂໍ້ມູນສູນກວດກາເຕັກນິກ</h6>
                            
                            <div class="mb-4 text-center">
                                <label class="form-label d-block small fw-bold mb-3">ຮູບໂລໂກ້ສູນກວດກາ</label>
                                <div class="image-preview mx-auto mb-3" id="imagePreview" style="width: 120px; height: 120px; background: #f8f9fa; border: 2px dashed #ddd; border-radius: 20px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                    <i class="fas fa-image text-muted fa-2x"></i>
                                </div>
                                <input type="file" name="logo" class="form-control form-control-sm border-0 bg-light" id="logoInput" accept="image/*">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">ຊື່ສູນກວດກາເຕັກນິກ</label>
                                <input type="text" name="name" class="form-control bg-light border-0 py-2" placeholder="ລະບຸຊື່ສູນກວດກາ..." required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold d-block">ສະຖານະສູນກວດກາ</label>
                                <div class="btn-group w-100 shadow-sm" role="group" style="border-radius: 10px; overflow: hidden;">
                                    <button type="button" class="btn btn-success btn-status w-50 py-2 active" data-status="active">ເປີດໃຊ້ງານ</button>
                                    <button type="button" class="btn btn-light text-muted btn-status w-50 py-2" data-status="inactive">ປິດໃຊ້ງານ</button>
                                    <input type="hidden" name="status" id="center_status" value="active">
                                </div>
                            </div>
                        </div>

                        <!-- Trix Editor -->
                        <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                            <h6 class="fw-bold mb-3 text-dark"><i class="fas fa-file-alt me-2 text-primary"></i>ລາຍລະອຽດສູນກວດກາ</h6>
                            <input id="center_desc_add" type="hidden" name="description">
                            <trix-editor input="center_desc_add" placeholder="ລະບຸທີ່ຕັ້ງ, ເບີໂທ ແລະ ຂໍ້ມູນອື່ນໆ..."></trix-editor>
                        </div>
                    </div>

                    <!-- ຝັ່ງຂວາ: ລາຍການບໍລິການ -->
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-clipboard-list me-2 text-primary"></i>ລາຍການ/ຄ່າທຳນຽມ ການກວດກາ</h6>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="addPackageBtn">
                                    <i class="fas fa-plus me-1"></i> ເພີ່ມລາຍການ
                                </button>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table align-middle" id="packageTable">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="small fw-bold border-0">ຊື່ລາຍການ</th>
                                            <th class="small fw-bold border-0">ຊີຊີ (Min-Max)</th>
                                            <th class="small fw-bold border-0">ປະເພດ</th>
                                            <th class="small fw-bold border-0">ຄ່າທຳນຽມ</th>
                                            <th class="small fw-bold border-0">ສະຖານະ</th>
                                            <th class="small fw-bold border-0"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="package-group border-bottom">
                                        <tr>
                                            <td><input type="text" class="form-control form-control-sm border-0 bg-light" name="p_name[]" placeholder="ຊື່ລາຍການ" required></td>
                                            <td style="width: 130px;">
                                                <div class="input-group input-group-sm">
                                                    <input type="number" class="form-control border-0 bg-light" name="p_min_cc[]" placeholder="Min">
                                                    <input type="number" class="form-control border-0 bg-light" name="p_max_cc[]" placeholder="Max">
                                                </div>
                                            </td>
                                            <td>
                                                <select class="form-select form-select-sm border-0 bg-light" name="p_type[]">
                                                    <option value="Vehicle">ລົດຍົນ</option>
                                                    <option value="Motorcycle">ລົດຈັກ</option>
                                                    <option value="Truck">ລົດບັນທຸກ</option>
                                                </select>
                                            </td>
                                            <td><input type="number" class="form-control form-control-sm border-0 bg-light" name="p_price[]" placeholder="ລາຄາ"></td>
                                            <td style="width: 100px;">
                                                <select class="form-select form-select-sm border-0 bg-light" name="p_status[]">
                                                    <option value="active">ເປີດ</option>
                                                    <option value="inactive">ປິດ</option>
                                                </select>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm text-danger remove-row"><i class="fas fa-trash-alt"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6" class="border-0 pt-0 pb-3">
                                                <textarea class="form-control form-control-sm border-0 bg-light" name="p_detail[]" rows="1" placeholder="ລາຍລະອຽດເພີ່ມເຕີມ..."></textarea>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

<script>
$(document).ready(function() {
    // Preview Image
    $('#logoInput').change(function() {
        const file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').html(`<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: contain;">`);
            }
            reader.readAsDataURL(file);
        }
    });

    // Toggle Status Buttons
    $('.btn-status').click(function() {
        $('.btn-status').removeClass('btn-success btn-danger active').addClass('btn-light text-muted');
        const status = $(this).data('status');
        $('#center_status').val(status);
        if(status === 'active') $(this).removeClass('btn-light text-muted').addClass('btn-success active');
        else $(this).removeClass('btn-light text-muted').addClass('btn-danger active');
    });

    // Add Row
    $('#addPackageBtn').click(function() {
        const newRow = `
            <tbody class="package-group border-bottom">
                <tr>
                    <td><input type="text" class="form-control form-control-sm border-0 bg-light" name="p_name[]" placeholder="ຊື່ລາຍການ" required></td>
                    <td>
                        <div class="input-group input-group-sm">
                            <input type="number" class="form-control border-0 bg-light" name="p_min_cc[]" placeholder="Min">
                            <input type="number" class="form-control border-0 bg-light" name="p_max_cc[]" placeholder="Max">
                        </div>
                    </td>
                    <td>
                        <select class="form-select form-select-sm border-0 bg-light" name="p_type[]">
                            <option value="Vehicle">ລົດຍົນ</option>
                            <option value="Motorcycle">ລົດຈັກ</option>
                            <option value="Truck">ລົດບັນທຸກ</option>
                        </select>
                    </td>
                    <td><input type="number" class="form-control form-control-sm border-0 bg-light" name="p_price[]" placeholder="ລາຄາ"></td>
                    <td>
                        <select class="form-select form-select-sm border-0 bg-light" name="p_status[]">
                            <option value="active">ເປີດ</option>
                            <option value="inactive">ປິດ</option>
                        </select>
                    </td>
                    <td><button type="button" class="btn btn-sm text-danger remove-row"><i class="fas fa-trash-alt"></i></button></td>
                </tr>
                <tr>
                    <td colspan="6" class="border-0 pt-0 pb-3">
                        <textarea class="form-control form-control-sm border-0 bg-light" name="p_detail[]" rows="1" placeholder="ລາຍລະອຽດເພີ່ມເຕີມ..."></textarea>
                    </td>
                </tr>
            </tbody>`;
        $('#packageTable').append(newRow);
    });

    $(document).on('click', '.remove-row', function() {
        if($('.package-group').length > 1) $(this).closest('tbody').remove();
    });

    // Submit Form via AJAX
    $('#mainForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        $('#saveBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>ກຳລັງບັນທຶກ...');

        $.ajax({
            url: 'inspection_center_add.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'ສຳເລັດ!',
                        text: res.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'inspection_centers.php';
                    });
                } else {
                    Swal.fire('ຜິດພາດ!', res.message, 'error');
                    $('#saveBtn').prop('disabled', false).html('<i class="fas fa-save me-2"></i>ບັນທຶກທັງໝົດ');
                }
            },
            error: function() {
                Swal.fire('ຜິດພາດ!', 'ບໍ່ສາມາດຕິດຕໍ່ກັບ Server ໄດ້', 'error');
                $('#saveBtn').prop('disabled', false).html('<i class="fas fa-save me-2"></i>ບັນທຶກທັງໝົດ');
            }
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
