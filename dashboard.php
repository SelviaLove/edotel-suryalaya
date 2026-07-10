<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
require 'backend/database.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard - Edotel Suryalaya</title>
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
<h1>Selamat Datang, <?= $_SESSION['username']; ?></h1>
<p>Role: <?= $_SESSION['role']; ?></p>
<div class="cards">
<?php
$total_kamar = $conn->query("SELECT COUNT(*) as total FROM kamar")->fetch_assoc()['total'];
$total_booking = $conn->query("SELECT COUNT(*) as total FROM booking")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
?>
<div class="card"><h3>Total Kamar</h3><p><?= $total_kamar; ?></p></div>
<div class="card"><h3>Total Booking</h3><p><?= $total_booking; ?></p></div>
<div class="card"><h3>Total Users</h3><p><?= $total_users; ?></p></div>
</div>
</div>
</body>
</html>
