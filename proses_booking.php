<?php
session_start();
include 'config/koneksi.php'; 

// Cek Metode dan Session Login
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: daftar_kamar.php?alert=invalid_method");
    exit();
}

if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] != "sudah_login") {
    header("Location: login.php?alert=session_expired");
    exit();
}

// 1. Ambil Data dari Form
$id_user = $_SESSION['id_tamu']; 
$id_kamar = mysqli_real_escape_string($koneksi, $_POST['id_kamar']);
$nik = mysqli_real_escape_string($koneksi, $_POST['NIK']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['Alamat']);
$check_in_str = mysqli_real_escape_string($koneksi, $_POST['check_in']);
$check_out_str = mysqli_real_escape_string($koneksi, $_POST['check_out']);
$jumlah_tamu = mysqli_real_escape_string($koneksi, $_POST['jumlah_tamu']);

// 2. Ambil Harga & Kapasitas dari Database (Tabel KAMAR)
$query_kamar_data = mysqli_query($koneksi, "SELECT harga_dasar, kapasitas FROM kamar WHERE id_kamar = '$id_kamar'");
$data_kamar = mysqli_fetch_assoc($query_kamar_data);

if (!$data_kamar) {
    header("Location: form_booking.php?id_kamar=$id_kamar&alert=kamar_tidak_ditemukan");
    exit();
}
$harga_per_malam_saat_ini = $data_kamar['harga_dasar']; 

// Validasi Tanggal
$check_in = new DateTime($check_in_str);
$check_out = new DateTime($check_out_str);
$today = new DateTime(date('Y-m-d'));

if ($check_in >= $check_out || $check_in < $today || empty($nik) || empty($alamat)) {
    header("Location: form_booking.php?id_kamar=$id_kamar&alert=data_invalid");
    exit();
}

// Hitung Total Bayar
$interval = $check_in->diff($check_out);
$jumlah_malam = $interval->days;
$total_bayar = $jumlah_malam * $harga_per_malam_saat_ini;

// --- MULAI TRANSAKSI ---
mysqli_begin_transaction($koneksi);

try {
    // A. Update Data Tamu (NIK & Alamat)
    $update_tamu = "UPDATE tamu SET nik = '$nik', alamat = '$alamat' WHERE id_tamu = '$id_user'";
    if (!mysqli_query($koneksi, $update_tamu)) throw new Exception("Gagal update tamu: " . mysqli_error($koneksi));
    
    // B. Insert Header Pemesanan
    $tgl_pesan = date('Y-m-d');
    $status_pemesanan = 'Pending'; 

    $insert_pemesanan = "INSERT INTO pemesanan (
        id_tamu, id_kamar, tgl_pesan, tgl_masuk, tgl_keluar, 
        jumlah_malam, harga_dasar, jumlah_tamu, status_pemesanan
    ) VALUES (
        '$id_user', '$id_kamar', '$tgl_pesan', '$check_in_str', '$check_out_str', 
        '$jumlah_malam', '$harga_per_malam_saat_ini', '$jumlah_tamu', '$status_pemesanan'
    )";

    if (!mysqli_query($koneksi, $insert_pemesanan)) {
        throw new Exception("Gagal Insert Pemesanan: " . mysqli_error($koneksi));
    }
    $id_pemesanan_baru = mysqli_insert_id($koneksi); 

    // C. Insert Detail Pemesanan
    $insert_detail = "INSERT INTO detail_pemesanan (
        id_pemesanan, 
        id_kamar, 
        tgl_check_in, 
        tgl_check_out
    ) VALUES (
        '$id_pemesanan_baru', 
        '$id_kamar', 
        '$check_in_str', 
        '$check_out_str'
    )";

    if (!mysqli_query($koneksi, $insert_detail)) {
        throw new Exception("Gagal Insert Detail Pemesanan: " . mysqli_error($koneksi));
    }

    // D. Insert Transaksi
    // PERBAIKAN 1: Nama kolom disesuaikan jadi 'tgl_bayar'
    $insert_transaksi = "INSERT INTO transaksi (
        id_pemesanan, 
        total_bayar, 
        metode_pembayaran, 
        status_bayar, 
        tgl_bayar
    ) VALUES (
        '$id_pemesanan_baru', 
        '$total_bayar', 
        'Transfer Bank', 
        'Menunggu', 
        NOW()
    )";
    
    if (!mysqli_query($koneksi, $insert_transaksi)) {
        throw new Exception("Gagal insert transaksi: " . mysqli_error($koneksi));
    }
    $id_transaksi_baru = mysqli_insert_id($koneksi);

    // Jika semua berhasil, simpan permanen
    mysqli_commit($koneksi);
    
    // Redirect Sukses
    // PERBAIKAN 2: Parameter URL diganti jadi '?id=' (bukan id_transaksi)
    header("Location: konfirmasi_pembayaran.php?id=$id_transaksi_baru");
    exit();

} catch (Exception $e) {
    // Jika ada error, batalkan semua perubahan database
    mysqli_rollback($koneksi);
    error_log($e->getMessage()); 
    echo "Terjadi Kesalahan: " . $e->getMessage();
}
?>