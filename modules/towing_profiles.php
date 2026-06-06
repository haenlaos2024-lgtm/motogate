<?php
// ກວດສອບໜ້າປັດຈຸບັນເພື່ອໃຫ້ Sidebar ເປີດຄ້າງໄວ້
$current_page = 'towing_profiles.php';

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// --- ສ່ວນຂອງຂໍ້ມູນຈໍາລອງ (Mockup Data) ---
// ໃນລະບົບຈິງ ຂໍ້ມູນເຫຼົ່ານີ້ຈະມາຈາກຖານຂໍ້ມູນ (Database) ຕາຕະລາງ towing_services
$towing_partners = [
    [
        'id' => 1,
        'image' => 'https://images.unsplash.com/photo-1578328819058-b69f3a3b0f6b?w=150&auto=format&fit=crop&q=60',
        'name' => 'ວຽງຈັນ ລົດສະໄລ້ 24 ຊົ່ວໂມງ',
        'owner' => 'ທ່ານ ສົມພອນ',
        'phone' => '020 5544xxxx',
        'truck_types' => ['ລົດສະໄລ້ (Slide)', 'ລົດຍົກ (Boom Truck)'],
        'coverage_area' => 'ນະຄອນຫຼວງວຽງຈັນ ແລະ ແຂວງໃກ້ຄຽງ',
        'gps' => '17.9634, 102.6123',
        'status' => 'active',
        'contract_status' => 'normal'
    ],
    [
        'id' => 2,
        'image' => 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=150&auto=format&fit=crop&q=60',
        'name' => 'ອູ່ແກ້ວ ລົດລາກ-ລົດຍົກ ທົ່ວລາວ',
        'owner' => 'ທ່ານ ສີສະຫວັນ',
        'phone' => '020 9988xxxx',
        'truck_types' => ['ລົດລາກ (Tow Truck)'],
        'coverage_area' => 'ທົ່ວປະເທດ (ຕະຫຼອດ 24 ຊົ່ວໂມງ)',
        'gps' => '17.9850, 102.6344',
        'status' => 'active',
        'contract_status' => 'expiring' // ໃກ້ໝົດສັນຍາເຊົ່າພື້ນທີ່ໂຄສະນາ
    ],
    [
        'id' => 3,
        'image' => 'https://images.unsplash.com/photo-1563720223185-11003d516935?w=150&auto=format&fit=crop&q=60',
        'name' => 'ໄຊຍະບູລີ Towing Service',
        'owner' => 'ທ່ານ ບຸນມີ',
        'phone' => '020 2233xxxx',
        'truck_types' => ['ລົດສະໄລ້ (Slide)', 'ລົດລາກ (Tow Truck)'],
        'coverage_area' => 'ພາຍໃນແຂວງ ໄຊຍະບູລີ',
        'gps' => '19.2581, 101.7115',
        'status' => 'inactive', // ປິດການມອງເຫັນເນື່ອງຈາກຢູ່ໃນຂັ້ນຕອນກວດສອບເອກະສານ ຫຼື ໝົດສັນຍາ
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
        .towing-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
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
        }
        .form-label {
            font-weight: 600;
            color: #334155;
        }
        .truck-tag {
            font-size: 0.75rem;
            background-color: #eff6ff;
            color: #1d4ed8;
            padding: 2px 8px;
            border-radius: 6px;
            display: inline-block;
            margin-right: 4px;
            margin-bottom: 4px;
            border: 1px solid #bfdbfe;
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
                    <h3 class="fw-bold text-dark m-0">ຈັດການໂປຣໄຟລ໌ບໍລິການລົດລາກ / ລົດສະໄລ້</h3>
                    <p class="text-secondary m-0">ຄຸ້ມຄອງຂໍ້ມູນຜູ້ໃຫ້ບໍລິການ, ປະເພດລົດຍົກ, ເບີໂທສຸກເສີນ ແລະ ຄວບຄຸມການສະແດງຜົນໃນແອັບ</p>
                </div>
                <div>
                    <button type="button" class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#towingModal">
                        <i class="fas fa-plus me-2"></i> ລົງທະບຽນພາດເນີໃໝ່
                    </button>
                </div>
            </div>

            <div class="card card-custom p-3 mb-4">
                <form class="row g-2">
                    <div class="col-12 col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-secondary"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control bg-light border-start-0" placeholder="ຄົ້ນຫາດ້ວຍຊື່ບໍລິການ, ຊື່ເຈົ້າຂອງ, ເບີໂທ ຫຼື ພື້ນທີ່ບໍລິການ...">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <select class="form-select bg-light">
                            <option value="">-- ສະຖານະການມອງເຫັນ --</option>
                            <option value="active">ເປີດໃຫ້ບໍລິການ (Active)</option>
                            <option value="inactive">ປິດບໍລິການຊົ່ວຄາວ (Inactive)</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <select class="form-select bg-light">
                            <option value="">-- ສະຖານະສັນຍາໂຄສະນາ --</option>
                            <option value="normal">ສັນຍາປົກກະຕິ</option>
                            <option value="expiring">ໃກ້ໝົດສັນຍາ</option>
                            <option value="expired">ໝົດສັນຍາແລ້ວ</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-1">
                        <button type="button" class="btn btn-secondary w-100">ຄົ້ນຫາ</button>
                    </div>
                </form>
            </div>

            <div class="card card-custom p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 80px;">ຮູບລົດ</th>
                                <th>ຊື່ບໍລິການ / ເຈົ້າຂອງ</th>
                                <th>ປະເພດລົດທີ່ມີ</th>
                                <th>ເບີໂທ & ພື້ນທີ່ຮັບງານ</th>
                                <th>ພິກັດ GPS</th>
                                <th>ສະຖານະສັນຍາ</th>
                                <th>ສະແດງໃນແອັບ</th>
                                <th class="text-center" style="width: 120px;">ຈັດການ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($towing_partners as $row): ?>
                            <tr>
                                <td>
                                    <img src="<?= $row['image'] ?>" alt="towing truck" class="towing-img">
                                </td>
                                <td>
                                    <h6 class="fw-bold text-dark m-0"><?= $row['name'] ?></h6>
                                    <small class="text-muted"><i class="fas fa-user me-1"></i> ເຈົ້າຂອງ: <?= $row['owner'] ?></small>
                                </td>
                                <td>
                                    <?php foreach($row['truck_types'] as $type): ?>
                                        <span class="truck-tag"><?= $type ?></span>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <div class="small fw-bold text-dark"><i class="fas fa-phone-alt text-success me-1"></i> <?= $row['phone'] ?></div>
                                    <div class="text-secondary small text-truncate" style="max-width: 220px;" title="<?= $row['coverage_area'] ?>">
                                        <i class="fas fa-map-marked-alt text-primary me-1"></i> <?= $row['coverage_area'] ?>
                                    </div>
                                </td>
                                <td>
                                    <a href="https://maps.google.com/?q=<?= $row['gps'] ?>" target="_blank" class="btn btn-sm btn-light border text-danger rounded">
                                        <i class="fas fa-location-dot me-1"></i> <?= $row['gps'] ?>
                                    </a>
                                </td>
                                <td>
                                    <?php if($row['contract_status'] === 'normal'): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded">ປົກກະຕິ</span>
                                    <?php elseif($row['contract_status'] === 'expiring'): ?>
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded">ໃກ້ໝົດສັນຍາ</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded">ໝົດອາຍຸ</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" <?= $row['status'] === 'active' ? 'checked' : ''; ?>>
                                        <label class="form-check-label small text-secondary"><?= $row['status'] === 'active' ? 'ອອນໄລນ໌' : 'ອອບໄລນ໌'; ?></label>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary" title="ແກ້ໄຂໂປຣໄຟລ໌" data-bs-toggle="modal" data-bs-target="#towingModal">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="ລຶບຂໍ້ມູນ" onclick="return confirm('ທ່ານແນ່ໃຈບໍ່ວ່າຕ້ອງການລຶບຂໍ້ມູນພາດເນີລົດລາກນີ້?')">
                                            <i class="fas fa-trash-alt"></i>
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

    <div class="modal fade" id="towingModal" tabindex="-1" aria-labelledby="towingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-light border-0 py-3">
                    <h5 class="modal-title fw-bold text-dark" id="towingModalLabel"><i class="fas fa-truck text-warning me-2"></i> ລາຍລະອຽດຂໍ້ມູນພາດເນີລົດລາກ-ລົດສະໄລ້</h5>
                    <button type="button" class="btn-close" data-bs-shadow="none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="#" method="POST" enctype="multipart/form-data">
                        
                        <div class="row g-3">
                            <div class="col-12 col-md-4 text-center border-end">
                                <label class="form-label d-block mb-3">ຮູບພາບລົດ ຫຼື ໂລໂກ້ບໍລິການ</label>
                                <div class="mb-3">
                                    <img src="https://images.unsplash.com/photo-1578328819058-b69f3a3b0f6b?w=150&auto=format&fit=crop&q=60" id="previewTowingImg" class="img-thumbnail rounded-3 mb-2" style="width: 150px; height: 150px; object-fit: cover;">
                                </div>
                                <input type="file" class="form-control form-control-sm" accept="image/*">
                                <small class="text-muted d-block mt-1">ຮອງຮັບໄຟລ໌ JPG, PNG</small>
                            </div>

                            <div class="col-12 col-md-8">
                                <div class="row g-3">
                                    <div class="col-12 col-sm-6">
                                        <label class="form-label">ຊື່ບໍລິການ / ຊື່ອູ່ລົດລາກ <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="ຕົວຢ່າງ: ວຽງຈັນ ລົດສະໄລ້ 24 ຊົ່ວໂມງ" required>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <label class="form-label">ຊື່ເຈົ້າຂອງ / ຜູ້ປະສານງານ <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="ຕົວຢ່າງ: ທ່ານ ສົມພອນ" required>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <label class="form-label">ເບີໂທຕິດຕໍ່ (ສຸກເສີນ) <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="ຕົວຢ່າງ: 020 5544xxxx" required>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <label class="form-label">ພິກັດຈຸດຈອດຫຼັກ GPS (Lat, Long) <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="ຕົວຢ່າງ: 17.9634, 102.6123" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">ພື້ນທີ່ຂອບເຂດຮັບງານ <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="ຕົວຢ່າງ: ນະຄອນຫຼວງວຽງຈັນ, ທົ່ວປະເທດ, ພາຍໃນແຂວງ..." required>
                                    </div>
                                    
                                    <div class="col-12">
                                        <label class="form-label d-block mb-2">ປະເພດລົດທີ່ມີໃຫ້ບໍລິການ (ເລືອກໄດ້ຫຼາຍຂໍ້)</label>
                                        <div class="form-check form-check-inline me-3">
                                            <input class="form-check-input" type="checkbox" id="truck1" value="ລົດສະໄລ້ (Slide)" checked>
                                            <label class="form-check-label small" for="truck1">ລົດສະໄລ້ (Slide Truck)</label>
                                        </div>
                                        <div class="form-check form-check-inline me-3">
                                            <input class="form-check-input" type="checkbox" id="truck2" value="ລົດລາກ (Tow Truck)">
                                            <label class="form-check-label small" for="truck2">ລົດລາກ (Tow Truck)</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="truck3" value="ລົດຍົກ (Boom Truck)">
                                            <label class="form-check-label small" for="truck3">ລົດຍົກ/เครน (Boom Truck)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="text-muted my-4">

                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label class="form-label">ສະຖານະການສະແດງຜົນບົນແອັບ</label>
                                <select class="form-select">
                                    <option value="active">ເປີດໃຫ້ລູກຄ້າເຫັນທັນທີ (Active / Online)</option>
                                    <option value="inactive">ປິດການມອງເຫັນໄວ້ກ່ອນ (Inactive / Offline)</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="form-label">ໝາຍເຫດພາຍໃນ (Internal Note)</label>
                                <input type="text" class="form-control" placeholder="ບັນທຶກເພີ່ມເຕີມສຳລັບແອດມິນ">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal">ຍົກເລີກ</button>
                            <button type="submit" class="btn btn-warning fw-bold px-4 rounded-pill">ບັນທຶກຂໍ້ມູນພາດເນີ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php require_once '../includes/footer.php'; ?>
