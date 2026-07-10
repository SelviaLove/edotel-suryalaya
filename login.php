<?php
session_start();
if(isset($_SESSION['user_id'])){ header("Location: dashboard.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
<title>Login Edotel Suryalaya</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="card" style="max-width:400px;margin:50px auto;text-align:center;">
<h2>Login Sistem</h2>
<?php if(isset($_GET['error'])) echo "<p style='color:red;'>Login gagal!</p>"; ?>
<form action="process_login.php" method="POST">
<input type="text" name="username" placeholder="Username" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>
<button type="submit">Login</button>
</form>
</div>
</body>
</html>
