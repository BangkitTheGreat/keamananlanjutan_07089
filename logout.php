<?php
// Mulai session
require_once 'db.php';

// Hapus semua variabel session
$_SESSION = array();
 
// Hancurkan session
session_destroy();
 
// Redirect ke halaman login
header("location: login.php?status=loggedout");
exit;
?>