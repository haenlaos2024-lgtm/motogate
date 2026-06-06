<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$error = '';

// --- Forced Mockup Data for Quick Replies ---
$quick_replies = [
    [
        'id' => 1,
        'keyword' => '/hi',
        'title' => 'ຄຳທັກທາຍ',
        'message' => 'ສະບາຍດີ ຍີນດີໃຫ້ບໍລິການ ມີຫຍັງໃຫ້ຊ່ວຍໄດ້?',
        'status' => 'active'
    ],
    [
        'id' => 2,
        'keyword' => '/price',
        'title' => 'ລາຄາປະກັນໄພ',
        'message' => 'ລາຄາປະກັນໄພເລີ່ມຕົ້ນທີ່ 500,000 ກີບ/ປີ ສົນໃຈແບບໃດສອບຖາມໄດ້?',
        'status' => 'active'
    ],
    [
        'id' => 3,
        'keyword' => '/contact',
        'title' => 'ຂໍ້ມູນຕິດຕໍ່',
        'message' => 'ທ່ານສາມາດຕິດຕໍ່ເຮົາໄດ້ທີ່ເບີ 020 5555 5555 ຫຼື ເຂົ້າມາທີ່ສູນບໍລິການໃກ້ບ້ານທ່ານ',
        'status' => 'active'
    ],
    [
        'id' => 4,
        'keyword' => '/bank',
        'title' => 'ເລກບັນຊີຊຳລະ',
        'message' => 'ທະນາຄານ BCEL: 160-12-00-XXXXXX-001 ຊື່ບັນຊີ: MOTOGATE CO.,LTD',
        'status' => 'active'
    ]
];

// Handle CRUD Actions (Disabled in Mockup Mode but keep for UI logic)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = " ຈຳລອງການດຳເນີນການ (ບໍ່ມີການບັນທຶກຂໍ້ມູນໃນຖານຂໍ້ມູນ)";
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<style>
    :root { --primary-color: #27bc9c; --secondary-color: #1e9e82; }
    body { background-color: #f4f7f6; }
    .btn-gradient { background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; border: none; transition: all 0.3s; }
    .btn-gradient:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(39, 188, 156, 0.3); color: white; }
    .card { border-radius: 16px; border: none; }
    .table-container { background: white; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    .keyword-badge { background: rgba(39, 188, 156, 0.1); color: var(--primary-color); padding: 4px 12px; border-radius: 20px; font-family: monospace; font-weight: 600; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <div class="container-fluid">
                

                <?php if ($message): ?>
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert" style="border-radius: 12px;">
                        <i class="fas fa-check-circle me-2"></i> <?= $message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: var(--primary-color);"><i class="fas fa-reply me-2"></i>ຂໍ້ຄວາມຕອບກັບດ່ວນ</h4>
                        <p class="text-muted small mb-0">ຈັດການຂໍ້ຄວາມທີ່ໃຊ້ດຸໆ ສຳລັບການຕອບແຊັດ</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-gradient px-4" data-bs-toggle="modal" data-bs-target="#replyModal" onclick="openAddModal()" style="border-radius: 10px;">
                            <i class="fas fa-plus-circle me-2"></i>ເພີ່ມຂໍ້ຄວາມ
                        </button>
                    </div>
                </div>

                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 px-4 py-3 small fw-bold">ລຳດັບ</th>
                                    <th class="border-0 py-3 small fw-bold">Keyword</th>
                                    <th class="border-0 py-3 small fw-bold">ຫົວຂໍ້</th>
                                    <th class="border-0 py-3 small fw-bold">ຂໍ້ຄວາມ</th>
                                    <th class="border-0 py-3 small fw-bold text-center">ສະຖານະ</th>
                                    <th class="border-0 px-4 py-3 small fw-bold text-end">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($quick_replies)): ?>
                                    <tr><td colspan="6" class="text-center py-5 text-muted">ບໍ່ມີຂໍ້ມູນຂໍ້ຄວາມຕອບກັບ</td></tr>
                                <?php else: ?>
                                    <?php foreach($quick_replies as $index => $row): ?>
                                    <tr>
                                        <td class="px-4 small text-muted"><?= $index + 1 ?></td>
                                        <td><span class="keyword-badge"><?= htmlspecialchars($row['keyword']) ?></span></td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($row['title']) ?></td>
                                        <td class="text-muted small" style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= htmlspecialchars($row['message']) ?></td>
                                        <td class="text-center">
                                            <?php if($row['status'] == 'active'): ?>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">ເປີດໃຊ້</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2 rounded-pill">ປິດໃຊ້</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end px-4">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-outline-primary border-0 px-3" onclick='editReply(<?= json_encode($row) ?>)' title="ແກ້ໄຂ">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger border-0 px-3" onclick="alert('Mockup Mode: การลบถูกจำลองไว้เท่านั้น')" title="ລົບ">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="replyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 16px;">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="modalTitle">ເພີ່ມຂໍ້ຄວາມຕອບກັບດ่วน</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="replyForm" method="POST" onsubmit="event.preventDefault(); alert('Mockup Mode: บันทึกสำเร็จ (จำลอง)'); bootstrap.Modal.getInstance(document.getElementById('replyModal')).hide();">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Keyword (ເຊັ່ນ /price)</label>
                        <input type="text" id="keyword" class="form-control bg-light border-0 py-2" placeholder="/keyword" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ຫົວຂໍ້</label>
                        <input type="text" id="title" class="form-control bg-light border-0 py-2" placeholder="ລະບຸຫົວຂໍ້..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ຂໍ້ຄວາມ</label>
                        <textarea id="message" class="form-control bg-light border-0" rows="4" placeholder="ລະບຸຂໍ້ຄວາມຕອບກັບ..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ສະຖານະ</label>
                        <select id="status" class="form-select bg-light border-0">
                            <option value="active">ເປີດໃຊ້</option>
                            <option value="inactive">ປິດໃຊ້</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">ຍົກເລີກ</button>
                <button type="submit" form="replyForm" class="btn btn-gradient px-4">ບັນທຶກ</button>
            </div>
        </div>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('modalTitle').innerText = 'ເພີ່ມຂໍ້ຄວາມຕອບກັບດ่วน';
    document.getElementById('replyForm').reset();
}

function editReply(data) {
    document.getElementById('modalTitle').innerText = 'ແກ້ໄຂຂໍ້ຄວາມຕອບກັບດ่วน';
    document.getElementById('keyword').value = data.keyword;
    document.getElementById('title').value = data.title;
    document.getElementById('message').value = data.message;
    document.getElementById('status').value = data.status;
    new bootstrap.Modal(document.getElementById('replyModal')).show();
}
</script>

<?php require_once '../includes/footer.php'; ?>