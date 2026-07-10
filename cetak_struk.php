<?php
session_start();
include 'config/koneksi.php'; 

// Cek ID transaksi
if (!isset($_GET['id'])) {
    echo "Data tidak ditemukan.";
    exit;
}
$id_transaksi = $_GET['id'];

// Ambil data transaksi
$query = mysqli_query($koneksi, "SELECT 
            t.id_transaksi, t.total_bayar, t.status_bayar, t.tgl_transaksi,
            p.tgl_masuk, p.tgl_keluar,
            k.tipe_kamar, k.no_kamar,
            tm.nama_lengkap
          FROM transaksi t
          JOIN pemesanan p ON t.id_pemesanan = p.id_pemesanan
          JOIN kamar k ON p.id_kamar = k.id_kamar
          JOIN tamu tm ON p.id_tamu = tm.id_tamu
          WHERE t.id_transaksi = '$id_transaksi'");

$data = mysqli_fetch_array($query);
if (!$data) { echo "Transaksi tidak ditemukan."; exit; }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran - EDOTEL</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background-color: #f5f5f5;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        /* Area yang akan dicetak jadi PDF */
        #area-struk {
            width: 350px; /* Ukuran pas untuk struk */
            background: #fff;
            padding: 20px;
            border: 1px solid #ccc; /* Border hanya untuk tampilan layar */
        }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #5a3e2b; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px; }
        .total-box { border-top: 2px dashed #333; border-bottom: 2px dashed #333; padding: 10px 0; margin: 20px 0; text-align: center; }
        .status-lunas {
            text-align: center; font-weight: bold; font-size: 20px; color: green;
            border: 2px solid green; padding: 5px; margin-top: 20px;
            transform: rotate(-5deg); width: 80%; margin-left: auto; margin-right: auto;
        }
        .footer { text-align: center; margin-top: 20px; font-size: 10px; color: #666; }
        
        .btn-download {
            margin-top: 20px;
            padding: 12px 25px;
            background-color: #dc3545; /* Merah PDF */
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: sans-serif;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .btn-download:hover { background-color: #c82333; }
    </style>
</head>
<body>

    <button onclick="buatPDF()" class="btn-download">
        <i class="fas fa-file-pdf"></i> Download PDF
    </button>
    <p style="font-family: sans-serif; font-size: 12px; color: #666;">Preview Struk di bawah ini:</p>

    <div id="area-struk">
        <div class="header">
            <h2>EDOTEL</h2>
            <small>jalan mana nya</small>
        </div>

        <div class="info-row">
            <span>No. Order</span>
            <strong>#<?php echo $data['id_transaksi']; ?></strong>
        </div>
        <div class="info-row">
            <span>Tanggal</span>
            <span><?php echo date('d/m/y', strtotime($data['tgl_transaksi'])); ?></span>
        </div>
        <hr style="border-top: 1px dashed #ccc;">
        
        <div class="info-row">
            <span>Tamu</span>
            <strong><?php echo substr($data['nama_lengkap'], 0, 15); ?>..</strong>
        </div>
        <div class="info-row">
            <span>Kamar</span>
            <span><?php echo $data['tipe_kamar']; ?> (<?php echo $data['no_kamar']; ?>)</span>
        </div>
        <div class="info-row">
            <span>Durasi</span>
            <span><?php 
                $masuk = new DateTime($data['tgl_masuk']);
                $keluar = new DateTime($data['tgl_keluar']);
                $interval = $masuk->diff($keluar);
                echo $interval->days . " Malam";
            ?></span>
        </div>

        <div class="total-box">
            <span>TOTAL BAYAR</span><br>
            <strong style="font-size: 18px;">Rp <?php echo number_format($data['total_bayar'], 0, ',', '.'); ?></strong>
        </div>

        <?php if (strtolower($data['status_bayar']) == 'lunas') { ?>
            <div class="status-lunas">LUNAS</div>
        <?php } else { ?>
            <div style="text-align:center; color:red; font-weight:bold;">BELUM LUNAS</div>
        <?php } ?>

        <div class="footer">
            <p>Terima Kasih - EDOTEL System</p>
        </div>
    </div>

    <script>
        function buatPDF() {
            // Ambil elemen yang mau di-convert
            var element = document.getElementById('area-struk');
            
            // Pengaturan PDF
            var opt = {
                margin:       10,
                filename:     'Struk-Edotel-<?php echo $id_transaksi; ?>.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'mm', format: 'a6', orientation: 'portrait' } 
                // format: 'a6' agar ukuran PDF kecil pas struk
            };

            // Proses generate
            html2pdf().set(opt).from(element).save();
        }
    </script>

</body>
</html>