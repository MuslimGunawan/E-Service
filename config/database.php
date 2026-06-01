<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_eservice';

$base_url = "http://localhost/E-Service";

// Nomor WhatsApp Admin (Format 628xxx untuk link WA)
define('ADMIN_WA', '6281361484242'); 
// Nomor WhatsApp Admin untuk Tampilan (Format 08xxx)
define('ADMIN_WA_DISPLAY', '081361484242'); 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}
?>