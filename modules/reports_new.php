<?php
date_default_timezone_set('Asia/Vientiane');
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../config/db.php';

$page_title = 'Detailed Accounting Hub - MotoGate';

// ============================================
// HELPER FUNCTIONS FOR VALIDATION
// ============================================

/**
 * Validate and sanitize date input
 * @param string $date The date to validate
 * @param string $default Default date if invalid
 * @return string Validated date in Y-m-d format
 */
function validateDate($date, $default = '') {
    if (empty($date)) {
        return $default ?: date('Y-m-01');
    }
    
    // Check if date matches Y-m-d format
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return $default ?: date('Y-m-01');
    }
    
    // Validate date is a real date
    $dateObj = DateTime::createFromFormat('Y-m-d', $date);
    if ($dateObj && $dateObj->format('Y-m-d') === $date) {
        return $date;
    }
    
    return $default ?: date('Y-m-01');
}

/**
 * Sanitize select input
 * @param string $input The input to sanitize
 * @param array $validOptions Valid options
 * @param string $default Default value
 * @return string Sanitized input
 */
function sanitizeSelect($input, $validOptions, $default = 'All') {
    if (in_array($input, $validOptions, true)) {
        return $input;
    }
    return $default;
}

/**
 * Escape HTML for safe output
 * @param string $text Text to escape
 * @return string Escaped text
 */
function safeOutput($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// ============================================
// DATA AGGREGATION (High-Detail Version)
// ============================================

// 1. Insurance Data (Expanded)
$insurance_sales = [
    ['date' => '2026-05-10', 'type' => 'Insurance', 'ref' => 'POL-2026-001', 'customer' => 'ສົມສີ ວົງສາລະວົງ', 'amount' => 2500000, 'tax' => 250000, 'net' => 2250000, 'plate' => 'ກຂ 1234', 'payment' => 'BCEL One', 'admin' => 'Admin01', 'status' => 'Completed', 'transaction_type' => 'income', 'payment_status' => 'paid', 'project' => 'ບໍລິສັດ ລາວ-ຫວຽດ', 'reconciled' => true],
    ['date' => '2026-05-11', 'type' => 'Insurance', 'ref' => 'POL-2026-002', 'customer' => 'ບຸນທຸງ ສິນຸດ', 'amount' => 3200000, 'tax' => 320000, 'net' => 2880000, 'plate' => 'ກຊ 5678', 'payment' => 'Cash', 'admin' => 'Admin02', 'status' => 'Completed', 'transaction_type' => 'income', 'payment_status' => 'paid', 'project' => 'ບໍລິສັດ ລາວ-ຫວຽດ', 'reconciled' => true],
    ['date' => '2026-05-12', 'type' => 'Insurance', 'ref' => 'POL-2026-003', 'customer' => 'ຄຳສີ ພົມມະນີ', 'amount' => 1800000, 'tax' => 180000, 'net' => 1620000, 'plate' => 'ກນ 9999', 'payment' => 'Transfer', 'admin' => 'Admin01', 'status' => 'Pending', 'transaction_type' => 'income', 'payment_status' => 'pending', 'project' => 'Allianz Laos', 'reconciled' => true],
];

// 2. Road Tax Data (Expanded) - FIX: Set reconciled consistently
$road_tax_sales = [
    ['date' => '2026-05-10', 'type' => 'Road Tax', 'ref' => 'RT-2026-00123', 'customer' => 'ສອນໄຊ ສຸກກະທຳ', 'amount' => 50000, 'tax' => 0, 'net' => 50000, 'plate' => 'ກນ 1234', 'payment' => 'BCEL One', 'admin' => 'Admin01', 'status' => 'Completed', 'transaction_type' => 'income', 'payment_status' => 'paid', 'project' => 'ກະຊວງຄົນສະໝັດ', 'reconciled' => true],
    ['date' => '2026-05-11', 'type' => 'Road Tax', 'ref' => 'RT-2026-00456', 'customer' => 'ພອນສະຫວັນ', 'amount' => 150000, 'tax' => 0, 'net' => 150000, 'plate' => 'ກຊ 8888', 'payment' => 'Transfer', 'admin' => 'Admin03', 'status' => 'Completed', 'transaction_type' => 'income', 'payment_status' => 'paid', 'project' => 'ກະຊວງຄົນສະໝັດ', 'reconciled' => true],
];

// 3. Inspection Data (Expanded)
$inspection_sales = [
    ['date' => '2026-05-10', 'type' => 'Inspection', 'ref' => 'INS-2026-001', 'customer' => 'ສົມສີ ວົງສາລະວົງ', 'amount' => 150000, 'tax' => 15000, 'net' => 135000, 'plate' => 'ກນ 1234', 'payment' => 'BCEL One', 'admin' => 'Admin01', 'status' => 'Completed', 'transaction_type' => 'income', 'payment_status' => 'paid', 'project' => 'ສູນກວດກາ ວຽງຈັນ', 'reconciled' => true],
];

// 4. Vehicle Fees (Expanded)
$vehicle_fees = [
    ['date' => '2026-05-10', 'type' => 'Vehicle Fee', 'ref' => 'VF-2026-098', 'customer' => 'ສົມສີ ວົງສາລະວົງ', 'amount' => 85000, 'tax' => 0, 'net' => 85000, 'plate' => 'ກນ 1234', 'payment' => 'BCEL One', 'admin' => 'Admin01', 'status' => 'Completed', 'transaction_type' => 'income', 'payment_status' => 'paid', 'project' => 'ກະຊວງຄົນສະໝັດ', 'reconciled' => true],
];

// 5. Expenses (New)
$expenses = [
    ['date' => '2026-05-10', 'type' => 'Office Expense', 'ref' => 'EXP-2026-001', 'customer' => 'ຊື້ອຸປະກອນ', 'amount' => -500000, 'tax' => 0, 'net' => -500000, 'plate' => '-', 'payment' => 'Cash', 'admin' => 'Admin01', 'status' => 'Completed', 'transaction_type' => 'expense', 'payment_status' => 'paid', 'project' => 'ສຳນັກງານ', 'reconciled' => true],
    ['date' => '2026-05-11', 'type' => 'Utility Bill', 'ref' => 'EXP-2026-002', 'customer' => 'ຄ່າໄຟຟ້າ', 'amount' => -350000, 'tax' => 0, 'net' => -350000, 'plate' => '-', 'payment' => 'Transfer', 'admin' => 'Admin02', 'status' => 'Completed', 'transaction_type' => 'expense', 'payment_status' => 'paid', 'project' => 'ສຳນັກງານ', 'reconciled' => true],
];

// Merge all for Master Table
$master_data = array_merge($insurance_sales, $road_tax_sales, $inspection_sales, $vehicle_fees, $expenses);
usort($master_data, function($a, $b) { return strtotime($b['date']) - strtotime($a['date']); });

// ============================================
// INPUT VALIDATION & SANITIZATION
// ============================================

$valid_categories = ['All', 'Insurance', 'Road Tax', 'Inspection', 'Vehicle Fee', 'Office Expense', 'Utility Bill'];
$valid_payments = ['All', 'BCEL One', 'Cash', 'Transfer'];
$valid_trans_types = ['All', 'income', 'expense'];
$valid_pay_status = ['All', 'paid', 'pending'];
$valid_projects = ['All', 'ບໍລິສັດ ລາວ-ຫວຽດ', 'Allianz Laos', 'ກະຊວງຄົນສະໝັດ', 'ສູນກວດກາ ວຽງຈັນ', 'ສຳນັກງານ'];
$valid_presets = ['', 'today', 'yesterday', 'last7days', 'last30days', 'thismonth', 'lastmonth', 'thisyear', 'custom'];

// Filter Inputs with Validation
$f_start = validateDate(isset($_GET['start']) ? $_GET['start'] : '', date('Y-m-01'));
$f_end = validateDate(isset($_GET['end']) ? $_GET['end'] : '', date('Y-m-t'));
$f_cat = sanitizeSelect(isset($_GET['category']) ? $_GET['category'] : 'All', $valid_categories, 'All');
$f_pay = sanitizeSelect(isset($_GET['payment']) ? $_GET['payment'] : 'All', $valid_payments, 'All');
$f_preset = sanitizeSelect(isset($_GET['preset']) ? $_GET['preset'] : '', $valid_presets, '');
$f_trans_type = sanitizeSelect(isset($_GET['transaction_type']) ? $_GET['transaction_type'] : 'All', $valid_trans_types, 'All');
$f_pay_status = sanitizeSelect(isset($_GET['payment_status']) ? $_GET['payment_status'] : 'All', $valid_pay_status, 'All');
$f_project = sanitizeSelect(isset($_GET['project']) ? $_GET['project'] : 'All', $valid_projects, 'All');
// Apply Filters
$filtered_data = array_filter($master_data, function($row) use ($f_start, $f_end, $f_cat, $f_pay, $f_trans_type, $f_pay_status, $f_project) {
    $date_match = ($row['date'] >= $f_start && $row['date'] <= $f_end);
    $cat_match = ($f_cat === 'All' || $row['type'] === $f_cat);
    $pay_match = ($f_pay === 'All' || $row['payment'] === $f_pay);
    $trans_match = ($f_trans_type === 'All' || $row['transaction_type'] === $f_trans_type);
    $status_match = ($f_pay_status === 'All' || $row['payment_status'] === $f_pay_status);
    $project_match = ($f_project === 'All' || $row['project'] === $f_project);
    return $date_match && $cat_match && $pay_match && $trans_match && $status_match && $project_match;
});

// Re-index array after filtering
$filtered_data = array_values($filtered_data);

// Summary of Filtered Data
$total_gross = array_sum(array_column($filtered_data, 'amount'));
$total_tax = array_sum(array_column($filtered_data, 'tax'));
$total_net = array_sum(array_column($filtered_data, 'net'));

// Separate income and expense
$income_data = array_filter($filtered_data, function($row) { return $row['transaction_type'] === 'income'; });
$expense_data = array_filter($filtered_data, function($row) { return $row['transaction_type'] === 'expense'; });

$total_income = array_sum(array_column($income_data, 'amount'));
$total_expense = abs(array_sum(array_column($expense_data, 'amount')));
$net_profit = $total_income - $total_expense;

// Chart Data - Income vs Expense by Category
$category_mapping = [
    'Insurance' => 'ປະກັນໄພ',
    'Road Tax' => 'ຄ່າທາງ',
    'Inspection' => 'ກວດສະພາບ',
    'Vehicle Fee' => 'ຄ່າທຳນຽມລົດ',
    'Office Expense' => 'ຄ່າໃຊ້ຈ່າຍຫ້ອງການ',
    'Utility Bill' => 'ຄ່າໄຟຟ້າ-ນ້ຳ'
];

$payment_mapping = [
    'BCEL One' => 'BCEL One',
    'Cash' => 'ເງິນສົດ',
    'Transfer' => 'ໂອນເງິນ',
    'All' => 'ທັງໝົດ'
];

$category_income = [];
$category_expense = [];
foreach($filtered_data as $row) {
    $lao_type = isset($category_mapping[$row['type']]) ? $category_mapping[$row['type']] : $row['type'];
    if($row['transaction_type'] === 'income') {
        if(!isset($category_income[$lao_type])) $category_income[$lao_type] = 0;
        $category_income[$lao_type] += $row['amount'];
    } else {
        if(!isset($category_expense[$lao_type])) $category_expense[$lao_type] = 0;
        $category_expense[$lao_type] += abs($row['amount']);
    }
}

// Chart Data - Payment Method Distribution
$payment_methods = [];
foreach($filtered_data as $row) {
    $lao_payment = isset($payment_mapping[$row['payment']]) ? $payment_mapping[$row['payment']] : $row['payment'];
    if(!isset($payment_methods[$lao_payment])) $payment_methods[$lao_payment] = 0;
    $payment_methods[$lao_payment] += abs($row['amount']);
}
?>

<style>
    :root { --primary-color: #27bc9c; --bg-light: #f4f7f6; }
    body { background-color: var(--bg-light); font-family: 'Noto Sans Lao', sans-serif; }
    .hub-container { padding: 2rem; }
    
    .filter-panel { background: white; border-radius: 15px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .accounting-card { background: white; border: none; border-radius: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }
    
    .table-modern thead th { background: #f8fafc; color: #4a5568; font-weight: 700; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.05em; border: none; padding: 12px; }
    .table-modern tbody td { padding: 12px; vertical-align: middle; border-bottom: 1px solid #edf2f7; font-size: 0.85rem; }
    
    .subtotal-row { background: #f8fafc; font-weight: 800; }
    
    /* Smart Filters */
    .smart-filters {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }
    .smart-filter-btn {
        padding: 6px 14px;
        border: 1px solid #e2e8f0;
        background: white;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        transition: all 0.2s;
        cursor: pointer;
    }
    .smart-filter-btn:hover {
        background: #f1f5f9;
        color: #27bc9c;
        border-color: #27bc9c;
    }
    .smart-filter-btn.active {
        background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%);
        color: white;
        border-color: transparent;
    }
    .filter-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: #ef4444;
        color: white;
        font-size: 0.65rem;
        padding: 2px 6px;
        border-radius: 10px;
        font-weight: 700;
    }
    
    .sortable { cursor: pointer; }
    .sortable:hover { background: #f1f5f9; }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-2 d-none d-lg-block p-0 bg-white shadow-sm" style="min-height: 100vh;">
            <?php include '../includes/sidebar.php'; ?>
        </div>
        
        <div class="col-lg-10 hub-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Detailed Accounting Hub</h2>
                    <p class="text-muted small">ລາຍງານການເງິນລະອຽດ - ຕາຕະລາງແຍກພາສີ, ວິທີຊຳລະ ແລະ ຜູ້ຮັບຜິດຊອບ</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-dark rounded-3" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>Print Report
                    </button>
                    <button class="btn btn-success text-white rounded-3 shadow-sm" onclick="exportDetailedCSV()">
                        <i class="fas fa-file-excel me-2"></i>Export Detailed CSV
                    </button>
                </div>
            </div>

            <div class="filter-panel">
                <div class="smart-filters">
                    <button type="button" class="smart-filter-btn <?= $f_preset === 'today' ? 'active' : '' ?>" onclick="applySmartFilter('today', event)">
                        <i class="fas fa-calendar-day me-1"></i>ມື້ນີ້
                    </button>
                    <button type="button" class="smart-filter-btn <?= $f_preset === 'yesterday' ? 'active' : '' ?>" onclick="applySmartFilter('yesterday', event)">
                        <i class="fas fa-calendar-minus me-1"></i>ມື້ວານ
                    </button>
                    <button type="button" class="smart-filter-btn <?= $f_preset === 'last7days' ? 'active' : '' ?>" onclick="applySmartFilter('last7days', event)">
                        <i class="fas fa-calendar-week me-1"></i>7 ມື້ລ່າສຸດ
                    </button>
                    <button type="button" class="smart-filter-btn <?= $f_preset === 'last30days' ? 'active' : '' ?>" onclick="applySmartFilter('last30days', event)">
                        <i class="fas fa-calendar-alt me-1"></i>30 ມື້ລ່າສຸດ
                    </button>
                    <button type="button" class="smart-filter-btn <?= $f_preset === 'thismonth' ? 'active' : '' ?>" onclick="applySmartFilter('thismonth', event)">
                        <i class="fas fa-calendar me-1"></i>ເດືອນນີ້
                    </button>
                    <button type="button" class="smart-filter-btn <?= $f_preset === 'lastmonth' ? 'active' : '' ?>" onclick="applySmartFilter('lastmonth', event)">
                        <i class="fas fa-calendar-check me-1"></i>ເດືອນທີ່ແລ້ວ
                    </button>
                    <button type="button" class="smart-filter-btn <?= $f_preset === 'thisyear' ? 'active' : '' ?>" onclick="applySmartFilter('thisyear', event)">
                        <i class="fas fa-calendar-year me-1"></i>ປີນີ້
                    </button>
                    <button type="button" class="smart-filter-btn <?= $f_preset === 'custom' ? 'active' : '' ?>" onclick="applySmartFilter('custom', event)">
                        <i class="fas fa-sliders-h me-1"></i>ກຳນົດເອງ
                    </button>
                </div>

                <form method="GET" class="row g-3" id="filterForm">
                    <input type="hidden" name="preset" id="presetInput" value="<?= safeOutput($f_preset) ?>">
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">ຈາກວັນທີ</label>
                        <input type="date" name="start" id="startDate" class="form-control form-control-sm" value="<?= safeOutput($f_start) ?>" <?= $f_preset !== 'custom' ? 'readonly' : '' ?>>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">ຫາວັນທີ</label>
                        <input type="date" name="end" id="endDate" class="form-control form-control-sm" value="<?= safeOutput($f_end) ?>" <?= $f_preset !== 'custom' ? 'readonly' : '' ?>>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">ປະເພດບໍລິການ</label>
                        <select name="category" class="form-select form-select-sm">
                            <option value="All" <?= $f_cat === 'All' ? 'selected' : '' ?>>ທັງໝົດ</option>
                            <option value="Insurance" <?= $f_cat === 'Insurance' ? 'selected' : '' ?>>Insurance</option>
                            <option value="Road Tax" <?= $f_cat === 'Road Tax' ? 'selected' : '' ?>>Road Tax</option>
                            <option value="Inspection" <?= $f_cat === 'Inspection' ? 'selected' : '' ?>>Inspection</option>
                            <option value="Vehicle Fee" <?= $f_cat === 'Vehicle Fee' ? 'selected' : '' ?>>Vehicle Fee</option>
                            <option value="Office Expense" <?= $f_cat === 'Office Expense' ? 'selected' : '' ?>>ຄ່າໃຊ້ຈ່າຍ</option>
                            <option value="Utility Bill" <?= $f_cat === 'Utility Bill' ? 'selected' : '' ?>>ຄ່າໄຟຟ້າ</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">ວິທີຊຳລະເງິນ</label>
                        <select name="payment" class="form-select form-select-sm">
                            <option value="All" <?= $f_pay === 'All' ? 'selected' : '' ?>>ທັງໝົດ</option>
                            <option value="BCEL One" <?= $f_pay === 'BCEL One' ? 'selected' : '' ?>>BCEL One</option>
                            <option value="Cash" <?= $f_pay === 'Cash' ? 'selected' : '' ?>>Cash</option>
                            <option value="Transfer" <?= $f_pay === 'Transfer' ? 'selected' : '' ?>>Transfer</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">ປະເພດທຸລະກຳ</label>
                        <select name="transaction_type" class="form-select form-select-sm">
                            <option value="All" <?= $f_trans_type === 'All' ? 'selected' : '' ?>>ທັງໝົດ</option>
                            <option value="income" <?= $f_trans_type === 'income' ? 'selected' : '' ?>>ລາຍຮັບ</option>
                            <option value="expense" <?= $f_trans_type === 'expense' ? 'selected' : '' ?>>ລາຍຈ່າຍ</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">ສະຖານະການຊຳລະ</label>
                        <select name="payment_status" class="form-select form-select-sm">
                            <option value="All" <?= $f_pay_status === 'All' ? 'selected' : '' ?>>ທັງໝົດ</option>
                            <option value="paid" <?= $f_pay_status === 'paid' ? 'selected' : '' ?>>ຈ່າຍແລ້ວ</option>
                            <option value="pending" <?= $f_pay_status === 'pending' ? 'selected' : '' ?>>ຄ້າງຈ່າຍ</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">ຜະແໜັງ/ໂຄງການ</label>
                        <select name="project" class="form-select form-select-sm">
                            <option value="All" <?= $f_project === 'All' ? 'selected' : '' ?>>ທັງໝົດ</option>
                            <option value="ບໍລິສັດ ລາວ-ຫວຽດ" <?= $f_project === 'ບໍລິສັດ ລາວ-ຫວຽດ' ? 'selected' : '' ?>>ບໍລິສັດ ລາວ-ຫວຽດ</option>
                            <option value="Allianz Laos" <?= $f_project === 'Allianz Laos' ? 'selected' : '' ?>>Allianz Laos</option>
                            <option value="ກະຊວງຄົນສະໝັດ" <?= $f_project === 'ກະຊວງຄົນສະໝັດ' ? 'selected' : '' ?>>ກະຊວງຄົນສະໝັດ</option>
                            <option value="ສູນກວດກາ ວຽງຈັນ" <?= $f_project === 'ສູນກວດກາ ວຽງຈັນ' ? 'selected' : '' ?>>ສູນກວດກາ ວຽງຈັນ</option>
                            <option value="ສຳນັກງານ" <?= $f_project === 'ສຳນັກງານ' ? 'selected' : '' ?>>ສຳນັກງານ</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-sm w-100"><i class="fas fa-filter me-2"></i>Apply Filters</button>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="reports_accounting.php" class="btn btn-light btn-sm w-100">Reset</a>
                    </div>
                </form>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="accounting-card p-4 border-bottom border-success border-5">
                        <div class="d-flex justify-content-between">
                            <small class="text-muted fw-bold">ລາຍຮັບທັງໝົດ</small>
                            <i class="fas fa-arrow-up text-success"></i>
                        </div>
                        <h3 class="fw-bold text-success mt-1"><?= number_format($total_income) ?> ₭</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="accounting-card p-4 border-bottom border-danger border-5">
                        <div class="d-flex justify-content-between">
                            <small class="text-muted fw-bold">ລາຍຈ່າຍທັງໝົດ</small>
                            <i class="fas fa-arrow-down text-danger"></i>
                        </div>
                        <h3 class="fw-bold text-danger mt-1"><?= number_format($total_expense) ?> ₭</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="accounting-card p-4 border-bottom border-primary border-5">
                        <div class="d-flex justify-content-between">
                            <small class="text-muted fw-bold">ກຳໄລສຸດທິ</small>
                            <i class="fas fa-chart-line text-primary"></i>
                        </div>
                        <h3 class="fw-bold text-primary mt-1"><?= number_format($net_profit) ?> ₭</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="accounting-card p-4 border-bottom border-warning border-5">
                        <div class="d-flex justify-content-between">
                            <small class="text-muted fw-bold">ພາສີ (VAT)</small>
                            <i class="fas fa-receipt text-warning"></i>
                        </div>
                        <h3 class="fw-bold text-warning mt-1"><?= number_format($total_tax) ?> ₭</h3>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="accounting-card p-4">
                        <h6 class="fw-bold mb-3"><i class="fas fa-chart-pie me-2 text-primary"></i>ລາຍຮັບຕາມປະເພດ</h6>
                        <canvas id="incomeChart" height="250"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="accounting-card p-4">
                        <h6 class="fw-bold mb-3"><i class="fas fa-chart-bar me-2 text-danger"></i>ວິທີຊຳລະເງິນ</h6>
                        <canvas id="paymentChart" height="250"></canvas>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="searchInput" class="form-control border-start-0" placeholder="ຄົ້ນຫາຕາມຊື່ລູກຄ້າ, Ref ID, ຫຼື ເລກທະບຽນ..." onkeyup="searchTable()">
                    </div>
                </div>
            </div>

            <div class="accounting-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-modern mb-0">
                        <thead>
                            <tr>
                                <th class="sortable" onclick="sortTable(0)">Date <i class="fas fa-sort text-muted small"></i></th>
                                <th class="sortable" onclick="sortTable(1)">Ref ID <i class="fas fa-sort text-muted small"></i></th>
                                <th>Type</th>
                                <th>Category</th>
                                <th>Customer / Plate</th>
                                <th>Project</th>
                                <th>Status</th>
                                <th>Reconciled</th>
                                <th>Method</th>
                                <th>Admin</th>
                                <th class="sortable text-end" onclick="sortTable(10)">Gross <i class="fas fa-sort text-muted small"></i></th>
                                <th class="text-end">Tax</th>
                                <th class="sortable text-end" onclick="sortTable(12)">Net <i class="fas fa-sort text-muted small"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($filtered_data as $row): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($row['date'])) ?></td>
                                <td class="fw-bold"><?= safeOutput($row['ref']) ?></td>
                                <td>
                                    <?php if($row['transaction_type'] === 'income'): ?>
                                        <span class="badge bg-success small">ລາຍຮັບ</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger small">ລາຍຈ່າຍ</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border small"><?= safeOutput($row['type']) ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= safeOutput($row['customer']) ?></div>
                                    <div class="small text-muted"><?= safeOutput($row['plate']) ?></div>
                                </td>
                                <td>
                                    <span class="small text-primary"><?= safeOutput($row['project']) ?></span>
                                </td>
                                <td>
                                    <?php if($row['payment_status'] === 'paid'): ?>
                                        <span class="badge bg-success small">ຈ່າຍແລ້ວ</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning small">ຄ້າງຈ່າຍ</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if(isset($row['reconciled']) && $row['reconciled']): ?>
                                        <span class="badge bg-info small"><i class="fas fa-check me-1"></i>ສຳເລັດ</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary small"><i class="fas fa-clock me-1"></i>ລໍຖ້າ</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="small"><i class="fas fa-money-check-alt me-1 text-muted"></i><?= safeOutput($row['payment']) ?></span>
                                </td>
                                <td><span class="small"><?= safeOutput($row['admin']) ?></span></td>
                                <td class="text-end fw-bold <?= $row['transaction_type'] === 'expense' ? 'text-danger' : '' ?>"><?= number_format(abs($row['amount'])) ?></td>
                                <td class="text-end text-danger"><?= number_format($row['tax']) ?></td>
                                <td class="text-end fw-bold <?= $row['transaction_type'] === 'expense' ? 'text-danger' : 'text-success' ?>"><?= number_format(abs($row['net'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
// ============================================
// CHART.JS INITIALIZATION
// ============================================

// Initialize Income Chart
const incomeCtx = document.getElementById('incomeChart');
if (incomeCtx) {
    const incomeLabels = <?= json_encode(array_keys($category_income), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
    const incomeData = <?= json_encode(array_values($category_income), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    
    new Chart(incomeCtx, {
        type: 'doughnut',
        data: {
            labels: incomeLabels,
            datasets: [{
                data: incomeData,
                backgroundColor: ['#27bc9c', '#10b981', '#059669', '#047857']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });
}

// Initialize Payment Chart
const paymentCtx = document.getElementById('paymentChart');
if (paymentCtx) {
    const paymentLabels = <?= json_encode(array_keys($payment_methods), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
    const paymentData = <?= json_encode(array_values($payment_methods), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    
    new Chart(paymentCtx, {
        type: 'bar',
        data: {
            labels: paymentLabels,
            datasets: [{
                label: 'Amount',
                data: paymentData,
                backgroundColor: ['#ef4444', '#f97316', '#eab308', '#84cc16']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
}

// ============================================
// TABLE STATE MANAGEMENT
// ============================================

const tableState = {
    filteredRows: [],
    sortColumn: -1,
    sortDirection: 'asc'
};

function initializeTableState() {
    const tbody = document.querySelector('table tbody');
    if (tbody) {
        tableState.filteredRows = Array.from(tbody.querySelectorAll('tr'));
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initializeTableState();
    loadSavedPresets();
});

// ============================================
// SEARCH & FILTER FUNCTIONS
// ============================================

function searchTable() {
    const input = document.getElementById('searchInput');
    if (!input) return;
    
    const filter = input.value.toUpperCase();
    const tbody = document.querySelector('table tbody');
    if (!tbody) return;
    
    const rows = Array.from(tbody.querySelectorAll('tr'));
    tableState.filteredRows = [];
    
    rows.forEach(row => {
        const text = row.textContent.toUpperCase();
        if (text.includes(filter)) {
            row.style.display = '';
            tableState.filteredRows.push(row);
        } else {
            row.style.display = 'none';
        }
    });
}

function sortTable(columnIndex) {
    const tbody = document.querySelector('table tbody');
    if (!tbody) return;
    
    tableState.sortColumn = columnIndex === tableState.sortColumn ? columnIndex : columnIndex;
    tableState.sortDirection = tableState.sortDirection === 'asc' ? 'desc' : 'asc';
    
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        const aVal = a.cells[columnIndex].textContent.trim();
        const bVal = b.cells[columnIndex].textContent.trim();
        
        const aNum = parseFloat(aVal.replace(/,/g, '').replace(/[^0-9.-]/g, ''));
        const bNum = parseFloat(bVal.replace(/,/g, '').replace(/[^0-9.-]/g, ''));
        
        let comparison = 0;
        if (!isNaN(aNum) && !isNaN(bNum)) {
            comparison = aNum - bNum;
        } else {
            comparison = aVal.localeCompare(bVal);
        }
        
        return tableState.sortDirection === 'asc' ? comparison : -comparison;
    });
    
    rows.forEach(row => tbody.appendChild(row));
    tableState.filteredRows = rows;
}

// ============================================
// FILTER & PRESET LOGIC
// ============================================

function applySmartFilter(preset, event) {
    const today = new Date();
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');
    const presetInput = document.getElementById('presetInput');
    
    if (!startDate || !endDate || !presetInput) return;
    
    let start, end;
    
    switch(preset) {
        case 'today': 
            start = end = today; 
            break;
        case 'yesterday': 
            start = new Date(today); 
            start.setDate(today.getDate() - 1); 
            end = start; 
            break;
        case 'last7days': 
            end = today; 
            start = new Date(today); 
            start.setDate(today.getDate() - 6); 
            break;
        case 'last30days': 
            end = today; 
            start = new Date(today); 
            start.setDate(today.getDate() - 29); 
            break;
        case 'thismonth': 
            start = new Date(today.getFullYear(), today.getMonth(), 1); 
            end = new Date(today.getFullYear(), today.getMonth() + 1, 0); 
            break;
        case 'lastmonth': 
            start = new Date(today.getFullYear(), today.getMonth() - 1, 1); 
            end = new Date(today.getFullYear(), today.getMonth(), 0); 
            break;
        case 'thisyear': 
            // FIX: Correct date calculation for end of year
            start = new Date(today.getFullYear(), 0, 1); 
            end = new Date(today.getFullYear() + 1, 0, 0); 
            break;
        case 'custom':
            startDate.removeAttribute('readonly'); 
            endDate.removeAttribute('readonly'); 
            startDate.focus(); 
            return;
    }
    
    if (start && end) {
        startDate.value = formatDate(start);
        endDate.value = formatDate(end);
        startDate.setAttribute('readonly', 'readonly');
        endDate.setAttribute('readonly', 'readonly');
    }
    
    presetInput.value = preset;
    
    if (event) {
        document.querySelectorAll('.smart-filter-btn').forEach(btn => btn.classList.remove('active'));
        event.currentTarget.classList.add('active');
    }
    
    const form = document.getElementById('filterForm');
    if (form) form.submit();
}

function formatDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function saveFilterPreset() {
    const name = prompt('ປ້ອນຊື່ການຕັ້ງຄ່າ:');
    if (!name) return;
    
    const preset = {
        name: name.substring(0, 100), // Limit name length for security
        start: document.getElementById('startDate').value,
        end: document.getElementById('endDate').value,
        category: document.querySelector('[name="category"]').value,
        payment: document.querySelector('[name="payment"]').value,
        transaction_type: document.querySelector('[name="transaction_type"]').value,
        payment_status: document.querySelector('[name="payment_status"]').value,
        project: document.querySelector('[name="project"]').value
    };
    
    let presets = JSON.parse(localStorage.getItem('filterPresets') || '[]');
    presets.push(preset);
    localStorage.setItem('filterPresets', JSON.stringify(presets));
    loadSavedPresets();
    alert('ບັນທຶກການຕັ້ງຄ່າສຳເລັດ!');
}

function loadSavedPresets() {
    const presets = JSON.parse(localStorage.getItem('filterPresets') || '[]');
    const dropdown = document.getElementById('savedPresets');
    if (!dropdown) return;
    
    if (presets.length === 0) {
        dropdown.innerHTML = '<li><a class="dropdown-item" href="javascript:void(0)">ຍັງບໍ່ມີການຕັ້ງຄ່າທີ່ບັນທຶກ</a></li>';
    } else {
        // FIX: Proper escaping for XSS prevention
        dropdown.innerHTML = presets.map((p, i) => {
            const escapedName = (p.name || '').replace(/"/g, '&quot;').replace(/'/g, '&#x27;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            return `<li><a class="dropdown-item" href="javascript:void(0)" onclick="applyPreset(${i})">${escapedName}</a></li>`;
        }).join('');
    }
}

function applyPreset(index) {
    const presets = JSON.parse(localStorage.getItem('filterPresets') || '[]');
    const p = presets[index];
    if (!p) return;
    
    document.getElementById('startDate').value = p.start;
    document.getElementById('endDate').value = p.end;
    document.querySelector('[name="category"]').value = p.category;
    document.querySelector('[name="payment"]').value = p.payment;
    document.querySelector('[name="transaction_type"]').value = p.transaction_type;
    document.querySelector('[name="payment_status"]').value = p.payment_status;
    document.querySelector('[name="project"]').value = p.project;
    
    const form = document.getElementById('filterForm');
    if (form) form.submit();
}

// ============================================
// EXPORT LOGIC
// ============================================

function exportPDF() {
    const container = document.querySelector('.hub-container');
    if (!container) return;
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Accounting Report</title>
            <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body { padding: 20px; font-family: 'Noto Sans Lao', sans-serif; }
                @media print { .btn, .filter-panel, .smart-filters, .input-group, .pagination, .sidebar-col { display: none !important; } }
                .table-modern { width: 100%; border-collapse: collapse; }
                .table-modern th, .table-modern td { border: 1px solid #dee2e6; padding: 8px; font-size: 10px; }
            </style>
        </head>
        <body>
            <h2 style="text-align:center;">ລາຍງານການເງິນ</h2>
            ${container.querySelector('.table-responsive').innerHTML}
        </body>
        </html>
    `);
    printWindow.document.close();
    setTimeout(() => { printWindow.print(); printWindow.close(); }, 500);
}

function exportDetailedCSV() {
    // FIX: Check if tableState.filteredRows is initialized
    if (!tableState || !tableState.filteredRows || tableState.filteredRows.length === 0) {
        alert('ບໍ່ມີຂໍ້ມູນໃຫ້ export');
        initializeTableState();
        if (!tableState.filteredRows || tableState.filteredRows.length === 0) {
            return;
        }
    }
    
    const headers = ["Date", "Ref ID", "Type", "Category", "Customer", "Plate", "Project", "Status", "Reconciled", "Method", "Admin", "Gross", "Tax", "Net"];
    let csv = '\uFEFF' + headers.join(',') + '\n';
    
    tableState.filteredRows.forEach(row => {
        const rowData = [];
        const cells = Array.from(row.cells);
        
        cells.forEach((cell, index) => {
            let text = "";
            
            if (index === 4) { // Customer / Plate column
                const boldEl = cell.querySelector('.fw-bold');
                const smallEl = cell.querySelector('.small');
                const customer = boldEl ? boldEl.innerText.trim() : '';
                const plate = smallEl ? smallEl.innerText.trim() : '';
                rowData.push(`"${customer.replace(/"/g, '""')}"`);
                rowData.push(`"${plate.replace(/"/g, '""')}"`);
            } else {
                text = cell.innerText.replace(/\n/g, ' ').trim();
                // Clean numbers
                if (text.includes('₭') || !isNaN(parseFloat(text.replace(/,/g, '')))) {
                    text = text.replace(/,/g, '').replace(' ₭', '').replace('₭', '');
                }
                rowData.push(`"${text.replace(/"/g, '""')}"`);
            }
        });
        
        csv += rowData.join(',') + '\n';
    });
    
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = `Detailed_Accounting_Report_${new Date().toISOString().split('T')[0]}.csv`;
    link.click();
}
</script>

<?php include '../includes/footer.php'; ?>