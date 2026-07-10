<?php 
// 1. MULAI SESI
session_start();

// Hubungkan ke Database
include 'config/koneksi.php'; 

// Cek status login
$is_logged_in = isset($_SESSION['status_login']) && $_SESSION['status_login'] == "sudah_login";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Kamar - eDOTEL SURYALAYA</title>
    
    <link rel="stylesheet" href="style.css" /> 
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    />

    <style>
        /* --- NAVIGASI AKTIF --- */
        .nav-menu ul li a.active {
            color: #a07a51 !important; 
            font-weight: bold;
            border-bottom: 2px solid #a07a51;
            padding-bottom: 5px;
        }

        /* --- LAYOUT KAMAR --- */
        .room-list-container { padding-top: 100px; min-height: 80vh; }
        .room-list-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
            gap: 25px; padding: 20px; max-width: 1200px; margin: 0 auto;
        }
        
        .room-card {
            border: 1px solid #ddd; border-radius: 8px; overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            /* Animasi hover diperlambat */
            transition: all 0.6s cubic-bezier(0.25, 1, 0.5, 1); 
            position: relative; display: flex; flex-direction: column;
            background: #fff;
        }
        .room-card:hover { transform: translateY(-10px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .room-card-image { width: 100%; height: 220px; object-fit: cover; }
        .room-card-body { padding: 20px; display: flex; flex-direction: column; flex-grow: 1; }

        .status-badge {
            display: inline-block; padding: 6px 12px; border-radius: 0 0 0 8px; 
            color: white; font-size: 0.85em; font-weight: bold;
            position: absolute; top: 0; right: 0; z-index: 10;
        }
        .status-tersedia { background-color: #28a745; }
        .status-penuh { background-color: #dc3545; }
        
        .btn-pesan-kamar {
            display: block; text-align: center; padding: 12px; background: #a07a51; 
            color: white; border-radius: 5px; margin-top: auto; font-weight: bold;
            text-decoration: none; transition: background 0.4s;
        }
        .btn-pesan-kamar:hover:not(.btn-disabled) { background: #8b6842; }
        .btn-disabled { background-color: #ccc !important; pointer-events: none; }
        .room-list-container h2 { text-align:center; margin-bottom: 40px; color:#3b2f2d; font-size: 2em; }
        
        /* --- MODAL LOGIN --- */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.6); display: none; 
            justify-content: center; align-items: center; z-index: 2000;
            backdrop-filter: blur(4px);
        }
        .modal-content {
            background-color: white; padding: 40px; border-radius: 12px;
            width: 90%; max-width: 420px; text-align: center; position: relative;
            animation: modalFadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.9) translateY(30px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-close { position: absolute; top: 15px; right: 20px; font-size: 1.8em; cursor: pointer; color: #999; }
        .modal-buttons a {
            display: block; padding: 14px; margin: 12px 0; border-radius: 6px;
            text-decoration: none; font-weight: bold; transition: 0.3s;
        }
        .btn-login-modal { background-color: #a07a51; color: white; }
        .btn-register-modal { background-color: #f8f9fa; color: #333; border: 1px solid #ddd; }
    </style>
</head>
<body>

<header id="navbar">
    <div class="logo">
        <a href="index.php">
            <img src="image/logo edotel.jpg" alt="Logo eDOTEL" />
        </a>
    </div>

    <nav class="nav-menu">
        <div class="menu-header">
            <div class="mobile-logo-container">
                <img src="image/logo edotel.jpg" alt="Logo Mobile" />
            </div>
            <button class="menu-toggle close-toggle"><i class="fas fa-times"></i></button>
        </div>

        <div class="register-btn-mobile">
            <?php if($is_logged_in) { ?>
                <span class="auth-link" style="font-weight: bold; color: #fff;">
                    Halo, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>
                </span>
                <span class="auth-separator">|</span>
                <a href="#" id="logout-link" class="auth-link fas fa-sign-out-alt"> Logout</a>
            <?php } else { ?>
                <a href="register.php" class="auth-link">Register</a>
                <span class="auth-separator">/</span>
                <a href="login.php" class="auth-link">Sign in</a>
            <?php } ?>
        </div>
        
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#galeri">Galeri</a></li>
            <li><a href="daftar_kamar.php" class="active">Kamar</a></li>
            <li><a href="index.php#kontak">Kontak</a></li>
            <li><a href="riwayat.php">Riwayat Transaksi</a></li>
        </ul>
    </nav>

    <button class="menu-toggle open-toggle"><i class="fas fa-bars"></i></button>
</header>

<main class="room-list-container">
    <h2 data-aos="fade-down">Pilihan Kamar Terbaik</h2>
    <div class="room-list-content">
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM kamar ORDER BY no_kamar ASC");
        while ($data = mysqli_fetch_array($query)) {
            $is_available = ($data['status_kamar'] == 'Tersedia');
            $badge_class = $is_available ? 'status-tersedia' : 'status-penuh';
            $btn_class = $is_available ? '' : 'btn-disabled';
            
            if ($is_available) {
                if ($is_logged_in) {
                    $link_action = "form_booking.php?id_kamar=" . $data['id_kamar']; 
                    $btn_trigger = "";
                } else {
                    $link_action = "#";
                    $btn_trigger = "open-login-modal";
                }
                $text_btn = "Lihat Detail & Pesan";
            } else {
                $link_action = "#";
                $btn_trigger = "";
                $text_btn = "Kamar Penuh";
            }
        ?>
        <div class="room-card" data-aos="fade-up">
            <span class="status-badge <?php echo $badge_class; ?>"><?php echo $data['status_kamar']; ?></span>
            <img src="image/<?php echo htmlspecialchars($data['foto_kamar']); ?>" class="room-card-image" onerror="this.src='https://via.placeholder.com/400x300?text=Kamar+eDotel'">
            <div class="room-card-body">
                <div class="main-info">
                    <h3>No. <?php echo htmlspecialchars($data['no_kamar']); ?></h3>
                    <p style="font-weight:bold; color:#a07a51; margin-bottom:15px;"><?php echo htmlspecialchars($data['tipe_kamar']); ?></p>
                </div>
                <p>Harga: <strong>Rp <?php echo number_format($data['harga_dasar'], 0, ',', '.'); ?></strong> / Malam</p>
                <a href="<?php echo $link_action; ?>" 
                   class="btn-pesan-kamar <?php echo $btn_trigger; ?> <?php echo $btn_class; ?>" 
                   data-id-kamar="<?php echo $data['id_kamar']; ?>">
                    <?php echo $text_btn; ?>
                </a>
            </div>
        </div>
        <?php } ?>
    </div>
</main>

<div id="loginModal" class="modal-overlay">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <i class="fas fa-lock" style="font-size: 3em; color: #a07a51; margin-bottom: 20px;"></i>
        <h3>Anda Belum Login</h3>
        <p>Silakan masuk atau daftar akun untuk melanjutkan pemesanan.</p>
        <div class="modal-buttons">
            <a href="login.php" id="modalLoginLink" class="btn-login-modal">Masuk (Login)</a>
            <a href="register.php" class="btn-register-modal">Daftar (Register)</a>
        </div>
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
    // Inisialisasi AOS (Animasi diperlambat ke 1.5 detik)
    AOS.init({
        duration: 1500, 
        once: true,
        offset: 100
    });

    document.addEventListener('DOMContentLoaded', () => {
        // 1. LOGIKA MODAL LOGIN
        const modal = document.getElementById('loginModal');
        const closeBtn = document.querySelector('.modal-close');
        const triggerBtns = document.querySelectorAll('.open-login-modal');
        const loginRedirect = document.getElementById('modalLoginLink');

        triggerBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const idKamar = btn.getAttribute('data-id-kamar');
                loginRedirect.href = `login.php?redirect=form_booking&id_kamar=${idKamar}`;
                modal.style.display = 'flex';
            });
        });

        closeBtn.onclick = () => modal.style.display = 'none';
        window.onclick = (e) => { if(e.target == modal) modal.style.display = 'none'; };

        // 2. LOGOUT SWEETALERT (Warna Merah & Konfirmasi Baru)
        const logoutLink = document.getElementById('logout-link');
        if(logoutLink) {
            logoutLink.addEventListener('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin keluar?',
                    text: "Sesi Anda akan berakhir!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545', // Warna Merah
                    cancelButtonColor: '#a07a51',
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal',
                    reverseButtons: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'logout.php';
                    }
                });
            });
        }

        // 3. MENU MOBILE
        const openMenu = document.querySelector('.open-toggle');
        const closeMenu = document.querySelector('.close-toggle');
        const nav = document.querySelector('.nav-menu');
        
        openMenu.onclick = () => nav.classList.add('active');
        closeMenu.onclick = () => nav.classList.remove('active');
    });
</script>
</body>
</html>