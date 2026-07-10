<?php
session_start();
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
require 'backend/database.php';

// Tambah User
if(isset($_POST['tambah'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];
    $conn->query("INSERT INTO users(username,password,role) VALUES('$username','$password','$role')");
    header("Location: user.php"); exit();
}

// Hapus User
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: user.php"); exit();
}

$users = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
<title>Users - Edotel Suryalaya</title>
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
<h1>Data Users</h1>

<div class="card">
<h3>Tambah User</h3>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<select name="role" required>
<option value="admin">Admin</option>
<option value="staff">Staff</option>
</select>
<button type="submit" name="tambah">Tambah</button>
</form>
</div>

<div class="card">
<h3>List Users</h3>
<table>
<tr>
<th>ID</th>
<th>Username</th>
<th>Role</th>
<th>Aksi</th>
</tr>
<?php while($u = $users->fetch_assoc()){ ?>
<tr>
<td><?= $u['id']; ?></td>
<td><?= $u['username']; ?></td>
<td><?= $u['role']; ?></td>
<td>
<a href="user.php?hapus=<?= $u['id']; ?>" onclick="return confirm('Hapus user ini?')">Hapus</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</div>
</body>
</html>
