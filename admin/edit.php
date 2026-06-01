<?php
include '../config/database.php';
include '../includes/auth.php';
include '../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM services WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit();
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">Edit Data Servis</h5>
                </div>
                <div class="card-body">
                    <form action="proses_edit.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Kode Servis</label>
                            <input type="text" class="form-control" value="<?php echo $data['kode_servis']; ?>" readonly disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" class="form-control" value="<?php echo $data['nama_pelanggan']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor HP (WhatsApp)</label>
                            <input type="text" name="no_hp" class="form-control" value="<?php echo isset($data['no_hp']) ? $data['no_hp'] : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tipe Device</label>
                            <input type="text" name="tipe_device" class="form-control" value="<?php echo $data['tipe_device']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keluhan</label>
                            <textarea name="keluhan" class="form-control" rows="3" required><?php echo $data['keluhan']; ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="Pending" <?php echo ($data['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Pengecekan" <?php echo ($data['status'] == 'Pengecekan') ? 'selected' : ''; ?>>Pengecekan</option>
                                    <option value="Proses" <?php echo ($data['status'] == 'Proses') ? 'selected' : ''; ?>>Proses</option>
                                    <option value="Selesai" <?php echo ($data['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                                    <option value="Batal" <?php echo ($data['status'] == 'Batal') ? 'selected' : ''; ?>>Batal</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Biaya (Rp)</label>
                                <input type="number" name="biaya" class="form-control" value="<?php echo $data['biaya']; ?>">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
