<?php
// ກວດສອບໜ້າປັດຈຸບັນເພື່ອໃຫ້ Sidebar ເປີດຄ້າງໄວ້
$current_page = 'dealership_rental_reports.php';
$page_title = 'ລາຍງານລາຍຮັບຄ່າເຊົ່າໂຊຣູມ - ລະບົບຫຼັງບ້ານ';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// --- ສ່ວນຂອງຂໍ້ມູນຈໍາລອງ (Mockup Data) ---
// ໃນລະບົບຕົວຈິງ ຂໍ້ມູນເຫຼົ່ານີ້ຈະຖືກຄຳນວນຜ່ານ SQL Query (SUM, JOIN) ຈາກຕາຕະລາງ dealership_contracts ແລະ invoices
$total_dealer_revenue = 192000000; // ລາຍຮັບສະສົມທັງໝົດຈາກໂຊຣູມ
$revenue_this_month = 16800000;    // ລາຍຮັບສະເພາະເດືອນນີ້
$total_pending_amount = 2400000;   // ຍອດຄ້າງຊຳລະ/ລໍຖ້າກວດສອບຮວມ

$report_list = [
    [
        'invoice_no' => 'D-INV-2026-012',
        'dealer_name' => 'ໂຊຣູມລົດໃຫຍ່ ວຽງຈັນມໍເຕີ',
        'contract_no' => 'D-CTR-2026-001',
        'amount' => 4800000,
        'period' => 'ທັນວາ 2025 - ມິຖຸນາ 2026',
        'pay_date' => '2026-05-20 09:15',
        'method' => 'BCEL One (ໂອນ)',
        'status' => 'success' // success = ເຂົ້າບັນຊີແລ້ວ, pending = ລໍຖ້າກວດສອບ, unpaid = ຄ້າງຊຳລະ
    ],
    [
        'invoice_no' => 'D-INV-2026-013',
        'dealer_name' => 'ສູນນຳເຂົ້າລົດຍົນ EV',
        'contract_no' => 'D-CTR-2026-002',
        'amount' => 9600000,
        'period' => 'ມິຖຸນາ 2025 - ມິຖຸນາ 2026',
        'pay_date' => '2026-06-02 11:40',
        'method' => 'BCEL One (ໂອນ)',
        'status' => 'pending' // ໂຊຣູມແນບບິນມາແລ້ວ ແຕ່ແອດມິນຍັງບໍ່ທັນກົດອະນຸມັດ
    ],
    [
        'invoice_no' => 'D-INV-2026-014',
        'dealer_name' => 'ທີເຄ ຄາເຊັນເຕີ (ລົດມືສອງສະພາບດີ)',
        'contract_no' => 'D-CTR-2025-074',
        'amount' => 2400000,
        'period' => 'ກຸມພາ - ພຶດສະພາ 2026',
        'pay_date' => '2026-07-15 14:30',
        'method' => 'BCEL One (ໂອນ)',
        'status' => 'unpaid' // ຄ້າງຊຳລະ
    ]
];


?>

<style>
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
    @media print {
        .col-lg-2, .navbar, .btn, .filter-card, .no-print { display: none !important; }
        .col-lg-10 { width: 100% !important; margin: 0 !important; padding: 0 !important; }
        .card-custom { box-shadow: none; border: 1px solid #cbd5e1; }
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
                    <h3 class="fw-bold text-dark m-0">ລາຍງານລາຍຮັບຄ່າເຊົ່າ (ສູນຂາຍລົດ / ໂຊຣູມ)</h3>
                    <p class="text-secondary m-0">ສະຫຼຸບບັນຊີລາຍຮັບ, ຕິດຕາມປະຫວັດການຊຳລະເງິນຄ່າພື້ນທີ່ໂຄສະນາໂຊຣູມພາດເນີ</p>
                </div>
                <div class="no-print">
                    <button type="button" class="btn btn-outline-secondary px-3 py-2 rounded-pill me-2" onclick="window.print()">
                        <i class="fas fa-print me-2"></i> ພິມລາຍງານ
                    </button>
                    <button type="button" class="btn btn-success px-3 py-2 rounded-pill">
                        <i class="fas fa-file-excel me-2"></i> Export Excel
                    </button>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <div class="card card-custom p-3 border-start border-success border-4 h-100">
                        <div class="text-secondary small fw-bold">ລາຍຮັບສະສົມໂຊຣູມທັງໝົດ</div>
                        <div class="fs-2 fw-bold text-success my-1"><?= number_format($total_dealer_revenue) ?> <span class="fs-6 fw-normal text-secondary">ກີບ</span></div>
                        <small class="text-muted">ຍອດຮວມຕັ້ງແຕ່ເລີ່ມຕົ້ນລະບົບ</small>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card card-custom p-3 border-start border-primary border-4 h-100">
                        <div class="text-secondary small fw-bold">ລາຍຮັບໂຊຣູມເດືອນນີ້</div>
                        <div class="fs-2 fw-bold text-primary my-1"><?= number_format($revenue_this_month) ?> <span class="fs-6 fw-normal text-secondary">ກີບ</span></div>
                        <small class="text-muted">ປະຈຳຮອບເດືອນປັດຈຸບັນ</small>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card card-custom p-3 border-start border-danger border-4 h-100">
                        <div class="text-secondary small fw-bold">ຍອດຄ້າງຊຳລະ / ລໍຖ້າກວດສອບ</div>
                        <div class="fs-2 fw-bold text-danger my-1"><?= number_format($total_pending_amount) ?> <span class="fs-6 fw-normal text-secondary">ກີບ</span></div>
                        <small class="text-muted">ລໍຖ້າການທວງຖາມ ຫຼື ອະນຸມັດໃບບິນ</small>
                    </div>
                </div>
            </div>

            <div class="card card-custom filter-card p-3 mb-4 no-print">
                <form class="row g-2 align-items-end">
                    <div class="col-12 col-sm-6 col-md-3">
                        <label class="form-label small text-secondary fw-bold">ຕັ້ງແຕ່ວັນທີ</label>
                        <input type="date" class="form-control bg-light">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label class="form-label small text-secondary fw-bold">ເຖິງວັນທີ</label>
                        <input type="date" class="form-control bg-light">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label class="form-label small text-secondary fw-bold">ສະຖານະໃບບິນ</label>
                        <select class="form-select bg-light">
                            <option value="">-- ທັງໝົດ --</option>
                            <option value="success">ສຳເລັດ (ເຂົ້າບັນຊີ)</option>
                            <option value="pending">ລໍຖ້າກວດສອບ</option>
                            <option value="unpaid">ຄ້າງຊຳລະ</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <button type="button" class="btn btn-primary w-100"><i class="fas fa-filter me-2"></i> ກັ່ນຕອງລາຍງານ</button>
                    </div>
                </form>
            </div>

            <div class="card card-custom p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead>
                            <tr>
                                <th>ເລກທີໃບບິນ</th>
                                <th>ຊື່ສູນຂາຍລົດ / ໂຊຣູມ</th>
                                <th>ເລກທີສັນຍາ</th>
                                <th>ຮອບເວລາຄ່າເຊົ່າ</th>
                                <th>ວັນ-ເວລາຊຳລະ</th>
                                <th>ຊ່ອງທາງຊຳລະ</th>
                                <th class="text-end">ຈຳນວນເງິນ</th>
                                <th class="text-center">ສະຖານະ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($report_list as $row): ?>
                            <tr>
                                <td><span class="font-monospace fw-bold text-secondary"><?= $row['invoice_no'] ?></span></td>
                                <td><span class="fw-bold text-dark"><?= $row['dealer_name'] ?></span></td>
                                <td><small class="text-muted font-monospace"><?= $row['contract_no'] ?></small></td>
                                <td><small class="text-dark fw-semibold"><?= $row['period'] ?></small></td>
                                <td><small class="text-secondary"><?= $row['pay_date'] ?></small></td>
                                <td>
                                    <?php if($row['method'] !== '-'): ?>
                                        <span class="badge bg-light text-dark border"><i class="fas fa-university text-primary me-1"></i> <?= $row['method'] ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end fw-bold text-dark"><?= number_format($row['amount']) ?> ກີບ</td>
                                <td class="text-center">
                                    <?php if($row['status'] === 'success'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded">ສຳເລັດ</span>
                                    <?php elseif($row['status'] === 'pending'): ?>
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded">ລໍຖ້າກວດສອບ</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded">ຄ້າງຊຳລະ</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="6" class="text-end">ຍອດຮວມທັງໝົດໃນໜ້ານີ້:</td>
                                <td class="text-end text-primary fs-5">
                                    <?php 
                                        $total_page_sum = array_sum(array_column($report_list, 'amount'));
                                        echo number_format($total_page_sum);
                                    ?> ກີບ
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>