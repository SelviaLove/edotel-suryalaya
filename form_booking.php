<?php 
// 1. MULAI SESI
session_start();

// 2. Hubungkan ke Database
include 'config/koneksi.php'; 

// 3. Cek apakah user sudah login
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] != "sudah_login") {
    if (isset($_GET['id_kamar'])) {
        $id_kamar = htmlspecialchars($_GET['id_kamar']);
        header("Location: login.php?redirect=form_booking&id_kamar=$id_kamar");
    } else {
        header("Location: login.php?alert=belum_login");
    }
    exit();
}

$id_user = $_SESSION['id_tamu'];
$nama_user = $_SESSION['nama_lengkap'];

// 4. Ambil ID Kamar dari URL
if (!isset($_GET['id_kamar']) || empty($_GET['id_kamar'])) {
    header("Location: daftar_kamar.php?alert=tidak_ada_kamar");
    exit();
}

$id_kamar_pilih = $_GET['id_kamar'];
$stmt = $koneksi->prepare("SELECT * FROM kamar WHERE id_kamar = ?");
$stmt->bind_param("i", $id_kamar_pilih);
$stmt->execute();
$query_kamar = $stmt->get_result();
$kamar = $query_kamar->fetch_assoc();

if (!$kamar || $kamar['status_kamar'] !== 'Tersedia') {
    header("Location: daftar_kamar.php?alert=kamar_tidak_valid");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Form Pemesanan - Kamar <?php echo htmlspecialchars($kamar['no_kamar']); ?></title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="booking.css">
    <style>
        #status-msg { margin-top: 8px; font-weight: bold; font-size: 0.85em; display: none; padding: 5px; border-radius: 4px; }
        .tersedia { color: #28a745; background: #eaffea; border: 1px solid #28a745; }
        .penuh { color: #dc3545; background: #ffeaea; border: 1px solid #dc3545; }
        .btn-submit:disabled { background-color: #ccc !important; cursor: not-allowed; opacity: 0.7; }
    </style>
</head>
<body>

<?php if (isset($_GET['error'])): ?>
    <script>alert("Peringatan: <?php echo htmlspecialchars($_GET['error']); ?>");</script>
<?php endif; ?>

<header id="navbar">
    <div class="logo">
        <a href="index.php"><img src="image/logo edotel.jpg" alt="eDOTEL SURYALAYA Logo" /></a>
    </div>

    <nav class="nav-menu">
        <div class="menu-header">
            <div class="mobile-logo-container"><img src="image/logo edotel.jpg" alt="Logo Mobile" /></div>
            <button class="menu-toggle close-toggle" aria-label="Tutup navigasi" aria-expanded="true"><i class="fas fa-times"></i></button>
        </div>
        
        <div class="register-btn-mobile">
            <?php if(isset($_SESSION['status_login']) && $_SESSION['status_login'] == "sudah_login") { ?>
                <span class="auth-link" style="font-weight: bold; color: #fff;">Halo, <?php echo htmlspecialchars($nama_user); ?></span>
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
    <button class="menu-toggle open-toggle" aria-label="Buka navigasi" aria-expanded="false"><i class="fas fa-bars"></i></button>
</header>

<main class="booking-container">
    <h2 style="text-align:center; color:#3b2f2d; margin-bottom: 30px;" data-aos="zoom-in">Form Pemesanan Kamar</h2>
    
    <div class="booking-grid">
        <div class="booking-form-area" data-aos="fade-up">
            <h3>Input Data Booking</h3>
            
            <form action="review_booking.php" method="POST" id="formBooking">
                <input type="hidden" name="id_kamar" id="id_kamar" value="<?php echo htmlspecialchars($kamar['id_kamar']); ?>">
                <input type="hidden" name="harga_dasar" value="<?php echo htmlspecialchars($kamar['harga_dasar']); ?>">

                <div class="form-group">
                    <label for="check_in">Tanggal Check-in</label>
                    <input type="date" id="check_in" name="check_in" required min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label for="check_out">Tanggal Check-out</label>
                    <input type="date" id="check_out" name="check_out" required>
                    <div id="status-msg"></div>
                </div>

                <div class="form-group">
                    <label for="nama_pemesan">Nama Pemesan</label>
                    <input type="text" id="nama_pemesan" name="nama_pemesan" value="<?php echo htmlspecialchars($nama_user); ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="NIK">NIK</label>
                    <input type="text" id="NIK" name="NIK" placeholder="Masukkan 16 digit NIK" maxlength="16" required oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                </div>

                <div class="form-group">
                    <label for="Alamat">Alamat</label>
                    <input type="text" id="Alamat" name="Alamat" placeholder="Masukkan alamat lengkap" required>
                </div>

                <div class="form-group">
                    <label for="jumlah_kamar">Jumlah Kamar Dipesan</label>
                    <input type="number" id="jumlah_kamar" name="jumlah_kamar" value="1" readonly> 
                </div>

                <div class="form-group">
                    <label for="jumlah_tamu">Jumlah Tamu</label>
                    <input type="number" id="jumlah_tamu" name="jumlah_tamu" min="1" max="<?php echo htmlspecialchars($kamar['kapasitas']); ?>" required>
                    <small>Maksimal tamu: <?php echo htmlspecialchars($kamar['kapasitas']); ?> orang.</small>
                </div>

                <button type="submit" class="btn-submit" id="btnPesan">
                    <i class="fas fa-cash-register"></i> Pesan
                </button>
            </form>
        </div>
        
        <div class="booking-detail-area detail-card" data-aos="fade-up" data-aos-delay="200">
            <h4>Konfirmasi Pilihan Kamar</h4>
            <img src="image/<?php echo htmlspecialchars($kamar['foto_kamar']); ?>" alt="Foto Kamar" onerror="this.src='https://via.placeholder.com/300x200?text=Kamar'">
            <p style="font-size:1.2em; font-weight:bold;">Room #<?php echo htmlspecialchars($kamar['no_kamar']); ?></p>
            
            <h5>Fasilitas :</h5>
            <ul>
                <?php 
                $fasilitas_raw = $kamar['deskripsi'];
                $fasilitas_list = explode("\n", $fasilitas_raw);
                foreach ($fasilitas_list as $fasilitas) {
                    $fasilitas_trim = trim($fasilitas);
                    if (!empty($fasilitas_trim)) {
                        if (substr($fasilitas_trim, 0, 1) === '-') {
                             $fasilitas_trim = trim(substr($fasilitas_trim, 1));
                        }
                        echo "<li>" . htmlspecialchars($fasilitas_trim) . "</li>";
                    }
                }
                ?>
            </ul>

            <p style="margin-bottom: 20px;">Maksimal untuk <strong><?php echo htmlspecialchars($kamar['kapasitas']); ?> orang</strong></p>
            <hr>
            <h5 style="font-size:1.2em; color: #a07a51;">Rp <?php echo number_format($kamar['harga_dasar'], 0, ',', '.'); ?> / malam</h5>
        </div>
    </div>
</main>

<footer id="kontak">
    <div class="content-container footer-content">
        <div class="footer-logo"><img src="image/logo edotel.jpg" alt="Logo" /></div>
        <div class="alamat-info">
            <h3>eDOTEL SURYALAYA</h3>
            <p><strong>Alamat:</strong> Tanjungsari, Kec. Pagaden, Kab. Tasikmalaya, Jawa Barat Indonesia</p>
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
    // 1. Durasi AOS diperlambat ke 1500ms
    AOS.init({ 
        duration: 1500,
        once: true 
    });
    
    document.addEventListener('DOMContentLoaded', () => {
        // 2. Notifikasi Logout Merah
        const logoutLink = document.getElementById('logout-link');
        if(logoutLink) {
            logoutLink.addEventListener('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin keluar?',
                    text: "Sesi Anda akan berakhir!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545', // Merah
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'logout.php';
                    }
                });
            });
        }

        // KODE ASLI LOGIKA BOOKING (TIDAK DISENTUH)
        const cinInput = document.getElementById('check_in');
        const coutInput = document.getElementById('check_out');
        const msg = document.getElementById('status-msg');
        const btn = document.getElementById('btnPesan');
        const idK = document.getElementById('id_kamar').value;

        async function cekKetersediaan() {
            if (cinInput.value && coutInput.value) {
                msg.style.display = 'block';
                msg.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengecek...';
                msg.className = '';

                try {
                    const response = await fetch(`cek_ketersediaan_kamar.php?id_kamar=${idK}&check_in=${cinInput.value}&check_out=${coutInput.value}`);
                    const data = await response.json();

                    if (data.status === 'penuh') {
                        msg.innerHTML = '❌ Maaf, kamar sudah penuh.';
                        msg.className = 'penuh';
                        btn.disabled = true;
                    } else {
                        msg.innerHTML = '✅ Kamar tersedia!';
                        msg.className = 'tersedia';
                        btn.disabled = false;
                    }
                } catch (e) {
                    msg.innerHTML = 'Gagal menghubungi server.';
                }
            }
        }

        cinInput.addEventListener('change', function() {
            coutInput.min = this.value;
            cekKetersediaan();
        });
        coutInput.addEventListener('change', cekKetersediaan);

        const openBtn = document.querySelector('.open-toggle');
        const closeBtn = document.querySelector('.close-toggle');
        const menu = document.querySelector('.nav-menu');
        if(openBtn) openBtn.onclick = () => menu.classList.add('active');
        if(closeBtn) closeBtn.onclick = () => menu.classList.remove('active');
    });
</script>
</body>
</html>