<?php
// Top Navigation Bar
$user_name = isset($_SESSION['username']) ? $_SESSION['username'] : 'ผู้ใช้';
?>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: linear-gradient(135deg, #27bc9c 0%, #1e9e82 100%); box-shadow: 0 2px 10px rgba(0,0,0,0.1); z-index: 1030;">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <!-- Sidebar Toggle for Mobile -->
            <button class="btn btn-outline-light d-lg-none me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" style="padding: 0.25rem 0.5rem; border-width: 1.5px; z-index: 1050;">
                <i class="fas fa-bars"></i> <span class="ms-1 fw-bold" style="font-size: 11px;">MENU</span>
            </button>
            
            <a class="navbar-brand fw-bold m-0" href="dashboard.php">
                <i class="fas fa-project-diagram me-2"></i>My Project
            </a>
        </div>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav" style="background: transparent;">
            <ul class="navbar-nav ms-auto">
                <!-- Notification Bell -->
                <li class="nav-item dropdown me-3">
                    <a class="nav-link position-relative" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell"></i>
                        <span id="notification-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none" style="font-size: 10px;">
                            0
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="notifDropdown" style="width: 320px; border-radius: 12px; border: none;">
                        <li class="dropdown-header d-flex justify-content-between align-items-center py-3">
                            <span class="fw-bold" style="color: #27bc9c;"><i class="fas fa-bell me-2"></i>ແຈ້ງເຕືອນ</span>
                            <span id="notification-count-text" class="badge bg-light text-dark fw-normal" style="font-size: 11px;">0 ໃໝ່</span>
                        </li>
                        <li><hr class="dropdown-divider my-0"></li>
                        <div id="notification-items" style="max-height: 350px; overflow-y: auto;">
                            <!-- Notifications will be loaded here -->
                            <div class="text-center py-4">
                                <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                                <p class="small text-muted mb-0 mt-2">ກຳລັງໂຫຼດ...</p>
                            </div>
                        </div>
                        <li><hr class="dropdown-divider my-0"></li>
                        <li><a class="dropdown-item text-center py-2 fw-bold" href="activity_logs.php" style="color: #27bc9c; font-size: 13px;"><i class="fas fa-history me-1"></i>ເບິ່ງປະຫວັດທັງໝົດ</a></li>
                    </ul>
                </li>

                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    function fetchNotifications() {
                        fetch('includes/fetch_notifications.php')
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    updateNotificationUI(data.notifications, data.count);
                                }
                            })
                            .catch(error => console.error('Error fetching notifications:', error));
                    }

                    function updateNotificationUI(notifications, count) {
                        const badge = document.getElementById('notification-badge');
                        const countText = document.getElementById('notification-count-text');
                        const itemsContainer = document.getElementById('notification-items');

                        if (count > 0) {
                            badge.textContent = count > 9 ? '9+' : count;
                            badge.classList.remove('d-none');
                            countText.textContent = count + ' ໃໝ່';
                        } else {
                            badge.classList.add('d-none');
                            countText.textContent = 'ບໍ່ມີແຈ້ງເຕືອນໃໝ່';
                        }

                        if (notifications.length === 0) {
                            itemsContainer.innerHTML = `
                                <div class="text-center py-4">
                                    <i class="fas fa-bell-slash text-muted mb-2" style="font-size: 24px;"></i>
                                    <p class="small text-muted mb-0">ບໍ່ມີການແຈ້ງເຕືອນໃໝ່</p>
                                </div>
                            `;
                            return;
                        }

                        let html = '';
                        notifications.forEach(notif => {
                            let icon = 'fa-info-circle';
                            let bgColor = '#e6f7f3';
                            let textColor = '#27bc9c';
                            
                            if (notif.type === 'warning') { icon = 'fa-exclamation-triangle'; bgColor = '#fff8e6'; textColor = '#f6ad55'; }
                            else if (notif.type === 'danger') { icon = 'fa-exclamation-circle'; bgColor = '#ffe6e6'; textColor = '#e53e3e'; }
                            else if (notif.type === 'success') { icon = 'fa-check-circle'; bgColor = '#e6fffa'; textColor = '#38a169'; }

                            html += `
                                <li>
                                    <a class="dropdown-item py-3 border-bottom notification-item" href="${notif.link || '#'}" data-id="${notif.id}" style="white-space: normal;">
                                        <div class="d-flex align-items-start">
                                            <div class="flex-shrink-0">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background-color: ${bgColor}; color: ${textColor};">
                                                    <i class="fas ${icon}" style="font-size: 16px;"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="mb-1 fw-bold" style="font-size: 13px; color: #333;">${notif.title}</p>
                                                <p class="mb-1 text-muted" style="font-size: 12px; line-height: 1.4;">${notif.message}</p>
                                                <small class="text-muted" style="font-size: 10px;"><i class="far fa-clock me-1"></i>${notif.time}</small>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            `;
                        });
                        itemsContainer.innerHTML = html;

                        document.querySelectorAll('.notification-item').forEach(item => {
                            item.addEventListener('click', function(e) {
                                const id = this.getAttribute('data-id');
                                if (id > 0) {
                                    const formData = new FormData();
                                    formData.append('id', id);
                                    fetch('includes/mark_notification_read.php', {
                                        method: 'POST',
                                        body: formData
                                    });
                                }
                            });
                        });
                    }

                    fetchNotifications();
                    setInterval(fetchNotifications, 30000);
                });
                </script>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i><?php echo htmlspecialchars($user_name); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>ຕັ້ງຄ่า</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>ໂປຣຟາຍລ໌</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>ອອກຈາກລະບົບ</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar Offcanvas -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel" style="width: 280px;">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold text-primary" id="mobileSidebarLabel">
            <i class="fas fa-project-diagram me-2"></i>My Project
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <?php include __DIR__ . '/sidebar.php'; ?>
    </div>
    </div>