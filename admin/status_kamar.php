<?php
session_start();
include '../config/koneksi.php';

// Cek Login
if(!isset($_SESSION['status_login_admin'])){
    header("location:login.php");
    exit;
}

include 'includes/header.php'; 
?>

<style>
    .text-brown { color: #5d4037 !important; }
    .bg-brown { background-color: #5d4037 !important; color: white; }
    /* Warna merah urgensi hanya jika ada data */
    .text-urgent { color: #d32f2f !important; }
    .bg-light-red { background-color: #fff5f5; }
    .card-kamar { transition: transform 0.2s; }
    .card-kamar:hover { transform: translateY(-5px); }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 text-brown"><i class="fas fa-calendar-check me-2"></i>Status & Jadwal Kamar</h1>
    <div class="text-muted small">
        <i class="fas fa-circle text-success small"></i> Tersedia 
        <i class="fas fa-circle text-danger small ms-2"></i> Terisi
    </div>
</div>

<div class="row g-4">

    <?php
    // 1. Ambil data seluruh kamar
    $query_kamar = mysqli_query($koneksi, "SELECT * FROM kamar ORDER BY no_kamar ASC");

    while($kamar = mysqli_fetch_assoc($query_kamar)){
        $id_kamar = $kamar['id_kamar'];
        
        // --- LOGIKA STATUS SEKARANG ---
        $css_card = "border-left: 5px solid #28a745 !important;"; 
        $badge_status = "<span class='badge bg-success shadow-sm'>Tersedia</span>";
        $info_tamu = ""; // Dikosongkan sesuai permintaan

        $q_cek_now = mysqli_query($koneksi, "SELECT tm.nama_lengkap, p.tgl_keluar 
                                             FROM pemesanan p 
                                             JOIN transaksi t ON p.id_pemesanan = t.id_pemesanan
                                             JOIN tamu tm ON p.id_tamu = tm.id_tamu 
                                             WHERE p.id_kamar = '$id_kamar' 
                                             AND t.status_bayar = 'lunas'
                                             AND (CURDATE() >= p.tgl_masuk AND CURDATE() < p.tgl_keluar)");
        
        if($q_cek_now && mysqli_num_rows($q_cek_now) > 0){
            $data_now = mysqli_fetch_assoc($q_cek_now);
            $css_card = "border-left: 5px solid #dc3545 !important;";
            $badge_status = "<span class='badge bg-danger shadow-sm'>Terisi</span>";
            $info_tamu = "<div class='fw-bold text-dark mt-1'>".$data_now['nama_lengkap']."</div>
                          <div class='text-muted small'>Hingga: ".date('d/m', strtotime($data_now['tgl_keluar']))."</div>";
        }

        // --- LOGIKA JADWAL MENDATANG ---
        $q_jadwal = mysqli_query($koneksi, "SELECT p.tgl_masuk, p.tgl_keluar, tm.nama_lengkap 
                                            FROM pemesanan p 
                                            JOIN transaksi t ON p.id_pemesanan = t.id_pemesanan
                                            JOIN tamu tm ON p.id_tamu = tm.id_tamu
                                            WHERE p.id_kamar = '$id_kamar' 
                                            AND p.tgl_masuk > CURDATE()
                                            AND (t.status_bayar = 'lunas' OR t.status_bayar = 'menunggu konfirmasi')
                                            ORDER BY p.tgl_masuk ASC LIMIT 2");
        
        $ada_booking = (mysqli_num_rows($q_jadwal) > 0);
    ?>

    <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 card-kamar" style="<?php echo $css_card; ?>">
            <div class="card-header bg-white d-flex justify-content-between align-items-center border-0 pt-3">
                <h5 class="mb-0 fw-bold text-brown">No. <?php echo $kamar['no_kamar']; ?></h5>
                <span class="badge bg-light text-brown border small"><?php echo $kamar['tipe_kamar']; ?></span>
            </div>
            
            <div class="card-body">
                <div class="mb-4">
                    <h6 class="text-muted small fw-bold mb-2">KONDISI SAAT INI:</h6>
                    <?php echo $badge_status; ?>
                    <?php echo $info_tamu; ?>
                </div>

                <div class="pt-3 border-top rounded <?php echo $ada_booking ? 'bg-light-red p-2' : ''; ?>">
                    <h6 class="<?php echo $ada_booking ? 'text-urgent' : 'text-muted'; ?> small fw-bold mb-2">
                        <i class="fas fa-clock me-1"></i> BOOKING MENDATANG:
                    </h6>
                    
                    <?php if(!$ada_booking): ?>
                        <div class="text-muted small fst-italic">Tidak ada jadwal</div>
                    <?php else: ?>
                        <?php while($jadwal = mysqli_fetch_assoc($q_jadwal)): ?>
                            <div class="d-flex justify-content-between align-items-center mb-1 border-bottom border-white pb-1" style="font-size: 0.85em;">
                                <span class="text-urgent fw-bold">
                                    <?php echo date('d/m', strtotime($jadwal['tgl_masuk'])); ?>
                                </span>
                                <span class="text-truncate ms-2 text-dark" style="max-width: 120px;">
                                    <?php echo $jadwal['nama_lengkap']; ?>
                                </span>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php } ?>

</div>

<?php include 'includes/footer.php'; ?>