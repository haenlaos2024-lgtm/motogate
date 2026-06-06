<?php
// --- 1. ຕັ້ງຄ່າພື້ນຖານ ແລະ ການຮຽກໃຊ້ໂຄງສ້າງຫຼັກຂອງລະບົບ MotoGate ---
$current_page = 'garage_rental_reports.php';
$page_title = 'ລາຍງານລາຍຮັບຄ່າເຊົ່າ - MotoGate';

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// ຕັ້ງຄ່າ Timezone ໃຫ້ກົງກັບເວລາທ້ອງຖິ່ນ
date_default_timezone_set('Asia/Vientiane');

// ============================================
// ຕັກກະການດຶງຂໍ້ມູນ (ມີລະບົບ Fallback ຂໍ້ມູນຈຳລອງ)
// ============================================
$has_real_data = false;
try {
    // ກວດສອບວ່າຕາຕະລາງຂໍ້ມູນການເງິນ ຫຼື ສັນຍາມີແລ້ວຫຼືບໍ່
    $stmt = $conn->query("SHOW TABLES LIKE 'garage_contracts'");
    $has_real_data = ($stmt->rowCount() > 0);
} catch (PDOException $e) {
    $has_real_data = false;
}

if ($has_real_data) {
    // ----------------------------------------
    // ສ່ວນofການດຶງຂໍ້ມູນຈິງຈາກ Database (Real Data)
    // ----------------------------------------
    // ໃນອະນາຄົດສາມາດຂຽນຄຳສັ່ງ SQL Query SUM() ແລະ JOIN ຕາຕະລາງສັນຍາກັບການເງິນໄດ້ຢູ່ບ່ອນນີ້
} else {
    // ----------------------------------------
    // ສ່ວນຂອງຂໍ້ມູນຈໍາລອງ (Mockup Data)
    // ----------------------------------------
    $total_revenue_all_time = 145000000; // ລາຍຮັບສະສົມທັງໝົດ
    $revenue_this_month = 22500000;     // ລາຍຮັບສະເພາະເດືອນນີ້
    $total_unpaid = 1500000;            // ຍອດຄ້າງຊຳລະຮວມ

    $report_list = [
        [
            'invoice_no' => 'INV-2026-005',
            'garage_name' => 'ອູ່ສ້ອມແປງ ຄຳເພັດ ຈະເລີນຍົນ',
            'contract_no' => 'CTR-2026-001',
            'amount' => 3000000,
            'period' => 'ມັງກອນ - ມິຖຸນາ 2026',
            'pay_date' => '2026-05-15 10:30',
            'method' => 'BCEL One (ໂອນ)',
            'status' => 'success'
        ],
        [
            'invoice_no' => 'INV-2026-006',
            'garage_name' => 'ສູນບໍລິການເຕັກນິກ ລາວ-ຈະເລີນ',
            'contract_no' => 'CTR-2026-002',
            'amount' => 7200000,
            'period' => 'ມິຖຸນາ 2026 - ພຶດສະພາ 2027',
            'pay_date' => '2026-06-01 14:15',
            'method' => 'BCEL One (ໂອນ)',
            'status' => 'pending'
        ],
        [
            'invoice_no' => 'INV-2026-007',
            'garage_name' => 'ວຽງຈັນ ຄາແຄຣ໌ & ຊ່ຽວຊານຢາງ',
            'contract_no' => 'CTR-2025-089',
            'amount' => 1500000,
            'period' => 'ກຸມພາ - ພຶດສະພາ 2026',
            'pay_date' => '2026-07-10 09:45',
            'method' => 'APB Bank (ໂອນ)',
            'status' => 'success'
        ]
    ];
}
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
                    <h4 class="fw-bold text-dark mb-1">
                        <i class="fas fa-file-invoice-dollar me-2" style="color: #27bc9c;"></i>ລາຍງານລາຍຮັບຄ່າເຊົ່າລະບົບ (ສູນສ້ອມແປງ)
                    </h4>
                    <p class="text-secondary small mb-0">ກວດສອບປະຫວັດການຮັບເງິນ, ຄ່າໂຄສະນາພື້ນທີ່ ແລະ ສະຫຼຸບບັນຊີລາຍຮັບ</p>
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
                        <div class="text-secondary small fw-bold">ທັງໝົດ</div>
                        <div class="fs-2 fw-bold text-success my-1"><?= number_format($total_revenue_all_time) ?> <span class="fs-6 fw-normal text-secondary">ກີບ</span></div>
                        <small class="text-muted">ຕັ້ງແຕ່ເລີ່ມເປີດແອັບພລິເຄຊັນ</small>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card card-custom p-3 border-start border-primary border-4 h-100">
                        <div class="text-secondary small fw-bold">ລາຍຮັບສະເພາະເດືອນນີ້</div>
                        <div class="fs-2 fw-bold text-primary my-1"><?= number_format($revenue_this_month) ?> <span class="fs-6 fw-normal text-secondary">ກີບ</span></div>
                        <small class="text-muted">ປະຈຳເດືອນປັດຈຸບັນ</small>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card card-custom p-3 border-start border-danger border-4 h-100">
                        <div class="text-secondary small fw-bold">ຍອດຄ້າງຊຳລະທີ່ຍັງເກັບບໍ່ໄດ້</div>
                        <div class="fs-2 fw-bold text-danger my-1"><?= number_format($total_unpaid) ?> <span class="fs-6 fw-normal text-secondary">ກີບ</span></div>
                        <small class="text-muted">ລໍຖ້າການຕິດຕາມທວງຖາມ</small>
                    </div>
                </div>
            </div>

            <div class="card card-custom filter-card p-3 mb-4 no-print">
                <form class="row g-2 align-items-end">
                    <div class="col-12 col-sm-6 col-md-3">
                        <label class="form-label small text-secondary fw-bold">ເລືອກຊ່ວງວັນທີເລີ່ມຕົ້ນ</label>
                        <input type="date" class="form-control bg-light">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label class="form-label small text-secondary fw-bold">ເຖິງວັນທີ</label>
                        <input type="date" class="form-control bg-light">
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <label class="form-label small text-secondary fw-bold">ສະຖານະທຸລະກຳ</label>
                        <select class="form-select bg-light">
                            <option value="">-- ທັງໝົດ --</option>
                            <option value="success">ສຳເລັດ (ເຂົ້າບັນຊີ)</option>
                            <option value="pending">ລໍຖ້າກວດສອບ</option>
                            <option value="unpaid">ຄ້າງຊຳລະ</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <button type="button" class="btn btn-primary w-100" style="background: #27bc9c; border: none;"><i class="fas fa-filter me-2"></i> ກັ່ນຕອງລາຍງານ</button>
                    </div>
                </form>
            </div>

            <div class="card card-custom p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead>
                            <tr>
                                <th>ເລກທີໃບບິນ</th>
                                <th>ຊື່ສູນສ້ອມແປງ (ພາດເນີ)</th>
                                <th>ເລກທີສັນຍາ</th>
                                <th>ຮອບເວລາຄ່າເຊົ່າ</th>
                                <th>ວັນ-ເວລາຊຳລະ</th>
                                <th>ຊ່ອງທາງ</th>
                                <th class="text-end">ຈຳນວນເງິນ</th>
                                <th class="text-center">ສະຖານະ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($report_list)): ?>
                                <?php foreach($report_list as $report): ?>
                                <tr>
                                    <td><span class="font-monospace fw-bold text-secondary"><?= htmlspecialchars($report['invoice_no']) ?></span></td>
                                    <td><span class="fw-bold text-dark"><?= htmlspecialchars($report['garage_name']) ?></span></td>
                                    <td><small class="text-muted font-monospace"><?= htmlspecialchars($report['contract_no']) ?></small></td>
                                    <td><small class="text-dark fw-semibold"><?= htmlspecialchars($report['period']) ?></small></td>
                                    <td><small class="text-secondary"><?= htmlspecialchars($report['pay_date']) ?></small></td>
                                    <td>
                                        <?php if($report['method'] !== '-'): ?>
                                            <span class="badge bg-light text-dark border"><i class="fas fa-university text-primary me-1"></i> <?= htmlspecialchars($report['method']) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-bold text-dark"><?= number_format($report['amount']) ?> ກີບ</td>
                                    <td class="text-center">
                                        <?php if($report['status'] === 'success'): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded">ສຳເລັດ</span>
                                        <?php elseif($report['status'] === 'pending'): ?>
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded">ລໍຖ້າກວດສອບ</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded">ຄ້າງຊຳລະ</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">ບໍ່ມີຂໍ້ມູນລາຍງານໃນລະບົບ</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="6" class="text-end">ຍອດຮວມທັງໝົດໃນຕາຕະລາງ:</td>
                                <td class="text-end text-primary fs-5">
                                    <?php 
                                        $sum = !empty($report_list) ? array_sum(array_column($report_list, 'amount')) : 0;
                                        echo number_format($sum);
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

<?php 
// --- ໂຫຼດສ່ວນທ້າຍເວັບ ແລະ Scripts ຕ່າງໆ ---
require_once '../includes/footer.php'; 
?>