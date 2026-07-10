<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['status_login_admin'])){
    exit;
}

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

// PROSES TAMBAH
if($aksi == 'tambah'){
    $no_kamar    = mysqli_real_escape_string($koneksi, $_POST['no_kamar']);
    $tipe_kamar  = mysqli_real_escape_string($koneksi, $_POST['tipe_kamar']);
    $harga_dasar = mysqli_real_escape_string($koneksi, $_POST['harga_dasar']);

    $query = mysqli_query($koneksi, "INSERT INTO kamar (no_kamar, tipe_kamar, harga_dasar, status_kamar) 
                                     VALUES ('$no_kamar', '$tipe_kamar', '$harga_dasar', 'tersedia')");
    
    header("location:data_kamar.php?pesan=berhasil");
}

// PROSES EDIT
if($aksi == 'edit'){
    $id_kamar    = $_POST['id_kamar'];
    $no_kamar    = mysqli_real_escape_string($koneksi, $_POST['no_kamar']);
    $tipe_kamar  = mysqli_real_escape_string($koneksi, $_POST['tipe_kamar']);
    $harga_dasar = mysqli_real_escape_string($koneksi, $_POST['harga_dasar']);

    $query = mysqli_query($koneksi, "UPDATE kamar SET 
                                     no_kamar='$no_kamar', 
                                     tipe_kamar='$tipe_kamar', 
                                     harga_dasar='$harga_dasar' 
                                     WHERE id_kamar='$id_kamar'");
    
    header("location:data_kamar.php?pesan=update");
}

// PROSES HAPUS
if($aksi == 'hapus'){
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM kamar WHERE id_kamar='$id'");
    header("location:data_kamar.php?pesan=hapus");
}
?>