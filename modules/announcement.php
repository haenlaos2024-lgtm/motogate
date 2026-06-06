<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// Set default timezone
date_default_timezone_set('Asia/Vientiane');

// Sample Announcements Data
$announcements = [
    [
        'id' => 1,
        'title' => 'ປະກາດປິດປັບປຸງລະບົບຊົ່ວຄາວ',
        'content' => 'ລະບົບຈະປິດປັບປຸງຕັ້ງແຕ່ເວລາ 22:00 - 06:00 ນ. ຂອງວັນທີ 15 ພຶດສະພາ 2025. ຂອບໃຈສຳລັບຄວາມເຂົ້າໃຈ',
        'type' => 'maintenance',
        'created_at' => '2025-05-10',
        'status' => 'active',
        'author' => 'Admin',
        'views' => 1250
    ],
    [
        'id' => 2,
        'title' => 'ໂປຣໂມຊັ່ນສ່ວນຫຼຸດພິເສດ',
        'content' => 'ລົດຮັບສ່ວນຫຼຸດ 20% ສຳລັບການກວດສອບລົດຄັ້ງທຳອິດຜ່ານແອັບ MotoGate',
        'type' => 'promotion',
        'created_at' => '2025-05-08',
        'status' => 'active',
        'author' => 'Marketing',
        'views' => 3400
    ],
    [
        'id' => 3,
        'title' => 'ເພີ່ມຟີເຈີໃໝ່: ຊຳລະເງິນອອນລາຍ',
        'content' => 'ຕອນນີ້ສາມາດຊຳລະຄ່າທຳນຽມທາງ ແລະ ຄ່າປະກັນໄພຜ່ານແອັບໄດ້ແລ້ວ',
        'type' => 'feature',
        'created_at' => '2025-05-05',
        'status' => 'archived',
        'author' => 'Product Team',
        'views' => 2100
    ],
    [
        'id' => 4,
        'title' => 'ການແຂ່ງຂັນ: ຂັບຂີ່ປອດໄພ',
        'content' => 'ເຂົ້າຮ່ວມການແຂ່ງຂັນ "ຂັບຂີ່ປອດໄພ" ແລະ ລຸ້ນຮັບລາງວັນ 1,000,000 ກີບ',
        'type' => 'event',
        'created_at' => '2025-05-01',
        'status' => 'active',
        'author' => 'Event Team',
        'views' => 5600
    ],
];

// Type labels
$type_labels = [
    'maintenance' => ['label' => 'ປິດປັບປຸງ', 'color' => '#f97316'],
    'promotion' => ['label' => 'ໂປຣໂມຊັ່ນ', 'color' => '#22c55e'],
    'feature' => ['label' => 'ຟີເຈີໃໝ່', 'color' => '#3b82f6'],
    'event' => ['label' => 'ກິດຈະກຳ', 'color' => '#a855f7'],
    'news' => ['label' => 'ຂ່າວສານ', 'color' => '#64748b']
];

// Filter logic
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$filter_type = isset($_GET['type']) ? $_GET['type'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$filtered = $announcements;
if ($filter_status) {
    $filtered = array_filter($filtered, function($a) use ($filter_status) {
        return $a['status'] === $filter_status;
    });
}
if ($filter_type) {
    $filtered = array_filter($filtered, function($a) use ($filter_type) {
        return $a['type'] === $filter_type;
    });
}
if ($search) {
    $filtered = array_filter($filtered, function($a) use ($search) {
        $search = strtolower($search);
        return strpos(strtolower($a['title']), $search) !== false ||
               strpos(strtolower($a['content']), $search) !== false;
    });
}

// Stats
$total_announcements = count($announcements);
$active_announcements = count(array_filter($announcements, function($a) { return $a['status'] === 'active'; }));
$total_views = array_sum(array_column($announcements, 'views'));

$page_title = 'ປະກາດ - MotoGate';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-10 p-4">
            <div class="container-fluid">
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-bullhorn me-2"></i>ປະກາດ</h4>
                        <p class="text-muted small mb-0">ຈັດການປະກາດ ແລະ ຂ່າວສານທີ່ສະແດງໃນແອັບພລິເຄຊັນ</p>
                    </div>
                    <div>
                        <button type="button" class="btn text-white" data-bs-toggle="modal" data-bs-target="#addAnnouncementModal" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); border: none; border-radius: 8px;">
                            <i class="fas fa-plus me-2"></i>ເພີ່ມປະກາດໃໝ່
                        </button>
                    </div>
                </div>

                <!-- Modal: Add Announcement -->
                <div class="modal fade" id="addAnnouncementModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0" style="border-radius: 20px;">
                            <div class="modal-header border-0 p-4">
                                <h5 class="fw-bold mb-0"><i class="fas fa-plus-circle me-2 text-primary"></i>ສ້າງປະກາດໃໝ່</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="announcementForm">
                                <div class="modal-body p-4 pt-0">
                                    <div class="row g-3">
                                        <div class="col-md-8">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">ຫົວຂໍ້ປະກາດ</label>
                                                <input type="text" class="form-control bg-light border-0" placeholder="ລະບຸຫົວຂໍ້ທີ່ໜ້າສົນໃຈ..." required style="border-radius: 10px; padding: 12px;">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">ເນື້ອໃນປະກາດ</label>
                                                <textarea class="form-control bg-light border-0" rows="6" placeholder="ຂຽນລາຍລະອຽດປະກາດຢູ່ນີ້..." required style="border-radius: 10px; padding: 12px;"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">ປະເພດປະກາດ</label>
                                                <select class="form-select bg-light border-0" style="border-radius: 10px; padding: 12px;">
                                                    <?php foreach ($type_labels as $key => $info): ?>
                                                    <option value="<?= $key ?>"><?= $info['label'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">ສະຖານະ</label>
                                                <div class="form-check form-switch p-3 bg-light rounded-3 d-flex justify-content-between align-items-center">
                                                    <label class="form-check-label mb-0 small" for="statusSwitch">ເຜີຍແຜ່ທັນທີ</label>
                                                    <input class="form-check-input ms-0" type="checkbox" id="statusSwitch" checked>
                                                </div>
                                            </div>
                                            <div class="alert alert-info border-0 p-3 mb-0" style="border-radius: 12px; background: #eff6ff;">
                                                <small class="d-block mb-1 fw-bold text-primary"><i class="fas fa-info-circle me-1"></i> ຄຳແນະນຳ</small>
                                                <small class="text-muted" style="font-size: 0.75rem;">ການປະກາດທີ່ມີຮູບພາບຈະຊ່ວຍໃຫ້ລູກຄ້າສົນໃຈຫຼາຍຂຶ້ນ.</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 p-4 pt-0">
                                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal" style="border-radius: 8px;">ຍົກເລີກ</button>
                                    <button type="submit" class="btn text-white px-5" style="background: #27bc9c; border-radius: 8px;">ບັນທຶກປະກາດ</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm" style="border-left: 4px solid #27bc9c; border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small mb-1">ປະກາດທັງໝົດ</p>
                                        <h4 class="fw-bold mb-0"><?= $total_announcements ?></h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #e6f7f3;">
                                        <i class="fas fa-bullhorn fa-lg" style="color: #27bc9c;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm" style="border-left: 4px solid #16a34a; border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small mb-1">ກຳລັງແລ່ນ</p>
                                        <h4 class="fw-bold mb-0 text-success"><?= $active_announcements ?></h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #f0fdf4;">
                                        <i class="fas fa-check-circle fa-lg" style="color: #16a34a;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm" style="border-left: 4px solid #2563eb; border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <p class="text-muted small mb-1">ຍອດເບິ່ງທັງໝົດ</p>
                                        <h4 class="fw-bold mb-0 text-primary"><?= number_format($total_views) ?></h4>
                                    </div>
                                    <div class="rounded-circle p-3" style="background: #eff6ff;">
                                        <i class="fas fa-eye fa-lg" style="color: #2563eb;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters & Search -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body p-3">
                        <form method="GET" class="row g-2 align-items-center">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" name="search" class="form-control bg-light border-0" placeholder="ຄົ້ນຫາຫົວຂໍ້ປະກາດ..." value="<?= htmlspecialchars($search) ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <select name="type" class="form-select bg-light border-0">
                                    <option value="">ປະເພດທັງໝົດ</option>
                                    <?php foreach ($type_labels as $key => $info): ?>
                                    <option value="<?= $key ?>" <?= $filter_type === $key ? 'selected' : '' ?>><?= $info['label'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-select bg-light border-0">
                                    <option value="">ສະຖານະທັງໝົດ</option>
                                    <option value="active" <?= $filter_status === 'active' ? 'selected' : '' ?>>ເຜີຍແຜ່</option>
                                    <option value="archived" <?= $filter_status === 'archived' ? 'selected' : '' ?>>ເກັບຖານ</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-dark w-100" style="border-radius: 8px;">ຄົ້ນຫາ</button>
                            </div>
                            <?php if ($search || $filter_status || $filter_type): ?>
                            <div class="col-md-2">
                                <a href="announcement.php" class="btn btn-light w-100 border" style="border-radius: 8px;">ລ້າງຟິວເຕີ</a>
                            </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <!-- Announcements Cards -->
                <div class="row g-4">
                    <?php foreach ($filtered as $ann): 
                        $type_info = isset($type_labels[$ann['type']]) ? $type_labels[$ann['type']] : ['label' => $ann['type'], 'color' => '#6b7280'];
                        $status_class = $ann['status'] === 'active' 
                            ? ['bg' => '#dcfce7', 'text' => '#16a34a', 'label' => 'ເຜີຍແຜ່'] 
                            : ['bg' => '#f3f4f6', 'text' => '#6b7280', 'label' => 'ເກັບຖານ'];
                    ?>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; border-left: 4px solid <?= $type_info['color'] ?> !important;">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <span class="badge mb-2" style="background: <?= $type_info['color'] ?>20; color: <?= $type_info['color'] ?>;">
                                            <i class="fas fa-tag me-1"></i><?= $type_info['label'] ?>
                                        </span>
                                        <h5 class="fw-bold mb-0"><?= htmlspecialchars($ann['title']) ?></h5>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="alert('ລະບົບແກ້ໄຂຈະພ້ອມໃຊ້ງານໄວໆນີ້')"><i class="fas fa-edit me-2"></i>ແກ້ໄຂ</a></li>
                                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="viewAnnouncement(<?= $ann['id'] ?>)"><i class="fas fa-eye me-2"></i>ເບິ່ງ</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="confirm('ທ່ານຕ້ອງການລົບປະກາດນີ້ແທ້ຫຼືບໍ່?')"><i class="fas fa-trash me-2"></i>ລົບ</a></li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <p class="text-muted mb-3" style="line-height: 1.6;">
                                    <?= nl2br(htmlspecialchars($ann['content'])) ?>
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="badge" style="background: <?= $status_class['bg'] ?>; color: <?= $status_class['text'] ?>;">
                                            <?= $status_class['label'] ?>
                                        </span>
                                        <small class="text-muted">
                                            <i class="fas fa-user me-1"></i><?= htmlspecialchars($ann['author']) ?>
                                        </small>
                                    </div>
                                    <div class="d-flex align-items-center gap-3">
                                        <small class="text-muted">
                                            <i class="fas fa-eye me-1"></i><?= number_format($ann['views']) ?> ຄັ້ງ
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i><?= $ann['created_at'] ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Modal: View Announcement -->
                <div class="modal fade" id="viewAnnouncementModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0" style="border-radius: 20px;">
                            <div class="modal-body p-0 overflow-hidden" style="border-radius: 20px;">
                                <div id="viewTypeBar" style="height: 6px; width: 100%;"></div>
                                <div class="p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <span id="viewTypeBadge" class="badge mb-2"></span>
                                            <h4 id="viewTitle" class="fw-bold mb-0"></h4>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="mb-4">
                                        <p id="viewContent" class="text-muted" style="line-height: 1.8; font-size: 1rem; white-space: pre-wrap;"></p>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                        <div class="small text-muted">
                                            <i class="fas fa-user me-1"></i><span id="viewAuthor"></span>
                                        </div>
                                        <div class="small text-muted">
                                            <i class="fas fa-calendar me-1"></i><span id="viewDate"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function viewAnnouncement(id) {
    // In real system, fetch from API. For now, use sample data from PHP
    const announcements = <?= json_encode($announcements) ?>;
    const typeLabels = <?= json_encode($type_labels) ?>;
    const ann = announcements.find(a => a.id === id);
    
    if (ann) {
        const typeInfo = typeLabels[ann.type] || { label: ann.type, color: '#6b7280' };
        
        document.getElementById('viewTitle').innerText = ann.title;
        document.getElementById('viewContent').innerText = ann.content;
        document.getElementById('viewAuthor').innerText = ann.author;
        document.getElementById('viewDate').innerText = ann.created_at;
        
        const badge = document.getElementById('viewTypeBadge');
        badge.innerText = typeInfo.label;
        badge.style.background = typeInfo.color + '20';
        badge.style.color = typeInfo.color;
        
        document.getElementById('viewTypeBar').style.background = typeInfo.color;
        
        new bootstrap.Modal(document.getElementById('viewAnnouncementModal')).show();
    }
}

document.getElementById('announcementForm').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('ກຳລັງບັນທຶກປະກາດໃໝ່... (ລະບົບຕົວຢ່າງ)');
    bootstrap.Modal.getInstance(document.getElementById('addAnnouncementModal')).hide();
});
</script>

<?php include '../includes/footer.php'; ?>
