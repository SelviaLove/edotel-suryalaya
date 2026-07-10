<?php
include 'config/koneksi.php';

// Ambil data dari parameter URL
$id_kamar = isset($_GET['id_kamar']) ? mysqli_real_escape_string($koneksi, $_GET['id_kamar']) : '';
$cin      = isset($_GET['check_in']) ? mysqli_real_escape_string($koneksi, $_GET['check_in']) : '';
$cout     = isset($_GET['check_out']) ? mysqli_real_escape_string($koneksi, $_GET['check_out']) : '';

if($id_kamar && $cin && $cout) {
   
    
    $query = mysqli_query($koneksi, "SELECT id_pemesanan FROM pemesanan 
        WHERE id_kamar = '$id_kamar' 
        AND status_pemesanan != 'Dibatalkan' 
        AND NOT (tgl_keluar <= '$cin' OR tgl_masuk >= '$cout')");

    if (mysqli_num_rows($query) > 0) {
        // Jika ditemukan baris, berarti sudah ada pesanan (Penuh)
        echo json_encode(['status' => 'penuh']);
    } else {
        // Jika tidak ditemukan, berarti kosong (Tersedia)
        echo json_encode(['status' => 'tersedia']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Parameter tidak lengkap']);
}
?>