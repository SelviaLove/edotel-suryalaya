<?php
// 1. MULAI SESI
session_start();
include 'config/koneksi.php';

// --- LOGIKA PHP DENGAN REDIRECT ---
if (!isset($_GET['id'])) {
    echo "<script>alert('ID Transaksi tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$id_transaksi = mysqli_real_escape_string($koneksi, $_GET['id']);

$query = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi = '$id_transaksi'");
$data = mysqli_fetch_array($query);

if (!$data) {
    echo "<script>alert('Data transaksi tidak valid!'); window.location='index.php';</script>";
    exit;
}

$pesan = "";
$status_css = "";

if (isset($_POST['upload'])) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

    $metode = mysqli_real_escape_string($koneksi, $_POST['metode_pembayaran']);
    $file_extension = pathinfo($_FILES["foto_bukti"]["name"], PATHINFO_EXTENSION);
    $nama_file_baru = "bukti_" . $id_transaksi . "_" . date("YmdHis") . "." . $file_extension;
    $target_file = $target_dir . $nama_file_baru;
    
    $check = getimagesize($_FILES["foto_bukti"]["tmp_name"]);

    if($check !== false) {
        if (move_uploaded_file($_FILES["foto_bukti"]["tmp_name"], $target_file)) {
            $update = mysqli_query($koneksi, "UPDATE transaksi SET 
                bukti_bayar = '$nama_file_baru', 
                status_bayar = 'Menunggu Konfirmasi',
                metode_pembayaran = '$metode' 
                WHERE id_transaksi = '$id_transaksi'");
            
            if($update){
                echo "<script>
                        alert('Berhasil! Bukti pembayaran telah dikirim.');
                        window.location='riwayat.php';
                      </script>";
                exit;
            } else {
                $pesan = "Gagal update database: " . mysqli_error($koneksi);
                $status_css = "error";
            }
        } else {
            $pesan = "Gagal upload file.";
            $status_css = "error";
        }
    } else {
        $pesan = "File bukan gambar valid.";
        $status_css = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Konfirmasi Pembayaran - eDOTEL</title>
    
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    
    <style>
        /* CSS Tambahan agar konsisten */
        #navbar { position: fixed; width: 100%; top: 0; z-index: 1000; background-color: #3b2f2d; }
        
        .file-input-wrapper {
            position: relative; overflow: hidden; height: 180px; width: 100%;
            border: 2px dashed #a07a51; border-radius: 8px; display: flex;
            justify-content: center; align-items: center; background: rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }
        #image-preview { display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 10; border-radius: 6px; }
        .file-input-wrapper input[type="file"] { position: absolute; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 20; }
        
        .select-payment {
            width: 100%; padding: 12px; border-radius: 8px; background: #fff; 
            color: #333; border: 1px solid #ddd; margin-bottom: 15px; outline: none;
            font-family: inherit;
        }

        .pembayaran-card {
            background: #fff; padding: 30px; border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <header id="navbar">
        <div class="logo">
            <a href="index.php"><img src="image/logo edotel.jpg" alt="Logo" /></a>
        </div>

        <nav class="nav-menu">
            <div class="menu-header">
                <div class="mobile-logo-container"><img src="image/logo edotel.jpg" alt="Logo" /></div>
                <button class="menu-toggle close-toggle"><i class="fas fa-times"></i></button>
            </div>

            <div class="register-btn-mobile">
                <?php if(isset($_SESSION['status_login']) && $_SESSION['status_login'] == "sudah_login") { ?>
                    <span class="auth-link" style="font-weight: bold; color: #fff;">
                        Halo, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>
                    </span>
                    <span class="auth-separator">|</span>
                    <a href="#" id="logout-link" class="auth-link fas fa-sign-out-alt"> Logout</a>
                <?php } ?>
            </div>

            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#galeri">Galeri</a></li>
                <li><a href="daftar_kamar.php">Kamar</a></li>
                <li><a href="#kontak">Kontak</a></li>
                <li><a href="riwayat.php">Riwayat Transaksi</a></li>
            </ul>
        </nav>

        <button class="menu-toggle open-toggle"><i class="fas fa-bars"></i></button>
    </header>

    <div class="auth-page-container" style="padding-top: 140px; padding-bottom: 100px; min-height: 80vh;">
        <div class="auth-form-card pembayaran-card" style="max-width: 450px; margin: 0 auto;"
             data-aos="zoom-in" data-aos-duration="2000">
            
            <h2 style="text-align: center; color: #3b2f2d; font-weight: bold; margin-bottom: 5px;">Konfirmasi Bayar</h2>
            <p style="text-align: center; color: #888; font-size: 0.9em; margin-bottom: 25px;">
                Transaksi ID: <strong>#<?php echo $id_transaksi; ?></strong>
            </p>

            <div style="background: #fdfaf7; border: 1px solid #eaddcf; padding: 20px; border-radius: 12px; text-align: center; margin-bottom: 25px;">
                <p style="color: #a07a51; margin-bottom: 5px; font-weight: bold;">Total Tagihan:</p>
                <h2 style="color: #3b2f2d; margin: 0; font-size: 1.8em;">Rp <?php echo number_format($data['total_bayar'], 0, ',', '.'); ?></h2>
            </div>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label style="color: #3b2f2d; font-weight: bold; font-size: 0.9em; display: block; margin-bottom: 8px;">Pilih Rekening Tujuan:</label>
                    <select name="metode_pembayaran" class="select-payment" required>
                        <option value="" disabled selected>-- Pilih Tujuan Transfer --</option>
                        <option value="MANDIRI">MANDIRI: 123-456-7890 (a/n eDOTEL)</option>
                        <option value="DANA">DANA: 0812-3456-7890 (a/n eDOTEL)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label style="color: #3b2f2d; font-weight: bold; font-size: 0.9em; display: block; margin-bottom: 8px;">Upload Bukti Transfer:</label>
                    <div class="file-input-wrapper">
                        <input type="file" name="foto_bukti" id="bukti_foto" accept="image/*" required onchange="previewImage()">
                        <div class="upload-placeholder" id="upload-placeholder">
                            <i class="fas fa-camera" style="font-size: 2.5em; color: #a07a51; margin-bottom:10px;"></i>
                            <p style="font-size: 0.9em; color:#888; margin:0;">Ambil Foto atau Pilih File</p>
                        </div>
                        <img id="image-preview" src="" alt="Preview">
                    </div>
                </div>

                <button type="submit" name="upload" class="btn-register-form" style="background: #a07a51; border: none; padding: 15px; width: 100%; border-radius: 8px; color: #fff; font-weight: bold; cursor: pointer; margin-top: 15px;">
                    <i class="fas fa-check-circle"></i> Kirim Konfirmasi
                </button>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="riwayat.php" style="color: #888; text-decoration: none; font-size: 0.9em;"> <i class="fas fa-arrow-left"></i> Kembali ke Riwayat</a>
                </div>
            </form>
        </div>
    </div>  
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
                    <a href="#" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        // AOS dengan durasi 2 detik agar halus
        AOS.init({ duration: 2000, once: true });

        // Preview Gambar
        function previewImage() {
            const fileInput = document.getElementById('bukti_foto');
            const placeholder = document.getElementById('upload-placeholder');
            const preview = document.getElementById('image-preview');
            const file = fileInput.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block'; 
                    placeholder.style.display = 'none'; 
                }
                reader.readAsDataURL(file);
            }
        }
        
        // Menu Toggle
        const menuToggle = document.querySelector('.open-toggle');
        const closeToggle = document.querySelector('.close-toggle');
        const navMenu = document.querySelector('.nav-menu');
        if(menuToggle){
            menuToggle.onclick = () => navMenu.classList.add('active');
            closeToggle.onclick = () => navMenu.classList.remove('active');
        }

        // --- LOGIKA SWEETALERT LOGOUT ---
        const logoutLink = document.getElementById('logout-link');
        if(logoutLink) {
            logoutLink.addEventListener('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Konfirmasi Keluar',
                    text: "Apakah Anda yakin ingin mengakhiri sesi?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#a07a51',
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