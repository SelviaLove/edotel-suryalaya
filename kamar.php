<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
require 'backend/database.php';

// Tambah Kamar
if(isset($_POST['tambah'])){
    $nomor = $_POST['nomor_kamar'];
    $tipe = $_POST['tipe'];
    $harga = $_POST['harga'];
    $conn->query("INSERT INTO kamar(nomor_kamar, tipe, harga) VALUES('$nomor','$tipe','$harga')");
    header("Location: kamar.php"); exit();
}

// Hapus Kamar
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM kamar WHERE id=$id");
    header("Location: kamar.php"); exit();
}

$kamar = $conn->query("SELECT * FROM kamar");
?>
<!DOCTYPE html>
<html>
<head>
<title>Kamar - Edotel Suryalaya</title>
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
<h1>Data Kamar</h1>

<div class="card">
<h3>Tambah Kamar</h3>
<form method="POST">
<input type="text" name="nomor_kamar" placeholder="Nomor Kamar" required>
<input type="text" name="tipe" placeholder="Tipe Kamar" required>
<input type="number" name="harga" placeholder="Harga" required>
<button type="submit" name="tambah">Tambah</button>
</form>
</div>

<div class="card">
<h3>List Kamar</h3>
<table>
<tr>
<th>ID</th>
<th>Nomor Kamar</th>
<th>Tipe</th>
<th>Harga</th>
<th>Status</th>
<th>Aksi</th>
</tr>
<?php while($k = $kamar->fetch_assoc()){ ?>
<tr>
<td><?= $k['id']; ?></td>
<td><?= $k['nomor_kamar']; ?></td>
<td><?= $k['tipe']; ?></td>
<td><?= $k['harga']; ?></td>
<td><?= $k['status']; ?></td>
<td>
<a href="kamar.php?hapus=<?= $k['id']; ?>" onclick="return confirm('Hapus kamar ini?')">Hapus</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</div>
</body>
</html>
