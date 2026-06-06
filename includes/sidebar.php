<?php
// Sidebar Navigation
$current_page = basename($_SERVER['PHP_SELF']);

// ກວດສອບກຸ່ມເມນູເພື່ອໃຫ້ Dropdown ເປີດຄ້າງໄວ້
$chat_pages = ['support_list.php', 'support_room.php', 'dashboard_support.php', 'feedback_report.php', 'quick_replies.php', 'support_agents.php', 'support_archives.php'];
$insurance_pages = ['insurance_companies.php', 'insurance_sales_report.php', 'dashboard_insurance.php'];
$tech_pages = ['inspection_centers.php', 'upcoming_inspections.php', 'inspection_sale_reports.php', 'dashboard_inspection.php'];
$road_tax_pages = ['manage_road_tax.php', 'road_tax_report.php', 'dashboard_road_tax.php'];
$vehicle_info_pages = ['vehicle_brands.php', 'vehicle_maintenance.php','vehicle_fee_add.php'];
$garage_pages = ['garage_centers.php'];
$report_pages = ['reports_accounting.php', 'reports_national.php', 'reports_vehicles.php', 'reports_banks.php', 'insurance_sales_report.php', 'inspection_sale_reports.php', 'road_tax_report.php'];

// ນັບຈຳນວນ Support ທີ່ຍັງບໍ່ທັນໄດ້ອ່ານ (Mockup)
$unread_chat_count = 5; 
?>

<div class="sidebar p-3">
    <div class="sidebar-menu">
        <h5 class="menu-header">ເມນູຫຼັກ</h5>
        
        <a href="dashboard.php" class="sidebar-link <?= $current_page === 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-home me-2"></i>
            <span class="fw-bold">Dashboard</span>
        </a>
     
        <a href="customers.php" class="sidebar-link <?= $current_page === 'customers.php' ? 'active' : ''; ?>">
            <i class="fas fa-users me-2"></i>
            <span class="fw-bold">ລູກຄ້າທັງໝົດ</span>
        </a>

        <a href="vehicle.php" class="sidebar-link <?= $current_page === 'vehicle.php' ? 'active' : ''; ?>">
            <i class="fas fa-car me-2"></i>
            <span class="fw-bold">ລາຍການພາຫານະ</span>
        </a>
        <a href="dashboard_expirations.php" class="sidebar-link <?= $current_page === 'dashboard_expirations.php' ? 'active' : ''; ?>">
            <i class="fas fa-bell me-2"></i>
            <span class="fw-bold">ແຈ້ງເຕືອນໝົດອາຍຸ</span>
        </a>

        <div class="sidebar-item">
            <a href="#" class="sidebar-link d-flex justify-content-between align-items-center <?= in_array($current_page, $chat_pages) ? 'parent-active' : ''; ?>" 
               data-bs-toggle="collapse" data-bs-target="#chatSubmenu" aria-expanded="<?= in_array($current_page, $chat_pages) ? 'true' : 'false'; ?>">
                <div>
                    <i class="fas fa-comments me-2"></i>
                    <span class="fw-bold">Support System</span>
                </div>
                <i class="fas fa-chevron-down arrow-icon"></i>
            </a>
            <div class="collapse <?= in_array($current_page, $chat_pages) ? 'show' : ''; ?>" id="chatSubmenu">
                <ul class="submenu-list">
                    <li> <a href="dashboard_support.php" class="<?= $current_page === 'dashboard_support.php' ? 'active' : ''; ?>"><i class="fas fa-dashboard me-2"></i> Dashboard Support</a></li>
                    <li>
                        <a href="support_list.php" class="<?= $current_page === 'support_list.php' ? 'active' : ''; ?>">
                            <i class="fas fa-list me-2"></i> Support List
                            <?php if($unread_chat_count > 0): ?>
                                <span class="badge notification-badge"><?= $unread_chat_count ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li><a href="support_room.php" class="<?= $current_page === 'support_room.php' ? 'active' : ''; ?>"><i class="fas fa-door-open me-2"></i> Support Room</a></li>
                    <li><a href="quick_replies.php" class="<?= $current_page === 'quick_replies.php' ? 'active' : ''; ?>"><i class="fas fa-bolt me-2"></i> Quick Replies</a></li>
                    <li><a href="support_agents.php" class="<?= $current_page === 'support_agents.php' ? 'active' : ''; ?>"><i class="fas fa-user-tie me-2"></i> Support Agents</a></li>
                    <li><a href="support_archives.php" class="<?= $current_page === 'support_archives.php' ? 'active' : ''; ?>"><i class="fas fa-history me-2"></i> Support Archives</a></li>
                    <li><a href="feedback_report.php" class="<?= $current_page === 'feedback_report.php' ? 'active' : ''; ?>"><i class="fas fa-comment-alt me-2"></i> Feedback</a></li>
                </ul>
            </div>
        </div>
       
        <h5 class="menu-header mt-4">ຈັດການ Product</h5>

        <div class="sidebar-item">
            <a href="#" class="sidebar-link d-flex justify-content-between align-items-center <?= in_array($current_page, $garage_pages) ? 'parent-active' : ''; ?>" 
               data-bs-toggle="collapse" data-bs-target="#garageSubmenu" aria-expanded="<?= in_array($current_page, $garage_pages) ? 'true' : 'false'; ?>">
                <div>
                    <i class="fas fa-warehouse me-2"></i>
                    <span class="fw-bold">ຈັດການສູນສ້ອມແປງ</span>
                </div>
                <i class="fas fa-chevron-down arrow-icon"></i>
            </a>
            <div class="collapse <?= in_array($current_page, $garage_pages) ? 'show' : ''; ?>" id="garageSubmenu">
                <ul class="submenu-list">
                    <li><a href="garage_centers.php" class="<?= $current_page === 'garage_centers.php' ? 'active' : ''; ?>"><i class="fas fa-tools me-2"></i> ສູນສ້ອມແປງລົດ</a></li>
                </ul>
            </div>
        </div>

        <div class="sidebar-item">
            <a href="#" class="sidebar-link d-flex justify-content-between align-items-center <?= in_array($current_page, $tech_pages) ? 'parent-active' : ''; ?>" 
               data-bs-toggle="collapse" data-bs-target="#techCenterSubmenu" aria-expanded="<?= in_array($current_page, $tech_pages) ? 'true' : 'false'; ?>">
                <div>
                    <i class="fas fa-shield-alt me-2"></i>
                    <span class="fw-bold">ຈັດການສູນເຕັກນິກ</span>
                </div>
                <i class="fas fa-chevron-down arrow-icon"></i>
            </a>
            <div class="collapse <?= in_array($current_page, $tech_pages) ? 'show' : ''; ?>" id="techCenterSubmenu">
                <ul class="submenu-list">
                    <li><a href="dashboard_inspection.php" class="<?= $current_page === 'dashboard_inspection.php' ? 'active' : ''; ?>"><i class="fas fa-chart-line me-2"></i> Dashboard Inspection</a></li>
                    <li><a href="inspection_centers.php" class="<?= $current_page === 'inspection_centers.php' ? 'active' : ''; ?>"><i class="fas fa-warehouse me-2"></i> ສູນກວດກາເຕັກນິກ</a></li>
                    <li><a href="upcoming_inspections.php" class="<?= $current_page === 'upcoming_inspections.php' ? 'active' : ''; ?>"><i class="fas fa-car me-2"></i> ລົດທີ່ຈະເຂົ້າມາກວດ</a></li>
                    <li><a href="inspection_sale_reports.php" class="<?= $current_page === 'inspection_sale_reports.php' ? 'active' : ''; ?>"><i class="fas fa-clipboard-check me-2"></i> ລາຍງານການກວດກາ</a></li>
                </ul>
            </div>
        </div>

        <div class="sidebar-item">
            <a href="#" class="sidebar-link d-flex justify-content-between align-items-center <?= in_array($current_page, $insurance_pages) ? 'parent-active' : ''; ?>" 
               data-bs-toggle="collapse" data-bs-target="#insuranceSubmenu" aria-expanded="<?= in_array($current_page, $insurance_pages) ? 'true' : 'false'; ?>">
                <div>
                    <i class="fas fa-file-invoice me-2"></i>
                    <span class="fw-bold">ຈັດການປະກັນໄພ</span>
                </div>
                <i class="fas fa-chevron-down arrow-icon"></i>
            </a>
            <div class="collapse <?= in_array($current_page, $insurance_pages) ? 'show' : ''; ?>" id="insuranceSubmenu">
                <ul class="submenu-list">
                    <li><a href="dashboard_insurance.php" class="<?= $current_page === 'dashboard_insurance.php' ? 'active' : ''; ?>"><i class="fas fa-chart-line me-2"></i> Dashboard Insurance</a></li>
                    <li><a href="insurance_companies.php" class="<?= $current_page === 'insurance_companies.php' ? 'active' : ''; ?>"><i class="fas fa-building me-2"></i> ບໍລິສັດປະກັນໄພ</a></li>
                    <li><a href="insurance_sales_report.php" class="<?= $current_page === 'insurance_sales_report.php' ? 'active' : ''; ?>"><i class="fas fa-file-invoice-dollar me-2"></i> ລາຍງານການຂາຍ</a></li>
                </ul>
            </div>
        </div>

        <div class="sidebar-item">
            <a href="#" class="sidebar-link d-flex justify-content-between align-items-center <?= in_array($current_page, $road_tax_pages) ? 'parent-active' : ''; ?>" 
               data-bs-toggle="collapse" data-bs-target="#roadTaxSubmenu" aria-expanded="<?= in_array($current_page, $road_tax_pages) ? 'true' : 'false'; ?>">
                <div>
                    <i class="fas fa-road me-2"></i>
                    <span class="fw-bold">ຈັດການເສຍຄ່າທາງ</span>
                </div>
                <i class="fas fa-chevron-down arrow-icon"></i>
            </a>
            <div class="collapse <?= in_array($current_page, $road_tax_pages) ? 'show' : ''; ?>" id="roadTaxSubmenu">
                <ul class="submenu-list">
                    <li><a href="dashboard_road_tax.php" class="<?= $current_page === 'dashboard_road_tax.php' ? 'active' : ''; ?>"><i class="fas fa-chart-line me-2"></i> Dashboard Road Tax</a></li>
                    <li><a href="manage_road_tax.php" class="<?= $current_page === 'manage_road_tax.php' ? 'active' : ''; ?>"><i class="fas fa-file-invoice-dollar me-2"></i> ຈັດການຄ່າທາງ</a></li>
                    <li><a href="road_tax_report.php" class="<?= $current_page === 'road_tax_report.php' ? 'active' : ''; ?>"><i class="fas fa-chart-bar me-2"></i> ລາຍງານເສຍຄ່າທາງ</a></li>
                </ul>
            </div>
        </div>

        <div class="sidebar-item">
            <a href="#" class="sidebar-link d-flex justify-content-between align-items-center <?= in_array($current_page, $vehicle_info_pages) ? 'parent-active' : ''; ?>" 
               data-bs-toggle="collapse" data-bs-target="#vehicleManagementSubmenu" aria-expanded="<?= in_array($current_page, $vehicle_info_pages) ? 'true' : 'false'; ?>">
                <div>
                    <i class="fas fa-car me-2"></i>
                    <span class="fw-bold">ຈັດການຂໍ້ມູນລົດ</span>
                </div>
                <i class="fas fa-chevron-down arrow-icon"></i>
            </a>
            <div class="collapse <?= in_array($current_page, $vehicle_info_pages) ? 'show' : ''; ?>" id="vehicleManagementSubmenu">
                <ul class="submenu-list">
                    <li><a href="vehicle_brands.php" class="<?= $current_page === 'vehicle_brands.php' ? 'active' : ''; ?>"><i class="fas fa-trademark me-2"></i> ຈັດການຍີ່ຫໍ້ລົດ</a></li>
                    <li><a href="vehicle_maintenance.php" class="<?= $current_page === 'vehicle_maintenance.php' ? 'active' : ''; ?>"><i class="fas fa-receipt me-2"></i> ລາຍງານຊຳລະຄ່າທຳນຽມ</a></li>
                    <li><a href="vehicle_fee_add.php" class="<?= $current_page === 'vehicle_fee_add.php' ? 'active' : ''; ?>"><i class="fas fa-cog me-2"></i> ກຳນົດຄ່າທຳນຽມ</a></li>
                </ul>
            </div>
        </div>

        
        <h5 class="menu-header mt-4">ລາຍງານ</h5>
        <div class="sidebar-item">
            <a href="#" class="sidebar-link d-flex justify-content-between align-items-center <?= in_array($current_page, $report_pages) ? 'parent-active' : ''; ?>" 
               data-bs-toggle="collapse" data-bs-target="#reportSubmenu" aria-expanded="<?= in_array($current_page, $report_pages) ? 'true' : 'false'; ?>">
                <div>
                    <i class="fas fa-file-contract me-2"></i>
                    <span class="fw-bold">ລາຍງານທັງໝົດ</span>
                </div>
                <i class="fas fa-chevron-down arrow-icon"></i>
            </a>
            <div class="collapse <?= in_array($current_page, $report_pages) ? 'show' : ''; ?>" id="reportSubmenu">
                <ul class="submenu-list">
                    <li><a href="reports_accounting.php" class="<?= $current_page === 'reports_accounting.php' ? 'active' : ''; ?>"><i class="fas fa-calculator me-2"></i> ການເງິນ & ບັນຊີ</a></li>
                    <li><a href="reports_national.php" class="<?= $current_page === 'reports_national.php' ? 'active' : ''; ?>"><i class="fas fa-globe-asia me-2"></i> ຜູ້ໃຊ້ທົ່ວປະເທດ</a></li>
                    <li><a href="reports_vehicles.php" class="<?= $current_page === 'reports_vehicles.php' ? 'active' : ''; ?>"><i class="fas fa-car me-2"></i> ສະຖິຕິພາຫະນະ</a></li>
                    <li><a href="reports_banks.php" class="<?= $current_page === 'reports_banks.php' ? 'active' : ''; ?>"><i class="fas fa-university me-2"></i> ຊຳລະຜ່ານທະນາຄານ</a></li>
                </ul>
            </div>
        </div>

        <h5 class="menu-header mt-4">ອື່ນໆ</h5>
        <a href="activity_logs.php" class="sidebar-link <?= $current_page === 'activity_logs.php' ? 'active' : ''; ?>">
            <i class="fas fa-history me-2"></i>
            <span class="fw-bold">Activity Logs</span>
        </a>
        <a href="settings.php" class="sidebar-link <?= $current_page === 'settings.php' ? 'active' : ''; ?>">
            <i class="fas fa-cog me-2"></i>
            <span class="fw-bold">ຕັ້ງຄ່າ</span>
        </a>
        <a href="cost_management.php" class="sidebar-link <?= $current_page === 'cost_management.php' ? 'active' : ''; ?>">
            <i class="fas fa-money-bill me-2"></i>
            <span class="fw-bold">ຈັດການໂຄສະນາ</span>
        </a>
        <a href="announcement.php" class="sidebar-link <?= $current_page === 'announcement.php' ? 'active' : ''; ?>">
            <i class="fas fa-bullhorn me-2"></i>
            <span class="fw-bold">ປະກາດ</span>
        </a>
        
        <a href="logout.php" class="sidebar-link text-danger mt-4 logout-btn">
            <i class="fas fa-sign-out-alt me-2"></i>
            <span class="fw-bold">ອອກຈາກລະບົບ</span>
        </a>
    </div>
</div>

<style>
/* Base Sidebar */
.sidebar {
    min-height: calc(100vh - 56px);
    border-right: 1px solid #e2e8f0;
    background-color: #ffffff;
    padding-bottom: 2rem;
}

/* Override for Mobile Offcanvas */
.offcanvas-body .sidebar {
    min-height: auto;
    border-right: none;
    padding-bottom: 80px; 
}

/* Menu Headers */
.menu-header {
    color: #94a3b8;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 0.75rem;
    padding-left: 10px;
}

/* Sidebar Links */
.sidebar-link {
    display: flex;
    align-items: center;
    padding: 10px 16px;
    color: #475569;
    text-decoration: none;
    border-radius: 10px;
    margin-bottom: 4px;
    transition: all 0.2s ease-in-out;
}

.sidebar-link:hover {
    background-color: #f1f5f9;
    color: #27bc9c;
}

.sidebar-link.active {
    background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(39, 188, 156, 0.25);
}

/* Parent Active State (When child is active) */
.parent-active {
    background-color: #f0fdfa;
    color: #0f766e;
}

/* Submenu Styling */
.submenu-list {
    list-style: none;
    padding-left: 2.5rem;
    margin-bottom: 10px;
}

.submenu-list li a {
    display: block;
    padding: 8px 0;
    color: #64748b;
    text-decoration: none;
    font-size: 0.95rem;
    transition: color 0.2s;
}

.submenu-list li a:hover, 
.submenu-list li a.active {
    color: #27bc9c;
    font-weight: 600;
}

/* Chevron Animation */
.arrow-icon {
    font-size: 0.75rem;
    transition: transform 0.3s ease;
}

.sidebar-link[aria-expanded="true"] .arrow-icon {
    transform: rotate(180deg);
}

/* Logout Button */
.logout-btn:hover {
    background-color: #fef2f2 !important;
    color: #dc2626 !important;
}

/* Custom Scrollbar */
.sidebar::-webkit-scrollbar { width: 5px; }
.sidebar::-webkit-scrollbar-track { background: #f8fafc; }
.sidebar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

/* font-family for sidebar already handled by global selector in header.php */


/* Notification Badge */
.notification-badge {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 12px;
    margin-left: auto;
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}
</style>