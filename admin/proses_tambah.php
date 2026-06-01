<?php
include '../config/database.php';
include '../includes/auth.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $no_hp = $_POST['no_hp'];
    $tipe_device = $_POST['tipe_device'];
    $keluhan = $_POST['keluhan'];
    
    // Generate Kode Servis Unik: SRV-YYYYMMDD-RANDOM
    $today = date("Ymd");
    $random = strtoupper(substr(md5(uniqid()), 0, 4));
    $kode_servis = "SRV-" . $today . "-" . $random;

    $query = "INSERT INTO services (kode_servis, nama_pelanggan, no_hp, tipe_device, keluhan, status, biaya) VALUES (?, ?, ?, ?, ?, 'Pending', 0)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sssss", $kode_servis, $nama_pelanggan, $no_hp, $tipe_device, $keluhan);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
