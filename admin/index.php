<?php
session_start();
include '../config/koneksi.php';

// --- 1. CEK KEAMANAN ---
if(!isset($_SESSION['status_login_admin'])){
    header("location:login.php");
    exit;
}

// ==========================================
// KONFIGURASI JAM CHECK-IN & CHECK-OUT
// ==========================================
$jam_checkin  = "15:00:00"; 
$jam_checkout = "08:00:00"; 

// --- 2. LOGIKA DATA REAL ---

// A. Hitung Kamar TERPAKAI (Okupansi Realtime)
$kamar_terpakai = 0;
$query_aktif = mysqli_query($koneksi, "SELECT COUNT(*) as jml 
                                       FROM pemesanan p
                                       JOIN transaksi t ON p.id_pemesanan = t.id_pemesanan
                                       WHERE LOWER(t.status_bayar) = 'lunas' 
                                       AND NOW() >= CONCAT(p.tgl_masuk, ' $jam_checkin') 
                                       AND NOW() < CONCAT(p.tgl_keluar, ' $jam_checkout')");

if($query_aktif){
    $data_aktif = mysqli_fetch_assoc($query_aktif);
    $kamar_terpakai = $data_aktif['jml'];
}

// B. Hitung TOTAL SELURUH KAMAR
$total_aset_kamar = 0;
$q_kamar = mysqli_query($koneksi, "SELECT COUNT(*) as jum FROM kamar");
if($q_kamar){
    $d_kamar = mysqli_fetch_assoc($q_kamar);
    $total_aset_kamar = $d_kamar['jum'];
}

// C. Hitung KAMAR TERSEDIA
$kamar_tersedia = $total_aset_kamar - $kamar_terpakai;

// D. Hitung Pendapatan (Hanya yang Lunas)
$total_uang = 0;
$q_uang = mysqli_query($koneksi, "SELECT SUM(total_bayar) as total FROM transaksi WHERE LOWER(status_bayar) = 'lunas'");
if($q_uang){
    $d_uang = mysqli_fetch_assoc($q_uang);
    $total_uang = $d_uang['total'] ?? 0; 
}

// E. LOGIKA NOTIFIKASI (PERBAIKAN DI SINI)
// Menghitung SEMUA yang belum Lunas/Batal agar Admin tahu ada antrean transaksi
// E. LOGIKA NOTIFIKASI (HANYA MENGUBAH BAGIAN INI)
// Menghitung status 'menunggu' sesuai data di database Anda
$q_pending = mysqli_query($koneksi, "SELECT COUNT(*) as jum FROM transaksi 
             WHERE LOWER(status_bayar) = 'menunggu' 
             OR LOWER(status_bayar) = 'menunggu konfirmasi' 
             OR LOWER(status_bayar) = 'pending' 
             OR LOWER(status_bayar) = 'proses'");
$konfirmasi = 0;
if($q_pending){
    $d_pending = mysqli_fetch_assoc($q_pending);
    $konfirmasi = $d_pending['jum'];
}
// F. LOGIKA GRAFIK REAL-TIME (7 HARI TERAKHIR)
$labels_grafik = [];
$data_grafik = [];
for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $hari_nama = date('D', strtotime($tgl));
    $daftar_hari = ['Sun' => 'Min', 'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab'];
    
    $labels_grafik[] = $daftar_hari[$hari_nama];

    $q_count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pemesanan WHERE tgl_masuk = '$tgl'");
    $row_count = mysqli_fetch_assoc($q_count);
    $data_grafik[] = $row_count['total'];
}

include 'includes/header.php'; 
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard Overview</h1>
    <div class="text-muted small text-end">
        <div id="realtime-date"><i class="fas fa-calendar-alt me-1"></i> <?php echo date('d F Y'); ?></div>
        <div class="fw-bold"><i class="fas fa-clock me-1"></i> <span id="clock-realtime">00:00:00</span> WIB</div>
    </div>
</div>

<div class="alert alert-info py-2 small mb-4">
    <i class="fas fa-info-circle me-1"></i>
    Sistem menghitung okupansi berdasarkan Check-in <strong><?php echo substr($jam_checkin,0,5); ?></strong> 
    dan Check-out <strong><?php echo substr($jam_checkout,0,5); ?></strong>.
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card bg-white text-dark h-100 border-0 shadow-sm" style="border-left: 5px solid #5d4037 !important;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1 text-uppercase fw-bold">Sedang Menginap</p>
                        <h3 class="mb-0 fw-bold"><?php echo $kamar_terpakai; ?></h3>
                        <small class="text-success" style="font-size: 0.7em;">
                           <i class="fas fa-check-circle"></i> Saat ini (Realtime)
                        </small>
                    </div>
                    <div class="fs-1 text-black-50 opacity-25">
                        <i class="fas fa-suitcase"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white h-100 border-0 shadow-sm" style="background-color: #5d4037;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 small mb-1 text-uppercase fw-bold">Total Pendapatan</p>
                        <h3 class="mb-0 fw-bold">Rp <?php echo number_format($total_uang, 0, ',', '.'); ?></h3>
                    </div>
                    <div class="fs-1 text-white-50 opacity-50">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-white h-100 border-0 shadow-sm" style="border-left: 5px solid #8d6e63 !important;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1 text-uppercase fw-bold">Kamar Tersedia</p>
                        <h3 class="mb-0 fw-bold" style="color: #8d6e63"><?php echo $kamar_tersedia; ?></h3>
                        <small class="text-muted" style="font-size: 0.7em;">Dari Total <?php echo $total_aset_kamar; ?> Kamar</small>
                    </div>
                    <div class="fs-1 text-black-50 opacity-25">
                        <i class="fas fa-door-open"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-white h-100 border-0 shadow-sm" style="border-left: 5px solid #ffc107 !important;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1 text-uppercase fw-bold">Perlu Konfirmasi</p>
                        <h3 class="mb-0 fw-bold <?php echo ($konfirmasi > 0) ? 'text-danger animate-pulse' : 'text-warning'; ?>">
                            <?php echo $konfirmasi; ?>
                        </h3>
                        <?php if($konfirmasi > 0): ?>
                            <span class="badge bg-danger" style="font-size: 0.6rem;">PESANAN BARU</span>
                        <?php endif; ?>
                    </div>
                    <div class="fs-1 text-black-50 opacity-25">
                        <i class="fas fa-bell <?php echo ($konfirmasi > 0) ? 'fa-beat' : ''; ?>"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold" style="color: #5d4037;">Tren Kunjungan (7 Hari Terakhir)</h6>
            </div>
            <div class="card-body">
                <canvas id="grafikTamu" height="100"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header text-white py-3" style="background-color: #5d4037;">
                <h6 class="m-0 fw-bold">Admin Online</h6>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-circle text-success small me-3"></i> 
                            <div>
                                <div class="fw-bold text-dark"><?php echo $_SESSION['nama_admin']; ?></div>
                                <small class="text-muted">Administrator</small>
                            </div>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Active</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    // Update Jam Realtime
    function updateWaktu() {
        const sekarang = new Date();
        const jamElement = document.getElementById('clock-realtime');
        let h = String(sekarang.getHours()).padStart(2, '0');
        let m = String(sekarang.getMinutes()).padStart(2, '0');
        let s = String(sekarang.getSeconds()).padStart(2, '0');
        jamElement.textContent = h + ":" + m + ":" + s;
    }
    setInterval(updateWaktu, 1000);
    updateWaktu();

    // Grafik Chart.js
    const ctx = document.getElementById('grafikTamu').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labels_grafik); ?>,
            datasets: [{
                label: 'Jumlah Check-in',
                data: <?php echo json_encode($data_grafik); ?>, 
                backgroundColor: 'rgba(93, 64, 55, 0.2)', 
                borderColor: 'rgba(93, 64, 55, 1)',       
                borderWidth: 2,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>

<?php include 'includes/footer.php'; ?>