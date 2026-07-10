<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['status_login_admin'])){
    header("location:login.php");
    exit;
}

$id_transaksi = $_GET['id'];

// PERBAIKAN: Msalah WAE HEYEUH no_telepon
$query = mysqli_query($koneksi, "SELECT t.*, p.*, tm.nama_lengkap, tm.no_telp, k.tipe_kamar 
                                 FROM transaksi t
                                 JOIN pemesanan p ON t.id_pemesanan = p.id_pemesanan
                                 JOIN tamu tm ON p.id_tamu = tm.id_tamu
                                 JOIN kamar k ON p.id_kamar = k.id_kamar
                                 WHERE t.id_transaksi = '$id_transaksi'");
$data = mysqli_fetch_assoc($query);

if(!$data){
    echo "Data tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Audit Internal - #<?php echo $data['id_transaksi']; ?></title>
    <style>
        @page { size: 80mm auto; margin: 0; }
        body { 
            font-family: 'Courier New', Courier, monospace; 
            width: 70mm; 
            margin: 5mm auto; 
            font-size: 11px;
            color: #000;
            line-height: 1.2;
        }
        .text-center { text-align: center; }
        .divider { border-top: 1px dashed #000; margin: 5px 0; }
        .fw-bold { font-weight: bold; }
        table { width: 100%; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print();">

    <div class="no-print">
        <button onclick="window.print()">PRINT AUDIT</button>
        <button onclick="window.close()">CLOSE</button>
        <hr>
    </div>

    <div class="text-center">
        <h3 style="margin: 0;">EDOTEL AUDIT</h3>
        <p style="margin: 2px 0;">INTERNAL COPY - KASIR</p>
        <p style="margin: 0; font-size: 9px;"><?php echo date('d/m/Y H:i:s'); ?></p>
    </div>

    <div class="divider"></div>

    <table>
        <tr>
            <td width="30%">ID TRX</td>
            <td>: #<?php echo $data['id_transaksi']; ?></td>
        </tr>
        <tr>
            <td>PETUGAS</td>
            <td>: <?php echo strtoupper($_SESSION['nama_admin']); ?></td>
        </tr>
        <tr>
            <td>TAMU</td>
            <td>: <?php echo strtoupper($data['nama_lengkap']); ?></td>
        </tr>
        <tr>
            <td>HP</td>
            <td>: <?php echo $data['no_telp']; ?></td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="fw-bold">RINCIAN KAMAR:</div>
    <p style="margin: 5px 0;">Kamar <?php echo $data['id_kamar']; ?> (<?php echo $data['tipe_kamar']; ?>)</p>
    
    <table>
        <tr>
            <td>Check-in</td>
            <td>: <?php echo date('d/m/y', strtotime($data['tgl_masuk'])); ?></td>
        </tr>
        <tr>
            <td>Check-out</td>
            <td>: <?php echo date('d/m/y', strtotime($data['tgl_keluar'])); ?></td>
        </tr>
    </table>

    <div class="divider"></div>

    <table class="fw-bold">
        <tr>
            <td>TOTAL BAYAR</td>
            <td style="text-align: right;">Rp <?php echo number_format($data['total_bayar'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="divider"></div>
    <div class="text-center" style="font-size: 9px; margin-top: 10px;">
        *** DOKUMEN INTERNAL ***<br>
        VERIFIED BY SYSTEM
    </div>

</body>
</html>