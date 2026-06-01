<?php
include '../config/database.php';
include '../includes/auth.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $no_hp = $_POST['no_hp'];
    $tipe_device = $_POST['tipe_device'];
    $keluhan = $_POST['keluhan'];
    $status = $_POST['status'];
    $biaya = $_POST['biaya'];

    $query = "UPDATE services SET nama_pelanggan=?, no_hp=?, tipe_device=?, keluhan=?, status=?, biaya=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sssssii", $nama_pelanggan, $no_hp, $tipe_device, $keluhan, $status, $biaya, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
