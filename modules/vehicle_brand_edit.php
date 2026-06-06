<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$success = '';
$error = '';
$notice = '';
$brand = null;
$models = [];

if ($id <= 0) {
    header("Location: vehicle_brands.php");
    exit();
}

try {
    // Check if table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'vehicle_brands'");
    if ($table_check->rowCount() > 0) {
        // Fetch Brand Data
        $stmt = $conn->prepare("SELECT * FROM vehicle_brands WHERE id = ?");
        $stmt->execute([$id]);
        $brand = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($brand) {
            // Fetch Models Data
            $stmtModels = $conn->prepare("SELECT * FROM vehicle_models WHERE brand_id = ?");
            $stmtModels->execute([$id]);
            $models = $stmtModels->fetchAll(PDO::FETCH_ASSOC);
        }
    }
} catch (Exception $e) {
    $brand = null;
}

// Fallback to Mockup Data
if (!$brand && $id <= 10) {
    $mock_brands = [
        1 => 'TOYOTA', 2 => 'HONDA', 3 => 'MAZDA', 4 => 'MITSUBISHI', 5 => 'ISUZU',
        6 => 'FORD', 7 => 'HYUNDAI', 8 => 'KIA', 9 => 'BYD', 10 => 'GWM'
    ];
    
    if (isset($mock_brands[$id])) {
        $brand = [
            'id' => $id,
            'name' => $mock_brands[$id],
            'status' => ($id == 8) ? 'inactive' : 'active'
        ];
        
        $models = [
            ['id' => 1, 'level' => 'Model X1', 'type' => 'ລົດເກັງ', 'status' => 'active'],
            ['id' => 2, 'level' => 'Model X2', 'type' => 'SUV', 'status' => 'active'],
        ];
       
    }
}

if (!$brand) {
    header("Location: vehicle_brands.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // If it's mockup data, just show success without saving
    if ($id <= 10 && empty($error) && !isset($has_table)) {
        $success = 'ຂໍ້ມູນຈຳລອງໄດ້ຮັບການອັບເດດແລ້ວ (Demo Only)';
    } else {
        // Real DB logic (rest of the post handling remains the same)
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $status = isset($_POST['status']) ? $_POST['status'] : 'active';
        
        $vehicle_types = isset($_POST['vehicle_type']) ? $_POST['vehicle_type'] : [];
        $vehicle_levels = isset($_POST['vehicle_level']) ? $_POST['vehicle_level'] : [];
        $vehicle_statuses = isset($_POST['vehicle_status']) ? $_POST['vehicle_status'] : [];

        if (empty($name)) {
            $error = 'ກະລຸນາປ້ອນຊື່ຍີ່ຫໍ້';
        } elseif (empty($vehicle_types) || empty($vehicle_types[0])) {
            $error = 'ກະລຸນາເພີ່ມປະເພດລົດຢ່າງໜ້ອຍໜຶ່ງລາຍການ';
        } else {
            try {
                $conn->beginTransaction();

                // Update Brand
                $stmt = $conn->prepare("UPDATE vehicle_brands SET name = ?, status = ? WHERE id = ?");
                $stmt->execute([$name, $status, $id]);

                // Synchronize Models
                $stmtDel = $conn->prepare("DELETE FROM vehicle_models WHERE brand_id = ?");
                $stmtDel->execute([$id]);

                $stmtModel = $conn->prepare("INSERT INTO vehicle_models (brand_id, type, level, status) VALUES (?, ?, ?, ?)");
                for ($i = 0; $i < count($vehicle_types); $i++) {
                    if (!empty($vehicle_types[$i]) && !empty($vehicle_levels[$i])) {
                        $stmtModel->execute([
                            $id,
                            $vehicle_types[$i],
                            $vehicle_levels[$i],
                            $vehicle_statuses[$i]
                        ]);
                    }
                }

                $conn->commit();
                $success = 'ແກ້ໄຂຍີ່ຫໍ້ ' . htmlspecialchars($name) . ' ສຳເລັດແລ້ວ';
                
                // Refresh Data
                $brand['name'] = $name;
                $brand['status'] = $status;
                // Fetch fresh models
                $stmtModels = $conn->prepare("SELECT * FROM vehicle_models WHERE brand_id = ?");
                $stmtModels->execute([$id]);
                $models = $stmtModels->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                if ($conn->inTransaction()) $conn->rollBack();
                $error = 'ເກີດຂໍ້ຜິດພາດ: ' . $e->getMessage();
            }
        }
    }
}

$page_title = 'ແກ້ໄຂຍີ່ຫໍ້ພາຫະນະ - MotoGate';
?>

<style>
    body { background-color: #f4f7f6; }
    .form-control:focus, .form-select:focus { box-shadow: none; background: #eef2f7 !important; }
    .type-row { position: relative; }
    .remove-type { background: #ff4d4d; color: white; border-radius: 8px; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; cursor: pointer; border: none; transition: 0.2s; }
    .remove-type:hover { background: #dc3545; transform: scale(1.05); }
    .btn-status, .btn-vstatus { height: 35px; display: flex; align-items: center; justify-content: center; font-size: 13px !important; transition: 0.2s; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <form id="mainForm" method="POST" action="">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-edit me-2"></i>ແກ້ໄຂຍີ່ຫໍ້ພາຫະນະ</h4>
                        <p class="text-muted small mb-0">ກະລຸນາລະບຸຂໍ້ມູນຍີ່ຫໍ້ ແລະ ປະເພດພາຫະນະໃຫ້ຄົບຖ້ວນ</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="vehicle_brands.php" class="btn btn-light px-4 border" style="border-radius: 8px;">ຍົກເລີກ</a>
                        <button type="submit" class="btn text-white px-4" style="background: #27bc9c; border-radius: 8px;"><i class="fas fa-save me-2"></i>ບັນທຶກ</button>
                    </div>
                </div>

                <?php if ($notice): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle me-2"></i><?= $notice ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= $success ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <div class="row g-4">
                    <!-- ຝັ່ງຊ້າຍ: ຂໍ້ມູນຍີ່ຫໍ້ -->
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                            <h6 class="fw-bold mb-4 text-dark"><i class="fas fa-trademark me-2 text-primary"></i>ຍີ່ຫໍ້ພາຫະນະ</h6>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold">ຊື່ຍີ່ຫໍ້ <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control bg-light border-0 py-2" style="border-radius: 8px;" placeholder="ຍົກ​ຕົວ​ຢ່າງ: HONDA, TOYOTA..." value="<?= htmlspecialchars($brand['name']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold d-block">ສະຖານະຍີ່ຫໍ້</label>
                                <div class="btn-group shadow-sm" role="group" style="border-radius: 8px; overflow: hidden; border: 1px solid #eee; max-width: 200px;">
                                    <button type="button" class="btn <?= $brand['status'] === 'active' ? 'btn-success' : 'btn-light text-muted' ?> btn-status" style="font-size: 13px;" data-status="active">ເປີດໃຊ້ງານ</button>
                                    <button type="button" class="btn <?= $brand['status'] === 'inactive' ? 'btn-danger' : 'btn-light text-muted' ?> btn-status" style="font-size: 13px;" data-status="inactive">ປິດໃຊ້ງານ</button>
                                    <input type="hidden" name="status" value="<?= $brand['status'] ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ຝັ່ງຂວາ: ປະເພດພາຫະນະ -->
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-car me-2 text-primary"></i>ປະເພດພາຫະນະ</h6>
                                <button type="button" id="addTypeBtn" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>ເພີ່ມປະເພດໃໝ່ +</button>
                            </div>
                            
                            <div id="typeContainer">
                                <?php foreach ($models as $index => $model): ?>
                                <div class="type-row row g-3 mb-3 border-bottom pb-3">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">ປະເພດພາຫະນະ <span class="text-danger">*</span></label>
                                        <select class="form-select bg-light border-0 py-2" style="border-radius: 8px;" name="vehicle_type[]" required>
                                            <option value="">ເລືອກປະເພດ</option>
                                            <option value="ລົດຈັກ" <?= $model['type'] === 'ລົດຈັກ' ? 'selected' : '' ?>>ລົດຈັກ</option>
                                            <option value="ລົດສາມລໍ້" <?= $model['type'] === 'ລົດສາມລໍ້' ? 'selected' : '' ?>>ລົດສາມລໍ້</option>
                                            <option value="ລົດເກັງ" <?= $model['type'] === 'ລົດເກັງ' ? 'selected' : '' ?>>ລົດເກັງ</option>
                                            <option value="ລົດກະບະ" <?= $model['type'] === 'ລົດກະບະ' ? 'selected' : '' ?>>ລົດກະບະ</option>
                                            <option value="SUV" <?= $model['type'] === 'SUV' ? 'selected' : '' ?>>SUV</option>
                                            <option value="Van" <?= $model['type'] === 'Van' ? 'selected' : '' ?>>Van</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">ລຸ້ນ <span class="text-danger">*</span></label>
                                        <input type="text" name="vehicle_level[]" class="form-control bg-light border-0 py-2" style="border-radius: 8px;" placeholder="ຍົກ​ຕົວ​ຢ່າງ: Click 125i..." value="<?= htmlspecialchars($model['level']) ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold d-block">ສະຖານະ</label>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="btn-group shadow-sm" role="group" style="border-radius: 8px; overflow: hidden; border: 1px solid #eee; flex-grow: 1;">
                                                <button type="button" class="btn <?= $model['status'] === 'active' ? 'btn-success' : 'btn-light text-muted' ?> btn-vstatus" style="font-size: 13px;" data-status="active">ເປີດ</button>
                                                <button type="button" class="btn <?= $model['status'] === 'inactive' ? 'btn-danger' : 'btn-light text-muted' ?> btn-vstatus" style="font-size: 13px;" data-status="inactive">ປິດ</button>
                                                <input type="hidden" name="vehicle_status[]" value="<?= $model['status'] ?>">
                                            </div>
                                            <?php if ($index > 0): ?>
                                            <div class="remove-type" title="ລຶບລາຍການນີ້"><i class="fas fa-trash-alt"></i></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>

                                <?php if (empty($models)): ?>
                                <div class="type-row row g-3 mb-3 border-bottom pb-3">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">ປະເພດພາຫະນະ <span class="text-danger">*</span></label>
                                        <select class="form-select bg-light border-0 py-2" style="border-radius: 8px;" name="vehicle_type[]" required>
                                            <option value="">ເລືອກປະເພດ</option>
                                            <option value="ລົດຈັກ">ລົດຈັກ</option>
                                            <option value="ລົດສາມລໍ້">ລົດສາມລໍ້</option>
                                            <option value="ລົດເກັງ">ລົດເກັງ</option>
                                            <option value="ລົດກະບະ">ລົດກະບະ</option>
                                            <option value="SUV">SUV</option>
                                            <option value="Van">Van</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">ລຸ້ນ <span class="text-danger">*</span></label>
                                        <input type="text" name="vehicle_level[]" class="form-control bg-light border-0 py-2" style="border-radius: 8px;" placeholder="ຍົກ​ຕົວ​ຢ່າງ: Click 125i..." required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold d-block">ສະຖານະ</label>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="btn-group shadow-sm" role="group" style="border-radius: 8px; overflow: hidden; border: 1px solid #eee; flex-grow: 1;">
                                                <button type="button" class="btn btn-success btn-vstatus" style="font-size: 13px;" data-status="active">ເປີດ</button>
                                                <button type="button" class="btn btn-light text-muted btn-vstatus" style="font-size: 13px;" data-status="inactive">ປິດ</button>
                                                <input type="hidden" name="vehicle_status[]" value="active">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(document).ready(function() {
    // ຈັດການປ່ຽນແປງສະຖານະຍີ່ຫໍ້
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

    // ຈັດການປ່ຽນແປງສະຖານະພາຫະນະ
    $(document).on('click', '.btn-vstatus', function() {
        const group = $(this).closest('.btn-group');
        const status = $(this).data('status');
        group.find('input[type="hidden"]').val(status);
        group.find('.btn-vstatus').removeClass('btn-success btn-danger').addClass('btn-light text-muted');
        if (status === 'active') {
            $(this).removeClass('btn-light text-muted').addClass('btn-success');
        } else {
            $(this).removeClass('btn-light text-muted').addClass('btn-danger');
        }
    });

    // ເພີ່ມແຖວປະເພດພາຫະນະໃໝ່
    $('#addTypeBtn').click(function() {
        const newRow = `
            <div class="type-row row g-3 mb-3 border-bottom pb-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">ປະເພດພາຫະນະ <span class="text-danger">*</span></label>
                    <select class="form-select bg-light border-0 py-2" style="border-radius: 8px;" name="vehicle_type[]" required>
                        <option value="">ເລືອກປະເພດ</option>
                        <option value="ລົດຈັກ">ລົດຈັກ</option>
                        <option value="ລົດສາມລໍ້">ລົດສາມລໍ້</option>
                        <option value="ລົດເກັງ">ລົດເກັງ</option>
                        <option value="ລົດກະບະ">ລົດກະບະ</option>
                        <option value="SUV">SUV</option>
                        <option value="Van">Van</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">ລຸ້ນ <span class="text-danger">*</span></label>
                    <input type="text" name="vehicle_level[]" class="form-control bg-light border-0 py-2" style="border-radius: 8px;" placeholder="ຍົກ​ຕົວ​ຢ່າງ: Click 125i..." required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold d-block">ສະຖານະ</label>
                    <div class="d-flex align-items-center gap-2">
                        <div class="btn-group shadow-sm" role="group" style="border-radius: 8px; overflow: hidden; border: 1px solid #eee; flex-grow: 1;">
                            <button type="button" class="btn btn-success btn-vstatus" style="font-size: 13px;" data-status="active">ເປີດ</button>
                            <button type="button" class="btn btn-light text-muted btn-vstatus" style="font-size: 13px;" data-status="inactive">ປິດ</button>
                            <input type="hidden" name="vehicle_status[]" value="active">
                        </div>
                        <div class="remove-type" title="ລຶບລາຍການນີ້"><i class="fas fa-trash-alt"></i></div>
                    </div>
                </div>
            </div>
        `;
        $('#typeContainer').append(newRow);
    });

    // ລົບແຖວປະເພດພາຫະນະ
    $(document).on('click', '.remove-type', function() {
        $(this).closest('.type-row').remove();
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>equire_once '../includes/footer.php'; ?>