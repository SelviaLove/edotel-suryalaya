<?php
session_start();
include '../config/koneksi.php';

// 1. Proteksi Akses: Hanya Manager yang boleh menambah admin
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'manager') {
    header("Location: dashboard.php?pesan=akses_terbatas");
    exit();
}

// 2. Ambil data dari form kelola_admin.php
$nama     = mysqli_real_escape_string($koneksi, $_POST['nama_admin']);
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$pass     = $_POST['password'];
$role     = mysqli_real_escape_string($koneksi, $_POST['role']); // Mengambil role dari form (manager/resepsionis)

// 3. Validasi: Pastikan tidak ada input yang kosong
if (empty($nama) || empty($username) || empty($pass) || empty($role)) {
    header("Location: kelola_admin.php?pesan=gagal");
    exit();
}

// 4. Cek apakah username sudah digunakan
$cek_user = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username'");
if (mysqli_num_rows($cek_user) > 0) {
    // Anda bisa menambah parameter pesan khusus jika username sudah ada
    header("Location: kelola_admin.php?pesan=gagal");
    exit();
}

// 5. Enkripsi MD5 (Sinkron dengan sistem login)
$pass_md5 = md5($pass); 

// 6. Simpan ke Database
$query = "INSERT INTO admin (nama_admin, username, password, role) 
          VALUES ('$nama', '$username', '$pass_md5', '$role')";

if (mysqli_query($koneksi, $query)) {
    // Mengarahkan kembali dengan parameter 'berhasil' untuk memicu alert hijau
    header("Location: kelola_admin.php?pesan=berhasil");
} else {
    // Mengarahkan kembali dengan parameter 'gagal' untuk memicu alert merah
    header("Location: kelola_admin.php?pesan=gagal");
}
?>