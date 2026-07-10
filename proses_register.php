<?php 
include 'config/koneksi.php';

// Menangkap data dari form 
if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // 1. Ambil & Bersihkan Input
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $email        = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_telepon   = mysqli_real_escape_string($koneksi, $_POST['no_telp']); // Pastikan name di HTML adalah 'no_telp'
    $password     = mysqli_real_escape_string($koneksi, $_POST['password']);

    // 2. Cek apakah email sudah terdaftar?
    $cek_email = mysqli_query($koneksi, "SELECT email FROM tamu WHERE email = '$email'");

    if(mysqli_num_rows($cek_email) > 0){
        echo "<script> 
                alert('Email sudah terdaftar! Silakan gunakan email lain.'); 
                window.location='register.php';
              </script>";
        exit; // Stop proses agar tidak lanjut ke bawah
    }

    // 3. Enkripsi Password (WAJIB untuk pasangan password_verify)
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // 4. Simpan ke Database
  
    $query_simpan = "INSERT INTO tamu (nama_lengkap, email, password, no_telp) VALUES 
                     ('$nama_lengkap', '$email', '$password_hash', '$no_telepon')";

    $simpan = mysqli_query($koneksi, $query_simpan);

    if($simpan){
        echo "<script> 
                alert('Pendaftaran Berhasil! Silakan Login.'); 
                window.location = 'login.php';
              </script>";
    } else {
        echo "<script> 
                alert('Gagal mendaftar: " . mysqli_error($koneksi) . "'); 
                window.location = 'register.php';
              </script>";
    }

} else {
    
    header('location:register.php');
}
?>