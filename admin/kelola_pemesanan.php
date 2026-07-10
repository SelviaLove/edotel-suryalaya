 <?php
session_start();
include '../config/koneksi.php';

// --- 1. CEK KEAMANAN ---
if(!isset($_SESSION['status_login_admin'])){
    header("location:login.php");
    exit;
}

// --- 2. LOGIKA UPDATE STATUS (Terima / Tolak) ---
$pesan_aksi = "";

if (isset($_POST['update_status'])) {
    $id_transaksi = $_POST['id_transaksi'];
    $status_baru  = $_POST['update_status']; 
    
    $update = mysqli_query($koneksi, "UPDATE transaksi SET status_bayar='$status_baru' WHERE id_transaksi='$id_transaksi'");
    
    if ($update) {
        $pesan_aksi = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                        <strong>Berhasil!</strong> Status pesanan berhasil diubah menjadi ".strtoupper($status_baru).".
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                       </div>";
    } else {
        $pesan_aksi = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                        <strong>Gagal!</strong> Terjadi kesalahan sistem.
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                       </div>";
    }
}

// --- 3. QUERY DATA PESANAN (Menambahkan t.metode_pembayaran) ---
$query = mysqli_query($koneksi, "SELECT 
            t.id_transaksi, t.total_bayar, t.status_bayar, t.bukti_bayar, t.tgl_transaksi, t.metode_pembayaran,
            p.tgl_masuk, p.tgl_keluar, p.id_pemesanan,
            k.tipe_kamar, k.no_kamar,
            tm.nama_lengkap, tm.no_telp
          FROM transaksi t
          JOIN pemesanan p ON t.id_pemesanan = p.id_pemesanan
          JOIN kamar k ON p.id_kamar = k.id_kamar
          JOIN tamu tm ON p.id_tamu = tm.id_tamu
          ORDER BY t.id_transaksi DESC");

include 'includes/header.php'; 
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Pemesanan</h1>
</div>

<?php echo $pesan_aksi; ?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 fw-bold text-brown"><i class="fas fa-list me-2"></i>Daftar Transaksi Masuk</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Tamu</th>
                        <th>Kamar</th>
                        <th>Check-In/Out</th>
                        <th>Metode</th> <th>Total & Bukti</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_array($query)) { 
                        $st = strtolower($row['status_bayar']);
                        $badge_class = 'bg-secondary';
                        if($st == 'lunas') $badge_class = 'bg-success';
                        elseif($st == 'menunggu konfirmasi') $badge_class = 'bg-info text-dark';
                        elseif($st == 'batal') $badge_class = 'bg-danger';
                        elseif($st == 'pending') $badge_class = 'bg-warning text-dark';
                    ?>
                    <tr>
                        <td><small>#<?php echo $row['id_transaksi']; ?></small></td>
                        
                        <td>
                            <div class="fw-bold"><?php echo $row['nama_lengkap']; ?></div>
                            <small class="text-muted"><i class="fas fa-phone-alt fa-xs"></i> <?php echo $row['no_telp']; ?></small>
                        </td>
                        
                        <td>
                            <span class="badge bg-secondary"><?php echo $row['tipe_kamar']; ?></span>
                            <div class="small mt-1">No: <?php echo $row['no_kamar']; ?></div>
                        </td>
                        
                        <td>
                            <small>
                                <div class="text-success"><i class="fas fa-arrow-right fa-xs"></i> <?php echo date('d/m/y', strtotime($row['tgl_masuk'])); ?></div>
                                <div class="text-danger"><i class="fas fa-arrow-left fa-xs"></i> <?php echo date('d/m/y', strtotime($row['tgl_keluar'])); ?></div>
                            </small>
                        </td>

                        <td>
                            <span class="badge bg-dark">
                                <?php echo !empty($row['metode_pembayaran']) ? $row['metode_pembayaran'] : '-'; ?>
                            </span>
                        </td>
                        
                        <td>
                            <div class="fw-bold">Rp <?php echo number_format($row['total_bayar'],0,',','.'); ?></div>
                            <?php if(!empty($row['bukti_bayar'])) { ?>
                                <a href="../uploads/<?php echo $row['bukti_bayar']; ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1" style="font-size: 0.75rem;">
                                    <i class="fas fa-eye"></i> Lihat Bukti
                                </a>
                            <?php } else { ?>
                                <small class="text-muted fst-italic">Belum upload</small>
                            <?php } ?>
                        </td>
                        
                        <td>
                            <span class="badge <?php echo $badge_class; ?> rounded-pill">
                                <?php echo strtoupper($row['status_bayar']); ?>
                            </span>
                        </td>
                        
                        <td>
                            <?php if($st != 'lunas' && $st != 'batal') { ?>
                                <form method="POST" class="d-flex gap-1">
                                    <input type="hidden" name="id_transaksi" value="<?php echo $row['id_transaksi']; ?>">
                                    <button type="submit" name="update_status" value="lunas" class="btn btn-sm btn-success" title="Terima / Lunas" onclick="return confirm('Konfirmasi LUNAS?')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button type="submit" name="update_status" value="batal" class="btn btn-sm btn-danger" title="Tolak / Batal" onclick="return confirm('Batalkan Pesanan?')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            <?php } elseif ($st == 'lunas') { ?>
                                <a href="cetak_struk_admin.php?id=<?php echo $row['id_transaksi']; ?>" target="_blank" class="btn btn-sm btn-dark" title="Cetak Struk PDF">
                                    <i class="fas fa-print"></i>
                                </a>
                            <?php } else { ?>
                                <i class="fas fa-lock text-muted"></i>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
 



<!--jika ingin menambah fitur bayar cash dimana tamu datang sendiri ke hotel

<!-- <?php
session_start();
include '../config/koneksi.php';

// --- 1. CEK KEAMANAN ---
if(!isset($_SESSION['status_login_admin'])){
    header("location:login.php");
    exit;
}

// --- 2. LOGIKA NAMBAH PESANAN UANG CACH OLEH ADMIN ---
if (isset($_POST['simpan_walkin'])) {
    $id_tamu      = $_POST['id_tamu'];
    $id_kamar     = $_POST['id_kamar'];
    $tgl_masuk    = $_POST['tgl_masuk'];
    $tgl_keluar   = $_POST['tgl_keluar'];
    $total_bayar  = $_POST['total_bayar'];

    $q_pesan = mysqli_query($koneksi, "INSERT INTO pemesanan (id_tamu, id_kamar, tgl_masuk, tgl_keluar) 
                                      VALUES ('$id_tamu', '$id_kamar', '$tgl_masuk', '$tgl_keluar')");
    
    if ($q_pesan) {
        $id_pesan_baru = mysqli_insert_id($koneksi);
        $q_trans = mysqli_query($koneksi, "INSERT INTO transaksi (id_pemesanan, total_bayar, status_bayar, metode_pembayaran, tgl_transaksi) 
                                          VALUES ('$id_pesan_baru', '$total_bayar', 'lunas', 'CASH', NOW())");

        if ($q_trans) {
            echo "<script>alert('Reservasi Walk-in Berhasil Disimpan!'); window.location='kelola_pemesanan.php';</script>";
        }
    }
}

// --- 3.UPDATE STATUS ---
$pesan_aksi = "";
if (isset($_POST['update_status'])) {
    $id_transaksi = $_POST['id_transaksi'];
    $status_baru  = $_POST['update_status']; 
    $update = mysqli_query($koneksi, "UPDATE transaksi SET status_bayar='$status_baru' WHERE id_transaksi='$id_transaksi'");
    if ($update) {
        $pesan_aksi = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                        <strong>Berhasil!</strong> Status diperbarui.
                        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                       </div>";
    }
}

// --- 4. QUERY DATA ---
$query = mysqli_query($koneksi, "SELECT 
            t.id_transaksi, t.total_bayar, t.status_bayar, t.bukti_bayar, t.tgl_transaksi, t.metode_pembayaran,
            p.tgl_masuk, p.tgl_keluar, p.id_pemesanan,
            k.tipe_kamar, k.no_kamar,
            tm.nama_lengkap, tm.no_telp
          FROM transaksi t
          JOIN pemesanan p ON t.id_pemesanan = p.id_pemesanan
          JOIN kamar k ON p.id_kamar = k.id_kamar
          JOIN tamu tm ON p.id_tamu = tm.id_tamu
          ORDER BY t.id_transaksi DESC");

include 'includes/header.php'; 
?>

<style>
    .text-brown { color: #5d4037 !important; }
    .bg-brown { background-color: #5d4037 !important; color: white !important; }
    .btn-brown { background-color: #795548; color: white; border: none; }
    .btn-brown:hover { background-color: #5d4037; color: white; }
    .btn-outline-brown { border: 1px solid #795548; color: #795548; }
    .btn-outline-brown:hover { background-color: #795548; color: white; }
    .table-light { background-color: #efebe9 !important; }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2 text-brown">Kelola Pemesanan</h1>
    <button type="button" class="btn btn-brown shadow-sm" data-bs-toggle="modal" data-bs-target="#modalWalkIn">
        <i class="fas fa-plus-circle me-2"></i>Tambah Walk-In (Cash)
    </button>
</div>

<?php echo $pesan_aksi; ?>

<div class="modal fade" id="modalWalkIn" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form method="POST">
                <div class="modal-header bg-brown text-white">
                    <h5 class="modal-title">Input Reservasi Tunai</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-brown">Pilih Tamu</label>
                        <select name="id_tamu" class="form-select border-brown" required>
                            <option value="">-- Nama Tamu --</option>
                            <?php 
                            $tamu_list = mysqli_query($koneksi, "SELECT * FROM tamu ORDER BY nama_lengkap ASC");
                            while($t = mysqli_fetch_array($tamu_list)) echo "<option value='".$t['id_tamu']."'>".$t['nama_lengkap']."</option>";
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-brown">Pilih Kamar</label>
                        <select name="id_kamar" class="form-select" required>
                            <option value="">-- Kamar Tersedia --</option>
                            <?php 
                            $kamar_list = mysqli_query($koneksi, "SELECT * FROM kamar WHERE status_kamar='tersedia'");
                            while($k = mysqli_fetch_array($kamar_list)) echo "<option value='".$k['id_kamar']."'>".$k['tipe_kamar']." - No ".$k['no_kamar']."</option>";
                            ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-brown">Check-In</label>
                            <input type="date" name="tgl_masuk" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-brown">Check-Out</label>
                            <input type="date" name="tgl_keluar" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-brown">Total Bayar (Rp)</label>
                        <input type="number" name="total_bayar" class="form-control" placeholder="Nominal cash" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan_walkin" class="btn btn-brown btn-sm px-4">Simpan Lunas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="m-0 fw-bold text-brown"><i class="fas fa-history me-2"></i>Daftar Seluruh Transaksi</h6>
    </div>
    <div class="card-body px-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-brown">
                    <tr>
                        <th class="ps-3">ID</th>
                        <th>Tamu</th>
                        <th>Kamar</th>
                        <th>Check-In/Out</th>
                        <th>Metode</th>
                        <th>Total & Bukti</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_array($query)) { 
                        $st = strtolower($row['status_bayar']);
                        $badge_class = 'bg-secondary';
                        if($st == 'lunas') $badge_class = 'bg-success';
                        elseif($st == 'menunggu konfirmasi') $badge_class = 'bg-info text-dark';
                        elseif($st == 'batal') $badge_class = 'bg-danger';
                        elseif($st == 'pending') $badge_class = 'bg-warning text-dark';
                    ?>
                    <tr>
                        <td class="ps-3"><small class="text-muted">#<?php echo $row['id_transaksi']; ?></small></td>
                        <td>
                            <div class="fw-bold text-brown"><?php echo $row['nama_lengkap']; ?></div>
                            <small class="text-muted"><?php echo $row['no_telp']; ?></small>
                        </td>
                        <td>
                            <span class="badge bg-brown mb-1"><?php echo $row['tipe_kamar']; ?></span>
                            <div class="small">No: <?php echo $row['no_kamar']; ?></div>
                        </td>
                        <td>
                            <small class="d-block text-success fw-bold">In: <?php echo date('d/M', strtotime($row['tgl_masuk'])); ?></small>
                            <small class="d-block text-danger fw-bold">Out: <?php echo date('d/M', strtotime($row['tgl_keluar'])); ?></small>
                        </td>
                        <td>
                            <span class="badge border text-brown">
                                <?php echo !empty($row['metode_pembayaran']) ? strtoupper($row['metode_pembayaran']) : 'TRANSFER'; ?>
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold">Rp <?php echo number_format($row['total_bayar'],0,',','.'); ?></div>
                            <?php if(!empty($row['bukti_bayar'])) { ?>
                                <a href="../uploads/<?php echo $row['bukti_bayar']; ?>" target="_blank" class="btn btn-xs btn-outline-brown py-0 mt-1" style="font-size: 0.7rem;">
                                    <i class="fas fa-image"></i> Bukti
                                </a>
                            <?php } else { ?>
                                <small class="text-muted fst-italic">Tunai</small>
                            <?php } ?>
                        </td>
                        <td>
                            <span class="badge <?php echo $badge_class; ?> rounded-pill small">
                                <?php echo strtoupper($row['status_bayar']); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php if($st != 'lunas' && $st != 'batal'): ?>
                                <form method="POST" class="d-inline-flex gap-1">
                                    <input type="hidden" name="id_transaksi" value="<?php echo $row['id_transaksi']; ?>">
                                    <button type="submit" name="update_status" value="lunas" class="btn btn-sm btn-success shadow-sm" onclick="return confirm('Konfirmasi Lunas?')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button type="submit" name="update_status" value="batal" class="btn btn-sm btn-danger shadow-sm" onclick="return confirm('Batalkan Pesanan?')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            <?php elseif($st == 'lunas'): ?>
                                <a href="cetak_struk_admin.php?id=<?php echo $row['id_transaksi']; ?>" target="_blank" class="btn btn-sm btn-outline-brown shadow-sm">
                                    <i class="fas fa-print"></i> Struk
                                </a>
                            <?php else: ?>
                                <i class="fas fa-lock text-muted"></i>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> -->