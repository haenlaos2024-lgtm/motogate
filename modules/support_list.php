<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page_title = 'ລາຍການແຊດ - MotoGate';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// --- Forced  Data ---
$chats = [
    [
        'id' => 1,
        'customer_name' => 'ສົມໃຈ ມີໄຊ',
        'last_message' => 'ສົນໃຈສອບຖາມລາຄາປະກັນໄພລົດ',
        'status' => 'pending',
        'unread' => 2,
        'tags' => ['#ສົນໃຈຊື້'],
        'time' => '10:30 AM'
    ],
    [
        'id' => 2,
        'customer_name' => 'ບຸນມີ ສິງຫາ',
        'last_message' => 'ຊຳລະຄ່າທາງແລ້ວ ສົ່ງຫຼັກຖານໃຫ້ເບິ່ງແນ່',
        'status' => 'open',
        'unread' => 0,
        'tags' => ['#ລໍຖ້າການໂອນ'],
        'time' => '09:15 AM'
    ],
    [
        'id' => 3,
        'customer_name' => 'ນາງ ສົມສີ',
        'last_message' => 'ຢາກປ່ຽນຂໍ້ມູນທະບຽນລົດ',
        'status' => 'closed',
        'unread' => 0,
        'tags' => ['#ແຈ້ງບັນຫາ'],
        'time' => 'Yesterday'
    ]
];

// ฟังก์ชันกำหนดสี Status
function getStatusBadge($status) {
    switch ($status) {
        case 'pending': return '<span class="badge bg-warning text-dark">ລໍຖ້າຕອບ</span>';
        case 'open': return '<span class="badge bg-success">ກຳລັງຄຸຍ</span>';
        case 'closed': return '<span class="badge bg-secondary">ປິດເຄສແລ້ວ</span>';
        default: return '';
    }
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>

        <div class="col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark">
                        <i class="fas fa-comments me-2 text-primary"></i>ລາຍການແຊັດ (Support List)
                    </h1>
                    <p class="text-muted">ລາຍການລູກຄ້າທີ່ຖືກມອບໝາຍໃຫ້ທ່ານ</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-info text-dark p-2">
                        <i class="fas fa-user-tie me-1"></i> Admin: <?= htmlspecialchars(isset($_SESSION['username']) ? $_SESSION['username'] : 'User') ?>
                    </span>
                </div>
            </div>

            <!-- Tag Filters -->
            <div class="d-flex gap-2 mb-4 flex-wrap">
                <button class="btn btn-sm btn-outline-primary active filter-btn" data-tag="all">
                    <i class="fas fa-list me-1"></i> ທັງໝົດ
                </button>
                <button class="btn btn-sm btn-outline-primary filter-btn" data-tag="#ສົນໃຈຊື້">
                    <i class="fas fa-shopping-cart me-1"></i> #ສົນໃຈຊື້
                </button>
                <button class="btn btn-sm btn-outline-primary filter-btn" data-tag="#ແຈ້ງບັນຫາ">
                    <i class="fas fa-exclamation-triangle me-1"></i> #ແຈ້ງບັນຫາ
                </button>
                <button class="btn btn-sm btn-outline-primary filter-btn" data-tag="#ລໍຖ້າການໂອນ">
                    <i class="fas fa-clock me-1"></i> #ລໍຖ້າການໂອນ
                </button>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">ລູກຄ້າ</th>
                                    <th class="py-3">ຂໍ້ຄວາມລ່າສຸດ</th>
                                    <th class="py-3">ສະຖານະ</th>
                                    <th class="py-3">Tags</th>
                                    <th class="py-3">ເວລາ</th>
                                    <th class="py-3 text-center">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($chats as $chat): ?>
                                <tr style="cursor: pointer;" onclick="window.location='support_room.php?id=<?= $chat['id'] ?>'">
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle me-3 bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-radius: 50%;">
                                                <?= mb_substr($chat['customer_name'], 0, 1) ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($chat['customer_name']) ?></div>
                                                <?php if($chat['unread'] > 0): ?>
                                                    <small class="badge bg-danger rounded-pill"><?= $chat['unread'] ?> ຂໍ້ຄວາມໃໝ່</small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-muted">
                                        <div class="text-truncate" style="max-width: 250px;">
                                            <?= htmlspecialchars($chat['last_message']) ?>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <?= getStatusBadge($chat['status']) ?>
                                    </td>
                                    <td class="py-3">
                                        <?php if(!empty($chat['tags'])): ?>
                                            <?php foreach($chat['tags'] as $tag): ?>
                                                <span class="badge bg-light text-dark border me-1 tag-badge" data-tag="<?= htmlspecialchars($tag) ?>">
                                                    <?= htmlspecialchars($tag) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <small class="text-muted">-</small>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 text-muted small">
                                        <?= $chat['time'] ?>
                                    </td>
                                    <td class="py-3 text-center">
                                        <a href="support_room.php?id=<?= $chat['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="fas fa-reply me-1"></i> ຕອບແຊັດ
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php if (empty($chats)): ?>
            <div class="text-center py-5">
                <i class="fas fa-comment-slash text-muted mb-3" style="font-size: 48px;"></i>
                <p class="text-muted">ຍັງບໍ່ມີລາຍການແຊັດໃນຂະນະນີ້</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .table-hover tbody tr:hover { background-color: #f8f9fa; transition: 0.2s; }
    .avatar-circle { font-weight: bold; text-transform: uppercase; }
    .table-responsive::-webkit-scrollbar { height: 6px; }
    .table-responsive::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }
    .tag-badge { font-size: 0.75rem; cursor: pointer; transition: all 0.2s; }
    .tag-badge:hover { background-color: #27bc9c !important; color: white !important; }
    .filter-btn.active { background-color: #27bc9c; color: white; border-color: #27bc9c; }
</style>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(document).ready(function() {
    $('.filter-btn').click(function() {
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        const selectedTag = $(this).data('tag');
        if (selectedTag === 'all') {
            $('tbody tr').show();
        } else {
            $('tbody tr').each(function() {
                const rowTags = $(this).find('.tag-badge').map(function() { return $(this).data('tag'); }).get();
                if (rowTags.includes(selectedTag)) { $(this).show(); } else { $(this).hide(); }
            });
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>