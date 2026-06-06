<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

// ກວດສອບການເຊື່ອມຕໍ່ຖານຂໍ້ມູນ ແລະ ຕັ້ງຄ່າເຂດເວລາ
date_default_timezone_set('Asia/Vientiane');

// --- ສ່ວນ Logic ການດຶງຂໍ້ມູນຈາກຖານຂໍ້ມູນ ---
// ໃນທີ່ນີ້ຂ້ອຍໃຊ້ຕົວແປ $search ສົມມຸດຕາມທີ່ເຈົ້າມີໃນ Form
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter_status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';

// SQL Query (ສົມມຸດຊື່ຕາງລາງແມ່ນ road_tax_config)
$sql = "SELECT * FROM road_tax_config WHERE 1=1";
if ($search) {
    $sql .= " AND tax_year LIKE '%$search%'";
}
if ($filter_status) {
    $sql .= " AND status = '$filter_status'";
}
$sql .= " ORDER BY tax_year DESC";

// ສົມມຸດຂໍ້ມູນຕົວຢ່າງກໍລະນີຍັງບໍ່ທັນມີ DB ແທ້
$road_tax_years = [
    [
        'id' => 1, 
        'tax_year' => '2025', 
        'status' => 'active', 
        'price_range' => '50,000 - 450,000 ກີບ',
        'created_at' => '2024-12-01 09:00:00'
    ],
    [
        'id' => 2, 
        'tax_year' => '2024', 
        'status' => 'active', 
        'price_range' => '50,000 - 350,000 ກີບ',
        'created_at' => '2023-12-01 10:30:00'
    ],
    [
        'id' => 3, 
        'tax_year' => '2023', 
        'status' => 'inactive', 
        'price_range' => '40,000 - 300,000 ກີບ',
        'created_at' => '2022-12-01 08:15:00'
    ]
];

// ນັບສະຖິຕິເບື້ອງຕົ້ນ
$total_records = count($road_tax_years);
$active_records = count(array_filter($road_tax_years, function($i) {
    return $i['status'] == 'active';
}));
?>

<style>
    :root { 
        --primary-color: #27bc9c; 
        --secondary-color: #1e9e82;
        --accent-color: #10b981;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --bg-light: #f8fafc;
        --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --card-shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    
    body { 
        background-color: var(--bg-light);
        font-family: 'Noto Sans Lao', sans-serif;
    }
    
    .btn-gradient { 
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); 
        color: white; 
        border: none; 
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(39, 188, 156, 0.3);
    }
    
    .btn-gradient:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 6px 20px rgba(39, 188, 156, 0.4);
        color: white;
    }
    
    .card-stats { 
        border-left: 4px solid var(--primary-color); 
        border-radius: 16px;
        transition: all 0.3s ease;
        background: white;
    }
    
    .card-stats:hover {
        transform: translateY(-4px);
        box-shadow: var(--card-shadow-hover);
    }
    
    .card-stats.active {
        border-left-color: var(--accent-color);
    }
    
    .table-container { 
        background: white; 
        border-radius: 20px; 
        box-shadow: var(--card-shadow);
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    
    .year-badge { 
        width: 55px; 
        height: 55px; 
        background: linear-gradient(135deg, rgba(39, 188, 156, 0.1) 0%, rgba(30, 158, 130, 0.1) 100%);
        color: var(--primary-color);
        display: flex; 
        align-items: center; 
        justify-content: center; 
        border-radius: 14px; 
        font-weight: 700;
        font-size: 1.1rem;
        border: 2px solid rgba(39, 188, 156, 0.2);
    }
    
    .table-hover tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(39, 188, 156, 0.05);
        transform: scale(1.01);
    }
    
    .search-card {
        background: white;
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        border: 1px solid #e2e8f0;
    }
    
    .input-group-text {
        background-color: var(--bg-light);
        border: 1px solid #e2e8f0;
    }
    
    .form-control, .form-select {
        background-color: var(--bg-light);
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    
    .form-control:focus, .form-select:focus {
        background-color: white;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(39, 188, 156, 0.1);
    }
    
    .badge {
        font-weight: 600;
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
    }
    
    .btn-sm {
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        transition: all 0.2s ease;
    }
    
    .btn-sm:hover {
        transform: translateY(-1px);
    }
    
    .page-header {
        background: linear-gradient(135deg, rgba(39, 188, 156, 0.05) 0%, rgba(30, 158, 130, 0.05) 100%);
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid rgba(39, 188, 156, 0.1);
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0 shadow-sm bg-white" style="min-height: 100vh;">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 p-4">
            <div class="container-fluid">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: var(--primary-color);"><i class="fas fa-calendar-check me-2"></i>ຈັດການປີຄ່າທາງອອນລາຍ</h4>
                        <p class="text-muted small mb-0">ກຳນົດປີ ແລະ ແພັກເກັດລາຄາສຳລັບການຂາຍອອນລາຍ</p>
                    </div>
                    <a href="road_tax_add.php" class="btn btn-gradient px-4 py-2" style="border-radius: 10px;">
                        <i class="fas fa-plus-circle me-2"></i>ເພີ່ມປີຄ່າທາງໃໝ່
                    </a>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm card-stats">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="text-muted small mb-1">ປີທັງໝົດໃນລະບົບ</p>
                                        <h4 class="fw-bold mb-0"><?= $total_records ?> ປີ</h4>
                                    </div>
                                    <i class="fas fa-history text-muted opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm card-stats" style="border-left-color: #16a34a;">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="text-muted small mb-1">ກຳລັງເປີດຂາຍ</p>
                                        <h4 class="fw-bold mb-0 text-success"><?= $active_records ?> ປີ</h4>
                                    </div>
                                    <i class="fas fa-shopping-cart text-success opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                    <div class="card-body p-3">
                        <form method="GET" class="row g-2 align-items-center">
                            <div class="col-md-5">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" name="search" class="form-control bg-light border-0" placeholder="ຄົ້ນຫາປີ (ເຊັ່ນ: 2025)..." value="<?= htmlspecialchars($search) ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select name="status" class="form-select bg-light border-0">
                                    <option value="">ສະຖານະການຂາຍທັງໝົດ</option>
                                    <option value="active" <?= $filter_status === 'active' ? 'selected' : '' ?>>ເປີດຂາຍ (Active)</option>
                                    <option value="inactive" <?= $filter_status === 'inactive' ? 'selected' : '' ?>>ປິດຂາຍ (Inactive)</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-dark w-100 py-2" style="border-radius: 8px;">ຄັດກອງຂໍ້ມູນ</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 px-4 py-3 small fw-bold" style="width: 80px;">ລຳດັບ</th>
                                    <th class="border-0 py-3 small fw-bold">ໂລໂກ້</th>
                                    <th class="border-0 py-3 small fw-bold">ລາຍການຄ່າທາງປະຈຳປີ</th>
                                    <th class="border-0 py-3 small fw-bold text-center">ສະຖານະການຂາຍ</th>
                                    <th class="border-0 px-4 py-3 small fw-bold text-end">ຈັດການ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($road_tax_years as $index => $row): ?>
                                <tr>
                                    <td class="px-4 small text-muted"><?= $index + 1 ?></td>
                                    <td class="text-center">
                                        <div class="year-badge">
                                            <?= $row['tax_year'] ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">ຄ່າທາງປະຈຳປີ <?= $row['tax_year'] ?></div>
                                        <div class="small text-muted">ເພີ່ມເມື່ອ: <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <?php if($row['status'] == 'active'): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                                                <i class="fas fa-check-circle me-1"></i> ກຳລັງເປີດຂາຍ
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2 rounded-pill">
                                                <i class="fas fa-times-circle me-1"></i> ປິດການຂາຍ
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end px-4">
                                        <div class="btn-group">
                                            <a href="road_tax_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary border-0 px-3" title="ແກ້ໄຂ">
                                                <i class="fas fa-edit"></i> ແກ້ໄຂ
                                            </a>
                                            <button onclick="confirmDelete(<?= $row['id'] ?>, '<?= $row['tax_year'] ?>')" class="btn btn-sm btn-outline-danger border-0 px-3" title="ລົບ">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <p class="small text-muted">ສະແດງທັງໝົດ <?= $total_records ?> ລາຍການ</p>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, year) {
    if (confirm('ທ່ານຕ້ອງການລົບຂໍ້ມູນຄ່າທາງປີ ' + year + ' ແທ້ຫຼືບໍ່?\nຂໍ້ມູນແພັກເກັດລາຄາທັງໝົດຂອງປີນີ້ຈະຖືກລົບອອກຈາກລະບົບ.')) {
        // ສົ່ງໄປໄຟລ໌ທຳງານການລົບ (ສົມມຸດ)
        window.location.href = 'road_tax_delete.php?id=' + id;
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>