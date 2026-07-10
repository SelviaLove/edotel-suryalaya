<?php 
session_start();
include '../config/koneksi.php'; 

// Proteksi Login
if (!isset($_SESSION['status_login_admin'])) {
    header("Location: login.php");
    exit;
}

// Proteksi Role (Hanya Manager)
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'manager') {
    header("Location: dashboard.php?pesan=Akses Dibatasi");
    exit();
}

include 'includes/header.php'; // Menggunakan file yang sama dengan data_kamar
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Admin</h1>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3 fw-bold">Tambah Akun Baru</h5>
                <form action="proses_tambah_admin.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama_admin" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Role</label>
                        <select name="role" class="form-select form-select-sm" required>
                            <option value="manager">Manager</option>
                            <option value="resepsionis">Resepsionis</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">Simpan Akun</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-3">#</th>
                                <th>Admin</th>
                                <th>Role</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $query = mysqli_query($koneksi, "SELECT * FROM admin ORDER BY role ASC");
                            while($d = mysqli_fetch_assoc($query)){
                            ?>
                            <tr>
                                <td class="px-3"><?php echo $no++; ?></td>
                                <td>
                                    <span class="fw-bold"><?php echo htmlspecialchars($d['nama_admin']); ?></span><br>
                                    <small class="text-muted">@<?php echo htmlspecialchars($d['username']); ?></small>
                                </td>
                                <td>
                                    <span class="badge <?php echo ($d['role'] == 'manager') ? 'bg-primary' : 'bg-success'; ?>">
                                        <?php echo ucfirst($d['role']); ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="hapus_admin.php?id=<?php echo $d['id_admin']; ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Hapus akun ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>