<?php
include '../config/database.php';
include '../includes/auth.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];
$query = "SELECT * FROM services WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan");
}

// Tentukan Jenis Dokumen berdasarkan Status
$is_selesai = ($data['status'] == 'Selesai');
$judul_dokumen = $is_selesai ? "INVOICE" : "TANDA TERIMA";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk - <?php echo $data['kode_servis']; ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace; /* Font struk */
            width: 300px; /* Lebar kertas struk thermal 80mm */
            margin: 0 auto;
            padding: 10px;
            background: #fff;
            color: #000;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .header h2 { margin: 0; font-size: 18px; font-weight: bold; }
        .header p { margin: 2px 0; font-size: 12px; }
        
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            margin: 10px 0;
            text-transform: uppercase;
        }

        .content { font-size: 12px; }
        .row { display: flex; justify-content: space-between; margin-bottom: 4px; }
        .label { font-weight: bold; }
        
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        
        .total-row { font-size: 14px; font-weight: bold; margin-top: 5px; }

        .footer {
            text-align: center;
            font-size: 10px;
            margin-top: 20px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }
        
        .signature {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
        }
        .sign-img {
            font-family: 'Brush Script MT', cursive; /* Simulasi tanda tangan */
            font-size: 24px;
            color: #333;
            margin: 10px 0;
        }

        .btn-print {
            display: block;
            width: 100%;
            padding: 10px;
            background: #333;
            color: #fff;
            text-align: center;
            border: none;
            margin-top: 20px;
            cursor: pointer;
        }

        @media print {
            .btn-print { display: none; }
            body { margin: 0; padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h2>E-SERVICE</h2>
        <p>Jalan Medan - Banda Aceh No.1 Lhokseumawe, Kabupaten Aceh Utara, Aceh 24374</p>
        <p>WA: <?php echo defined('ADMIN_WA_DISPLAY') ? ADMIN_WA_DISPLAY : '081361484242'; ?></p>
    </div>

    <div class="title"><?php echo $judul_dokumen; ?></div>

    <div class="content">
        <div class="row">
            <span class="label">Tgl:</span>
            <span><?php echo date('d/m/y H:i', strtotime($data['tanggal_masuk'])); ?></span>
        </div>
        <div class="row">
            <span class="label">Kode:</span>
            <span><?php echo $data['kode_servis']; ?></span>
        </div>
        <div class="divider"></div>
        <div class="row">
            <span class="label">Pelanggan:</span>
            <span><?php echo substr($data['nama_pelanggan'], 0, 15); ?></span>
        </div>
        <div class="row">
            <span class="label">Device:</span>
            <span><?php echo $data['tipe_device']; ?></span>
        </div>
        <div class="row">
            <span class="label">Keluhan:</span>
        </div>
        <div style="margin-bottom: 5px;">
            <?php echo $data['keluhan']; ?>
        </div>
        
        <div class="divider"></div>
        
        <div class="row">
            <span class="label">Status:</span>
            <span><?php echo $data['status']; ?></span>
        </div>

        <?php if ($is_selesai): ?>
            <div class="row total-row">
                <span>TOTAL:</span>
                <span>Rp <?php echo number_format($data['biaya'], 0, ',', '.'); ?></span>
            </div>
        <?php else: ?>
            <div style="text-align: center; margin: 10px 0; font-size: 11px;">
                Simpan struk ini untuk cek status servis di website kami.
            </div>
        <?php endif; ?>
    </div>

    <div class="signature">
        <p>Hormat Kami,</p>
        <div class="sign-img">E-Service Corp</div>
        <p>( Admin / Teknisi )</p>
    </div>

    <div class="footer">
        <p>Garansi servis 1 minggu.</p>
        <p>Barang >3 bulan tidak diambil diluar tanggung jawab kami.</p>
        <p>*** TERIMA KASIH ***</p>
    </div>

    <button class="btn-print" onclick="window.print()">Cetak Struk</button>

</body>
</html>
