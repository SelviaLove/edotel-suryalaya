<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
require 'backend/database.php';

// Tambah Booking
if(isset($_POST['tambah'])){
    $id_kamar = $_POST['id_kamar'];
    $nama = $_POST['nama_tamu'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];

    // Ambil harga kamar
    $stmt = $conn->prepare("SELECT harga, status FROM kamar WHERE id=?");
    $stmt->bind_param("i", $id_kamar);
    $stmt->execute();
    $result = $stmt->get_result();
    $kamar_data = $result->fetch_assoc();

    if(!$kamar_data) {
        die("Kamar tidak ditemukan.");
    }

    if($kamar_data['status'] === 'terisi') {
        die("Kamar sudah terisi. Pilih kamar lain.");
    }

    $harga = $kamar_data['harga'];
    $diff = (strtotime($checkout) - strtotime($checkin))/86400;
    if($diff < 1) $diff = 1; // minimal 1 hari
    $total = $harga * $diff;

    // Masukkan booking
    $stmt = $conn->prepare("INSERT INTO booking (id_kamar, nama_tamu, checkin, checkout, total_harga) VALUES (?,?,?,?,?)");
    $stmt->bind_param("isssi", $id_kamar, $nama, $checkin, $checkout, $total);
    $stmt->execute();

    // Update status kamar
    $stmt = $conn->prepare("UPDATE kamar SET status='terisi' WHERE id=?");
    $stmt->bind_param("i", $id_kamar);
    $stmt->execute();

    header("Location: booking.php"); exit();
}

// Hapus Booking
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    // Ambil id_kamar
    $stmt = $conn->prepare("SELECT id_kamar FROM booking WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $result = $stmt->get_result();
    $b = $result->fetch_assoc();
    $id_kamar = $b['id_kamar'];

    // Hapus booking
    $stmt = $conn->prepare("DELETE FROM booking WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();

    // Update status kamar
    $stmt = $conn->prepare("UPDATE kamar SET status='kosong' WHERE id=?");
    $stmt->bind_param("i", $id_kamar);
    $stmt->execute();

    header("Location: booking.php"); exit();
}

// Ambil data booking dan kamar
$booking = $conn->query("SELECT b.id, b.nama_tamu, b.checkin, b.checkout, b.total_harga, k.nomor_kamar, k.tipe 
                         FROM booking b JOIN kamar k ON b.id_kamar=k.id ORDER BY b.id DESC");

$kamar = $conn->query("SELECT * FROM kamar WHERE status='kosong' ORDER BY nomor_kamar ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking - Edotel Suryalaya</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="sidebar">
<h2>Edotel Suryalaya</h2>
<ul>
<li><a href="dashboard.php">Dashboard</a></li>
<li><a href="kamar.php">Kamar</a></li>
<li><a href="booking.php">Booking</a></li>
<li><a href="user.php">Users</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>
</div>

<div class="main-content">
<h1>Data Booking</h1>

<div class="card">
<h3>Tambah Booking</h3>
<form method="POST">
<select name="id_kamar" required>
<option value="">-- Pilih Kamar --</option>
<?php while($k = $kamar->fetch_assoc()){ ?>
<option value="<?= $k['id']; ?>"><?= $k['nomor_kamar']; ?> - <?= $k['tipe']; ?> (Rp <?= number_format($k['harga']); ?>)</option>
<?php } ?>
</select><br><br>
<input type="text" name="nama_tamu" placeholder="Nama Tamu" required><br><br>
<input type="date" name="checkin" required> - <input type="date" name="checkout" required><br><br>
<button type="submit" name="tambah">Booking</button>
</form>
</div>

<div class="card">
<h3>List Booking</h3>
<table>
<tr>
<th>ID</th>
<th>Nomor Kamar</th>
<th>Tipe</th>
<th>Nama Tamu</th>
<th>Checkin</th>
<th>Checkout</th>
<th>Total</th>
<th>Aksi</th>
</tr>
<?php while($b = $booking->fetch_assoc()){ ?>
<tr>
<td><?= $b['id']; ?></td>
<td><?= $b['nomor_kamar']; ?></td>
<td><?= $b['tipe']; ?></td>
<td><?= $b['nama_tamu']; ?></td>
<td><?= $b['checkin']; ?></td>
<td><?= $b['checkout']; ?></td>
<td>Rp <?= number_format($b['total_harga']); ?></td>
<td>
<a href="struk.php?id=<?= $b['id']; ?>" target="_blank" class="btn">Cetak</a>
<a href="booking.php?hapus=<?= $b['id']; ?>" onclick="return confirm('Hapus booking ini?')" class="btn" style="background:red;">Hapus</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</div>
</body>
</html>
