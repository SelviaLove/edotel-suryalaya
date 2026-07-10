<?php
session_start();
include '../config/koneksi.php';

// Jika sudah login, langsung lempar ke index
if (isset($_SESSION['status_login_admin'])) {
    header("location:index.php");
    exit;
}

$status_login = ""; // Variabel untuk menampung status login

// Jika tombol login ditekan
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['user']);
    $password = md5($_POST['pass']); 

    // Cek kecocokan username & password
    $ambil = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    $akun_cocok = mysqli_num_rows($ambil);

    if ($akun_cocok > 0) {
        $data = mysqli_fetch_assoc($ambil);
        
        // Simpan Session
        $_SESSION['status_login_admin'] = true;
        $_SESSION['id_admin']   = $data['id_admin'];
        $_SESSION['nama_admin'] = $data['nama_admin'];
        $_SESSION['username']   = $data['username'];
        $_SESSION['role']       = $data['role']; 

        $status_login = "berhasil";
        $nama_admin = $data['nama_admin'];
    } else {
        $status_login = "gagal";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Edotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background-color: #f0f2f5;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .card-header {
            background-color: #5D4037;
            color: white;
            padding: 35px 20px;
            text-align: center;
            border: none;
        }
        .btn-brown {
            background-color: #5D4037;
            color: white;
            padding: 12px;
            font-weight: bold;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-brown:hover {
            background-color: #4E342E;
            color: white;
            transform: translateY(-2px);
        }
        .form-control:focus {
            border-color: #5D4037;
            box-shadow: 0 0 0 0.25rem rgba(93, 64, 55, 0.25);
        }
    </style>
</head>
<body>

    <div class="card login-card">
        <div class="card-header">
            <h2 class="mb-0 fw-bold"><i class="fas fa-hotel me-2"></i>EDOTEL</h2>
            <small class="opacity-75">Suryalaya Administrator System</small>
        </div>
        <div class="card-body p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                        <input type="text" class="form-control" name="user" placeholder="Username" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" class="form-control" name="pass" placeholder="********" required>
                    </div>
                </div>

                <div class="d-grid">
                    <button class="btn btn-brown" type="submit" name="login">
                        <i class="fas fa-sign-in-alt me-2"></i>MASUK SEKARANG
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    // Logika SweetAlert berdasarkan hasil PHP
    <?php if ($status_login == "berhasil"): ?>
        Swal.fire({
            title: 'Login Berhasil!',
            text: 'Selamat datang kembali, <?php echo $nama_admin; ?>',
            icon: 'success',
            confirmButtonColor: '#5D4037',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location.href = 'index.php';
        });
    <?php elseif ($status_login == "gagal"): ?>
        Swal.fire({
            title: 'Login Gagal',
            text: 'Username atau Password salah!',
            icon: 'error',
            confirmButtonColor: '#5D4037'
        });
    <?php endif; ?>
    </script>

</body>
</html>