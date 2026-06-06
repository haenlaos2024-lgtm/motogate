<?php
// Footer
date_default_timezone_set('Asia/Bangkok');
$current_year = date('Y');
?>

<!-- Mobile Bottom Navigation Bar (Visible only on Mobile) -->
<div class="d-lg-none mobile-bottom-nav">
    <a href="dashboard.php" class="text-center text-decoration-none <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'text-primary' : 'text-muted' ?>" style="flex: 1;">
        <i class="fas fa-th-large d-block mb-1" style="font-size: 20px;"></i>
        <span style="font-size: 10px;">Dashboard</span>
    </a>
    <a href="customers.php" class="text-center text-decoration-none <?= basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'text-primary' : 'text-muted' ?>" style="flex: 1;">
        <i class="fas fa-users d-block mb-1" style="font-size: 20px;"></i>
        <span style="font-size: 10px;">ລູກຄ້າ</span>
    </a>
    <a href="vehicle.php" class="text-center text-decoration-none <?= basename($_SERVER['PHP_SELF']) == 'vehicle.php' ? 'text-primary' : 'text-muted' ?>" style="flex: 1;">
        <i class="fas fa-car d-block mb-1" style="font-size: 20px;"></i>
        <span style="font-size: 10px;">ພາຫານະ</span>
    </a>
    <a href="#" class="text-center text-decoration-none text-muted" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" style="flex: 1;">
        <i class="fas fa-bars d-block mb-1" style="font-size: 20px;"></i>
        <span style="font-size: 10px;">ເມນູ</span>
    </a>
</div>

<!-- Performance Optimization Script -->
<script src="../assets/js/optimize.js" defer></script>

<footer class="bg-white text-dark py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0">&copy; <?php echo $current_year; ?> My Motogatelao demo.</p>
    </div>
</footer>

</body>
</html>