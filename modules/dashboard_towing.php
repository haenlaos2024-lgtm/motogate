<?php
// ກວດສອບໜ້າປັດຈຸບັນເພື່ອໃຫ້ Sidebar ເປີດຄ້າງໄວ້
$current_page = 'dashboard_towing.php';

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// --- ສ່ວນຂອງຂໍ້ມູນຈໍາລອງ (Mockup Data) ---
// ໃນລະບົບຈິງ ຂໍ້ມູນເຫຼົ່ານີ້ຈະຖືກດຶງມາຈາກ Database ຜ່ານການ SUM() ແລະ COUNT() ຕາຕະລາງລົດລາກ

// 1. ສະຖິຕິພາບລວມ (Cards)
$total_towing_partners = 15; // ບໍລິສັດ/ອູ່ລົດລາກທັງໝົດທີ່ເປັນພາດເນີ
$active_towing_apps = 12;    // ໂປຣໄຟລ໌ລົດລາກທີ່ກຳລັງເປີດອອນໄລນ໌ເທິງແອັບ
$expiring_towing_contracts = 2; // ສັນຍາທີ່ກຳລັງຈະໝົດອາຍຸ (ພາຍໃນ 30 ວັນ)
$expired_towing_contracts = 1;  // ສັນຍາທີ່ໝົດອາຍຸແລ້ວ (ຖືກຊ່ອນຊົ່ວຄາວ)

// 2. ສະຫຼຸບຕົວເລກລາຍຮັບຄ່າເຊົ່າພື້ນທີ່ລົດລາກ
$monthly_towing_revenue = 6000000; // ລາຍຮັບຄ່າເຊົ່າເດືອນນີ້ (ກີບ)
$pending_towing_payment = 1000000; // ຍອດຄ່າເຊົ່າທີ່ຄ້າງຊຳລະ/ລໍຖ້າກວດສອບ

// 3. ລາຍຊື່ພາດເນີລົດລາກທີ່ໃກ້ຈະໝົດສັນຍາ
$upcoming_towing_renewals = [
    ['id' => 1, 'name' => 'ວຽງຈັນ ລົດສະໄລ້ 24 ຊົ່ວໂມງ', 'owner' => 'ທ່ານ ສົມພອນ', 'end_date' => '2026-06-20', 'days_left' => 15, 'fee' => 500000],
    ['id' => 2, 'name' => 'ອູ່ແກ້ວ ລົດລາກ-ລົດຍົກ ທົ່ວລາວ', 'owner' => 'ທ່ານ ສີສະຫວັນ', 'end_date' => '2026-06-28', 'days_left' => 23, 'fee' => 500000],
];

// 4. ຄຳຮ້ອງຂໍລົງທະບຽນເປັນພາດເນີລົດລາກໃໝ່
$new_towing_applications = [
    ['name' => 'ໄຊຍະບູລີ Towing Service', 'date' => '2026-06-04', 'status' => 'ລໍຖ້າກວດເອກະສານ'],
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
        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .bg-gradient-orange {
            background: linear-gradient(135deg, #ea580c 0%, #f97316 100%);
        }
        .card-icon {
            font-size: 2.5rem;
            opacity: 0.15;
            position: absolute;
            right: 20px;
            bottom: 20px;
        }
        .table-responsive {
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
            
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-3">
                <div>
                    <h3 class="fw-bold text-dark m-0">ລະບົບບໍລິການລົດລາກ / ລົດສະໄລ້</h3>
                    <p class="text-secondary m-0">ຄຸ້ມຄອງພາດເນີລົດຊ່ວຍເຫຼືອສຸກເສີນ, ສັນຍາ ແລະ ຄ່າໂຄສະນາພື້ນທີ່</p>
                </div>
                <div>
                    <a href="towing_profiles.php" class="btn btn-orange bg-warning text-dark fw-bold px-4 py-2 rounded-pill shadow-sm">
                        <i class="fas fa-plus me-2"></i> ເພີ່ມພາດເນີໃໝ່
                    </a>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card p-3 bg-white border-start border-primary border-4 position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ພາດເນີລົດລາກທັງໝົດ</div>
                        <div class="fs-2 fw-bold text-dark my-2"><?= number_format($total_towing_partners) ?> <span class="fs-6 fw-normal text-secondary">ລາຍ</span></div>
                        <div class="small text-success"><i class="fas fa-check-circle me-1"></i> ລົງທະບຽນໃນລະບົບ</div>
                        <i class="fas fa-truck-pickup card-icon text-primary"></i>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card p-3 bg-white border-start border-success border-4 position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ກຳລັງສະແດງໃນແອັບ</div>
                        <div class="fs-2 fw-bold text-success my-2"><?= number_format($active_towing_apps) ?> <span class="fs-6 fw-normal text-secondary">ລາຍ</span></div>
                        <div class="small text-secondary">ລູກຄ້າສາມາດກົດໂທຫາໄດ້</div>
                        <i class="fas fa-phone-alt card-icon text-success"></i>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card p-3 bg-white border-start border-warning border-4 position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ໃກ້ໝົດສັນຍາເຊົ່າ</div>
                        <div class="fs-2 fw-bold text-warning my-2"><?= number_format($expiring_towing_contracts) ?> <span class="fs-6 fw-normal text-secondary">ລາຍ</span></div>
                        <div class="small text-danger"><i class="fas fa-clock me-1"></i> ພາຍໃນ 30 ວັນ</div>
                        <i class="fas fa-exclamation-triangle card-icon text-warning"></i>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card p-3 bg-white border-start border-danger border-4 position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ໝົດສັນຍາ / ຊ່ອນໂປຣໄຟລ໌</div>
                        <div class="fs-2 fw-bold text-danger my-2"><?= number_format($expired_towing_contracts) ?> <span class="fs-6 fw-normal text-secondary">ລາຍ</span></div>
                        <div class="small text-muted">ຍັງບໍ່ທັນໄດ້ຕໍ່ສັນຍາໃໝ່</div>
                        <i class="fas fa-eye-slash card-icon text-danger"></i>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <div class="card stat-card bg-gradient-orange text-white p-4 position-relative">
                        <div class="opacity-75 small fw-bold text-uppercase">ລາຍຮັບຄ່າພື້ນທີ່ໂຄສະນາລົດລາກ (ເດືອນນີ້)</div>
                        <div class="display-6 fw-bold my-2"><?= number_format($monthly_towing_revenue) ?> LAK</div>
                        <div class="small opacity-75"><i class="fas fa-wallet me-1"></i> ຍອດເກັບເງິນປະຈຳເດືອນ</div>
                        <i class="fas fa-coins card-icon text-white"></i>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="card stat-card bg-white p-4 border position-relative">
                        <div class="text-secondary small fw-bold text-uppercase">ຍອດຄ່າເຊົ່າພາກສ່ວນລົດລາກຄ້າງຊຳລະ</div>
                        <div class="display-6 fw-bold text-danger my-2"><?= number_format($pending_towing_payment) ?> LAK</div>
                        <div class="small text-secondary">ລໍຖ້າການໂອນເງິນ ຫຼື ກວດສອບ Slip</div>
                        <i class="fas fa-file-invoice-dollar card-icon text-danger"></i>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12 col-xl-8">
                    <h5 class="fw-bold mb-3 text-dark"><i class="fas fa-history text-warning me-2"></i>ລາຍຊື່ບໍລິການລົດລາກທີ່ໃກ້ໝົດສັນຍາ</h5>
                    <div class="table-responsive border-0">
                        <table class="table table-hover align-middle m-0">
                            <thead class="table-light text-secondary small">
                                <tr>
                                    <th>ຊື່ບໍລິການ / ຜູ້ຕິດຕໍ່</th>
                                    <th>ວັນໝົດສັນຍາ</th>
                                    <th>ໄລຍະເວລາເຫຼືອ</th>
                                    <th>ຄ່າບໍລິການ/ເດືອນ</th>
                                    <th class="text-center">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($upcoming_towing_renewals as $towing): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark"><?= $towing['name'] ?></div>
                                        <small class="text-secondary"><i class="fas fa-user-alt me-1 small"></i> <?= $towing['owner'] ?></small>
                                    </td>
                                    <td><i class="far fa-calendar-alt text-secondary me-1"></i> <?= date('d/m/Y', strtotime($towing['end_date'])) ?></td>
                                    <td>
                                        <span class="badge badge-upcoming px-2 py-1 rounded">
                                            ເຫຼືອ <?= $towing['days_left'] ?> ວັນ
                                        </span>
                                    </td>
                                    <td class="fw-bold text-primary"><?= number_format($towing['fee']) ?> ກີບ</td>
                                    <td class="text-center">
                                        <a href="towing_contracts.php?id=<?= $towing['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="fas fa-sync-alt me-1"></i> ຕໍ່ສັນຍາ
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <h5 class="fw-bold mb-3 text-dark"><i class="fas fa-id-card text-primary me-2"></i>ຍື່ນຂໍລົງທະບຽນໃໝ່</h5>
                    <div class="card border-0 shadow-sm p-3 rounded-4 bg-white">
                        <div class="list-group list-group-flush">
                            <?php if(!empty($new_towing_applications)): ?>
                                <?php foreach($new_towing_applications as $app): ?>
                                <div class="list-group-item px-0 py-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1 small"><?= $app['name'] ?></h6>
                                            <small class="text-muted"><i class="far fa-clock me-1"></i> ວັນທີຍື່ນ: <?= date('d/m/Y', strtotime($app['date'])) ?></small>
                                        </div>
                                        <span class="badge bg-light text-warning border border-warning-subtle px-2 py-1 rounded small">
                                            <?= $app['status'] ?>
                                        </span>
                                    </div>
                                    <div class="mt-2 text-start">
                                        <a href="towing_profiles.php" class="btn btn-sm btn-primary py-1 px-3 rounded-pill small">ກວດສອບເອກະສານ</a>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php require_once '../includes/footer.php'; ?>
