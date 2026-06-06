<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// --- Forced Mockup Data for Support Archives ---
$archives = [
    [
        'id' => 101,
        'customer_name' => 'ທ້າວ ບຸນເຮືອງ',
        'last_message' => 'ຂອບໃຈຫຼາຍໆເດີສຳລັບຂໍ້ມູນ',
        'updated_at' => '2026-05-25 16:45:00',
        'agent' => 'Admin1'
    ],
    [
        'id' => 102,
        'customer_name' => 'ນາງ ກິບແກ້ວ',
        'last_message' => 'ໄດ້ຮັບກົມມະທັນແລ້ວ',
        'updated_at' => '2026-05-24 11:20:00',
        'agent' => 'Admin2'
    ],
    [
        'id' => 103,
        'customer_name' => 'ທ້າວ ສັກສິດ',
        'last_message' => 'ໂອນເງິນຮຽບຮ້ອຍແລ້ວ',
        'updated_at' => '2026-05-23 09:10:00',
        'agent' => 'Admin1'
    ],
    [
        'id' => 104,
        'customer_name' => 'ນາງ ມາໄລ',
        'last_message' => 'ປ່ຽນແປງຂໍ້ມູນທະບຽນລົດສຳເລັດ',
        'updated_at' => '2026-05-22 15:30:00',
        'agent' => 'Admin2'
    ],
    [
        'id' => 105,
        'customer_name' => 'ທ້າວ ສົມພອນ',
        'last_message' => 'ສອບຖາມລາຄາປະກັນໄພຊັ້ນ 1',
        'updated_at' => '2026-05-21 10:00:00',
        'agent' => 'Support1'
    ]
];

// Simple Search Filter for Mockup
if ($search !== '') {
    $archives = array_filter($archives, function($item) use ($search) {
        return stripos($item['customer_name'], $search) !== false || stripos($item['last_message'], $search) !== false;
    });
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<style>
    body { background-color: #f4f7f6; }
    .archive-container { background: white; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    .btn-view { background: rgba(39, 188, 156, 0.1); color: #27bc9c; border: none; transition: all 0.2s; }
    .btn-view:hover { background: #27bc9c; color: white; transform: scale(1.05); }
    .bg-soft-secondary { background-color: #f1f5f9; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1" style="color: #27bc9c;"><i class="fas fa-history me-2"></i>ປະຫວັດການສົນທະນາ (Support Archives)</h4>
                    <p class="text-muted small mb-0">ຄົ້ນຫາ ແລະ ກວດສອບແຊັດທີ່ປິດເຄສແລ້ວ </p>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-10">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" name="search" class="form-control bg-light border-0" value="<?= htmlspecialchars($search) ?>" placeholder="ຄົ້ນຫາຊື່ລູກຄ້າ ຫຼື ຂໍ້ຄວາມ...">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100" style="border-radius: 8px;">ຄົ້ນຫາ</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="archive-container">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 px-4 py-3 small fw-bold">ລູກຄ້າ</th>
                                <th class="border-0 py-3 small fw-bold">ຂໍ້ຄວາມຫຼ້າສຸດ</th>
                                <th class="border-0 py-3 small fw-bold text-center">Admin ຜູ້ດູແລ</th>
                                <th class="border-0 py-3 small fw-bold">ວັນທີປິດເຄສ</th>
                                <th class="border-0 px-4 py-3 small fw-bold text-end">ຈັດການ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($archives)): ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted">ບໍ່ພົບປະຫວັດການສົນທະນາ</td></tr>
                            <?php else: ?>
                                <?php foreach($archives as $row): ?>
                                <tr>
                                    <td class="px-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-soft-secondary text-secondary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">
                                                <?= mb_substr($row['customer_name'], 0, 1) ?>
                                            </div>
                                            <div class="fw-bold"><?= htmlspecialchars($row['customer_name']) ?></div>
                                        </div>
                                    </td>
                                    <td class="text-muted small">
                                        <div class="text-truncate" style="max-width: 250px;">
                                            <?= htmlspecialchars($row['last_message']) ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border fw-normal"><?= htmlspecialchars($row['agent']) ?></span>
                                    </td>
                                    <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($row['updated_at'])) ?></td>
                                    <td class="text-end px-4">
                                        <a href="support_room.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-view px-3 rounded-pill">
                                            <i class="fas fa-eye me-1"></i> ເບິ່ງລາຍລະອຽດ
                                        </a>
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

<?php require_once '../includes/footer.php'; ?>