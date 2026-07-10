<?php 
session_start();
include 'config/koneksi.php';

// --- 1. CEK AKSES ---
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: daftar_kamar.php?alert=akses_ditolak");
    exit();
}

// --- 2. TANGKAP DATA ---
$id_kamar     = $_POST['id_kamar'];
$check_in     = $_POST['check_in'];
$check_out    = $_POST['check_out'];
$nik          = $_POST['NIK'];
$alamat       = $_POST['Alamat'];
$nama_pemesan = $_POST['nama_pemesan'];
$jumlah_tamu  = $_POST['jumlah_tamu'];
$harga_dasar  = $_POST['harga_dasar']; 

// --- 3. AMBIL DATA KAMAR ---
$query = mysqli_query($koneksi, "SELECT * FROM kamar WHERE id_kamar = '$id_kamar'");
$kamar = mysqli_fetch_assoc($query);

if (!$kamar) {
    echo "Data kamar tidak valid.";
    exit();
}

// --- 4. PERHITUNGAN HARGA ---
$tgl1 = new DateTime($check_in);
$tgl2 = new DateTime($check_out);
$jarak = $tgl2->diff($tgl1);
$jumlah_malam = $jarak->days;
if ($jumlah_malam < 1) { $jumlah_malam = 1; }

$harga_kamar_total = $jumlah_malam * $harga_dasar;
$diskon            = 0; 
$total_bayar       = $harga_kamar_total  - $diskon;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan - eDOTEL SURYALAYA</title>
    
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        /* CSS Halaman Konfirmasi - Font otomatis mengikuti style.css */
        .review-container { 
            padding-top: 140px; 
            padding-bottom: 60px;
            max-width: 650px; 
            margin: 0 auto; 
            padding-left: 20px;
            padding-right: 20px;
        }

        .page-title { 
            text-align: center; 
            margin-bottom: 30px;
            font-size: 2.2rem;
            font-weight: bold;
            color: #3b2f2d;
        }

        .room-card-review { 
            background: #fff; border-radius: 12px; overflow: hidden; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 25px;
            border: 1px solid #eee;
        }
        .room-img-review { width: 100%; height: 250px; object-fit: cover; }
        
        .info-label { font-weight: bold; font-size: 0.9em; color: #a07a51; margin-bottom: 8px; display: block; }
        .info-box { 
            background: #fff; border: 1px solid #ddd; padding: 12px 15px; 
            border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center;
        }
        .info-box i { margin-right: 12px; color: #a07a51; width: 20px; text-align: center; }

        /* FITUR DISKON/VOUCHER */
        .voucher-box {
            background: #fff; border: 2px dashed #a07a51; padding: 15px; border-radius: 12px; margin-bottom: 25px;
        }
        .v-input-group { display: flex; gap: 10px; margin-top: 8px; }
        .v-input-group input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 8px; }
        .btn-v { background: #3b2f2d; color: #fff; border: none; padding: 0 20px; border-radius: 8px; cursor: pointer; font-weight: bold; }

        .price-summary { 
            background: #3b2f2d; color: #fff; padding: 25px; border-radius: 12px; 
            margin-top: 20px;
        }
        .price-row { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .total-row { 
            border-top: 1px solid rgba(255,255,255,0.2); padding-top: 15px; 
            margin-top: 15px; font-weight: bold; font-size: 1.4em; color: #dcbfa4;
        }

        .action-bar {
            display: flex; justify-content: space-between; align-items: center;
            background: #fff; padding: 20px; border-radius: 12px;
            margin-top: 30px; border: 1px solid #ddd;
        }
        .btn-pay { 
            background: #a07a51; color: #fff; padding: 15px 40px; 
            border: none; border-radius: 8px; font-weight: bold; cursor: pointer;
            transition: 0.3s;
        }
        .btn-pay:hover { background: #8b6842; transform: scale(1.02); }

        #navbar { position: fixed; top: 0; width: 100%; z-index: 1000; }
    </style>
</head>
<body>

<header id="navbar">
    <div class="logo">
        <a href="index.php"><img src="image/logo edotel.jpg" alt="Logo" /></a>
    </div>
    <nav class="nav-menu">
        <div class="menu-header">
            <div class="mobile-logo-container"><img src="image/logo edotel.jpg" alt="Logo Mobile" /></div>
            <button class="menu-toggle close-toggle"><i class="fas fa-times"></i></button>
        </div>
        <div class="register-btn-mobile">
            <?php if(isset($_SESSION['status_login']) && $_SESSION['status_login'] == "sudah_login") { ?>
                <span class="auth-link" style="color: #fff; font-weight: bold;">Halo, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></span>
                <span class="auth-separator">|</span>
                <a href="#" id="logout-link" class="auth-link fas fa-sign-out-alt"> Logout</a>
            <?php } ?>
        </div>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#galeri">Galeri</a></li>
            <li><a href="daftar_kamar.php">Kamar</a></li>
            <li><a href="index.php#kontak">Kontak</a></li>
            <li><a href="riwayat.php">Riwayat Transaksi</a></li>
        </ul>
    </nav>
    <button class="menu-toggle open-toggle"><i class="fas fa-bars"></i></button>
</header>

<main class="review-container">
    <h2 class="page-title" data-aos="fade-down" data-aos-duration="2000">Konfirmasi Pesanan</h2>

    <div class="room-card-review" data-aos="fade-up" data-aos-duration="2000">
        <img src="image/<?php echo $kamar['foto_kamar']; ?>" class="room-img-review">
        <div style="padding: 20px;">
            <h3 style="margin:0;"><?php echo $kamar['tipe_kamar']; ?> - No. <?php echo $kamar['no_kamar']; ?></h3>
            <p style="color: #a07a51; font-weight: bold; margin-top: 5px;"><?php echo $jumlah_malam; ?> Malam Menginap</p>
        </div>
    </div>

    <div data-aos="fade-up" data-aos-duration="2000">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div>
                <span class="info-label">Check-in</span>
                <div class="info-box"><i class="far fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($check_in)); ?></div>
            </div>
            <div>
                <span class="info-label">Check-out</span>
                <div class="info-box"><i class="far fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($check_out)); ?></div>
            </div>
        </div>
        <span class="info-label">Detail Pemesan</span>
        <div class="info-box"><i class="fas fa-user"></i> <?php echo htmlspecialchars($nama_pemesan); ?></div>
        <div class="info-box"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($alamat); ?></div>
    </div>

    <div class="voucher-box" data-aos="fade-up" data-aos-duration="2000">
        <span class="info-label" style="margin:0;"><i class="fas fa-ticket-alt"></i> Gunakan Kode Voucher</span>
        <div class="v-input-group">
            <input type="text" placeholder="Masukkan kode promo...">
            <button type="button" class="btn-v" onclick="Swal.fire('Info','Fitur diskon akan segera hadir!','info')">Cek</button>
        </div>
    </div>

    <div class="price-summary" data-aos="zoom-in" data-aos-duration="2000">
        <div class="price-row">
            <span>Harga Kamar (x<?php echo $jumlah_malam; ?>)</span>
            <span>Rp <?php echo number_format($harga_kamar_total, 0, ',', '.'); ?></span>
        </div>
        <div class="price-row" style="color: #2ecc71;">
            <span>Potongan Diskon</span>
            <span>-Rp <?php echo number_format($diskon, 0, ',', '.'); ?></span>
        </div>
        <div class="price-row total-row">
            <span>Total Pembayaran</span>
            <span>Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></span>
        </div>
    </div>

    <div class="action-bar" data-aos="fade-up" data-aos-duration="2000">
        <div>
            <small>Grand Total</small>
            <div style="font-size: 1.4em; font-weight: bold; color: #a07a51;">Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></div>
        </div>
        <form action="proses_booking.php" method="POST">
            <input type="hidden" name="id_kamar" value="<?php echo $id_kamar; ?>">
            <input type="hidden" name="check_in" value="<?php echo $check_in; ?>">
            <input type="hidden" name="check_out" value="<?php echo $check_out; ?>">
            <input type="hidden" name="nama_pemesan" value="<?php echo htmlspecialchars($nama_pemesan); ?>">
            <input type="hidden" name="NIK" value="<?php echo htmlspecialchars($nik); ?>">
            <input type="hidden" name="Alamat" value="<?php echo htmlspecialchars($alamat); ?>">
            <input type="hidden" name="jumlah_tamu" value="<?php echo $jumlah_tamu; ?>">
            <input type="hidden" name="total_bayar" value="<?php echo $total_bayar; ?>">
            <button type="submit" class="btn-pay">Bayar Sekarang</button>
        </form>
    </div>
</main>

<footer id="kontak">
    <div class="content-container footer-content">
        <div class="footer-logo"><img src="image/logo edotel.jpg" /></div>
        <div class="alamat-info">
            <h3>eDOTEL SURYALAYA</h3>
            <p>Tanjungsari, Kec. Pagaden, Kab. Tasikmalaya, Jawa Barat Indonesia</p>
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
<script>
    // PERLAMBAT ANIMASI AOS (2 detik)
    AOS.init({ 
        duration: 2000,
        once: true 
    });

    // LOGIKA MENU MOBILE
    const openBtn = document.querySelector('.open-toggle');
    const closeBtn = document.querySelector('.close-toggle');
    const menu = document.querySelector('.nav-menu');
    if(openBtn) openBtn.onclick = () => menu.classList.add('active');
    if(closeBtn) closeBtn.onclick = () => menu.classList.remove('active');

    // LOGIKA LOGOUT DENGAN SWEETALERT
    const logoutLink = document.getElementById('logout-link');
    if(logoutLink) {
        logoutLink.addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Apakah Anda yakin ingin mengakhiri sesi?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#a07a51',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'logout.php';
                }
            });
        });
    }
</script>
</body>
</html>