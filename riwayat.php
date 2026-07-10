<?php 
// --- 1. PHP LOGIC (JANGAN DIHAPUS) ---
session_start();
include 'config/koneksi.php';

// Cek Login
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] != "sudah_login" || !isset($_SESSION['id_tamu'])) {
    echo "<script>alert('Sesi habis. Silakan login kembali.'); window.location='login.php';</script>";
    exit;
}

$id_tamu = $_SESSION['id_tamu'];

// LOGIKA HAPUS TELAH DIHAPUS UNTUK KEAMANAN DATA

// QUERY DATA
$query = mysqli_query($koneksi, "SELECT 
                                    t.id_transaksi, t.total_bayar, t.status_bayar,
                                    p.id_pemesanan, p.tgl_pesan, p.tgl_masuk, p.tgl_keluar,
                                    k.tipe_kamar, k.foto_kamar
                                 FROM transaksi t 
                                 JOIN pemesanan p ON t.id_pemesanan = p.id_pemesanan 
                                 JOIN kamar k ON p.id_kamar = k.id_kamar 
                                 WHERE p.id_tamu = '$id_tamu' 
                                 ORDER BY p.id_pemesanan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Riwayat Transaksi - eDOTEL SURYALAYA</title>
    
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="riwayat.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>

    <header id="navbar">
        <div class="logo">
            <a href="index.php">
                <img src="image/logo edotel.jpg" alt="eDOTEL SURYALAYA Logo" />
            </a>
        </div>

        <nav class="nav-menu">
            <div class="menu-header">
                <div class="mobile-logo-container">
                    <img src="image/logo edotel.jpg" alt="Logo Mobile" />
                </div>
                <button class="menu-toggle close-toggle" aria-label="Tutup navigasi">
                    <i class="fas fa-times"></i> 
                </button>
            </div>

            <div class="register-btn-mobile">
                <?php if(isset($_SESSION['status_login']) && $_SESSION['status_login'] == "sudah_login") { ?>
                    <span class="auth-link" style="font-weight: bold; color: #fff;">
                    Halo, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>
                    </span>
                    <span class="auth-separator">|</span>
                    <a href="#" id="logout-link" class="auth-link fas fa-sign-out-alt"> Logout</a>
                <?php } else { ?>
                    <a href="register.php" class="auth-link">Register</a>
                <?php } ?>
            </div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#galeri">Galeri</a></li>
                <li><a href="daftar_kamar.php">Kamar</a></li>
                <li><a href="index.php#kontak">Kontak</a></li>
                <li><a href="riwayat.php" class="active">Riwayat Transaksi</a></li>
            </ul>
        </nav>

        <button class="menu-toggle open-toggle" aria-label="Buka navigasi">
            <i class="fas fa-bars"></i>
        </button>
    </header>

    <section class="riwayat-section">
        <div class="riwayat-container">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px;">
                <h2 style="color: #3b2f2d; margin: 0;">Riwayat Pesanan Anda</h2>
                <a href="daftar_kamar.php" class="btn-aksi btn-bayar" style="padding: 8px 15px; font-size: 0.8em;">
                    <i class="fas fa-plus"></i> Pesan Baru
                </a>
            </div>

            <?php if(mysqli_num_rows($query) > 0) { ?>
                
                <?php while($row = mysqli_fetch_array($query)) { 
                    $status_cek = strtolower(trim($row['status_bayar'])); 
                    $status_class = ""; $icon_status  = ""; $tampilkan_tombol_bayar = false; $pesan_status = "";

                    if ($status_cek == "lunas" || $status_cek == "selesai") {
                        $status_class = "status-lunas"; $icon_status = "fa-check-circle"; $pesan_status = "Lunas";
                    } 
                    elseif ($status_cek == "menunggu konfirmasi" || $status_cek == "proses" || $status_cek == "konfirmasi") {
                        $status_class = "status-proses"; $icon_status = "fa-spinner fa-spin"; $pesan_status = "Menunggu Konfirmasi";
                    } 
                    elseif ($status_cek == "batal" || $status_cek == "dibatalkan") {
                        $status_class = "status-batal"; $icon_status = "fa-times-circle"; $pesan_status = "Dibatalkan";
                    } 
                    else {
                        $status_class = "status-pending"; $icon_status = "fa-wallet";
                        $tampilkan_tombol_bayar = true; 
                        $pesan_status = "Menunggu Pembayaran"; 
                    }
                ?>

                <div class="card-transaksi" data-aos="fade-up">
                    <img src="image/<?php echo $row['foto_kamar']; ?>" alt="Kamar" class="card-img" onerror="this.src='image/hero image.jpg'">
                    
                    <div class="card-details">
                        <div class="header-transaksi">
                            <div>
                                <h4 class="nama-hotel"><?php echo $row['tipe_kamar']; ?></h4>
                                <span class="tgl-transaksi">
                                    <i class="fas fa-hashtag"></i> ID: <?php echo $row['id_pemesanan']; ?> &bull; 
                                    <i class="far fa-clock"></i> <?php echo date('d M Y', strtotime($row['tgl_pesan'])); ?>
                                </span>
                            </div>
                            <div class="status-badge <?php echo $status_class; ?>">
                                <i class="fas <?php echo $icon_status; ?>"></i> <?php echo $pesan_status; ?>
                            </div>
                        </div>

                        <div class="info-detail">
                            <p><i class="fas fa-calendar-alt" style="width: 20px; color: #a07a51;"></i> Check-in: <strong><?php echo date('d M Y', strtotime($row['tgl_masuk'])); ?></strong></p>
                            <p><i class="fas fa-calendar-check" style="width: 20px; color: #a07a51;"></i> Check-out: <strong><?php echo date('d M Y', strtotime($row['tgl_keluar'])); ?></strong></p>
                        </div>

                        <div class="footer-transaksi">
                            <div class="total-harga">Rp <?php echo number_format($row['total_bayar'], 0, ',', '.'); ?></div>
                            
                            <div class="aksi-wrapper">
                                <?php if($tampilkan_tombol_bayar) { ?>
                                    <a href="konfirmasi_pembayaran.php?id=<?php echo $row['id_transaksi']; ?>" class="btn-aksi btn-bayar">
                                        Bayar <i class="fas fa-chevron-right"></i>
                                    </a>
                                <?php } ?>

                                <?php if ($status_cek == "lunas" || $status_cek == "selesai") { ?>
                                    <a href="cetak_struk.php?id=<?php echo $row['id_transaksi']; ?>" target="_blank" class="btn-aksi btn-cetak">
                                        <i class="fas fa-file-pdf"></i> Struk PDF
                                    </a>
                                <?php } ?>
                                </div>
                        </div>
                    </div>
                </div>
                <?php } ?>

            <?php } else { ?>
                <div class="kosong-state">
                    <i class="fas fa-history" style="font-size: 4em; color: #ddd; margin-bottom: 20px;"></i>
                    <h3>Belum ada riwayat pesanan.</h3>
                    <a href="daftar_kamar.php" class="btn-aksi btn-bayar" style="margin-top: 15px;">Lihat Kamar</a>
                </div>
            <?php } ?>
        </div>
    </section>

    <footer id="kontak">
        <div class="content-container footer-content">
            <div class="footer-logo">
                <img src="image/logo edotel.jpg" alt="eDOTEL SURYALAYA Logo" />
            </div>
            <div class="alamat-info">
                <h3>eDOTEL SURYALAYA</h3>
                <p><strong>Alamat:</strong></p>
                <p>Tanjungsari, Kec. Pagaden, Kab. Tasikmalaya, Jawa Barat 12345</p>
            </div>
            <div class="social-media">
                <p>IKUTI KAMI</p>
                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script> AOS.init(); </script>
    <script src="script.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. MENU TOGGLE MOBILE
            const menuToggle = document.querySelector('.open-toggle');
            const closeToggle = document.querySelector('.close-toggle');
            const navMenu = document.querySelector('.nav-menu');
            if(menuToggle && navMenu){
                menuToggle.addEventListener('click', () => { navMenu.classList.add('active'); });
                closeToggle.addEventListener('click', () => { navMenu.classList.remove('active'); });
            }

            // 2. SWEETALERT LOGOUT
            const logoutLink = document.getElementById('logout-link');
            if(logoutLink) {
                logoutLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Yakin ingin keluar?',
                        text: "Sesi Anda akan berakhir!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#a07a51',
                        confirmButtonText: 'Ya, Keluar!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'logout.php';
                        }
                    });
                });
            }
        });
    </script>
</body>
</html>