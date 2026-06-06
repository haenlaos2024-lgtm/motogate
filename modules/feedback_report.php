<?php
session_start();
// ตรวจสอบสิทธิ์ (ควรให้เฉพาะ superadmin หรือ admin ดูได้)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page_title = 'ລາຍງານການຕອບແຊັດ - MotoGate';
require_once '../includes/header.php';
require_once '../includes/navbar.php';

// --- ส่วนข้อมูลจำลอง (ในระบบจริงใช้ SQL GROUP BY assigned_to) ---
$report_data = [
    ['name' => 'Admin One', 'total' => 45, 'pending' => 2, 'closed' => 40, 'avg_time' => '5 ນາທີ'],
    ['name' => 'Admin Two', 'total' => 38, 'pending' => 5, 'closed' => 30, 'avg_time' => '12 ນາທີ'],
    ['name' => 'Admin Three', 'total' => 42, 'pending' => 0, 'closed' => 42, 'avg_time' => '3 ນາທີ'],
    ['name' => 'Admin Four', 'total' => 30, 'pending' => 8, 'closed' => 20, 'avg_time' => '15 ນາທີ'],
    ['name' => 'Admin Five', 'total' => 41, 'pending' => 1, 'closed' => 39, 'avg_time' => '6 ນາທີ'],
];

$total_all = array_sum(array_column($report_data, 'total'));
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
                        <i class="fas fa-chart-bar me-2 text-primary"></i>ລາຍງານການຕອບແຊັດ (Feedback Report)
                    </h1>
                    <p class="text-muted">ຕິດຕາມປະສິດທິພາບການເຮັດວຽກຂອງທີມງານ Admin</p>
                </div>
                <button class="btn btn-outline-primary btn-sm rounded-pill" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> ພິມລາຍງານ
                </button>
            </div>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3 text-center" style="border-left: 5px solid #27bc9c;">
                        <div class="text-muted small uppercase fw-bold">ແຊັດທັງໝົດ</div>
                        <div class="h2 fw-bold mb-0"><?= $total_all ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3 text-center" style="border-left: 5px solid #f6ad55;">
                        <div class="text-muted small uppercase fw-bold">ກຳລັງດຳເນີນການ</div>
                        <div class="h2 fw-bold mb-0"><?= array_sum(array_column($report_data, 'pending')) ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-3 text-center" style="border-left: 5px solid #4a5568;">
                        <div class="text-muted small uppercase fw-bold">ປິດເຄສແລ້ວ</div>
                        <div class="h2 fw-bold mb-0"><?= array_sum(array_column($report_data, 'closed')) ?></div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0 fw-bold">ສະຖິຕິລາຍບຸກຄົນ (Round Robin Performance)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">ຊື່ Admin</th>
                                    <th class="text-center">ເຄສທັງໝົດ</th>
                                    <th class="text-center">ຄົງຄ້າງ</th>
                                    <th class="text-center">ສຳເລັດແລ້ວ</th>
                                    <th class="text-center">ຄວາມໄວສະເລ່ຍ</th>
                                    <th class="text-center">ປະສິດທິພາບ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($report_data as $row): 
                                    $percent = ($row['total'] > 0) ? ($row['closed'] / $row['total']) * 100 : 0;
                                ?>
                                <tr>
                                    <td class="ps-4 fw-bold"><?= $row['name'] ?></td>
                                    <td class="text-center"><?= $row['total'] ?></td>
                                    <td class="text-center text-warning fw-bold"><?= $row['pending'] ?></td>
                                    <td class="text-center text-success fw-bold"><?= $row['closed'] ?></td>
                                    <td class="text-center"><?= $row['avg_time'] ?></td>
                                    <td class="text-center" style="width: 200px;">
                                        <div class="progress" style="height: 8px; border-radius: 10px;">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $percent ?>%"></div>
                                        </div>
                                        <small class="text-muted"><?= round($percent, 1) ?>%</small>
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
</div>

<style>
    .card { border-radius: 12px; }
    .progress-bar { background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%) !important; }
    @media print {
        .col-lg-2, .btn, .navbar { display: none !important; }
        .col-lg-10 { width: 100% !important; }
    }
</style>

<?php include '../includes/footer.php'; ?>