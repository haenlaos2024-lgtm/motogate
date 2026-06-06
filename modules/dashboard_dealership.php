<?php
// --- 1. ຕັ້ງຄ່າພື້ນຖານ ແລະ ການຮຽກໃຊ້ໂຄງສ້າງຫຼັກຂອງລະບົບ MotoGate ---
$current_page = 'dashboard_dealership.php';
$page_title = 'ພາບລວມສູນຂາຍລົດ / ໂຊຣູມ - MotoGate';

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
    // ກວດສອບວ່າຕາຕະລາງຂໍ້ມູນສູນຂາຍລົດມີແລ້ວຫຼືບໍ່ໃນຖານຂໍ້ມູນ
    $stmt = $conn->query("SHOW TABLES LIKE 'dealership_partners'");
    $has_real_data = ($stmt->rowCount() > 0);
} catch (PDOException $e) {
    $has_real_data = false;
}

if ($has_real_data) {
    // ----------------------------------------
    // ສ່ວນຂອງການດຶງຂໍ້ມູນຈິງຈາກ Database (Real Data)
    // ----------------------------------------
    // ໃນອະນາຄົດສາມາດຂຽນຄຳສັ່ງ SQL Query ດຶງຂໍ້ມູນຈາກ Database ມາແທນສ່ວນນີ້ໄດ້ຢູ່ບ່ອນນີ້
} else {
    // ----------------------------------------
    // ສ່ວນຂອງຂໍ້ມູນຈໍາລອງ (Mockup Data)
    // ----------------------------------------
    // 1. ສະຖິຕິພາບລວມ (Cards)
    $total_dealers = 28;         // ສູນຂາຍລົດທັງໝົດທີ່ເປັນພາດເນີ
    $active_showcases = 24;      // ໂຊຣູມທີ່ກຳລັງເປີດສະແດງໂປຣໄຟລ໌ໃນແອັບ
    $expiring_contracts = 3;     // ສັນຍາໂຊຣູມທີ່ກຳລັງຈະໝົດອາຍຸ (ພາຍໃນ 30 ວັນ)
    $expired_contracts = 1;      // ສັນຍາທີ່ໝົດອາຍຸແລ້ວ (ຖືກປິດການມອງເຫັນ)

    // 2. ສະຫຼຸບລາຍຮັບຄ່າເຊົ່າ/ຄ່າໂຄສະນາໂຊຣູມ
    $monthly_dealer_revenue = 16800000; // ລາຍຮັບຄ່າເຊົ່າເດືອນນີ້ (ກີບ)
    $pending_dealer_payment = 2400000;  // ຄ່າເຊົ່າທີ່ຄ້າງຊຳລະ (ກີບ)

    // 3. ລາຍຊື່ສູນຂາຍລົດ/ໂຊຣູມທີ່ໃກ້ຈະໝົດສັນຍາ
    $upcoming_dealer_renewals = [
        ['id' => 1, 'name' => 'ໂຊຣູມລົດໃຫຍ່ ວຽງຈັນມໍເຕີ', 'location' => 'ເມືອງ ສີສັດຕະນາກ', 'end_date' => '2026-06-18', 'days_left' => 13, 'fee' => 800000],
        ['id' => 2, 'name' => 'ສູນນຳເຂົ້າລົດຍົນ EVO ອໍໂຕ້', 'location' => 'ເມືອງ ໄຊເສດຖາ', 'end_date' => '2026-06-25', 'days_left' => 20, 'fee' => 800000],
    ];

    // 4. ສູນຂາຍລົດທີ່ຍື່ນເອກະສານຂໍລົງທະບຽນໃໝ່
    $new_dealer_applications = [
        ['name' => 'ທີເຄ ຄາເຊັນເຕີ (ລົດມືສອງສະພາບດີ)', 'date' => '2026-06-03', 'status' => 'ລໍຖ້າກວດສອບ'],
    ];
}
?>

<style>
    /* ສ້າງສະໄຕລ໌ເພີ່ມເຕີມສະເພາະໜ້ານີ້ */
    .stat-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        transition: transform 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .bg-gradient-blue {
        background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
    }
    .card-icon {
        font-size: 2.5rem;
        opacity: 0.15;
        position: absolute;
        right: 20px;
        bottom: 20px;
    }
    .table-responsive-custom {
        background: #ffffff;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    }
    .badge-upcoming {
        background-color: #fff7ed;
        color: #c2410c;
        border: 1px solid #ffedd5;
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
                        <i class="fas fa-store text-primary me-2"></i>ພາບລວມສູນຂາຍລົດ / ໂຊຣູມ (Dashboard)
                    </h4>
                    <p class="text-secondary small mb-0">ຕິດຕາມສະຖານະການເຊົ່າພື້ນທີ່ໂຄສະນາໂຊຣູມລົດພາດເນີ</p>
                </div>
                <div>
                    <a href="dealership_profiles.php" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm fw-bold" style="background: #27bc9c; border: none;">
                        <i class="fas fa-plus me-2"></i> ເພີ່ມໂຊຣູມໃໝ່
                    </a>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card p-3 bg-white border-start border-primary border-4 position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ໂຊຣູມພາດເນີທັງໝົດ</div>
                        <div class="fs-2 fw-bold text-dark my-2"><?= number_format($total_dealers) ?> <span class="fs-6 fw-normal text-secondary">ແຫ່ງ</span></div>
                        <div class="small text-success"><i class="fas fa-check-circle me-1"></i> ເປີດບັນຊີໃນລະບົບ</div>
                        <i class="fas fa-car-side card-icon text-primary"></i>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card p-3 bg-white border-start border-success border-4 position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ກຳລັງສະແດງໃນແອັບ</div>
                        <div class="fs-2 fw-bold text-success my-2"><?= number_format($active_showcases) ?> <span class="fs-6 fw-normal text-secondary">ແຫ່ງ</span></div>
                        <div class="small text-secondary"><b>ໂປຣໄຟລ໌ກຳລັງອອນໄລນ໌</b></div>
                        <i class="fas fa-eye card-icon text-success"></i>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card p-3 bg-white border-start border-warning border-4 position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ໃກ້ໝົດສັນຍາເຊົ່າ</div>
                        <div class="fs-2 fw-bold text-warning my-2"><?= number_format($expiring_contracts) ?> <span class="fs-6 fw-normal text-secondary">ແຫ່ງ</span></div>
                        <div class="small text-danger"><i class="fas fa-exclamation-triangle me-1"></i> ພາຍໃນ 30 ວັນ</div>
                        <i class="fas fa-clock card-icon text-warning"></i>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card p-3 bg-white border-start border-danger border-4 position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ໝົດສັນຍາ / ຊ່ອນໂປຣໄຟລ໌</div>
                        <div class="fs-2 fw-bold text-danger my-2"><?= number_format($expired_contracts) ?> <span class="fs-6 fw-normal text-secondary">ແຫ່ງ</span></div>
                        <div class="small text-secondary">ບໍ່ຕໍ່ສັນຍາ ຫຼື ຄ້າງຊຳລະ</div>
                        <i class="fas fa-eye-slash card-icon text-danger"></i>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <div class="card stat-card bg-gradient-blue text-white p-4 position-relative">
                        <div class="opacity-75 small fw-bold text-uppercase"><b>ລາຍຮັບຄ່າພື້ນທີ່ໂຊຣູມ (ເດືອນນີ້)</b></div>
                        <div class="display-6 fw-bold my-2"><?= number_format($monthly_dealer_revenue) ?> LAK</div>
                        <div class="small opacity-75"><i class="fas fa-calendar-alt me-1"></i> ບິນປະຈຳເດືອນນີ້</div>
                        <i class="fas fa-wallet card-icon text-white"></i>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="card stat-card bg-white p-4 border-start border-danger border-4 position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ຍອດຄ່າເຊົ່າໂຊຣູມຄ້າງຊຳລະ</div>
                        <div class="display-6 fw-bold text-danger my-2"><?= number_format($pending_dealer_payment) ?> LAK</div>
                        <div class="small text-secondary">ລໍຖ້າການຊຳລະ ແລະ ຢືນຢັນໃບບິນ</div>
                        <i class="fas fa-file-invoice-dollar card-icon text-danger"></i>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12 col-xl-8">
                    <h5 class="fw-bold mb-3 text-dark">
                        <i class="fas fa-exclamation-circle text-warning me-2"></i>ລາຍຊື່ໂຊຣູມລົດທີ່ໃກ້ໝົດສັນຍາໂຄສະນາ
                    </h5>
                    <div class="table-responsive table-responsive-custom border-0">
                        <table class="table table-hover align-middle m-0">
                            <thead class="table-light text-secondary small">
                                <tr>
                                    <th>ຊື່ສູນຂາຍລົດ / ໂຊຣູມ</th>
                                    <th>ທີ່ຕັ້ງເມືອງ</th>
                                    <th>ວັນໝົດສັນຍา</th>
                                    <th>ເຫຼືອ (ວັນ)</th>
                                    <th>ຄ່າເຊົ່າ/ເດືອນ</th>
                                    <th class="text-center">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($upcoming_dealer_renewals)): ?>
                                    <?php foreach($upcoming_dealer_renewals as $dealer): ?>
                                    <tr>
                                        <td><span class="fw-bold text-dark"><?= htmlspecialchars($dealer['name']) ?></span></td>
                                        <td><span class="text-secondary"><i class="fas fa-map-marker-alt text-danger me-1"></i> <?= htmlspecialchars($dealer['location']) ?></span></td>
                                        <td><i class="far fa-calendar-alt text-secondary me-1"></i> <?= date('d/m/Y', strtotime($dealer['end_date'])) ?></td>
                                        <td>
                                            <span class="badge badge-upcoming px-2 py-1 rounded">
                                                <?= htmlspecialchars($dealer['days_left']) ?> ວັນ
                                            </span>
                                        </td>
                                        <td class="fw-bold text-primary"><?= number_format($dealer['fee']) ?> ກີບ</td>
                                        <td class="text-center">
                                            <a href="dealership_contracts.php?id=<?= $dealer['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                <i class="fas fa-sync-alt me-1"></i> ຕໍ່ສັນຍາ
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">ບໍ່ມີຂໍ້ມູນໂຊຣູມທີ່ໃກ້ໝົດສັນຍາ</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <h5 class="fw-bold mb-3 text-dark">
                        <i class="fas fa-store-alt text-primary me-2"></i>ໂຊຣູມຍື່ນຂໍລົງທະບຽນໃໝ່
                    </h5>
                    <div class="card border-0 shadow-sm p-3 rounded-4 bg-white">
                        <div class="list-group list-group-flush">
                            <?php if(!empty($new_dealer_applications)): ?>
                                <?php foreach($new_dealer_applications as $app): ?>
                                <div class="list-group-item px-0 py-3 border-bottom-0">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1 small"><?= htmlspecialchars($app['name']) ?></h6>
                                            <small class="text-muted"><i class="far fa-clock me-1"></i> ວັນທີຍື່ນ: <?= date('d/m/Y', strtotime($app['date'])) ?></small>
                                        </div>
                                        <span class="badge bg-light text-primary border border-primary-subtle px-2 py-1 rounded small">
                                            <?= htmlspecialchars($app['status']) ?>
                                        </span>
                                    </div>
                                    <div class="mt-2 text-start">
                                        <a href="dealership_profiles.php" class="btn btn-sm btn-primary py-1 px-3 rounded-pill small shadow-sm" style="background: #27bc9c; border: none;">
                                            <i class="fas fa-search me-1"></i> ກວດສອບໂປຣໄຟລ໌
                                        </a>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center text-muted py-4 small">ບໍ່ມີຄຳຮ້ອງໃໝ່ໃນເວລານີ້</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php 
// --- ໂຫຼດສ່ວນທ້າຍເວັບ ແລະ Scripts ຕ່າງໆ ---
require_once '../includes/footer.php'; 
?>