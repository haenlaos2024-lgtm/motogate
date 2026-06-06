<?php
// --- 1. การเรียกใช้งานโครงสร้างหลักและฐานข้อมูลระบบ MotoGate ---
$current_page = 'garage_contracts.php';
$page_title = 'ຄຸ້ມຄອງສັນຍາ & ຄ່າເຊົ່າພາກສ່ວນພາດເນີ - MotoGate';

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// ตั้งค่า Timezone ให้ตรงกับเวลาท้องถิ่น
date_default_timezone_set('Asia/Vientiane');

// ============================================
// ตรรกะการดึงข้อมูล (พร้อมระบบ Fallback ข้อมูลจำลอง)
// ============================================
$has_real_data = false;
try {
    // ตรวจสอบว่ามีตารางสัญญาในฐานข้อมูลแล้วหรือไม่
    $stmt = $conn->query("SHOW TABLES LIKE 'garage_contracts'");
    $has_real_data = ($stmt->rowCount() > 0);
} catch (PDOException $e) {
    $has_real_data = false;
}

if ($has_real_data) {
    // ----------------------------------------
    // ส่วนของการดึงข้อมูลจริงจาก Database (Real Data)
    // ----------------------------------------
    // สามารถเขียนคำสั่ง SQL Query ข้อมูลจริงมาใส่ตัวแปร $contracts ได้ที่นี่ในอนาคต
} else {
    // ----------------------------------------
    // ข้อมูลจำลองสำหรับทดสอบ (Mockup Data)
    // ----------------------------------------
    $contracts = [
        [
            'contract_no' => 'CTR-2026-001',
            'garage_name' => 'ອູ່ສ້ອມແປງ ຄຳເພັດ ຈະເລີນຍົນ',
            'package' => 'ລາຍ 6 ເດືອນ',
            'fee' => 500000, 
            'total_amount' => 3000000, 
            'start_date' => '2025-12-15',
            'end_date' => '2026-06-15',
            'payment_status' => 'paid', 
            'contract_status' => 'expiring' 
        ],
        [
            'contract_no' => 'CTR-2026-002',
            'garage_name' => 'ສູນບໍລິການເຕັກນິກ ລາວ-ຈະເລີນ',
            'package' => 'ລາຍ 1 ປີ',
            'fee' => 600000,
            'total_amount' => 7200000,
            'start_date' => '2025-06-20',
            'end_date' => '2026-06-20',
            'payment_status' => 'pending',
            'contract_status' => 'expiring'
        ],
        [
            'contract_no' => 'CTR-2025-089',
            'garage_name' => 'ວຽງຈັນ ຄາແຄຣ໌ & ຊ່ຽວຊານຢາງ',
            'package' => 'ລາຍ 3 ເດືອນ',
            'fee' => 500000,
            'total_amount' => 1500000,
            'start_date' => '2026-02-01',
            'end_date' => '2026-05-01',
            'payment_status' => 'unpaid',
            'contract_status' => 'expired'
        ]
    ];
}

/**
 * ฟังก์ชันช่วยจัดรูปแบบวันที่ภาษาลาวอย่างปลอดภัย
 */
function formatLaoDateLocal($dateStr) {
    if (empty($dateStr)) return '-';
    $timestamp = strtotime($dateStr);
    return $timestamp ? date('d/m/Y', $timestamp) : '-';
}
?>

<style>
    /* สไตล์เฉพาะภายในหน้านี้ เพื่อความสวยงามสะอาดตา */
    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        background: #ffffff;
    }
    .table th {
        font-weight: 600;
        color: #64748b;
        font-size: 0.85rem;
        background-color: #f8fafc;
    }
    .form-label {
        font-weight: 600;
        color: #334155;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0 shadow-sm bg-white" style="min-height: 100vh;">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
                <div>
                    <h4 class="fw-bold text-dark mb-1">
                        <i class="fas fa-file-signature me-2" style="color: #27bc9c;"></i>ຄຸ້ມຄອງສັນຍາ & ຄ່າເຊົ່າພາກສ່ວນພາດເນີ
                    </h4>
                    <p class="text-muted small mb-0">ຕິດຕາມການເກັບຄ່າບໍລິການລາຍເດືອນ/ລາຍປີ ແລະ ການຕໍ່ອາຍຸສັນຍາສະແດງຜົນ</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm fw-bold" style="background: #27bc9c; border: none;" data-bs-toggle="modal" data-bs-target="#newContractModal">
                        <i class="fas fa-file-medical me-2"></i> ເຮັດສันຍາໃໝ່
                    </button>
                </div>
            </div>

            <div class="card card-custom p-3 mb-4">
                <form class="row g-2" method="GET" action="">
                    <div class="col-12 col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-secondary"><i class="fas fa-search"></i></span>
                            <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="ຄົ້ນຫາ ເລກທີສັນຍາ ຫຼື ຊື່ສູນ...">
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-3">
                        <select name="contract_status" class="form-select bg-light">
                            <option value="">-- ສະຖານະສັນຍາ --</option>
                            <option value="normal">ສັນຍາຍັງມີຜົນ (Active)</option>
                            <option value="expiring">ໃກ້ໝົດອາຍຸ (Expiring)</option>
                            <option value="expired">ໝົດອາຍຸແລ້ວ (Expired)</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-4 col-md-3">
                        <select name="payment_status" class="form-select bg-light">
                            <option value="">-- ສະຖານະການຊຳລະ --</option>
                            <option value="paid">Ad ຈ່າຍແລ້ວ</option>
                            <option value="pending">ລໍຖ້າກວດສອບໃບບິນ</option>
                            <option value="unpaid">ຄ້າງຊຳລະ</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-4 col-md-2">
                        <button type="submit" class="btn btn-secondary w-100">ຄົ້ນຫາ</button>
                    </div>
                </form>
            </div>

            <div class="card card-custom p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead>
                            <tr>
                                <th>ເລກທີສັນຍາ</th>
                                <th>ชື່ສູນສ້ອມແປງ</th>
                                <th>ແພັກເກດ / ຄ່າເຊົ່າ</th>
                                <th>ໄລຍະເວລາສັນຍາ</th>
                                <th>ສະຖານະຊຳລະເງິນ</th>
                                <th>ສະຖານະສັນຍາ</th>
                                <th class="text-center" style="width: 150px;">ຈັດການ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($contracts)): ?>
                                <?php foreach($contracts as $item): ?>
                                <tr>
                                    <td><span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($item['contract_no']) ?></span></td>
                                    <td><h6 class="fw-bold text-dark m-0"><?= htmlspecialchars($item['garage_name']) ?></h6></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($item['package']) ?></div>
                                        <small class="text-primary fw-semibold"><?= number_format($item['fee']) ?> ກີບ/ເດືອນ</small>
                                    </td>
                                    <td>
                                        <div class="small text-dark"><span class="text-muted">ເລີ່ມ:</span> <?= formatLaoDateLocal($item['start_date']) ?></div>
                                        <div class="small text-dark"><span class="text-muted">ສິ້ນສຸດ:</span> <?= formatLaoDateLocal($item['end_date']) ?></div>
                                    </td>
                                    <td>
                                        <?php if($item['payment_status'] === 'paid'): ?>
                                            <span class="badge bg-success text-white px-2 py-1 rounded-pill"><i class="fas fa-check-circle me-1"></i> ຈ່າຍແລ້ວ</span>
                                        <?php elseif($item['payment_status'] === 'pending'): ?>
                                            <span class="badge bg-warning text-dark px-2 py-1 rounded-pill"><i class="fas fa-spinner fa-spin me-1"></i> ລໍຖ້າກວດສອບ</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger text-white px-2 py-1 rounded-pill"><i class="fas fa-times-circle me-1"></i> ຄ້າງຊຳລະ</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($item['contract_status'] === 'normal'): ?>
                                            <span class="text-success fw-bold"><i class="fas fa-circle me-1 small"></i> ປົກກະຕິ</span>
                                        <?php elseif($item['contract_status'] === 'expiring'): ?>
                                            <span class="text-warning fw-bold"><i class="fas fa-exclamation-circle me-1 small"></i> ໃກ້ໝົດອາຍຸ</span>
                                        <?php else: ?>
                                            <span class="text-danger fw-bold"><i class="fas fa-ban me-1 small"></i> ໝົດອາຍຸ</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                ເລືອກເຮັດວຽກ
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                <li><a class="dropdown-item small py-2" href="#" data-bs-toggle="modal" data-bs-target="#newContractModal"><i class="fas fa-sync-alt text-primary me-2"></i> ຕໍ່ອາຍຸສັນຍา</a></li>
                                                <li><a class="dropdown-item small py-2" href="#"><i class="fas fa-receipt text-success me-2"></i> ເບິ່ງໃບບິນ / ກວດເງິນ</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item small py-2 text-danger" href="#" onclick="return confirm('ຕ້ອງການຍົກເລີກສັນຍານີ້ແທ້ບໍ່?')"><i class="fas fa-file-excel me-2"></i> ຍົກເລີກສັນຍາ</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">ບໍ່ມີຂໍ້ມູນສັນຍາໃນລະບົບ</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="newContractModal" tabindex="-1" aria-labelledby="newContractModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-light border-0 py-3">
                <h5 class="modal-title fw-bold text-dark" id="newContractModalLabel"><i class="fas fa-file-signature text-primary me-2"></i> ລາຍລະອຽດສັນຍາເຊົ່າພື້ນທີ່ແອັບ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="process_contract.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">ເລືອກສູນສ້ອມແປງລົດ (ພາດເນີ) <span class="text-danger">*</span></label>
                            <select name="garage_id" class="form-select" required>
                                <option value="">-- ເລືອກອູ່ສ້ອມແປງ --</option>
                                <option value="1">ອູ່ສ້ອມແປງ ຄຳເພັດ ຈະເລີນຍົນ</option>
                                <option value="2">ສູນບໍລິການເຕັກນິກ ລາວ-ຈະເລີນ</option>
                                <option value="3">ວຽງຈັນ ຄາແຄຣ໌ & ຊ່ຽວຊານຢາງ</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label">ເລືອກແພັກເກດສັນຍາ <span class="text-danger">*</span></label>
                            <select name="package_type" class="form-select" required>
                                <option value="3">ລາຍ 3 ເດືອນ</option>
                                <option value="6" selected>ລາຍ 6 ເດືອນ</option>
                                <option value="12">ລາຍ 1 ປີ</option>
                                <option value="custom">ກຳນົດເອງ</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label">ຄ່າເຊົ່າພື້ນທີ່ (ກີບ / ເດືອນ) <span class="text-danger">*</span></label>
                            <input type="number" name="rental_fee" class="form-control" value="500000" placeholder="ກະລຸນາກອກຈຳນວນເງິນ" required>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label">ວັນທີເລີ່ມຕົ້ນສັນຍາ <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label">ວັນທີສິ້ນສຸດສັນຍາ <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">ແນບຫຼັກຖານການຊຳລະເງິນ (ໃບບິນໂອນເງິນ)</label>
                            <input type="file" name="payment_slip" class="form-control" accept="image/*, application/pdf">
                            <small class="text-muted">ຮອງຮັບຮູບພາບໃບບິນ BCEL One ຫຼື ໄຟລ໌ PDF</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label">ສະຖານະການຊຳລະເງິນເບື້ອງຕົ້ນ</label>
                            <div class="d-flex gap-3 mt-1">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payStatus" id="p1" value="paid">
                                    <label class="form-check-label text-success fw-bold" for="p1">ຈ່າຍແລ້ວ</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payStatus" id="p2" value="pending" checked>
                                    <label class="form-check-label text-warning fw-bold" for="p2">ລໍຖ້າກວດສອບ</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payStatus" id="p3" value="unpaid">
                                    <label class="form-check-label text-danger fw-bold" for="p3">ຄ້າງຊຳລະ</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal">ຍົກເລີກ</button>
                        <button type="submit" class="btn btn-primary px-4 rounded-pill" style="background: #27bc9c; border: none;">ບັນທຶກສັນຍາ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
// --- ໂຫຼດສ່ວນທ້າຍເວັບ ແລະ Scripts ຕ່າງໆ ---
require_once '../includes/footer.php'; 
?>