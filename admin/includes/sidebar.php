<?php 
$page = basename($_SERVER['PHP_SELF']); 
?>

<div class="border-end bg-white" id="sidebar-wrapper">
    <div class="sidebar-heading text-center py-4 fs-4 fw-bold border-bottom" style="color: #5D4037;">
        <i class="fas fa-hotel me-2"></i>edOTEL Suryalaya
    </div>

    <div class="list-group list-group-flush my-3">
        <a href="index.php" class="list-group-item list-group-item-action bg-transparent second-text <?php echo ($page == 'index.php') ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
        </a>

        <div class="sidebar-group-title text-muted small fw-bold px-3 mt-3 mb-1">OPERASIONAL</div>

        <a href="kelola_pemesanan.php" class="list-group-item list-group-item-action bg-transparent second-text <?php echo ($page == 'kelola_pemesanan.php') ? 'active' : ''; ?>">
            <i class="fas fa-calendar-check me-2"></i>Kelola Pemesanan
        </a>
        
        <a href="status_kamar.php" class="list-group-item list-group-item-action bg-transparent second-text <?php echo ($page == 'status_kamar.php') ? 'active' : ''; ?>">
            <i class="fas fa-calendar-alt me-2"></i>Jadwal Kamar
        </a>

        <a href="data_kamar.php" class="list-group-item list-group-item-action bg-transparent second-text <?php echo ($page == 'data_kamar.php') ? 'active' : ''; ?>">
            <i class="fas fa-bed me-2"></i>Data Kamar
        </a>

        <div class="sidebar-group-title text-muted small fw-bold px-3 mt-3 mb-1">LAPORAN</div>

        <a href="laporan_keuangan.php" class="list-group-item list-group-item-action bg-transparent second-text <?php echo ($page == 'laporan_keuangan.php') ? 'active' : ''; ?>">
            <i class="fas fa-file-invoice-dollar me-2"></i>Laporan Keuangan
        </a>  
        
        <a href="laporan_periodik.php" class="list-group-item list-group-item-action bg-transparent second-text <?php echo ($page == 'laporan_periodik.php') ? 'active' : ''; ?>">
            <i class="fas fa-chart-line me-2"></i>Laporan Periodik
        </a>

        <a href="kelola_diskon.php" class="list-group-item list-group-item-action bg-transparent second-text <?php echo ($page == 'kelola_diskon.php') ? 'active' : ''; ?>">
            <i class="fas fa-tags me-2"></i>Kelola Diskon
        </a>

        <div class="sidebar-group-title text-muted small fw-bold px-3 mt-3 mb-1">ADMINISTRASI</div>

        <a href="profile.php" class="list-group-item list-group-item-action bg-transparent second-text <?php echo ($page == 'profile.php') ? 'active' : ''; ?>">
            <i class="fas fa-building me-2"></i>Profile eDOTEL
        </a>

        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'manager') { ?>
            <a href="kelola_admin.php" class="list-group-item list-group-item-action bg-transparent second-text <?php echo ($page == 'kelola_admin.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-shield me-2"></i>Kelola Admin
            </a>
        <?php } ?>

        <a href="javascript:void(0)" onclick="confirmLogoutAdmin()" class="list-group-item list-group-item-action bg-transparent text-danger fw-bold mt-4">
            <i class="fas fa-power-off me-2"></i>Logout
        </a>
    </div>
</div>