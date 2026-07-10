<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk Akun - eDOTEL SURYALAYA</title>
    
    <link rel="stylesheet" href="register.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <header id="navbar" class="auth-page-header">
        <a href="index.php" class="mobile-back-logo">
             <img src="image/logo edotel.jpg" alt="Logo eDOTEL" />
        </a>
       
    </header>

    <main class="auth-page-container">
        <div class="auth-header-logo-container">
            <img src="image/logo edotel.jpg" alt="Logo eDOTEL" class="auth-logo-main">
            <h2>eDOTEL SURYALAYA</h2>
        </div>
        
        <div class="auth-form-card">
            <h3>Masuk ke Akun Anda</h3>
            
            <form action="proses_login.php" method="POST">
                <div class="form-group">
                    <label for="email">Alamat email</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email terdaftar" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-input-group">
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                        <span class="password-toggle" style="cursor: pointer;">
                            <i class="fas fa-eye-slash"></i>
                        </span>
                    </div>
                    <a href="lupa_password.html" class="forgot-password-link">Lupa password?</a>
                </div>

                <button type="submit" class="btn-register-form">Masuk</button>
            </form>

            <p class="login-prompt">
                Belum punya akun? <a href="register.php">Daftar sekarang</a>
            </p>
        </div>
    </main>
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
    <script>
        // 1. Logika Toggle Mata Password
        const passwordToggle = document.querySelector('.password-toggle');
        const passwordInput = document.getElementById('password');

        passwordToggle.addEventListener('click', function() {
            const icon = this.querySelector('i');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                passwordInput.type = 'password';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            }
        });

        // 2. Logika Notifikasi SweetAlert
        document.addEventListener('DOMContentLoaded', function() {
            const params = new URLSearchParams(window.location.search);
            const pesan = params.get('pesan');

            if (pesan === 'gagal') {
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal',
                    text: 'Password salah. Silakan coba lagi.',
                    confirmButtonColor: '#5D4037'
                });
            } else if (pesan === 'tidak_ada') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Akun Tidak Ditemukan',
                    text: 'Email ini belum terdaftar.',
                    confirmButtonColor: '#5D4037'
                });
            } else if (pesan === 'logout') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Logout',
                    text: 'Terima kasih telah berkunjung.',
                    timer: 2500,
                    showConfirmButton: false
                });
            }

            // Bersihkan parameter URL setelah alert muncul
            if (pesan) {
                window.history.replaceState({}, document.title, window.location.pathname);
            }
        });
    </script>
    
</body>
</html>