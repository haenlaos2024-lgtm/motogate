<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Set default timezone
date_default_timezone_set('Asia/Vientiane');

/**
 * ຂໍ້ມູນຕົວຢ່າງປະເພດພາຫານະ ແລະ ຄ່າທຳນຽມ
 */
$fee_settings = [
    [
        'id' => 1,
        'name' => 'ຄ່າທຳນຽມປະຈຳເດືອນ',
        'duration' => '12 ເດືອນ',
        'month' => 'ທຸກເດືອນ',
        'price' => 5000,
        'vehicle_type' => 'ລົດຈັກ',
        'description' => 'ຄ່າທຳນຽມ Motogate ປະຈຳເດືອນ ສຳລັບລົດຈັກ',
        'status' => 'active',
        
    ],
    [
        'id' => 2,
        'name' => 'ຄ່າທຳນຽມປະຈຳເດືອນ',
        'duration' => '12 ເດືອນ',
        'month' => 'ທຸກເດືອນ',
        'price' => 10000,
        'vehicle_type' => 'ລົດເບົາ',
        'description' => 'ຄ່າທຳນຽມ Motogate ປະຈຳເດືອນ ສຳລັບລົດເກັງ ແລະ ກະບະ',
        'status' => 'active',
        
    ],
    [
        'id' => 3,
        'name' => 'ຄ່າທຳນຽມປະຈຳເດືອນ',
        'duration' => '12 ເດືອນ',
        'month' => 'ທຸກເດືອນ',
        'price' => 20000,
        'vehicle_type' => 'ລົດບັນທຸກ',
        'description' => 'ຄ່າທຳນຽມ Motogate ປະຈຳເດືອນ ສຳລັບລົດບັນທຸກ 6 ລໍ້ຂຶ້ນໄປ',
        'status' => 'inactive',
        
    ],
];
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
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-cog me-2"></i>ກຳນົດຄ່າທຳນຽມ Motogate</h4>
                        <p class="text-muted small mb-0">ຕັ້ງຄ່າ ແລະ ບໍລິຫານອັດຕາຄ່າທຳນຽມພາຫານະແຕ່ລະປະເພດ</p>
                    </div>
                    <div>
                        <button type="button" class="btn text-white px-4" style="background: #27bc9c; border-radius: 8px;" onclick="showAddModal()">
                            <i class="fas fa-plus me-2"></i>ເພີ່ມປະເພດໃໝ່
                        </button>
                    </div>
                </div>

                <!-- Info Card -->
                <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius: 12px; background-color: #e3f2fd;">
                    <div class="d-flex">
                        <i class="fas fa-info-circle mt-1 me-3 fa-lg text-primary"></i>
                        <div>
                            <h6 class="fw-bold mb-1">ໝາຍເຫດການຕັ້ງຄ່າ</h6>
                            <p class="small mb-0 text-muted">ຄ່າທຳນຽມທີ່ກຳນົດຢູ່ນີ້ຈະຖືກນຳໄປໃຊ້ໃນການຄິດໄລ່ ແລະ ອອກບິນຊຳລະໃນລະບົບ Motogate ຂອງແຕ່ລະພາຫານະ.</p>
                        </div>
                    </div>
                </div>

                <!-- Fee Table -->
                <div class="card border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 px-4 py-3 small fw-bold">ຊື່</th>
                                    <th class="border-0 py-3 small fw-bold">ປະເພດພາຫະນະ</th>
                                    <th class="border-0 py-3 small fw-bold">ໄລຍະເວລາ</th>
                                    <th class="border-0 py-3 small fw-bold text-end">ລາຄາ (ກີບ)</th>
                                    <th class="border-0 py-3 small fw-bold text-center">ສະຖານະ</th>
                                    <th class="border-0 px-4 py-3 small fw-bold text-end">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($fee_settings as $fee): ?>
                                <tr>
                                    <td class="px-4">
                                        <div class="fw-bold text-dark"><?= $fee['name'] ?></div>
                                        <div class="small text-muted">ID: #00<?= $fee['id'] ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?= $fee['vehicle_type'] ?></div>
                                    </td>
                                    <td>
                                        <div class="small text-muted"><?= $fee['duration'] ?></div>
                                    </td>
                                   
                                    <td class="text-end fw-bold text-success">
                                        <?= number_format($fee['price'], 0, ',', '.') ?> ₭
                                    </td>
                                    <td class="text-center">
                                        <?php if ($fee['status'] === 'active'): ?>
                                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">ເປີດໃຊ້ງານ</span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3">ປິດໃຊ້ງານ</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 text-end">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-light border me-1 text-primary" onclick="editFee(<?= $fee['id'] ?>)" title="ແກ້ໄຂ">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-light border text-danger" onclick="deleteFee(<?= $fee['id'] ?>, '<?= $fee['name'] ?>')" title="ລົບ">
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

<!-- Add/Edit Fee Modal -->
<div class="modal fade" id="feeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 15px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="modalTitle">ເພີ່ມປະເພດພາຫານະ ແລະ ຄ່າທຳນຽມ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="feeForm">
                <input type="hidden" id="feeId" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ຊື່</label>
                        <input type="text" class="form-control bg-light border-0" id="name" name="name" placeholder="ຕົວຢ່າງ: ຄ່າທຳນຽມລົດ" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ປະເພດພາຫະນະ</label>
                        <select class="form-select bg-light border-0" id="vehicleType" name="vehicle_type" required>
                            <option value="">ເລືອກປະເພດພາຫະນະ</option>
                            <option value="ລົດຈັກ">ລົດຈັກ</option>
                            <option value="ລົດສາມລໍ້">ລົດສາມລໍ້</option>
                            <option value="ລົດນ້ອຍ">ລົດນ້ອຍ</option>
                            <option value="ລົດເກັງ">ລົດເກັງ</option>
                            <option value="ລົດກະບະ">ລົດກະບະ</option>
                            <option value="SUV">SUV</option>
                            <option value="ລົດຕູ້">ລົດຕູ້</option>
                            <option value="ລົດເມ">ລົດເມ</option>
                            <option value="ລົດບັນທຸກ">ລົດບັນທຸກ</option>
                            <option value="ລົດໄຟຟ້າ">ລົດໄຟຟ້າ</option>
                        </select>
                    </div>
                  
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ເດືອນ</label>
                        <input type="text" class="form-control bg-light border-0" id="month" name="month" placeholder="ຕົວຢ່າງ: 12 ເດືອນ" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ລາຄາ (ກີບ)</label>
                        <input type="number" class="form-control bg-light border-0" id="price" name="price" placeholder="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ສະຖານະ</label>
                        <select class="form-select bg-light border-0" id="status" name="status">
                            <option value="active">ເປີດໃຊ້ງານ</option>
                            <option value="inactive">ປິດໃຊ້ງານ</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">ຍົກເລີກ</button>
                    <button type="submit" class="btn text-white px-4" style="background: #27bc9c;">ບັນທຶກຂໍ້ມູນ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8f9fa; font-family: 'Noto Sans Lao', sans-serif; }
    .table-hover tbody tr:hover { background-color: #f8fdfc; }
    .badge { font-weight: 500; }
</style>

<script>
const feeData = <?php echo json_encode($fee_settings); ?>;

function showAddModal() {
    document.getElementById('modalTitle').textContent = 'ເພີ່ມປະເພດພາຫານະ ແລະ ຄ່າທຳນຽມ';
    document.getElementById('feeForm').reset();
    document.getElementById('feeId').value = '';
    new bootstrap.Modal(document.getElementById('feeModal')).show();
}

function editFee(id) {
    const fee = feeData.find(f => f.id === id);
    if (fee) {
        document.getElementById('modalTitle').textContent = 'ແກ້ໄຂປະເພດພາຫານະ ແລະ ຄ່າທຳນຽມ';
        document.getElementById('feeId').value = fee.id;
        document.getElementById('name').value = fee.name;
        document.getElementById('vehicleType').value = fee.vehicle_type;
        document.getElementById('month').value = fee.month;
        document.getElementById('price').value = fee.price;
        document.getElementById('status').value = fee.status;
        new bootstrap.Modal(document.getElementById('feeModal')).show();
    }
}

function deleteFee(id, name) {
    if (confirm('ທ່ານຕ້ອງການລົບຄ່າທຳນຽມຂອງ "' + name + '" ແທ້ຫຼືບໍ່?')) {
        alert('ລົບຂໍ້ມູນ: ' + name);
    }
}

document.getElementById('feeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('feeId').value;
    const formData = {
        name: document.getElementById('name').value,
        vehicle_type: document.getElementById('vehicleType').value,
        month: document.getElementById('month').value,
        price: parseInt(document.getElementById('price').value),
        status: document.getElementById('status').value
    };
    
    if (id) {
        alert('ຟັງຊັນແກ້ໄຂ: ' + formData.name);
    } else {
        alert('ຟັງຊັນເພີ່ມ: ' + formData.name);
    }
    
    bootstrap.Modal.getInstance(document.getElementById('feeModal')).hide();
});
</script>

<?php require_once '../includes/footer.php'; ?>
