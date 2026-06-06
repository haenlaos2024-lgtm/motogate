<?php
// 1. ຕັ້ງຄ່າພື້ນຖານ ແລະ ການຮຽກໃຊ້ໂຄງສ້າງຫຼັກຂອງລະບົບ MotoGate
$current_page = 'dashboard_garage.php';
$page_title = 'ພາບລວມສູນສ້ອມແປງ - MotoGate';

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
    // ກວດສອບວ່າຕາຕະລາງຂໍ້ມູນອູ່ສ້ອມແປງມີແລ້ວຫຼືບໍ່
    $stmt = $conn->query("SHOW TABLES LIKE 'garage_partners'");
    $has_real_data = ($stmt->rowCount() > 0);
} catch (PDOException $e) {
    $has_real_data = false;
}

if ($has_real_data) {
    // ----------------------------------------
    // ສ່ວນຂອງການດຶງຂໍ້ມູນຈິງຈາກ Database (Real Data)
    // ----------------------------------------
    // ຕົວຢ່າງຄຳສັ່ງ SQL ໃນອະນາຄົດ:
    // $total_partners = $conn->query("SELECT COUNT(*) FROM garage_partners")->fetchColumn();
    // ... ທ່ານສາມາດເພີ່ມ Query ຕົວຈິງໄດ້ຢູ່ບ່ອນນີ້ ...
} else {
    // ----------------------------------------
    // ຂໍ້ມູນຈໍາລອງສຳລັບການທົດສອບ (Mockup Data)
    // ----------------------------------------
    $total_partners = 45;       // ສູນສ້ອມແປງທັງໝົດທີ່ເປັນພາດເນີ
    $active_contracts = 38;     // ສັນຍາທີ່ກຳລັງເປີດໃຊ້ງານ (ສະແດງຜົນໃນແອັບ)
    $expiring_soon = 5;         // ສັນຍາທີ່ກຳລັງຈະໝົດອາຍຸ (ພາຍໃນ 30 ວັນ)
    $expired_contracts = 2;     // ສັນຍາທີ່ໝົດອາຍຸແລ້ວ (ຖືກປິດການສະແດງຜົນ)

    $monthly_revenue = 22500000; // ລາຍຮັບຄ່າເຊົ່າເດືອນນີ້ (ກີບ)
    $pending_payment = 1500000;  // ຄ່າເຊົ່າທີ່ຄ້າງຊຳລະ (ກີບ)

    $upcoming_renewals = [
        ['id' => 1, 'name' => 'ອູ່ສ້ອມແປງ ຄຳເພັດ ຈະເລີນຍົນ', 'owner' => 'ທ່ານ ຄຳເພັດ', 'end_date' => '2026-06-15', 'days_left' => 10, 'fee' => 500000],
        ['id' => 2, 'name' => 'ສູນບໍລິການເຕັກນິກ ລາວ-ຈະເລີນ', 'owner' => 'ທ່ານ ສົມພອນ', 'end_date' => '2026-06-20', 'days_left' => 15, 'fee' => 600000],
        ['id' => 3, 'name' => 'ວຽງຈັນ ຄາແຄຣ໌ & ຊ່ຽວຊານຢາງ', 'owner' => 'ທ່ານ ນາງ ມານີ', 'end_date' => '2026-06-28', 'days_left' => 23, 'fee' => 500000],
    ];

    $new_applications = [
        ['name' => 'ອູ່ແປງໄຟຟ້າລົດໃຫຍ່ ຕ້ອມ ມີຊານິກ', 'date' => '2026-06-04', 'status' => 'ລໍຖ້າກວດສອບ'],
        ['name' => 'ສູນຊ່ອມບຳລຸງ ວາຍພີ ມໍເຕີ', 'date' => '2026-06-05', 'status' => 'ລໍຖ້າກວດສອບ'],
    ];
}
?>

<style>
    /* ການກຳນົດ Style ສະເພາະໜ້າເວັບເພື່ອຄວາມສວຍງາມ ແລະ ສະອາດ */
    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        background: #ffffff;
    }
    .stat-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        transition: transform 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .bg-gradient-teal {
        background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%);
    }
    .card-icon {
        font-size: 2.2rem;
        opacity: 0.15;
        position: absolute;
        right: 20px;
        bottom: 15px;
    }
    .table th {
        font-weight: 600;
        color: #64748b;
        font-size: 0.85rem;
        background-color: #f8fafc;
    }
    .badge-upcoming {
        background-color: #fff7ed;
        color: #c2410c;
        border: 1px solid #ffedd5;
        font-size: 0.8rem;
    }
    .badge-app {
        font-size: 0.8rem;
        padding: 5px 10px;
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
                        <i class="fas fa-warehouse me-2" style="color: #27bc9c;"></i>ພາບລວມສູນສ້ອມແປງລົດ (Dashboard Garage)
                    </h4>
                    <p class="text-muted small mb-0">ຕິດຕາມສະຖານະພາດເນີ, ສັນຍາເຊົ່າ ແລະ ຍອດລາຍຮັບລະບົບ MotoGate</p>
                </div>
                <div>
                    <a href="garage_profiles.php" class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow-sm text-dark">
                        <i class="fas fa-plus me-2"></i> ເພີ່ມພາດເນີໃໝ່
                    </a>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card p-3 bg-white border-start border-primary border-4 position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ສູນສ້ອມແປງທັງໝົດ</div>
                        <div class="fs-2 fw-bold text-dark my-2"><?= number_format($total_partners) ?> <span class="fs-6 fw-normal text-secondary">ຮ້ານ</span></div>
                        <div class="small text-success"><i class="fas fa-check-circle me-1"></i> ລົງທະບຽນໃນລະບົບ</div>
                        <i class="fas fa-store card-icon text-primary"></i>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card p-3 bg-white border-start border-success border-4 position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ກຳລັງສະແດງຜົນໃນແອັບ</div>
                        <div class="fs-2 fw-bold text-success my-2"><?= number_format($active_contracts) ?> <span class="fs-6 fw-normal text-secondary">ຮ້ານ</span></div>
                        <div class="small text-secondary">ສັນຍາເຊົ່າຍັງມີຜົນບັງຄັບໃຊ້</div>
                        <i class="fas fa-eye card-icon text-success"></i>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card p-3 bg-white border-start border-warning border-4 position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ໃກ້ໝົດສັນຍາເຊົ່າ</div>
                        <div class="fs-2 fw-bold text-warning my-2"><?= number_format($expiring_soon) ?> <span class="fs-6 fw-normal text-secondary">ຮ້ານ</span></div>
                        <div class="small text-danger"><i class="fas fa-exclamation-triangle me-1"></i> ພາຍໃນ 30 ວັນ</div>
                        <i class="fas fa-clock card-icon text-warning"></i>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card p-3 bg-white border-start border-danger border-4 position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ໝົດສັນຍາ / ປິດການມອງເຫັນ</div>
                        <div class="fs-2 fw-bold text-danger my-2"><?= number_format($expired_contracts) ?> <span class="fs-6 fw-normal text-secondary">ຮ້ານ</span></div>
                        <div class="small text-secondary">ຄ້າງຊຳລະ ຫຼື ບໍ່ຕໍ່ສັນຍา</div>
                        <i class="fas fa-eye-slash card-icon text-danger"></i>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <div class="card stat-card bg-gradient-teal text-white p-4 position-relative">
                        <div class="opacity-75 small fw-bold text-uppercase">LAK ລາຍຮັບຄ່າເຊົ່າພື້ນທີ່ (ເດືອນນີ້)</div>
                        <div class="display-6 fw-bold my-2"><?= number_format($monthly_revenue) ?> LAK</div>
                        <div class="small opacity-75"><i class="fas fa-calendar-alt me-1"></i> ອັບເດດຫຼ້າສຸດມື້ນີ້</div>
                        <i class="fas fa-wallet card-icon text-white"></i>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="card stat-card bg-white p-4 border position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ຍອດຄ້າງຊຳລະຄ່າເຊົ່າ (Pending)</div>
                        <div class="display-6 fw-bold text-danger my-2"><?= number_format($pending_payment) ?> LAK</div>
                        <div class="small text-secondary">ລໍຖ້າການໂอนເງິນ ແລະ ແນບໃບບິນ</div>
                        <i class="fas fa-file-invoice-dollar card-icon text-danger"></i>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12 col-xl-8">
                    <div class="card card-custom p-4">
                        <h5 class="fw-bold mb-3 text-dark">
                            <i class="fas fa-exclamation-circle text-warning me-2"></i>ລາຍຊື່ສູນທີ່ໃກ້ໝົດສັນຍາເຊົ່າ (ຕ້ອງຕິດຕໍ່ດ່ວນ)
                        </h5>
                        <div class="table-responsive border-0 p-0">
                            <table class="table table-hover align-middle m-0">
                                <thead>
                                    <tr>
                                        <th>ຊື່ສູນສ້ອມແປງ</th>
                                        <th>ຜູ້ຕາງໜ້າ</th>
                                        <th>ວັນໝົດສັນຍາ</th>
                                        <th>ເຫຼືອ (ວັນ)</th>
                                        <th>ຄ່າເຊົ່າ/ເດືອນ</th>
                                        <th class="text-center">ຈັດການ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($upcoming_renewals as $garage): ?>
                                    <tr>
                                        <td><span class="fw-bold text-dark"><?= $garage['name'] ?></span></td>
                                        <td><span class="text-secondary"><?= $garage['owner'] ?></span></td>
                                        <td>
                                            <span class="small text-dark font-monospace">
                                                <i class="far fa-calendar-alt text-secondary me-1"></i> <?= date('d/m/Y', strtotime($garage['end_date'])) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-upcoming px-2 py-1 rounded-pill">
                                                <?= $garage['days_left'] ?> ວັນ
                                            </span>
                                        </td>
                                        <td class="fw-bold text-primary font-monospace"><?= number_format($garage['fee']) ?> ກີບ</td>
                                        <td class="text-center">
                                            <a href="garage_contracts.php?id=<?= $garage['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 small shadow-sm">
                                                <i class="fas fa-sync-alt me-1"></i> ຕໍ່ສັນຍາ
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="card card-custom p-4">
                        <h5 class="fw-bold mb-3 text-dark">
                            <i class="fas fa-user-plus text-primary me-2"></i>ພາດເນີສະໝັກເຂົ້າມາໃໝ່
                        </h5>
                        <div class="list-group list-group-flush">
                            <?php foreach($new_applications as $app): ?>
                            <div class="list-group-item px-0 py-3 border-bottom border-light">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1 small"><?= $app['name'] ?></h6>
                                        <small class="text-muted"><i class="far fa-clock me-1"></i> ສົ່ງຂໍ້ມູນ: <?= date('d/m/Y', strtotime($app['date'])) ?></small>
                                    </div>
                                    <span class="badge bg-light text-primary border border-primary-subtle px-2 py-1 rounded badge-app">
                                        <?= $app['status'] ?>
                                    </span>
                                </div>
                                <div class="mt-2">
                                    <a href="garage_profiles.php" class="btn btn-sm btn-primary py-1 px-3 rounded-pill small shadow-sm">
                                        <i class="fas fa-search me-1"></i> ກວດສອບໂປຣໄຟລ໌
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php 
// ໂຫຼດສ່ວນທ້າຍເວັບ ແລະ Scripts ຕ່າງໆ
require_once '../includes/footer.php'; 
?>