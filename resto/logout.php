<?php 
session_start();

// Hapus session
session_destroy();

// Hapus cookie dengan menetapkan waktu expired ke masa lalu
setcookie("coo_email", "", time() - 3600, "/");

// Redirect ke login
header("Location: login.php");
exit;
?>