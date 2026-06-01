<?php
include '../config/database.php';
include '../includes/auth.php';
include '../includes/header.php';

$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$date_filter = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';

$query = "SELECT * FROM services WHERE 1=1";
if ($status_filter) {
    $query .= " AND status = '$status_filter'";
}
if ($date_filter) {
    $query .= " AND DATE(tanggal_masuk) = '$date_filter'";
}
$query .= " ORDER BY tanggal_masuk DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Dashboard Servis</h2>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Servis</a>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="status" class="form-label">Filter Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Pending" <?php if(isset($_GET['status']) && $_GET['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                        <option value="Pengecekan" <?php if(isset($_GET['status']) && $_GET['status'] == 'Pengecekan') echo 'selected'; ?>>Pengecekan</option>
                        <option value="Proses" <?php if(isset($_GET['status']) && $_GET['status'] == 'Proses') echo 'selected'; ?>>Proses</option>
                        <option value="Selesai" <?php if(isset($_GET['status']) && $_GET['status'] == 'Selesai') echo 'selected'; ?>>Selesai</option>
                        <option value="Batal" <?php if(isset($_GET['status']) && $_GET['status'] == 'Batal') echo 'selected'; ?>>Batal</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="tanggal" class="form-label">Filter Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?php echo isset($_GET['tanggal']) ? $_GET['tanggal'] : ''; ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="dashboard.php" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>No HP</th>
                            <th>Device</th>
                            <th>Keluhan</th>
                            <th>Status</th>
                            <th>Biaya</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><span class="badge bg-secondary"><?php echo $row['kode_servis']; ?></span></td>
                            <td><?php echo $row['nama_pelanggan']; ?></td>
                            <td><?php echo $row['no_hp']; ?></td>
                            <td><?php echo $row['tipe_device']; ?></td>
                            <td style="white-space: normal; min-width: 200px;"><?php echo $row['keluhan']; ?></td>
                            <td>
                                <?php 
                                $status = $row['status'];
                                $badge = 'secondary';
                                if($status == 'Pending') $badge = 'secondary';
                                elseif($status == 'Pengecekan') $badge = 'info';
                                elseif($status == 'Proses') $badge = 'warning';
                                elseif($status == 'Selesai') $badge = 'success';
                                elseif($status == 'Batal') $badge = 'danger';
                                ?>
                                <span class="badge bg-<?php echo $badge; ?>"><?php echo $status; ?></span>
                            </td>
                            <td>Rp <?php echo number_format($row['biaya'], 0, ',', '.'); ?></td>
                            <td>
                                <div class="action-btn-group">
                                    <?php
                                    $no_hp_wa = $row['no_hp'];
                                    // Ubah 08... menjadi 628... untuk link WA
                                    if (substr($no_hp_wa, 0, 1) == '0') {
                                        $no_hp_wa = '62' . substr($no_hp_wa, 1);
                                    }
                                    ?>
                                    <a href="https://wa.me/<?php echo $no_hp_wa; ?>" target="_blank" class="btn btn-success text-white" title="Hubungi Pelanggan"><i class="fab fa-whatsapp"></i></a>
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning text-white" title="Edit"><i class="fas fa-edit"></i></a>
                                    <a href="cetak.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-info text-white" title="Cetak"><i class="fas fa-print"></i></a>
                                    <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus"><i class="fas fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
