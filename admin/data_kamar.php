<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['status_login_admin'])){
    header("location:login.php");
    exit;
}

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Data Kamar</h1>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fas fa-plus"></i> Tambah Kamar
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-3">Foto</th>
                        <th>No. Kamar</th>
                        <th>Tipe</th>
                        <th>Kapasitas</th>
                        <th>Harga Dasar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($koneksi, "SELECT * FROM kamar ORDER BY no_kamar ASC");
                    while($row = mysqli_fetch_assoc($query)){
                        $gambar = "../image/" . $row['foto_kamar'];
                    ?>
                    <tr>
                        <td class="px-3">
                            <img src="<?php echo (file_exists($gambar) && !empty($row['foto_kamar'])) ? $gambar : '../image/hero image.jpg'; ?>" 
                                 width="70" height="50" style="object-fit: cover;" class="rounded border">
                        </td>
                        <td class="fw-bold">#<?php echo $row['no_kamar']; ?></td>
                        <td><?php echo $row['tipe_kamar']; ?></td>
                        <td><?php echo $row['kapasitas']; ?> Orang</td>
                        <td>Rp <?php echo number_format($row['harga_dasar'], 0, ',', '.'); ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-warning" 
                                    data-bs-toggle="modal" data-bs-target="#modalEdit"
                                    data-id="<?php echo $row['id_kamar']; ?>"
                                    data-no="<?php echo $row['no_kamar']; ?>"
                                    data-tipe="<?php echo $row['tipe_kamar']; ?>"
                                    data-harga="<?php echo $row['harga_dasar']; ?>"
                                    data-kapasitas="<?php echo $row['kapasitas']; ?>"
                                    data-deskripsi="<?php echo $row['deskripsi']; ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="proses_kamar.php?aksi=tambah" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kamar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nomor Kamar</label>
                        <input type="text" name="no_kamar" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tipe Kamar</label>
                        <select name="tipe_kamar" class="form-select">
                            <option value="Superior">Superior</option>
                            <option value="Deluxe">Deluxe</option>
                            <option value="Standar">Standar</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Kapasitas</label>
                            <input type="number" name="kapasitas" class="form-control" value="2">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Harga Dasar (Rp)</label>
                            <input type="number" name="harga_dasar" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Foto Kamar</label>
                        <input type="file" name="foto_kamar" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="proses_kamar.php?aksi=edit" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kamar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_kamar" id="edit-id">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nomor Kamar</label>
                        <input type="text" name="no_kamar" id="edit-no" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tipe Kamar</label>
                        <select name="tipe_kamar" id="edit-tipe" class="form-select">
                            <option value="Superior">Superior</option>
                            <option value="Deluxe">Deluxe</option>
                            <option value="Standar">Standar</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Harga Dasar</label>
                        <input type="number" name="harga_dasar" id="edit-harga" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kapasitas</label>
                        <input type="number" name="kapasitas" id="edit-kapasitas" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Ganti Foto (Opsional)</label>
                        <input type="file" name="foto_kamar" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskripsi</label>
                        <textarea name="deskripsi" id="edit-deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning btn-sm">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
var modalEdit = document.getElementById('modalEdit');
modalEdit.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    
    // Mengisi data ke dalam input modal
    document.getElementById('edit-id').value = button.getAttribute('data-id');
    document.getElementById('edit-no').value = button.getAttribute('data-no');
    document.getElementById('edit-tipe').value = button.getAttribute('data-tipe'); // Memperbaiki Tipe Kamar
    document.getElementById('edit-harga').value = button.getAttribute('data-harga');
    document.getElementById('edit-kapasitas').value = button.getAttribute('data-kapasitas');
    document.getElementById('edit-deskripsi').value = button.getAttribute('data-deskripsi');
});
</script>

<?php include 'includes/footer.php'; ?>