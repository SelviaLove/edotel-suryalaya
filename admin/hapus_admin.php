<?php
session_start();
include '../config/koneksi.php';

// 1. Proteksi Login: Pastikan hanya admin yang sudah login yang bisa akses
if (!isset($_SESSION['status_login_admin'])) {
    header("location:login.php");
    exit;
}

// 2. Proteksi Role: Hanya Manager yang boleh menghapus admin lain
if ($_SESSION['role'] != 'manager') {
    echo "<script>alert('Akses Ditolak! Hanya Manager yang boleh menghapus akun.'); window.location='kelola_admin.php';</script>";
    exit;
}

// 3. Ambil ID dari URL
if (isset($_GET['id'])) {
    $id_admin = $_GET['id'];

    // 4. Proteksi Diri Sendiri: Mencegah Manager menghapus akunnya sendiri yang sedang dipakai
    if ($id_admin == $_SESSION['id_admin']) {
        echo "<script>alert('Gagal! Anda tidak bisa menghapus akun Anda sendiri yang sedang aktif.'); window.location='kelola_admin.php';</script>";
        exit;
    }

    // 5. Proses Hapus Data
    $hapus = mysqli_query($koneksi, "DELETE FROM admin WHERE id_admin = '$id_admin'");

    if ($hapus) {
        // Jika berhasil, arahkan kembali dengan pesan sukses
        header("location:kelola_admin.php?pesan=Akun admin berhasil dihapus");
    } else {
        // Jika gagal karena masalah database
        echo "<script>alert('Gagal menghapus data dari database.'); window.location='kelola_admin.php';</script>";
    }
} else {
    // Jika ID tidak ditemukan di URL
    header("location:kelola_admin.php");
}
?>