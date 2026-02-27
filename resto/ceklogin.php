<?php 
session_start();
if(!isset($_SESSION['ses_email']) && !isset($_COOKIE['coo_email'])){
    // gunakan path relatif agar sesuai folder saat ini
    header("Location: http://localhost/Sitimkah_fira_uts_is63/resto/login.php");
    exit;
}
?>