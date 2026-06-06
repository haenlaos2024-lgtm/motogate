<?php
// --- 1. ຕັ້ງຄ່າພື້ນຖານ ແລະ ການຮຽກໃຊ້ໂຄງສ້າງຫຼັກຂອງລະບົບ MotoGate ---
$current_page = 'dealership_profiles.php';
$page_title = 'ຈັດການໂປຣໄຟລ໌ໂຊຣູມ - MotoGate';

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
    $stmt = $conn->query("SHOW TABLES LIKE 'dealerships'");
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
    $dealers = [
        [
            'id' => 1,
            'logo' => 'https://images.unsplash.com/photo-1562575214-da9fcf59b907?w=100&auto=format&fit=crop&q=60',
            'name' => 'ໂຊຣູມລົດໃຫຍ່ ວຽງຈັນມໍເຕີ',
            'brand_focus' => 'Toyota, Honda, Nissan (ລົດໃໝ່ ແລະ ມືສອງ)',
            'phone' => '020 5551xxxx',
            'location' => 'ເສັ້ນທາງ 13 ໃຕ້, ບ້ານ ໂພນພະເນົາ, ເມືອງ ໄຊເສດຖາ, ນະຄອນຫຼວງວຽງຈັນ',
            'gps' => '17.9712, 102.6245',
            'status' => 'active',       // active = ສະແດງໃນແອັບ, inactive = ຊ່ອນໂປຣໄຟລ໌
            'contract_status' => 'normal'
        ],
        [
            'id' => 2,
            'logo' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=100&auto=format&fit=crop&q=60',
            'name' => 'ສູນນຳເຂົ້າລົດຍົນ ເອັສເຄ ອໍໂຕ້',
            'brand_focus' => 'Mercedes-Benz, BMW, Audi (ລົດນຳເຂົ້າເອີຣົບ)',
            'phone' => '020 2223xxxx',
            'location' => 'ຖະໜົນ ມິດຕະພາບ, ບ້ານ ທົ່ງກາງ, ເມືອງ ສີສັດຕະນາກ, ນະຄອນຫຼວງວຽງຈັນ',
            'gps' => '17.9388, 102.6411',
            'status' => 'active',
            'contract_status' => 'expiring' // ໃກ້ໝົດສັນຍາເຊົ່າພື້ນທີ່
        ],
        [
            'id' => 3,
            'logo' => 'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?w=100&auto=format&fit=crop&q=60',
            'name' => 'ທີເຄ ຄາເຊັນເຕີ (ລົດມືສອງສະພາບດີ)',
            'brand_focus' => 'Hyundai, Kia, Mazda (ລົດມືສອງຄຸນນະພາບ)',
            'phone' => '020 9998xxxx',
            'location' => 'ບ້ານ ດົງໂດກ, ເມືອງ ໄຊທານີ, ນະຄອນຫຼວງວຽງຈັນ',
            'gps' => '18.0395, 102.6480',
            'status' => 'inactive',     // ປິດການມອງເຫັນເນື່ອງຈາກໝົດສັນຍາ
            'contract_status' => 'expired'
        ]
    ];
}
?>

<style>
    /* ສ້າງສະໄຕລ໌ເພີ່ມເຕີມສະເພາະໜ້ານີ້ */
    .dealer-logo {
        width: 55px;
        height: 55px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    .card-table {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        background: #ffffff;
    }
    .table th {
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        font-size: 0.85rem;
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
                        <i class="fas fa-store text-primary me-2"></i>ຈັດການໂປຣໄຟລ໌ສູນຂາຍລົດ / ໂຊຣູມ
                    </h4>
                    <p class="text-secondary small mb-0">ເພີ່ມຂໍ້ມູນ, ປັກໝຸດແຜນທີ່ ແລະ ຄວບຄຸມການເປີດ/ປິດ ໂຊຣູມພາດເນີເທິງແອັບ</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm fw-bold" style="background: #27bc9c; border: none;" data-bs-toggle="modal" data-bs-target="#dealerModal">
                        <i class="fas fa-plus me-2"></i> ລົງທະບຽນໂຊຣູມໃໝ່
                    </button>
                </div>
            </div>

            <div class="card card-table p-3 mb-4">
                <form class="row g-2">
                    <div class="col-12 col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-secondary"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 small" placeholder="ຄົ້ນຫາດ້ວຍຊື່ໂຊຣູມ, ເບີໂທ ຫຼື ຍີ່ຫໍ້ລົດ...">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <select class="form-select bg-light small">
                            <option value="">-- ສະຖານະການມອງເຫັນ --</option>
                            <option value="active">ກຳລັງສະແດງຜົນ (Active)</option>
                            <option value="inactive">ປິດການສະແດງຜົນ (Inactive)</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <select class="form-select bg-light small">
                            <option value="">-- ສະຖານະສັນຍາເຊົ່າ --</option>
                            <option value="normal">ສັນຍາປົກກະຕິ</option>
                            <option value="expiring">ໃກ້ໝົດສັນຍາ</option>
                            <option value="expired">ໝົດສັນຍາແລ້ວ</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-1">
                        <button type="button" class="btn btn-secondary w-100 fw-bold small">ຄົ້ນຫາ</button>
                    </div>
                </form>
            </div>

            <div class="card card-table p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 75px;">ໂລໂກ້</th>
                                <th>ຊື່ໂຊຣູມ / ແບຣນລົດທີ່ເນັ້ນຂາຍ</th>
                                <th>...</th>
                                <th>ແຜນທີ່ GPS</th>
                                <th>ສະຖານະສັນຍາ</th>
                                <th>ສະແດງໃນແອັບ</th>
                                <th class="text-center" style="width: 120px;">ຈັດການ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($dealers)): ?>
                                <?php foreach($dealers as $row): ?>
                                <tr>
                                    <td>
                                        <img src="<?= htmlspecialchars($row['logo']) ?>" alt="dealer logo" class="dealer-logo">
                                    </td>
                                    <td>
                                        <h6 class="fw-bold text-dark m-0"><?= htmlspecialchars($row['name']) ?></h6>
                                        <small class="text-muted"><i class="fas fa-tags me-1 text-secondary"></i> <?= htmlspecialchars($row['brand_focus']) ?></small>
                                    </td>
                                    <td>
                                        <div class="small fw-bold text-dark"><i class="fas fa-phone-alt text-primary me-1"></i> <?= htmlspecialchars($row['phone']) ?></div>
                                        <div class="text-secondary small text-truncate" style="max-width: 260px;" title="<?= htmlspecialchars($row['location']) ?>">
                                            <i class="fas fa-map-marker-alt text-danger me-1"></i> <?= htmlspecialchars($row['location']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($row['gps']) ?>" target="_blank" class="btn btn-sm btn-light border text-primary rounded small">
                                            <i class="fas fa-map-marked-alt me-1"></i> <?= htmlspecialchars($row['gps']) ?>
                                        </a>
                                    </td>
                                    <td>
                                        <?php if($row['contract_status'] === 'normal'): ?>
                                            <span class="badge bg-success-subtle text-success px-2 py-1 rounded border border-success-subtle">ປົກກະຕິ</span>
                                        <?php elseif($row['contract_status'] === 'expiring'): ?>
                                            <span class="badge bg-warning-subtle text-warning px-2 py-1 rounded border border-warning-subtle">ໃກ້ໝົດສັນຍາ</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger px-2 py-1 rounded border border-danger-subtle">ໝົດອາຍຸ</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" <?= $row['status'] === 'active' ? 'checked' : ''; ?>>
                                            <label class="form-check-label small text-secondary"><?= $row['status'] === 'active' ? 'ເປີດສະແດງ' : 'ປິດສະແດງ'; ?></label>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" title="ແກ້ໄຂໂປຣໄຟລ໌" data-bs-toggle="modal" data-bs-target="#dealerModal">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger" title="ລຶບໂຊຣູມ" onclick="return confirm('ທ່ານແນ່ໃຈບໍ່ວ່າຕ້ອງການລຶບຂໍ້ມູນໂຊຣູມນີ້?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">ບໍ່ມີຂໍ້ມູນສູນຂາຍລົດໃນລະບົບ</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="dealerModal" tabindex="-1" aria-labelledby="dealerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-light border-0 py-3">
                <h5 class="modal-title fw-bold text-dark" id="dealerModalLabel"><i class="fas fa-store text-primary me-2"></i> ລາຍລະອຽດຂໍ້ມູນໂປຣໄຟລ໌ໂຊຣູມລົດ</h5>
                <button type="button" class="btn-close" data-bs-shadow="none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="#" method="POST" enctype="multipart/form-data">
                    
                    <div class="row g-3">
                        <div class="col-12 col-md-4 text-center border-end">
                            <label class="form-label d-block mb-3">ໂລໂກ້ ຫຼື ຮູບພາບໜ້າໂຊຣູມ</label>
                            <div class="mb-3">
                                <img src="https://images.unsplash.com/photo-1562575214-da9fcf59b907?w=150&auto=format&fit=crop&q=60" id="previewDealerImg" class="img-thumbnail rounded-3 mb-2" style="width: 150px; height: 150px; object-fit: cover;">
                            </div>
                            <input type="file" class="form-control form-control-sm" accept="image/*">
                            <small class="text-muted d-block mt-1">ແນະນຳຮູບຊົງຈະຕຸລັດ JPG, PNG</small>
                        </div>

                        <div class="col-12 col-md-8">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">... <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" placeholder="ຕົວຢ່າງ: ໂຊຣູມລົດໃຫຍ່ ວຽງຈັນມໍເຕີ" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">ແບຣນລົດ ຫຼື ປະເພດລົດທີ່ເນັ້ນຂາຍ</label>
                                    <input type="text" class="form-control" placeholder="ຕົວຢ່າງ: Toyota, Honda, ລົດນຳເຂົ້າ, ລົດມືສອງສະພາບດີ">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="form-label">ເບີໂທຕິດຕໍ່ໂຊຣູມ <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" placeholder="ຕົວຢ່າງ: 020 5551xxxx" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="form-label">ພິກັດແຜນທີ່ GPS (Lat, Long) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" placeholder="ຕົວຢ່າງ: 17.9712, 102.6245" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">ທີ່ຢູ່ຕັ້ງຂອງໂຊຣູມ <span class="text-danger">*</span></label>
                                    <textarea class="form-control" rows="2" placeholder="ລະບຸ ບ້ານ, ເມືອງ, ແຂວງ ແລະ ຈຸດສັງເກດເດັ່ນ..." required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted my-4">

                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-sliders-h text-secondary me-2"></i> ການກຳນົດສະຖານະເລີ່ມຕົ້ນ</h6>
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label">ສະຖານະການສະແດງຜົນ</label>
                            <select class="form-select">
                                <option value="active">... (Active)</option>
                                <option value="inactive">ປິດໄວ້ກ່ອນເພື່ອລໍຖ້າກວດສອບ (Inactive)</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label">ໝາຍເຫດພາຍໃນ (Internal Note)</label>
                            <input type="text" class="form-control" placeholder="ບັນທຶກເພີ່ມເຕີມຂອງແອດມິນ">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal">ຍົກເລີກ</button>
                        <button type="submit" class="btn btn-primary px-4 rounded-pill" style="background: #27bc9c; border: none;">ບັນທຶກຂໍ້ມູນໂຊຣູມ</button>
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