<?php
session_start();
session_unset();
session_destroy();

// Redirect ke login.php dengan parameter 'logout'
header("Location:login.php");
exit();
?>