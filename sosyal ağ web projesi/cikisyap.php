<?php
session_start();
session_unset(); // Oturum verilerini temizle
session_destroy(); // Oturumu yok et
header("Location: index.php"); // Ana sayfaya yönlendir
exit();
?>
