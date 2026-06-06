<?php
// ກວດສອບໜ້າປັດຈຸບັນເພື່ອໃຫ້ Sidebar ເປີດຄ້າງໄວ້
$current_page = 'towing_contracts.php';

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// --- ສ່ວນຂອງຂໍ້ມູນຈໍາລອງ (Mockup Data) ---
// ໃນລະບົບຕົວຈິງ ຂໍ້ມູນສ່ວນນີ້ຈະຖືກດຶງມາຈາກຕາຕະລາງສັນຍາລົດລາກ (e.g., towing_contracts) ໃນ Database
$towing_contracts = [
    [
        'contract_no' => 'T-CTR-2026-001',
        'partner_name' => 'ວຽງຈັນ ລົດສະໄລ້ 24 ຊົ່ວໂມງ',
        'package' => 'ລາຍ 6 ເດືອນ',
        'fee' => 500000, // ຄ່າເຊົ່າຕໍ່ເດືອນ
        'total_amount' => 3000000,
        'start_date' => '2025-12-20',
        'end_date' => '2026-06-20',
        'payment_status' => 'paid',     // paid = ຈ່າຍແລ້ວ, pending = ລໍຖ້າກວດສອບ, unpaid = ຄ້າງຊຳລະ
        'contract_status' => 'expiring' // normal = ປົກກະຕິ, expiring = ໃກ້ໝົດສັນຍາ, expired = ໝົດສັນຍາ
    ],
    [
        'contract_no' => 'T-CTR-2026-002',
        'partner_name' => 'ອູ່ແກ້ວ ລົດລາກ-ລົດຍົກ ທົ່ວລາວ',
        'package' => 'ລາຍ 3 ເດືອນ',
        'fee' => 500000,
        'total_amount' => 1500000,
        'start_date' => '2026-03-28',
        'end_date' => '2026-06-28',
        'payment_status' => 'pending',
        'contract_status' => 'expiring'
    ],
    [
        'contract_no' => 'T-CTR-2025-089',
        'partner_name' => 'ໄຊຍະບູລີ Towing Service',
        'package' => 'ລາຍ 1 ເດືອນ',
        'fee' => 500000,
        'total_amount' => 500000,
        'start_date' => '2026-04-04',
        'end_date' => '2026-05-04',
        'payment_status' => 'unpaid',
        'contract_status' => 'expired'
    ]
];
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
                    <h3 class="fw-bold text-dark m-0">ຄຸ້ມຄອງສັນຍາ & ຄ່າເຊົ່າລົດລາກ</h3>
                    <p class="text-secondary m-0">ຕິດຕາມການເກັບຄ່າພື້ນທີ່ໂຄສະນາ ແລະ ປະຫວັດການຕໍ່ອາຍຸຂອງພາດເນີລົດຊ່ວຍເຫຼືອສຸກເສີນ</p>
                </div>
                <div>
                    <button type="button" class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#towingContractModal">
                        <i class="fas fa-file-signature me-2"></i> ເຮັດສັນຍາໃໝ່
                    </button>
                </div>
            </div>

            <div class="card card-custom p-3 mb-4">
                <form class="row g-2">
                    <div class="col-12 col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-secondary"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control bg-light border-start-0" placeholder="ຄົ້ນຫາ ເລກທີສັນຍາ ຫຼື ຊື່ພາດເນີ...">
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-3">
                        <select class="form-select bg-light">
                            <option value="">-- ສະຖານະສັນຍາ --</option>
                            <option value="normal">ສັນຍາຍັງມີຜົນ (Active)</option>
                            <option value="expiring">ໃກ້ໝົດອາຍຸ (Expiring)</option>
                            <option value="expired">ໝົດອາຍຸແລ້ວ (Expired)</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-4 col-md-3">
                        <select class="form-select bg-light">
                            <option value="">-- ສະຖານະການຊຳລະ --</option>
                            <option value="paid">ຊຳລະແລ້ວ</option>
                            <option value="pending">ລໍຖ້າກວດສອບໃບບິນ</option>
                            <option value="unpaid">ຄ້າງຊຳລະ</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-4 col-md-2">
                        <button type="button" class="btn btn-secondary w-100">ຄົ້ນຫາ</button>
                    </div>
                </form>
            </div>

            <div class="card card-custom p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead>
                            <tr>
                                <th>ເລກທີສັນຍາ</th>
                                <th>ບໍລິການລົດລາກ / ລົດສະໄລ້ (ພາດເນີ)</th>
                                <th>ແພັກເກດ / ຄ່າບໍລິການ</th>
                                <th>ໄລຍະເວລາສັນຍາ</th>
                                <th>ສະຖານະຊຳລະເງິນ</th>
                                <th>ສະຖານະສັນຍາ</th>
                                <th class="text-center" style="width: 150px;">ຈັດການ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($towing_contracts as $item): ?>
                            <tr>
                                <td><span class="badge bg-light text-dark border font-monospace"><?= $item['contract_no'] ?></span></td>
                                <td><h6 class="fw-bold text-dark m-0"><?= $item['partner_name'] ?></h6></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= $item['package'] ?></div>
                                    <small class="text-warning-dark fw-bold" style="color: #c2410c;"><?= number_format($item['fee']) ?> ກີບ/ເດືອນ</small>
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
                                            <li><a class="dropdown-item small py-2" href="#" data-bs-toggle="modal" data-bs-target="#towingContractModal"><i class="fas fa-sync-alt text-primary me-2"></i> ຕໍ່ອາຍຸສັນຍາ</a></li>
                                            <li><a class="dropdown-item small py-2" href="#"><i class="fas fa-receipt text-success me-2"></i> ເບິ່ງຫຼັກຖານການໂອນ</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item small py-2 text-danger" href="#" onclick="return confirm('ຕ້ອງການຍົກເລີກສັນຍາລົດລາກນີ້ແທ້ບໍ່?')"><i class="fas fa-file-excel me-2"></i> ຍົກເລີກສັນຍາ</a></li>
                                        </ul>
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

    <div class="modal fade" id="towingContractModal" tabindex="-1" aria-labelledby="towingContractModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-light border-0 py-3">
                    <h5 class="modal-title fw-bold text-dark" id="towingContractModalLabel"><i class="fas fa-file-signature text-warning me-2"></i> ຂໍ້ມູນສັນຍາໂຄສະນາພື້ນທີ່ລົດລາກ</h5>
                    <button type="button" class="btn-close" data-bs-shadow="none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="#" method="POST" enctype="multipart/form-data">
                        
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">ເລືອກບໍລິການລົດລາກ (ພາດເນີ) <span class="text-danger">*</span></label>
                                <select class="form-select" required>
                                    <option value="">-- ເລືອກອູ່/ບໍລິສັດລົດລາກ --</option>
                                    <option value="1">ວຽງຈັນ ລົດສະໄລ້ 24 ຊົ່ວໂມງ</option>
                                    <option value="2">ອູ່ແກ້ວ ລົດລາກ-ລົດຍົກ ທົ່ວລາວ</option>
                                    <option value="3"><b>ໄຊຍະບູລີ Towing Service</b></option>
                                </select>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label">ເລືອກແພັກເກດສັນຍາ <span class="text-danger">*</span></label>
                                <select class="form-select" required>
                                    <option value="1">ລາຍ 1 ເດືອນ</option>
                                    <option value="3">ລາຍ 3 ເດືອນ</option>
                                    <option value="6" selected>ລາຍ 6 ເດືອນ</option>
                                    <option value="12">ລາຍ 1 ປີ</option>
                                </select>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label">ຄ່າພື້ນທີ່ໂຄສະນາ (ກີບ / ເດືອນ) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" value="500000" placeholder="ກະລຸນາກອກຈຳນວນເງິນ" required>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label">ວັນທີເລີ່ມຕົ້ນສັນຍາ <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>

                            <div class="col-12 col-sm-6">
                                <label class="form-label">ວັນທີສິ້ນສຸດສັນຍາ <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label">ແນບຫຼັກຖານການໂອນເງິນ (Slip)</label>
                                <input type="file" class="form-control" accept="image/*, application/pdf">
                                <small class="text-muted">ຮອງຮັບຮູບພາບໃບບິນໂອນເງິນ ຫຼື ໄຟລ໌ PDF</small>
                            </div>

                            <div class="col-12">
                                <label class="form-label">ສະຖານະການຊຳລະເງິນເບື້ອງຕົ້ນ</label>
                                <div class="d-flex gap-3 mt-1">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="towingPayStatus" id="tp1" value="paid">
                                        <label class="form-check-label text-success fw-bold" for="tp1">ຈ່າຍແລ້ວ</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="towingPayStatus" id="tp2" value="pending" checked>
                                        <label class="form-check-label text-warning fw-bold" for="tp2">ລໍຖ້າກວດສອບ</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="towingPayStatus" id="tp3" value="unpaid">
                                        <label class="form-check-label text-danger fw-bold" for="tp3">ຄ້າງຊຳລະ</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal">ຍົກເລີກ</button>
                            <button type="submit" class="btn btn-warning fw-bold px-4 rounded-pill text-dark">ບັນທຶກສັນຍາ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php require_once '../includes/footer.php'; ?>
