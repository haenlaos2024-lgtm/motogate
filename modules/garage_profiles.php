<?php
// 1. ຕັ້ງຄ່າພື້ນຖານ ແລະ ການຮຽກໃຊ້ໂຄງສ້າງຫຼັກຂອງລະບົບ MotoGate
$current_page = 'garage_profiles.php';
$page_title = 'ຈັດການໂປຣໄຟລ໌ພາດເນີສູນສ້ອມແປງ - MotoGate';

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// ຕັ້ງຄ່າ Timezone ໃຫ້ກົງກັບເວລາທ້ອງຖິ່ນ
date_default_timezone_set('Asia/Vientiane');

// ============================================
// ຕັກກະการດຶງຂໍ້ມູນ (ມີລະບົບ Fallback ຂໍ້ມູນຈຳລອງ)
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
    // ສ່ວນຂອງການດຶງข้อมูลจริงจาก Database (Real Data)
    // ----------------------------------------
    // ຕົວຢ່າງ: $stmt = $conn->query("SELECT * FROM garage_partners ORDER BY id DESC");
    // $garages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // ----------------------------------------
    // ຂໍ້ມູນຈໍາລອງສຳລັບການທົດສອບ (Mockup Data)
    // ----------------------------------------
    $garages = [
        [
            'id' => 1,
            'logo' => 'https://images.unsplash.com/photo-1617886322168-72b886573c35?w=100&auto=format&fit=crop&q=60',
            'name' => 'ອູ່ສ້ອມແປງ ຄຳເພັດ ຈະເລີນຍົນ',
            'type' => 'ສ້ອມແປງທົ່ວໄປ, ເຄື່ອງຈັກ, ຊ່ວງລຸ່ມ',
            'phone' => '020 5555xxxx',
            'location' => 'ບ້ານ ໂພນທັນ, ເມືອງ ໄຊເສດຖາ, ນະຄອນຫຼວງວຽງຈັນ',
            'gps' => '17.9542, 102.6314',
            'status' => 'active', 
            'contract_status' => 'normal'
        ],
        [
            'id' => 2,
            'logo' => 'https://images.unsplash.com/photo-1486006920555-c77dce18193b?w=100&auto=format&fit=crop&q=60',
            'name' => 'ສູນບໍລິການເຕັກນິກ ລາວ-ຈະເລີນ',
            'type' => 'ລະບົບໄຟຟ້າລົດໃຫຍ່, ແອລົດ',
            'phone' => '020 9999xxxx',
            'location' => 'ບ້ານ ດົງໂດກ, ເມືອງ ໄຊທານີ, ນະຄອນຫຼວງວຽງຈັນ',
            'gps' => '18.0412, 102.6421',
            'status' => 'active',
            'contract_status' => 'expiring'
        ],
        [
            'id' => 3,
            'logo' => 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?w=100&auto=format&fit=crop&q=60',
            'name' => 'ວຽງຈັນ ຄາແຄຣ໌ & ຊ່ຽວຊານຢາງ',
            'type' => 'ປ່ຽນຢາງ, ຕັ້ງສູນຖ່ວງລໍ້, ປ່ຽນນ້ຳມັນເຄື່ອງ',
            'phone' => '020 2222xxxx',
            'location' => 'ບ້ານ ສີຫອມ, ເມືອງ ຈັນທະບູລີ, ນະຄອນຫຼວງວຽງຈັນ',
            'gps' => '17.9685, 102.6042',
            'status' => 'inactive', 
            'contract_status' => 'expired'
        ]
    ];
}
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    /* Style ສະເພາະໜ້າຈັດການໂປຣໄຟລ໌ */
    .garage-logo {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 10px;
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
        font-size: 0.85rem;
        background-color: #f8fafc;
    }
    .form-label {
        font-weight: 600;
        color: #334155;
    }
    /* 🌟 ປັບປຸງຄຸນສົມບັດ CSS ເພື່ອບັງຄັບໃຫ້ຕູ້ຄອນເທນເນີພ້ອມ Render ສະເໝີ */
    #map {
        height: 260px !important;
        width: 100% !important;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        position: relative !important;
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        z-index: 1;
    }
    .leaflet-container {
        background: #f8fafc !important;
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
                        <i class="fas fa-id-card me-2" style="color: #27bc9c;"></i>ຈັດການໂປຣໄຟລ໌ພາດເນີສູນສ້ອມແປງ
                    </h4>
                    <p class="text-muted small mb-0">ເພີ່ມ, ແກ້ໄຂ, ປິດ/ເປີດ ການສະແດງຜົນຂໍ້ມູນອູ່ສ້ອມແປງເທິງແອັບພລິເຄຊັນ MotoGate</p>
                </div>
                <div>
                    <button type="button" class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow-sm text-dark" data-bs-toggle="modal" data-bs-target="#addGarageModal">
                        <i class="fas fa-plus me-2"></i> ລົງທະບຽນສູນໃໝ່
                    </button>
                </div>
            </div>

            <div class="card card-table p-3 mb-4">
                <form class="row g-2" method="GET" action="">
                    <div class="col-12 col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-secondary"><i class="fas fa-search"></i></span>
                            <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="ຄົ້ນຫາດ້ວຍຊື່ສູນ, ເບີໂທ ຫຼື ທີ່ຢູ່...">
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <select name="status" class="form-select bg-light">
                            <option value="">-- ສະຖານະໃນແອັບ --</option>
                            <option value="active">ກຳລັງສະແດງຜົນ (Active)</option>
                            <option value="inactive">ປິດການສະແດງຜົນ (Inactive)</option>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3">
                        <select name="contract" class="form-select bg-light">
                            <option value="">-- ສະຖານະສັນຍາ --</option>
                            <option value="normal">ສັນຍາປົກກະຕິ</option>
                            <option value="expiring">ໃກ້ໝົດສັນຍາ</option>
                            <option value="expired">ໝົດສັນຍາແລ້ວ</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-1">
                        <button type="submit" class="btn btn-secondary w-100 fw-bold">ຄົ້ນຫາ</button>
                    </div>
                </form>
            </div>

            <div class="card card-table p-3">
                <div class="table-responsive border-0">
                    <table class="table table-hover align-middle m-0">
                        <thead>
                            <tr>
                                <th style="width: 70px;">ໂລໂກ້</th>
                                <th>ຊື່ສູນສ້ອມແປງ / ປະເພດບໍລິການ</th>
                                <th>•ຂໍ້ມູນຕິດຕໍ່</th>
                                <th>ພິກັດ GPS</th>
                                <th>ສະຖານະສັນຍາ</th>
                                <th>ສະແດງໃນແອັບ</th>
                                <th class="text-center" style="width: 120px;">ຈັດການ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($garages as $garage): ?>
                            <tr>
                                <td>
                                    <img src="<?= $garage['logo'] ?>" alt="logo" class="garage-logo">
                                </td>
                                <td>
                                    <h6 class="fw-bold text-dark m-0 mb-1"><?= $garage['name'] ?></h6>
                                    <small class="text-muted"><i class="fas fa-tools me-1 text-secondary"></i> <?= $garage['type'] ?></small>
                                </td>
                                <td>
                                    <div class="small fw-bold text-dark mb-1"><i class="fas fa-phone-alt text-primary me-1"></i> <?= $garage['phone'] ?></div>
                                    <div class="text-secondary small text-truncate" style="max-width: 250px;" title="<?= $garage['location'] ?>">
                                        <i class="fas fa-map-marker-alt text-danger me-1"></i> <?= $garage['location'] ?>
                                    </div>
                                </td>
                                <td>
                                    <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($garage['gps']) ?>" target="_blank" class="btn btn-sm btn-light border text-primary rounded font-monospace fw-bold">
                                        <i class="fas fa-map-marked-alt text-success me-1"></i> <?= $garage['gps'] ?>
                                    </a>
                                </td>
                                <td>
                                    <?php if($garage['contract_status'] === 'normal'): ?>
                                        <span class="badge bg-success-subtle text-success px-2 py-1 rounded border border-success-subtle">ປົກກະຕິ</span>
                                    <?php elseif($garage['contract_status'] === 'expiring'): ?>
                                        <span class="badge bg-warning-subtle text-warning px-2 py-1 rounded border border-warning-subtle">ໃກ້ໝົດອາຍຸ</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger px-2 py-1 rounded border border-danger-subtle">ໝົດສັນຍາ</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="switch_<?= $garage['id'] ?>" <?= $garage['status'] === 'active' ? 'checked' : ''; ?>>
                                        <label class="form-check-label small text-secondary" for="switch_<?= $garage['id'] ?>">
                                            <?= $garage['status'] === 'active' ? 'ເປີດສະແດງ' : 'ປິດສະແດງ'; ?>
                                        </label>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm rounded">
                                        <button type="button" class="btn btn-sm btn-outline-secondary" title="ແກ້ໄຂໂປຣໄຟລ໌" data-bs-toggle="modal" data-bs-target="#addGarageModal" onclick="populateEditData(<?= htmlspecialchars(json_encode($garage)) ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="ລຶບໂປຣໄຟລ໌" onclick="return confirm('ທ່ານແນ່ໃຈບໍ່ວ່າຕ້ອງການລຶບໂປຣໄຟລ໌ພາດເນີນີ?')">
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
</div>

<div class="modal fade" id="addGarageModal" tabindex="-1" aria-labelledby="addGarageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-light border-0 py-3">
                <h5 class="modal-title fw-bold text-dark" id="addGarageModalLabel"><i class="fas fa-id-card text-primary me-2"></i> ຂໍ້ມູນໂປຣໄຟລ໌ສູນສ້ອມແປງ</h5>
                <button type="button" class="btn-close" data-bs-shadow="none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="#" method="POST" enctype="multipart/form-data" id="garageForm">
                    
                    <div class="row g-3">
                        <div class="col-12 col-md-4 text-center border-end">
                            <label class="form-label d-block mb-3">ໂລໂກ້ ຫຼື ຮູບພາບໜ້າຮ້ານ</label>
                            <div class="mb-3">
                                <img src="https://images.unsplash.com/photo-1617886322168-72b886573c35?w=150&auto=format&fit=crop&q=60" id="previewImg" class="img-thumbnail rounded-3 mb-2" style="width: 150px; height: 150px; object-fit: cover;">
                            </div>
                            <input type="file" name="garage_logo" class="form-control form-control-sm" accept="image/*" id="logoInput">
                            <small class="text-muted d-block mt-1">ຮອງຮັບໄຟລ໌ JPG, PNG</small>
                        </div>

                        <div class="col-12 col-md-8">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">ຊື່ສູນສ້ອມແປງ/ຊື່ອູ່ <span class="text-danger">*</span></label>
                                    <input type="text" name="garage_name" id="garage_name" class="form-control" placeholder="ຕົວຢ່າງ: ອູ່ສ້ອມແປງ ຄຳເພັດ ຈະເລີນຍົນ" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">ຈຸດເດັ່ນ / ປະເພດການສ້ອມແປງ</label>
                                    <input type="text" name="garage_type" id="garage_type" class="form-control" placeholder="ຕົວຢ່າງ: ສ້ອມແປງທົ່ວໄປ, ລະບົບໄຟ, ປ່ຽນຖ່າຍນ້ຳມັນເຄື່ອງ">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="form-label">ເບີໂທຕິດຕໍ່ <span class="text-danger">*</span></label>
                                    <input type="text" name="garage_phone" id="garage_phone" class="form-control" placeholder="ຕົວຢ່າງ: 020 5555xxxx" required>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="form-label">ພິກັດແຜນທີ່ GPS (Lat, Long) <span class="text-danger">*</span></label>
                                    <input type="text" name="garage_gps" id="garage_gps" class="form-control" placeholder="ຕົວຢ່າງ: 17.9542, 102.6314" required readonly>
                                </div>

                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label text-primary mb-0 small fw-bold">
                                            <i class="fas fa-map-marker-alt me-1"></i> ເລືອກຕຳແໜ່ງທີ່ຕັ້ງໃນແຜນທີ່ ກະລຸນາຄລິກໃນແຜນທີ່ເພື່ອປັກໝຸດຕຳແໜ່ງຂອງທ່ານ
                                        </label>
                                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-2 py-1 small" id="btnGetLocation" style="font-size: 0.75rem;">
                                            <i class="fas fa-crosshairs me-1"></i> ປັກໝຸດລະບຸຕົວເອງ
                                        </button>
                                    </div>
                                    <div id="map"></div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">ທີ່ຢູ່ຕັ້ງຂອງສູນສ້ອມແປງ <span class="text-danger">*</span></label>
                                    <textarea name="garage_location" id="garage_location" class="form-control" rows="2" placeholder="ລະບຸ ບ້ານ, ເມືອງ, ແຂວງ ແລະ ຈຸດສັງເກດໃກ້ຄຽງ..." required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted my-4">

                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-file-contract text-secondary me-2"></i>ການຕັ້ງຄ່າການສະແດງຜົນ</h6>
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label">ສະຖານະເລີ່ມຕົ້ນໃນແອັບ</label>
                            <select name="garage_status" id="garage_status" class="form-select">
                                <option value="active">เປີດໃຫ້ສະແดງຜົນທັນທີ (Active)</option>
                                <option value="inactive">ປິດການສະແດງຜົນໄວ້ກ່ອນ (Inactive)</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label">ໝາຍເຫດ/ຂໍ້ມູນເພີ່ມເຕີມ</label>
                            <input type="text" name="garage_note" id="garage_note" class="form-control" placeholder="ລະບຸຂໍ້ມູນພິເສດ (ຖ້າມີ)">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal">ຍົກເລີກ</button>
                        <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">ບັນທຶກຂໍ້ມູນ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // ລະບົບ Preview ຮູບພາບໜ້າຮ້ານ
    document.getElementById('logoInput')?.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    // --- ຈັດການລະບົບແຜນທີ່ ແລະ GPS (Leaflet Map) ---
    let map, marker;
    const defaultLat = 17.9757; // ພິກັດໃຈກາງນະຄອນຫຼວງວຽງຈັນ
    const defaultLng = 102.6331;

    function updateGPSInputs(lat, lng) {
        document.getElementById('garage_gps').value = lat.toFixed(6) + ", " + lng.toFixed(6);
    }

    // ເປີດແຜນທີ່ເມື່ອ Modal ສະແດງຜົນ (ປ້ອງກັນບັກແຜນທີ່ render ບໍ່ເຕັມສ່ວນ)
    document.getElementById('addGarageModal').addEventListener('shown.bs.modal', function () {
        let currentGps = document.getElementById('garage_gps').value;
        let lat = defaultLat;
        let lng = defaultLng;

        if (currentGps) {
            let parts = currentGps.split(',');
            if (parts.length === 2) {
                lat = parseFloat(parts[0].trim()) || defaultLat;
                lng = parseFloat(parts[1].trim()) || defaultLng;
            }
        }

        if (!map) {
            // ສ້າງແຜນທີ່ຄັ້ງທຳອິດ
            map = L.map('map').setView([lat, lng], 14);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);

            // ສ້າງໝຸດທີ່ສາມາດລາກໄດ້
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);

            // ເຫດການຕອນລາກໝຸດ
            marker.on('dragend', function (e) {
                let position = marker.getLatLng();
                updateGPSInputs(position.lat, position.lng);
            });

            // ເຫດການຕອນຄລິກໃສ່ພື້ນທີ່ແຜນທີ່
            map.on('click', function (e) {
                marker.setLatLng(e.latlng);
                updateGPSInputs(e.latlng.lat, e.latlng.lng);
            });

            if (!currentGps) {
                updateGPSInputs(lat, lng);
            }
        } else {
            map.setView([lat, lng], 14);
            marker.setLatLng([lat, lng]);
        }

        // 🌟 ບັງຄັບໃຫ້ແຜນທີ່ປັບຂະໜາດພໍດີກັບ Modal ໂດຍການໃຊ້ Timeouts ສາມຈັງຫວະເພື່ອສູ້ກັບອານິເມຊັນການກາງອອກ
        setTimeout(function() { if (map) map.invalidateSize(); }, 100);
        setTimeout(function() { if (map) map.invalidateSize(); }, 400);
        setTimeout(function() { if (map) map.invalidateSize(); }, 800);
    });

    // ລະບົບປັກໝຸດລະບຸຕົວເອງ (ດຶງພິກັດປັດຈຸບັນຈາກ Browser GPS)
    document.getElementById('btnGetLocation').addEventListener('click', function() {
        if (navigator.geolocation) {
            // ສະແດງ Loading ບອກໃຫ້ຜູ້ໃຊ້ຮູ້
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> ກຳລັງຊອກຫາ...';
            this.disabled = true;

            navigator.geolocation.getCurrentPosition((position) => {
                const userLat = position.coords.latitude;
                const userLng = position.coords.longitude;

                // ອັບເດດຕຳແໜ່ງໃນແຜນທີ່ ແລະ Input
                map.setView([userLat, userLng], 16);
                marker.setLatLng([userLat, userLng]);
                updateGPSInputs(userLat, userLng);

                // ຄືນຄ່າປຸ່ມ
                this.innerHTML = '<i class="fas fa-crosshairs me-1"></i> ປັກໝຸດລະບຸຕົວເອງ';
                this.disabled = false;
            }, (error) => {
                alert('ບໍ່ສາມາດເຂົ້າເຖິງ GPS ຂອງທ່ານໄດ້ ກະລຸນາອະນຸຍາດສິດເຂົ້າເຖິງຕຳແໜ່ງ ຫຼື ຄລິກປັກໝຸດເອງເທິງແຜນທີ່');
                this.innerHTML = '<i class="fas fa-crosshairs me-1"></i> ປັກໝຸດລະບຸຕົວເອງ';
                this.disabled = false;
            }, {
                enableHighAccuracy: true,
                timeout: 5000
            });
        } else {
            alert('ບຣາວເຊີຂອງທ່ານບໍ່ຮອງຮັບລະບົບຄົ້ນຫາພິກັດອັດຕະໂນມັດ');
        }
    });

    // ຟັງຊັນແຜນຂໍ້ມູນເກົ່າເຂົ້າຟອມ (ກໍລະນີກົດປຸ່ມ Edit)
    function populateEditData(garage) {
        document.getElementById('garage_name').value = garage.name;
        document.getElementById('garage_type').value = garage.type;
        document.getElementById('garage_phone').value = garage.phone;
        document.getElementById('garage_gps').value = garage.gps;
        document.getElementById('garage_location').value = garage.location;
        document.getElementById('garage_status').value = garage.status;
        document.getElementById('previewImg').src = garage.logo;
    }
    
    // ລ້າງຄ່າໃນຟອມເມື່ອປິດ Modal
    document.getElementById('addGarageModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('garageForm').reset();
        document.getElementById('previewImg').src = 'https://images.unsplash.com/photo-1617886322168-72b886573c35?w=150&auto=format&fit=crop&q=60';
    });
</script>

<?php 
// ໂຫຼດສ່ວນທ້າຍເວັບ ແລະ Scripts ຕ່າງໆ ຂອງລະບົບ MotoGate
require_once '../includes/footer.php'; 
?>