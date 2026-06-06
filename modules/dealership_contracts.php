<?php
// กำหนดหน้าปัจจุบันสำหรับ Sidebar
$current_page = 'dealership_contracts.php';

// --- โหลดส่วนหัวและระบบฐานข้อมูล ---
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php'; // สมมติว่ามีตัวแปรการเชื่อมต่อชื่อ $conn หรือ $pdo

/**
 * [แนวคิดการดึงข้อมูล]: เปลี่ยนจาก Mockup Array มาเป็นการ Query จาก Database จริง
 * รองรับระบบคัดกรอง (Filter) จาก Form ค้นหาด้านล่าง
 */
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$contract_status = isset($_GET['contract_status']) ? trim($_GET['contract_status']) : '';
$payment_status = isset($_GET['payment_status']) ? trim($_GET['payment_status']) : '';

// สร้าง Dynamic Query เบื้องต้น (ตัวอย่างคำสั่ง SQL เชิงปฏิบัติ)
$query = "SELECT * FROM dealer_contracts WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (contract_no LIKE ? OR dealer_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if (!empty($contract_status)) {
    $query .= " AND contract_status = ?";
    $params[] = $contract_status;
}
if (!empty($payment_status)) {
    $query .= " AND payment_status = ?";
    $params[] = $payment_status;
}
$query .= " ORDER BY id DESC";

// บล็อกนี้เปิดไว้สำหรับใช้งานจริงเมื่อต่อ Database (ปัจจุบันสำรองตัวแปรไว้ให้)
// $stmt = $conn->prepare($query);
// $stmt->execute($params);
// $dealer_contracts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- [Mockup Data สำหรับ Preview] (หากเชื่อมต่องานจริงให้ลบก้อนนี้ออก) ---
$dealer_contracts = [
    [
        'id' => 1, 'contract_no' => 'D-CTR-2026-001', 'dealer_name' => 'ໂຊຣູມລົດໃຫຍ່ ວຽງຈັນມໍເຕີ',
        'package' => '6', 'package_label' => 'ລາຍ 6 ເດືອນ', 'fee' => 800000, 'total_amount' => 4800000,
        'start_date' => '2025-12-18', 'end_date' => '2026-06-18', 'payment_status' => 'paid', 'contract_status' => 'expiring'
    ],
    [
        'id' => 2, 'contract_no' => 'D-CTR-2026-002', 'dealer_name' => 'ສູນນຳເຂົ້າລົດຍົນ ເອັສເຄ ອໍໂຕ້',
        'package' => '12', 'package_label' => 'ລາຍ 1 ປີ', 'fee' => 800000, 'total_amount' => 9600000,
        'start_date' => '2025-06-25', 'end_date' => '2026-06-25', 'payment_status' => 'pending', 'contract_status' => 'expiring'
    ],
    [
        'id' => 3, 'contract_no' => 'D-CTR-2025-074', 'dealer_name' => 'ທີເຄ ຄາເຊັນເຕີ (ລົດມືສອງສະພາບດີ)',
        'package' => '3', 'package_label' => 'ລາຍ 3 ເດືອນ', 'fee' => 800000, 'total_amount' => 2400000,
        'start_date' => '2026-02-01', 'end_date' => '2026-05-01', 'payment_status' => 'unpaid', 'contract_status' => 'expired'
    ]
];

// คำนวณสถิติภาพรวม
$total_revenue = 0;
$expiring_count = 0;
$pending_payment = 0;

foreach ($dealer_contracts as $c) {
    if ($c['payment_status'] === 'paid') {
        $total_revenue += $c['total_amount'];
    }
    if ($c['contract_status'] === 'expiring') {
        $expiring_count++;
    }
    if ($c['payment_status'] === 'pending') {
        $pending_payment++;
    }
}
?>

<style>
    body {
        font-family: 'Noto Sans Lao', sans-serif;
        background-color: #f8fafc;
    }
    .main-content {
        margin-left: 260px;
        padding: 30px;
        transition: all 0.3s;
    }
    @media (max-width: 991.98px) {
        .main-content { margin-left: 0; padding: 20px; }
    }
    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        background: #ffffff;
    }
    .stat-card {
        border: none;
        border-radius: 15px;
        padding: 20px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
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
                    <h3 class="fw-bold text-dark m-0">ຄຸ້ມຄອງສັນຍາ & ຄ່າເຊົ່າພື້ນທີ່ໂຊຣູມ</h3>
                    <p class="text-secondary m-0">ຕິດຕາມການເກັບຄ່າບໍລິການລາຍເดືອນ/ລາຍປີ ແລະ ການຕໍ່ອາຍຸສັນຍາສະແດງຜົນຂອງສູນຂາຍລົດ</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary px-4 py-2 rounded-pill" onclick="openContractModal()">
                        <i class="fas fa-file-contract me-2"></i> ເຮັດສันຍາໃໝ່
                    </button>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card d-flex align-items-center gap-3">
                        <div class="stat-icon bg-primary-subtle text-primary"><i class="fas fa-wallet"></i></div>
                        <div>
                            <small class="text-muted d-block">ລາຍໄດ້ທີ່ເກັບແລ້ວ</small>
                            <h5 class="fw-bold m-0 text-dark"><?= number_format($total_revenue) ?> ກີບ</h5>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card d-flex align-items-center gap-3">
                        <div class="stat-icon bg-warning-subtle text-warning"><i class="fas fa-clock"></i></div>
                        <div>
                            <small class="text-muted d-block">ລໍຖ້າກວດສອບບິນ</small>
                            <h5 class="fw-bold m-0 text-dark"><?= $pending_payment ?> ລາຍການ</h5>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card d-flex align-items-center gap-3">
                        <div class="stat-icon bg-danger-subtle text-danger"><i class="fas fa-exclamation-triangle"></i></div>
                        <div>
                            <small class="text-muted d-block">ສັນຍາໃກ້ໝົດອາຍຸ</small>
                            <h5 class="fw-bold m-0 text-dark"><?= $expiring_count ?> ສັນຍາ</h5>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card d-flex align-items-center gap-3">
                        <div class="stat-icon bg-success-subtle text-success"><i class="fas fa-handshake"></i></div>
                        <div>
                            <small class="text-muted d-block">ໂຊຣູມພາດເນີທັງໝົດ</small>
                            <h5 class="fw-bold m-0 text-dark"><?= count($dealer_contracts) ?> ແຫ່ງ</h5>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-custom p-3 mb-4">
                <form class="row g-2" method="GET" action="">
                    <div class="col-12 col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-secondary"><i class="fas fa-search"></i></span>
                            <input type="text" name="search" class="form-control bg-light border-start-0" value="<?= htmlspecialchars($search) ?>" placeholder="ຄົ້ນຫາ ເລກທີສັນຍາ ຫຼື ຊື່ໂຊຣູມ...">
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-3">
                        <select name="contract_status" class="form-select bg-light">
                            <option value="">-- ສະຖານະສັນຍາ --</option>
                            <option value="normal" <?= $contract_status === 'normal' ? 'selected' : '' ?>>ສັນຍາຍັງມີຜົນ (Active)</option>
                            <option value="expiring" <?= $contract_status === 'expiring' ? 'selected' : '' ?>>ໃກ້ໝົດອາຍຸ (Expiring)</option>
                            <option value="expired" <?= $contract_status === 'expired' ? 'selected' : '' ?>>ໝົດອາຍຸແລ້ວ (Expired)</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-4 col-md-3">
                        <select name="payment_status" class="form-select bg-light">
                            <option value="">-- ສະຖານະການຊຳລະ --</option>
                            <option value="paid" <?= $payment_status === 'paid' ? 'selected' : '' ?>>ຊຳລະແລ້ວ</option>
                            <option value="pending" <?= $payment_status === 'pending' ? 'selected' : '' ?>>ລໍຖ້າກວດສອບໃບບິນ</option>
                            <option value="unpaid" <?= $payment_status === 'unpaid' ? 'selected' : '' ?>>ຄ້າງຊຳລະ</option>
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
                                <th>ຊື່ສູນຂາຍລົດ / ໂຊຣູມພາດເນີ</th>
                                <th>ແພັກເກດ / ຄ່າເຊົ່າ</th>
                                <th>ໄລຍะເວລາສັນຍາ</th>
                                <th>ສະຖານະຊຳລະເງິນ</th>
                                <th>ສະຖານະສັນຍา</th>
                                <th class="text-center" style="width: 150px;">ຈັດການ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($dealer_contracts)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">ບໍ່ພົບຂໍ້ມູນສັນຍາ</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($dealer_contracts as $item): ?>
                                <tr>
                                    <td><span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($item['contract_no']) ?></span></td>
                                    <td><h6 class="fw-bold text-dark m-0"><?= htmlspecialchars($item['dealer_name']) ?></h6></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($item['package_label']) ?></div>
                                        <small class="text-primary fw-semibold"><?= number_format($item['fee']) ?> ກີບ/ເດືອນ</small>
                                    </td>
                                    <td>
                                        <div class="small text-dark"><span class="text-muted">ເລີ່ມ:</span> <?= date('d/m/Y', strtotime($item['start_date'])) ?></div>
                                        <div class="small text-dark"><span class="text-muted">ສິ້ນສຸດ:</span> <?= date('d/m/Y', strtotime($item['end_date'])) ?></div>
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
                                                <li>
                                                    <a class="dropdown-item small py-2" href="#" onclick="editContract(<?= htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8') ?>)">
                                                        <i class="fas fa-sync-alt text-primary me-2"></i> ຕໍ່ອາຍຸ / ແກ້ໄຂສັນຍາ
                                                    </a>
                                                </li>
                                                <li><a class="dropdown-item small py-2" href="#"><i class="fas fa-receipt text-success me-2"></i> ເບິ່ງໃບບິນ / ຫຼັກຖານໂອນ</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item small py-2 text-danger" href="delete_contract.php?id=<?= $item['id'] ?>" onclick="return confirm('ຕ້ອງການຍົກເລີກສັນຍາໂຊຣູມນີ້ແທ້ບໍ່?')"><i class="fas fa-file-excel me-2"></i> ຍົกເລີກສັນຍາ</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="newDealerContractModal" tabindex="-1" aria-labelledby="newDealerContractModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-light border-0 py-3">
                    <h5 class="modal-title fw-bold text-dark" id="newDealerContractModalLabel"><i class="fas fa-file-signature text-primary me-2"></i> ລາຍລະອຽດສັນຍາເຊົ່າພື້ນທີ່ໂຊຣູມ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="process_contract.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="contract_id" id="contract_id" value="">

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">ເລືອກສູນຂາຍລົດ / ໂຊຣູມ (ພາດເນີ) <span class="text-danger">*</span></label>
                                <select class="form-select" name="dealer_name" id="modal_dealer_id" required>
                                    <option value="">-- ເລືອກໂຊຣູມ --</option>
                                    <option value="ໂຊຣູມລົດໃຫຍ່ ວຽງຈັນມໍເຕີ">ໂຊຣູມລົດໃຫຍ່ ວຽງຈັນມໍເຕີ</option>
                                    <option value="ສູນນຳເຂົ້າລົດຍົນ ເອັສເຄ ອໍໂຕ້">ສູນນຳເຂົ້າລົດຍົນ ເອັສເຄ ອໍໂຕ້</option>
                                    <option value="ທີເຄ ຄາເຊັນເຕີ (ລົດມືສອງສະພາບດີ)">ທີಕೆ ຄາເຊັນເຕີ (ລົດມືສອງສະພາບດີ)</option>
                                </select>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label">ເລືອກແພັກເກດສັນຍາ <span class="text-danger">*</span></label>
                                <select class="form-select" name="package" id="modal_package" onchange="calculateEndDate()" required>
                                    <option value="3">ລາຍ 3 ເດືອນ</option>
                                    <option value="6">ລາຍ 6 ເດືອນ</option>
                                    <option value="12">ລາຍ 1 ປີ</option>
                                    <option value="custom">ກຳນົດເອງ</option>
                                </select>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label">ຄ່າເຊົ່າພື້ນທີ່ (ກີບ / ເດືອນ) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="fee" id="modal_fee" value="800000" placeholder="ກະລຸນາກອກຈຳນວນເງິນ" required>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label">ວັນທີເລີ່ມຕົ້ນສันຍາ <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="start_date" id="modal_start_date" value="<?= date('Y-m-d') ?>" onchange="calculateEndDate()" required>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label">ວັນທີສິ້ນສຸດສັນຍາ <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="end_date" id="modal_end_date" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">ແນບຫຼັກຖານການຊຳລະເງິນ (Slip)</label>
                                <input type="file" class="form-control" name="payment_slip" accept="image/*, application/pdf">
                                <small class="text-muted">ຮອງຮັບຮູບພາບໃບບິນໂອນເງິນ ຫຼື ໄຟລ໌ PDF</small>
                            </div>

                            <div class="col-12">
                                <label class="form-label">ສະຖານະການຊຳລະເງິນເບື້ອງຕົ້ນ</label>
                                <div class="d-flex gap-3 mt-1">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_status" id="dp1" value="paid">
                                        <label class="form-check-label text-success fw-bold" for="dp1">ຈ່າຍແລ້ວ</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_status" id="dp2" value="pending">
                                        <label class="form-check-label text-warning fw-bold" for="dp2">ລໍຖ້າກວດສອບ</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_status" id="dp3" value="unpaid">
                                        <label class="form-check-label text-danger fw-bold" for="dp3">ຄ້າງຊຳລະ</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal">ຍົກເລີກ</button>
                            <button type="submit" class="btn btn-primary px-4 rounded-pill">ບັນທຶກສັນຍາ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const contractModal = new bootstrap.Modal(document.getElementById('newDealerContractModal'));

        // ฟังก์ชันคำนวณวันสิ้นสุดสัญญาอัตโนมัติตามแพ็กเกจที่เลือก
        function calculateEndDate() {
            const startDateVal = document.getElementById('modal_start_date').value;
            const packageVal = document.getElementById('modal_package').value;
            const endDateInput = document.getElementById('modal_end_date');

            if (!startDateVal) return;

            if (packageVal === 'custom') {
                endDateInput.readOnly = false;
                return;
            }

            endDateInput.readOnly = true;
            let startDate = new Date(startDateVal);
            let monthsToAdd = parseInt(packageVal);

            // เพิ่มเดือนเข้าไปในวันเริ่มต้น
            startDate.setMonth(startDate.getMonth() + monthsToAdd);
            
            // แปลงกลับเป็น Format YYYY-MM-DD
            const yyyy = startDate.getFullYear();
            const mm = String(startDate.getMonth() + 1).padStart(2, '0');
            const dd = String(startDate.getDate()).padStart(2, '0');
            
            endDateInput.value = `${yyyy}-${mm}-${dd}`;
        }

        function openContractModal() {
            document.getElementById('newDealerContractModalLabel').innerHTML = '<i class="fas fa-file-signature text-primary me-2"></i> ລາຍລະອຽດສັນຍາເຊົ່າພື້ນທີ່ໂຊຣູມໃໝ່';
            document.getElementById('contract_id').value = '';
            document.getElementById('modal_dealer_id').value = '';
            document.getElementById('modal_package').value = '6';
            document.getElementById('modal_fee').value = '800000';
            document.getElementById('modal_start_date').value = '<?= date('Y-m-d') ?>';
            document.getElementById('dp2').checked = true; 
            calculateEndDate();
            contractModal.show();
        }

        function editContract(data) {
            document.getElementById('newDealerContractModalLabel').innerHTML = '<i class="fas fa-edit text-warning me-2"></i> ຕໍ່ອາຍຸ / ແກ້ໄຂສັນຍາ: ' + data.contract_no;
            document.getElementById('contract_id').value = data.id;
            document.getElementById('modal_dealer_id').value = data.dealer_name;
            document.getElementById('modal_package').value = data.package;
            document.getElementById('modal_fee').value = data.fee;
            document.getElementById('modal_start_date').value = data.start_date;
            document.getElementById('modal_end_date').value = data.end_date;
            
            if(data.package === 'custom') {
                document.getElementById('modal_end_date').readOnly = false;
            } else {
                document.getElementById('modal_end_date').readOnly = true;
            }

            if(data.payment_status === 'paid') document.getElementById('dp1').checked = true;
            if(data.payment_status === 'pending') document.getElementById('dp2').checked = true;
            if(data.payment_status === 'unpaid') document.getElementById('dp3').checked = true;

            contractModal.show();
        }
    </script>
</body>
<?php 
require_once '../includes/footer.php'; 
?>