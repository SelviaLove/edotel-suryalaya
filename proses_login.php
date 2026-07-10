<?php 
session_start();
include 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password_input = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM tamu WHERE email = '$email'");
    $hitung = mysqli_num_rows($query);

    if ($hitung > 0) {
        $data = mysqli_fetch_array($query);

        if (password_verify($password_input, $data['password'])) {
            // Simpan Session
            $_SESSION['id_tamu'] = $data['id_tamu'];
            $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
            $_SESSION['status_login'] = "sudah_login"; 

            // TAMPILKAN SWEETALERT DI SINI SEBELUM PINDAH
            echo "
            <!DOCTYPE html>
            <html>
            <head>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            </head>
            <body>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Berhasil!',
                        text: 'Selamat Datang, " . htmlspecialchars($data['nama_lengkap']) . "',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(function() {
                        window.location.href = 'index.php';
                    });
                </script>
            </body>
            </html>";
            exit();
        } else {
            echo "<script>window.location.href='login.php?pesan=gagal';</script>";
            exit();
        }
    } else {
        echo "<script>window.location.href='login.php?pesan=tidak_ada';</script>";
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>