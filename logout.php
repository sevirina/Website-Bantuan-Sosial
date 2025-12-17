<?php
session_start();

// Hapus semua data session
session_unset();
session_destroy();

// Redirect ke halaman login (path absolut)
header("Location: /bansos/login.php");
exit;
?>
