<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $status = isset($_POST['status']) ? $_POST['status'] : 'active';
    
    if (empty($name)) {
        $error = 'ກະລຸນາປ້ອນປະເພດພາຫະນະ';
    } else {
        $success = 'ເພີ່ມປະເພດ ' . htmlspecialchars($name) . ' ສຳເລັດແລ້ວ';
    }
}

// Sample vehicle types data
$vehicle_types = [
    ['id' => 1, 'name' => 'ລົດຈັກ', 'status' => 'active'],
    ['id' => 2, 'name' => 'ລົດສາມລໍ້', 'status' => 'active'],
    ['id' => 3, 'name' => 'ລົດເກັງ', 'status' => 'active'],
    ['id' => 4, 'name' => 'ລົດກະບະ', 'status' => 'active'],
    ['id' => 5, 'name' => 'SUV', 'status' => 'active'],
    ['id' => 6, 'name' => 'Van', 'status' => 'inactive'],
];

$page_title = 'ເພີ່ມ Type/Category - MotoGate';
?>

<style>
    body { background-color: #f4f7f6; }
    .form-control:focus, .form-select:focus { box-shadow: none; background: #eef2f7 !important; }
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
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-layer-group me-2"></i>ເພີ່ມ Type/Category</h4>
                        <p class="text-muted small mb-0">ກະລຸນາລະບຸປະເພດພາຫະນະໃຫ້ຄົບຖ້ວນ</p>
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
                    <h6 class="fw-bold mb-4 text-dark"><i class="fas fa-layer-group me-2 text-primary"></i>ປະເພດພາຫະນະ</h6>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">ປະເພດພາຫະນະ <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-2" style="border-radius: 8px;" placeholder="ຍົກ​ຕົວ​ຢ່າງ: ລົດຈັກ, SUV, ລົດກະບະ..." required>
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

            <!-- Vehicle Types Table -->
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-list me-2 text-primary"></i>ລາຍການປະເພດພາຫະນະ</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>ປະເພດພາຫະນະ</th>
                                    <th>ສະຖານະ</th>
                                    <th class="text-center" style="width: 120px;">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach ($vehicle_types as $type): 
                                    $status_class = $type['status'] === 'active' ? 'bg-success' : 'bg-secondary';
                                    $status_label = $type['status'] === 'active' ? 'ເປີດໃຊ້ງານ' : 'ປິດໃຊ້ງານ';
                                ?>
                                <tr>
                                    <td class="text-muted"><?= $i++ ?></td>
                                    <td><strong><?= htmlspecialchars($type['name']) ?></strong></td>
                                    <td><span class="badge <?= $status_class ?>"><?= $status_label ?></span></td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-outline-success" title="ແກ້ໄຂ" onclick="openEditModal(<?= $type['id'] ?>, '<?= htmlspecialchars($type['name']) ?>', '<?= $type['status'] ?>')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" title="ລົບ">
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

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color: #27bc9c;"><i class="fas fa-edit me-2"></i>ແກ້ໄຂປະເພດພາຫະນະ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="editForm" method="POST" action="">
                    <input type="hidden" name="id" id="editId">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ປະເພດພາຫະນະ <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="editName" class="form-control bg-light border-0 py-2" style="border-radius: 8px;" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold d-block">ສະຖານະ</label>
                        <div class="btn-group w-100 shadow-sm" role="group" style="border-radius: 10px; overflow: hidden; border: 1px solid #eee;">
                            <button type="button" class="btn btn-success btn-edit-status py-2" data-status="active">ເປີດໃຊ້ງານ</button>
                            <button type="button" class="btn btn-light text-muted btn-edit-status py-2" data-status="inactive">ປິດໃຊ້ງານ</button>
                            <input type="hidden" name="status" id="editStatusValue" value="active">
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
    // ຈັດການປ່ຽນແປງສະຖານະ (ຟອມຫຼັກ)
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

    // ຈັດການປ່ຽນແປງສະຖານະ (modal)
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

function openEditModal(id, name, status) {
    document.getElementById('editId').value = id;
    document.getElementById('editName').value = name;
    document.getElementById('editStatusValue').value = status;
    
    // Reset buttons
    $('.btn-edit-status').removeClass('btn-success btn-danger').addClass('btn-light text-muted');
    if (status === 'active') {
        $('.btn-edit-status[data-status="active"]').removeClass('btn-light text-muted').addClass('btn-success');
    } else {
        $('.btn-edit-status[data-status="inactive"]').removeClass('btn-light text-muted').addClass('btn-danger');
    }
    
    var modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}
</script>

<?php
require_once '../includes/footer.php';
?>
