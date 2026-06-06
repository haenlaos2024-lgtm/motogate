<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

require_once '../config/db.php';
require_once '../includes/activity_logger.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;
    $plate_no = isset($_POST['plate_no']) ? $_POST['plate_no'] : 'Unknown';
    log_activity($conn, $current_user_id, 'add_vehicle', 'Vehicle', "Registered new vehicle: $plate_no");

    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $status = isset($_POST['status']) ? $_POST['status'] : 'active';
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    
    // Check if this is an edit operation
    if (!empty($id)) {
        $type = isset($_POST['type']) ? trim($_POST['type']) : '';
        $color_class = isset($_POST['color_class']) ? $_POST['color_class'] : '';
        $show_province = isset($_POST['show_province']) && $_POST['show_province'] === 'true';
        
        if (empty($name) || empty($type)) {
            $error = 'ກະລຸນາປ້ອນຂໍ້ມູນໃຫ້ຄົບຖ້ວນ';
        } else {
            // Update the plate type in the array (in real app, update in database)
            foreach ($plate_types as $key => $plate) {
                if ($plate['id'] == $id) {
                    $plate_types[$key]['type'] = $type;
                    $plate_types[$key]['name'] = $name;
                    $plate_types[$key]['color_class'] = $color_class;
                    $plate_types[$key]['show_province'] = $show_province;
                    $plate_types[$key]['status'] = $status;
                    break;
                }
            }
            $success = 'ແກ້ໄຂປະເພດປ້າຍທະບຽນ ' . htmlspecialchars($name) . ' ສຳເລັດແລ້ວ';
        }
    } else {
        // Add operation
        if (empty($name)) {
            $error = 'ກະລຸນາປ້ອນສີປ້າຍທະບຽນ';
        } else {
            $success = 'ເພີ່ມສີປ້າຍທະບຽນ ' . htmlspecialchars($name) . ' ສຳເລັດແລ້ວ';
        }
    }
}

// Sample plate colors data
$plate_colors = [
    ['id' => 1, 'name' => 'ຂາວ', 'status' => 'active'],
    ['id' => 2, 'name' => 'ເຫຼືອງ', 'status' => 'active'],
    ['id' => 3, 'name' => 'ຂຽວ', 'status' => 'active'],
    ['id' => 4, 'name' => 'ແດງ', 'status' => 'active'],
    ['id' => 5, 'name' => 'ຟ້າ', 'status' => 'inactive'],
];

// Sample plate types data
$plate_types = [
    ['id' => 1, 'type' => 'ຂ', 'name' => 'ປ້າຍເຫຼືອງ - ສ່ວນບຸກຄົນ', 'color_class' => 'plate-yellow', 'show_province' => true, 'status' => 'active'],
    ['id' => 2, 'type' => 'ກຊ', 'name' => 'ປ້າຍຟ້າ - ລັດຖະບານ', 'color_class' => 'plate-blue', 'show_province' => true, 'status' => 'active'],
    ['id' => 3, 'type' => 'ບຈ', 'name' => 'ປ້າຍຂາວ - ບໍລິສັດ 100%', 'color_class' => 'plate-white', 'show_province' => true, 'status' => 'active'],
    ['id' => 4, 'type' => 'ຂຕ', 'name' => 'ປ້າຍຂາວ - ອົງການລະຫວ່າງປະເທດ', 'color_class' => 'plate-white-darkblue', 'show_province' => false, 'status' => 'active'],
    ['id' => 5, 'type' => 'ກມ', 'name' => 'ປ້າຍຂາວ - ບໍລິສັດຮ່ວມທຸນ', 'color_class' => 'plate-white-lightblue', 'show_province' => true, 'status' => 'active'],
    ['id' => 6, 'type' => 'ປກສ', 'name' => 'ປ້າຍແດງ - ປ້ອງກັນຄວາມສະຫງົບ', 'color_class' => 'plate-red-underline', 'show_province' => false, 'status' => 'active'],
    ['id' => 7, 'type' => 'ປກ', 'name' => 'ປ້າຍແດງ - ກອງທັບ', 'color_class' => 'plate-red', 'show_province' => false, 'status' => 'active'],
    ['id' => 8, 'type' => 'ບລ', 'name' => 'ປ້າຍຟ້າ - ທຸລະກິດ 1%', 'color_class' => 'plate-white-1percent', 'show_province' => false, 'status' => 'active'],
    ['id' => 9, 'type' => 'ບທ', 'name' => 'ປ້າຍ ສ່ວນບຸກຄົນຕ່າງດາວ', 'color_class' => 'plate-white-foreign', 'show_province' => false, 'status' => 'active'],
    ['id' => 10, 'type' => 'ສທ', 'name' => 'ປ້າຍສະຖາທູດ - Diplomatic', 'color_class' => 'plate-diplomat', 'show_province' => false, 'status' => 'active'],
];

$page_title = 'ສີປ້າຍທະບຽນ - MotoGate';
?>
<style>
    body { background-color: #f4f7f6; }
    .form-control:focus, .form-select:focus { box-shadow: none; background: #eef2f7 !important; }
    
    /* ===== 10 ປະເພດສີປ້າຍທະບຽນ ===== */
    
    /* Base plate styles */
    .plate-badge {
        border: 2px solid #333;
        border-radius: 8px;
        padding: 8px 15px;
        display: inline-block;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        min-width: 90px;
        min-height: 45px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin: 5px;
    }

    /* 1. ປ້າຍເຫຼືອງ (ຂ) - ປ້າຍທົ່ວໄປ/ສ່ວນບຸກຄົນ */
    .plate-badge.plate-yellow {
        background: linear-gradient(135deg, #ffcc00 0%, #ffdb4d 100%);
        border-color: #333;
    }
    .plate-badge.plate-yellow .plate-province,
    .plate-badge.plate-yellow .plate-number {
        color: #000;
    }

    /* 2. ປ້າຍຟ້າ (ກຊ) - ລັດຖະບານ/ບໍລິຫານລັດ (ພື້ນຫຼັງຟ້າ ຕົວອັກສອນຂາວ) */
    .plate-badge.plate-blue {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e3a8a 100%);
        border-color: #1e3a8a;
    }
    .plate-badge.plate-blue .plate-province,
    .plate-badge.plate-blue .plate-number {
        color: #ffffff;
    }

    /* 3. ປ້າຍຂາວ (ບຈ) - ບໍລິສັດ 100% (ພື້ນຫຼັງຂາວ ຕົວອັກສອນດຳ) */
    .plate-badge.plate-white {
        background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
        border-color: #333;
    }
    .plate-badge.plate-white .plate-province,
    .plate-badge.plate-white .plate-number {
        color: #000;
    }

    /* 4. ປ້າຍຂາວ (ຂຕ) - ອົງການລະຫວ່າງປະເທດ (ຕົວອັກສອນນ້ຳເງິນເຂັ້ມ) */
    .plate-badge.plate-white-darkblue {
        background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
        border-color: #1e3a8a;
    }
    .plate-badge.plate-white-darkblue .plate-province,
    .plate-badge.plate-white-darkblue .plate-number {
        color: #1e3a8a; /* ນ້ຳເງິນເຂັ້ມ */
    }

    /* 5. ປ້າຍຂາວ (ກມ) - ບໍລິສັດຮ່ວມທຸນ (ຕົວອັກສອນຟ້າອ່ອນ) */
    .plate-badge.plate-white-lightblue {
        background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
        border-color: #60a5fa;
    }
    .plate-badge.plate-white-lightblue .plate-province,
    .plate-badge.plate-white-lightblue .plate-number {
        color: #60a5fa; /* ຟ້າອ່ອນ */
    }

    /* 6. ປ້າຍແດງ (ປກສ) - ປ້ອງກັນຄວາມສະຫງົບ/ຕຳຫຼວດ (ຕົວຂາວ ມີຂີດລາງ) */
    .plate-badge.plate-red-underline {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        border-color: #7f1d1d;
    }
    .plate-badge.plate-red-underline .plate-province,
    .plate-badge.plate-red-underline .plate-number {
        color: #fff;
    }

    /* 7. ປ້າຍແດງ (ປກ) - ປ້ອງກັນຄວາມສະຫງົບ/ກອງທັບ */
    .plate-badge.plate-red {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        border-color: #7f1d1d;
    }
    .plate-badge.plate-red .plate-province,
    .plate-badge.plate-red .plate-number {
        color: #fff;
    }

    /* 8. ປ້າຍຟ້າ (ບລ) - ທຸລະກິດ 1% (ພື້ນຫຼັງຟ້າ ຕົວອັກສອນຂາວ) */
    .plate-badge.plate-white-1percent {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border-color: #2563eb;
    }
    .plate-badge.plate-white-1percent .plate-province,
    .plate-badge.plate-white-1percent .plate-number {
        color: #fff;
    }

    /* 9. ປ້າຍຂາວ (ບທ) - ສ່ວນບຸກຄົນຕ່າງດາວ (ພື້ນຫຼັງຂາວ ຕົວອັກສອນຟ້າອ່ອນ) */
    .plate-badge.plate-white-foreign {
        background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
        border-color: #60a5fa;
    }
    .plate-badge.plate-white-foreign .plate-province,
    .plate-badge.plate-white-foreign .plate-number {
        color: #60a5fa; /* ຟ້າອ່ອນ */
    }

    /* 10. ປ້າຍຂາວ (ສທ) - ສະຖາທູດ Diplomatic (ຕົວອັກສອນຟ້າ) */
    .plate-badge.plate-diplomat {
        background: linear-gradient(135deg, #ffffff 0%, #f5f5f5 100%);
        border-color: #2563eb;
        border: 2px solid #2563eb;
    }
    .plate-badge.plate-diplomat .plate-province,
    .plate-badge.plate-diplomat .plate-number {
        color: #2563eb;
    }

    /* Common text styles */
    .plate-province {
        font-size: 9px;
        font-weight: bold;
        display: block;
        line-height: 1;
        text-transform: uppercase;
    }
    .plate-number {
        font-size: 15px;
        font-weight: 900;
        display: block;
        line-height: 1.2;
        letter-spacing: 1px;
    }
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
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-id-card me-2"></i>ສີປ້າຍທະບຽນ</h4>
                        <p class="text-muted small mb-0">ກະລຸນາລະບຸສີປ້າຍທະບຽນໃຫ້ຄົບຖ້ວນ</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="vehicle_brands.php" class="btn btn-light px-4 border" style="border-radius: 8px;">ຍົກເລີກ</a>
                        <button type="submit" class="btn text-white px-4" style="background: #27bc9c; border-radius: 8px;"><i class="fas fa-save me-2"></i>ບັນທຶກ</button>
                    </div>
                </div>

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

                <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
                    <h6 class="fw-bold mb-4 text-dark"><i class="fas fa-id-card me-2 text-primary"></i>ປະເພດປ້າຍທະບຽນ</h6>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">ປະເພດປ້າຍ <span class="text-danger">*</span></label>
                            <input type="text" name="type" class="form-control bg-light border-0 py-2" style="border-radius: 8px;" placeholder="ຍົກ​ຕົວ​ຢ່າງ: ກນ, ກຊ, ປກສ..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">ຊື່ປ້າຍ <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-2" style="border-radius: 8px;" placeholder="ຍົກ​ຕົວ​ຢ່າງ: ປ້າຍເຫຼືອງ - ສ່ວນບຸກຄົນ..." required>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">ສີ CSS Class</label>
                            <select name="color_class" class="form-select bg-light border-0 py-2" style="border-radius: 8px;">
                                <option value="plate-yellow">plate-yellow (ເຫຼືອງ)</option>
                                <option value="plate-blue">plate-blue (ຟ້າ)</option>
                                <option value="plate-white">plate-white (ຂາວ)</option>
                                <option value="plate-white-darkblue">plate-white-darkblue (ຂາວ-ນ້ຳເງິນ)</option>
                                <option value="plate-white-lightblue">plate-white-lightblue (ຂາວ-ຟ້າອ່ອນ)</option>
                                <option value="plate-red-underline">plate-red-underline (ແດງ-ຂີດ)</option>
                                <option value="plate-red">plate-red (ແດງ)</option>
                                <option value="plate-white-1percent">plate-white-1percent (ຟ້າ-ຂາວ)</option>
                                <option value="plate-white-foreign">plate-white-foreign (ຂາວ-ຕ່າງດາວ)</option>
                                <option value="plate-diplomat">plate-diplomat (ສະຖາທູດ)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold d-block">ສະແດງແຂວງ</label>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="show_province" value="true" id="showProvince" checked>
                                <label class="form-check-label small" for="showProvince">
                                    ສະແດງຊື່ແຂວງ
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold d-block">ສະຖານະ</label>
                            <div class="btn-group w-100 shadow-sm" role="group" style="border-radius: 10px; overflow: hidden; border: 1px solid #eee;">
                                <button type="button" class="btn btn-success btn-status py-2" data-status="active">ເປີດໃຊ້ງານ</button>
                                <button type="button" class="btn btn-light text-muted btn-status py-2" data-status="inactive">ປິດໃຊ້ງານ</button>
                                <input type="hidden" name="status" value="active">
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Plate Types Table -->
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-list me-2 text-primary"></i>ລາຍການປະເພດປ້າຍທະບຽນ</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th style="width: 120px;">ປະເພດປ້າຍ</th>
                                    <th>ຊື່ປ້າຍ</th>
                                    <th style="width: 150px;">ຕົວຢ່າງ</th>
                                    <th>ສະແດງແຂວງ</th>
                                    <th>ສະຖານະ</th>
                                    <th class="text-center" style="width: 120px;">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach ($plate_types as $plate): 
                                    $status_class = $plate['status'] === 'active' ? 'bg-success' : 'bg-secondary';
                                    $status_label = $plate['status'] === 'active' ? 'ເປີດໃຊ້ງານ' : 'ປິດໃຊ້ງານ';
                                    $province_display = $plate['show_province'] ? 'ນະຄອນຫຼວງວຽງຈັນ' : '';
                                ?>
                                <tr>
                                    <td class="text-muted"><?= $i++ ?></td>
                                    <td><strong><?= htmlspecialchars($plate['type']) ?></strong></td>
                                    <td><?= htmlspecialchars($plate['name']) ?></td>
                                    <td>
                                        <div class="plate-badge <?= $plate['color_class'] ?>">
                                            <?php if (!empty($province_display)): ?>
                                            <span class="plate-province"><?= $province_display ?></span>
                                            <?php endif; ?>
                                            <span class="plate-number">
                                                <span class="plate-type"><?= $plate['type'] ?></span> <span class="plate-no">1234</span>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($plate['show_province']): ?>
                                        <span class="badge bg-success">ເເດ</span>
                                        <?php else: ?>
                                        <span class="badge bg-secondary">ບໍ່</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge <?= $status_class ?>"><?= $status_label ?></span></td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-outline-success" title="ແກ້ໄຂ" onclick="openEditModal(<?= $plate['id'] ?>, '<?= htmlspecialchars($plate['type']) ?>', '<?= htmlspecialchars($plate['name']) ?>', '<?= $plate['color_class'] ?>', '<?= $plate['show_province'] ? 'true' : 'false' ?>', '<?= $plate['status'] ?>')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" title="ລົບ" onclick="openDeleteModal(<?= $plate['id'] ?>)">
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger"><i class="fas fa-exclamation-triangle me-2"></i>ຢືນຢັນການລົບ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-4">ທ່ານແນໃຈຕ້ອງການລົບປະເພດປ້າຍນີ້ບໍ?</p>
                <input type="hidden" name="delete_id" id="deleteId">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-danger flex-fill" onclick="confirmDelete()">
                        <i class="fas fa-trash me-2"></i>ລົບ
                    </button>
                    <button type="button" class="btn btn-light border flex-fill" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>ຍົກເລີກ
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: #27bc9c;"><i class="fas fa-edit me-2"></i>ແກ້ໄຂປະເພດປ້າຍທະບຽນ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="editForm" method="POST" action="">
                    <input type="hidden" name="id" id="editId">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">ປະເພດປ້າຍ <span class="text-danger">*</span></label>
                            <input type="text" name="type" id="editType" class="form-control bg-light border-0 py-2" style="border-radius: 8px;" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">ຊື່ປ້າຍ <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="editName" class="form-control bg-light border-0 py-2" style="border-radius: 8px;" required>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">ສີ CSS Class</label>
                            <select name="color_class" id="editColorClass" class="form-select bg-light border-0 py-2" style="border-radius: 8px;">
                                <option value="plate-yellow">plate-yellow (ເຫຼືອງ)</option>
                                <option value="plate-blue">plate-blue (ຟ້າ)</option>
                                <option value="plate-white">plate-white (ຂາວ)</option>
                                <option value="plate-white-darkblue">plate-white-darkblue (ຂາວ-ນ້ຳເງິນ)</option>
                                <option value="plate-white-lightblue">plate-white-lightblue (ຂາວ-ຟ້າອ່ອນ)</option>
                                <option value="plate-red-underline">plate-red-underline (ແດງ-ຂີດ)</option>
                                <option value="plate-red">plate-red (ແດງ)</option>
                                <option value="plate-white-1percent">plate-white-1percent (ຟ້າ-ຂາວ)</option>
                                <option value="plate-white-foreign">plate-white-foreign (ຂາວ-ຕ່າງດາວ)</option>
                                <option value="plate-diplomat">plate-diplomat (ສະຖາທູດ)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold d-block">ສະແດງແຂວງ</label>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="show_province" value="true" id="editShowProvince" style="width: 18px; height: 18px; cursor: pointer;">
                                <label class="form-check-label small ms-2" for="editShowProvince" style="cursor: pointer;">
                                    ສະແດງຊື່ແຂວງ
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold d-block">ສະຖານະ</label>
                            <div class="btn-group w-100 shadow-sm" role="group" style="border-radius: 10px; overflow: hidden; border: 1px solid #eee;">
                                <button type="button" class="btn btn-success btn-edit-status py-2" data-status="active">ເປີດໃຊ້ງານ</button>
                                <button type="button" class="btn btn-light text-muted btn-edit-status py-2" data-status="inactive">ປິດໃຊ້ງານ</button>
                                <input type="hidden" name="status" id="editStatusValue" value="active">
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn text-white flex-fill" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); border: none; border-radius: 8px;">
                            <i class="fas fa-save me-2"></i>ບັນທຶກ
                        </button>
                        <button type="button" class="btn btn-light border flex-fill" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>ຍົກເລີກ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(document).ready(function() {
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

    $(document).on('click', '.btn-edit-status', function() {
        const group = $(this).closest('.btn-group');
        const status = $(this).data('status');
        group.find('input[type="hidden"]').val(status);
        group.find('.btn-edit-status').removeClass('btn-success btn-danger').addClass('btn-light text-muted');
        if (status === 'active') {
            $(this).removeClass('btn-light text-muted').addClass('btn-success');
        } else {
            $(this).removeClass('btn-light text-muted').addClass('btn-danger');
        }
    });
});

function openEditModal(id, type, name, colorClass, showProvince, status) {
    document.getElementById('editId').value = id;
    document.getElementById('editType').value = type;
    document.getElementById('editName').value = name;
    document.getElementById('editColorClass').value = colorClass;
    document.getElementById('editStatusValue').value = status;
    
    // Set show province checkbox
    document.getElementById('editShowProvince').checked = (showProvince === 'true');
    
    // Set status buttons
    $('.btn-edit-status').removeClass('btn-success btn-danger').addClass('btn-light text-muted');
    if (status === 'active') {
        $('.btn-edit-status[data-status="active"]').removeClass('btn-light text-muted').addClass('btn-success');
    } else {
        $('.btn-edit-status[data-status="inactive"]').removeClass('btn-light text-muted').addClass('btn-danger');
    }
    
    var modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}

function openDeleteModal(id) {
    document.getElementById('deleteId').value = id;
    var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

function confirmDelete() {
    const id = document.getElementById('deleteId').value;
    // In a real application, you would send an AJAX request to delete the record
    // For now, just close the modal and show an alert
    var modal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
    modal.hide();
    alert('ລົບ ID: ' + id + ' (ສຳເລັດແລ້ວ - ຕ້ອງເຊື່ອກັບ backend)');
}
</script>

<?php
require_once '../includes/footer.php';
?>
