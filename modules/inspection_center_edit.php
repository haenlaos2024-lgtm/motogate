<?php
require_once '../config/db.php';
require_once '../includes/activity_logger.php';

// Get ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle POST Request for updating data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    header('Content-Type: application/json');
    $response = ['success' => false, 'message' => ''];
    $center_id = (int)$_POST['id'];

    try {
        $conn->beginTransaction();

        // 1. Handle Logo Upload
        $logo_update_sql = "";
        $params = [$_POST['name'], $_POST['description'], $_POST['status'], $center_id];
        
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../assets/uploads/logos/';
            $file_ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            $new_name = 'center_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $upload_dir . $new_name)) {
                $logo_path = 'assets/uploads/logos/' . $new_name;
                $logo_update_sql = ", logo = ?";
                // Insert logo path at the right position in params
                array_splice($params, 2, 0, $logo_path);
            }
        }

        // 2. Update Center Info
        $sql = "UPDATE inspection_centers SET name = ?, description = ? $logo_update_sql, status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        // 3. Update Inspection Items (Services)
        // Simplest way: Delete old ones and insert new ones (or more complex sync)
        $conn->prepare("DELETE FROM inspection_services WHERE center_id = ?")->execute([$center_id]);
        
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
        log_activity($conn, $current_user_id, 'edit_inspection_center', 'Inspection', "Updated center ID: $center_id");

        $conn->commit();
        $response['success'] = true;
        $response['message'] = 'ແກ້ໄຂຂໍ້ມູນສຳເລັດແລ້ວ';
    } catch (Exception $e) {
        $conn->rollBack();
        $response['message'] = 'ເກີດຂໍ້ຜິດພາດ: ' . $e->getMessage();
    }
    
    echo json_encode($response);
    exit;
}

// Fetch Current Data
try {
    $stmt = $conn->prepare("SELECT * FROM inspection_centers WHERE id = ?");
    $stmt->execute([$id]);
    $center = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$center) die("Center not found!");

    $stmt_items = $conn->prepare("SELECT * FROM inspection_services WHERE center_id = ?");
    $stmt_items->execute([$id]);
    $inspection_items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<!-- Style & Links -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
<style>
    trix-toolbar .trix-button-row { border-bottom: 1px solid #eee; padding-bottom: 5px; margin-bottom: 10px; }
    trix-editor { background: #f8f9fa !important; border: 1px solid #eee !important; border-radius: 12px; min-height: 200px; padding: 15px !important; }
    body { background-color: #f4f7f6; font-family: 'Noto Sans Lao', sans-serif; }
    .btn-status.active { z-index: 2; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <form id="editForm" enctype="multipart/form-data">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?= $center['id'] ?>">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-edit me-2"></i>ແກ້ໄຂຂໍ້ມູນສູນກວດກາເຕັກນິກ</h4>
                        <p class="text-muted small mb-0">ທ່ານກຳລັງແກ້ໄຂຂໍ້ມູນຂອງ: <strong><?= htmlspecialchars($center['name']) ?></strong></p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="inspection_centers.php" class="btn btn-light px-4 border" style="border-radius: 8px;">ຍົກເລີກ</a>
                        <button type="submit" class="btn text-white px-4" id="updateBtn" style="background: #27bc9c; border-radius: 8px;">
                            <i class="fas fa-check-circle me-2"></i>ບັນທຶກການແກ້ໄຂ
                        </button>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
                            <h6 class="fw-bold mb-4 text-dark"><i class="fas fa-warehouse me-2 text-primary"></i>ຂໍ້ມູນສູນ</h6>
                            <div class="mb-4 text-center">
                                <div class="image-preview mx-auto mb-3" id="imagePreview" style="width: 120px; height: 120px; background: #f8f9fa; border: 2px dashed #ddd; border-radius: 20px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                    <?php if($center['logo']): ?>
                                        <img src="../<?= $center['logo'] ?>" style="width: 100%; height: 100%; object-fit: contain;">
                                    <?php else: ?>
                                        <i class="fas fa-image text-muted fa-2x"></i>
                                    <?php endif; ?>
                                </div>
                                <input type="file" name="logo" class="form-control form-control-sm border-0 bg-light" id="logoInput" accept="image/*">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">ຊື່ສູນກວດກາ</label>
                                <input type="text" name="name" class="form-control bg-light border-0 py-2" value="<?= htmlspecialchars($center['name']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold d-block">ສະຖານະ</label>
                                <div class="btn-group w-100 shadow-sm" role="group">
                                    <button type="button" class="btn btn-status w-50 py-2 <?= $center['status'] === 'active' ? 'btn-success active' : 'btn-light text-muted' ?>" data-status="active">ເປີດໃຊ້ງານ</button>
                                    <button type="button" class="btn btn-status w-50 py-2 <?= $center['status'] === 'inactive' ? 'btn-danger active' : 'btn-light text-muted' ?>" data-status="inactive">ປິດໃຊ້ງານ</button>
                                    <input type="hidden" name="status" id="center_status" value="<?= $center['status'] ?>">
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                            <h6 class="fw-bold mb-3 text-dark"><i class="fas fa-file-alt me-2 text-primary"></i>ລາຍລະອຽດ</h6>
                            <input id="center_desc_edit" type="hidden" name="description" value="<?= htmlspecialchars($center['description']) ?>">
                            <trix-editor input="center_desc_edit"></trix-editor>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-clipboard-list me-2 text-primary"></i>ລາຍການບໍລິການ</h6>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="addPackageBtn"><i class="fas fa-plus me-1"></i> ເພີ່ມ</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table align-middle" id="packageTable">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="small fw-bold border-0">ຊື່ລາຍການ</th>
                                            <th class="small fw-bold border-0">ຊີຊີ</th>
                                            <th class="small fw-bold border-0">ປະເພດ</th>
                                            <th class="small fw-bold border-0">ຄ່າທຳນຽມ</th>
                                            <th class="small fw-bold border-0">ສະຖານະ</th>
                                            <th class="small fw-bold border-0"></th>
                                        </tr>
                                    </thead>
                                    <?php foreach ($inspection_items as $item): ?>
                                    <tbody class="package-group border-bottom">
                                        <tr>
                                            <td><input type="text" class="form-control form-control-sm border-0 bg-light" name="p_name[]" value="<?= htmlspecialchars($item['name']) ?>" required></td>
                                            <td style="width: 120px;">
                                                <div class="input-group input-group-sm">
                                                    <input type="number" class="form-control border-0 bg-light" name="p_min_cc[]" value="<?= $item['min_cc'] ?>">
                                                    <input type="number" class="form-control border-0 bg-light" name="p_max_cc[]" value="<?= $item['max_cc'] ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <select class="form-select form-select-sm border-0 bg-light" name="p_type[]">
                                                    <option value="Vehicle" <?= $item['vehicle_type'] == 'Vehicle' ? 'selected' : '' ?>>ລົດຍົນ</option>
                                                    <option value="Motorcycle" <?= $item['vehicle_type'] == 'Motorcycle' ? 'selected' : '' ?>>ລົດຈັກ</option>
                                                    <option value="Truck" <?= $item['vehicle_type'] == 'Truck' ? 'selected' : '' ?>>ລົດບັນທຸກ</option>
                                                </select>
                                            </td>
                                            <td><input type="number" class="form-control form-control-sm border-0 bg-light" name="p_price[]" value="<?= (int)$item['price'] ?>"></td>
                                            <td>
                                                <select class="form-select form-select-sm border-0 bg-light" name="p_status[]">
                                                    <option value="active" <?= $item['status'] == 'active' ? 'selected' : '' ?>>ເປີດ</option>
                                                    <option value="inactive" <?= $item['status'] == 'inactive' ? 'selected' : '' ?>>ປິດ</option>
                                                </select>
                                            </td>
                                            <td><button type="button" class="btn btn-sm text-danger remove-row"><i class="fas fa-trash-alt"></i></button></td>
                                        </tr>
                                        <tr>
                                            <td colspan="6" class="border-0 pt-0 pb-3">
                                                <textarea class="form-control form-control-sm border-0 bg-light" name="p_detail[]" rows="1"><?= htmlspecialchars($item['detail']) ?></textarea>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

<script>
$(document).ready(function() {
    $('#logoInput').change(function() {
        const file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = e => $('#imagePreview').html(`<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: contain;">`);
            reader.readAsDataURL(file);
        }
    });

    $('.btn-status').click(function() {
        $('.btn-status').removeClass('btn-success btn-danger active').addClass('btn-light text-muted');
        const status = $(this).data('status');
        $('#center_status').val(status);
        $(this).removeClass('btn-light text-muted').addClass(status === 'active' ? 'btn-success active' : 'btn-danger active');
    });

    $('#addPackageBtn').click(function() {
        const row = `<tbody class="package-group border-bottom">
            <tr>
                <td><input type="text" class="form-control form-control-sm border-0 bg-light" name="p_name[]" required></td>
                <td style="width: 120px;"><div class="input-group input-group-sm"><input type="number" class="form-control border-0 bg-light" name="p_min_cc[]"><input type="number" class="form-control border-0 bg-light" name="p_max_cc[]"></div></td>
                <td><select class="form-select form-select-sm border-0 bg-light" name="p_type[]"><option value="Vehicle">ລົດຍົນ</option><option value="Motorcycle">ລົດຈັກ</option><option value="Truck">ລົດບັນທຸກ</option></select></td>
                <td><input type="number" class="form-control form-control-sm border-0 bg-light" name="p_price[]"></td>
                <td><select class="form-select form-select-sm border-0 bg-light" name="p_status[]"><option value="active">ເປີດ</option><option value="inactive">ປິດ</option></select></td>
                <td><button type="button" class="btn btn-sm text-danger remove-row"><i class="fas fa-trash-alt"></i></button></td>
            </tr>
            <tr><td colspan="6" class="border-0 pt-0 pb-3"><textarea class="form-control form-control-sm border-0 bg-light" name="p_detail[]" rows="1"></textarea></td></tr>
        </tbody>`;
        $('#packageTable').append(row);
    });

    $(document).on('click', '.remove-row', function() { $(this).closest('tbody').remove(); });

    $('#editForm').on('submit', function(e) {
        e.preventDefault();
        const btn = $('#updateBtn');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>ກຳລັງບັນທຶກ...');

        $.ajax({
            url: 'inspection_center_edit.php?id=<?= $id ?>',
            type: 'POST',
            data: new FormData(this),
            processData: false, contentType: false, dataType: 'json',
            success: res => {
                if (res.success) {
                    Swal.fire({ icon: 'success', title: 'ສຳເລັດ!', text: res.message, timer: 1500, showConfirmButton: false })
                    .then(() => window.location.href = 'inspection_centers.php');
                } else {
                    Swal.fire('ຜິດພາດ!', res.message, 'error');
                    btn.prop('disabled', false).html('<i class="fas fa-check-circle me-2"></i>ບັນທຶກການແກ້ໄຂ');
                }
            },
            error: () => {
                Swal.fire('ຜິດພາດ!', 'ບໍ່ສາມາດຕິດຕໍ່ກັບ Server ໄດ້', 'error');
                btn.prop('disabled', false).html('<i class="fas fa-check-circle me-2"></i>ບັນທຶກການແກ້ໄຂ');
            }
        });
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
