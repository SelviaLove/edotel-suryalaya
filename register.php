<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Akun Baru - eDOTEL SURYALAYA</title>
    <link rel="stylesheet" href="register.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>
    <header id="navbar" class="auth-page-header">
        <a href="index.php" class="mobile-back-logo" aria-label="Kembali ke Beranda">
             <img src="image/logo edotel.jpg" alt="Logo eDOTEL SURYALAYA" />
        </a>
    </header>

    <main class="auth-page-container">
        <div class="auth-header-logo-container">
            <img src="image/logo edotel.jpg" alt="Logo eDOTEL" class="auth-logo-main">
            <h2>eDOTEL SURYALAYA</h2>
        </div>
        
        <div class="auth-form-card">
            <h3>Daftar Akun Baru</h3>
            
            <form action="proses_register.php" method="POST">
                
                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" 
                           placeholder="contoh: nama@gmail.com" 
                           required 
                           pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                           title="Masukkan email lengkap dengan domain (contoh: .com, .id, .net)"
                           autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama_lengkap" 
                           placeholder="Masukkan nama sesuai KTP" 
                           required autocomplete="name">
                </div>

                <div class="form-group">
                    <label for="telepon">Nomor Telepon</label>
                    <input type="tel" id="telepon" name="no_telp" 
                           placeholder="Contoh: 081234567890" 
                           required 
                           pattern="[0-9]{10,13}" 
                           title="Masukkan 10-13 digit nomor telepon (hanya angka)"
                           autocomplete="tel">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-input-group">
                        <input type="password" id="password" name="password" 
                               required placeholder="Min. 8 Karakter" 
                               minlength="8">
                        <span class="password-toggle"><i class="fas fa-eye-slash"></i></span>
                    </div>
                </div>

                <button type="submit" class="btn-register-form">Register Sekarang</button>
            </form>

            <p class="login-prompt">
                Sudah punya akun? <a href="login.php">Masuk di sini</a>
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
        // Toggle Mata Password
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

        // Tambahan: Validasi Real-time sederhana sebelum submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            if(!email.includes('.')) {
                alert('Email harus memiliki domain yang valid (seperti .com atau .id)');
                e.preventDefault(); // Batalkan pengiriman form
            }
        });
    </script>
</body>
</html>