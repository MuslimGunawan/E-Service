<?php
session_start();
include 'config/database.php';
include 'includes/header.php';
?>

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="col-md-10 text-center">
            <div class="glass p-5 mb-5">
                <h1 class="display-4 fw-bold mb-3 text-primary">Cek Status Servis Kamu</h1>
                <p class="lead mb-4 text-muted">Masukkan Kode Servis dan Nomor HP Anda untuk mengetahui status pengerjaan.</p>
                
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <form action="" method="GET" class="row g-3 justify-content-center">
                            <div class="col-md-5 position-relative">
                                <input class="form-control form-control-lg ps-5 rounded-pill" type="text" name="kode" placeholder="Kode Servis" value="<?php echo isset($_GET['kode']) ? $_GET['kode'] : ''; ?>" required style="height: 60px;">
                                <i class="fas fa-receipt position-absolute text-muted" style="left: 25px; top: 20px; font-size: 1.2rem;"></i>
                            </div>
                            <div class="col-md-5 position-relative">
                                <input class="form-control form-control-lg ps-5 rounded-pill" type="text" name="no_hp" placeholder="Nomor HP" value="<?php echo isset($_GET['no_hp']) ? $_GET['no_hp'] : ''; ?>" required style="height: 60px;">
                                <i class="fas fa-phone position-absolute text-muted" style="left: 25px; top: 20px; font-size: 1.2rem;"></i>
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-primary btn-lg rounded-pill w-100 fw-bold" type="submit" style="height: 60px;">Cari</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    if (isset($_GET['kode']) && isset($_GET['no_hp'])) {
        $kode = $_GET['kode'];
        $no_hp = $_GET['no_hp'];
        $query = "SELECT * FROM services WHERE kode_servis = ? AND no_hp = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $kode, $no_hp);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);

        if ($data) {
            ?>
            <div class="row justify-content-center mb-5">
                <div class="col-md-8">
                    <div class="card glass-card border-0">
                        <div class="card-header bg-transparent text-center py-3 border-bottom-0">
                            <h2 class="mb-2 fw-bold text-primary">Halo, <?php echo htmlspecialchars($data['nama_pelanggan']); ?>! 👋</h2>
                            <p class="text-muted">Berikut adalah detail status servis perangkat Anda.</p>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="35%" class="text-muted">Kode Servis</th>
                                        <td class="fw-bold fs-5 text-primary"><?php echo $data['kode_servis']; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Tipe Device</th>
                                        <td><?php echo $data['tipe_device']; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Keluhan</th>
                                        <td><?php echo $data['keluhan']; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Tanggal Masuk</th>
                                        <td><?php echo date('d F Y H:i', strtotime($data['tanggal_masuk'])); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Status Pengerjaan</th>
                                        <td>
                                            <?php 
                                            $status = $data['status'];
                                            $badge = 'secondary';
                                            $icon = 'clock';
                                            if($status == 'Pending') { $badge = 'secondary'; $icon = 'clock'; }
                                            elseif($status == 'Pengecekan') { $badge = 'info'; $icon = 'search'; }
                                            elseif($status == 'Proses') { $badge = 'warning'; $icon = 'tools'; }
                                            elseif($status == 'Selesai') { $badge = 'success'; $icon = 'check-circle'; }
                                            elseif($status == 'Batal') { $badge = 'danger'; $icon = 'times-circle'; }
                                            ?>
                                            <span class="badge bg-<?php echo $badge; ?> fs-6 px-3 py-2 rounded-pill">
                                                <i class="fas fa-<?php echo $icon; ?> me-1"></i> <?php echo $status; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Estimasi Biaya</th>
                                        <td class="fw-bold fs-4 text-success">Rp <?php echo number_format($data['biaya'], 0, ',', '.'); ?></td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div class="text-center mt-4">
                                <a href="https://wa.me/<?php echo ADMIN_WA; ?>?text=Halo Admin, saya ingin menanyakan status servis dengan kode <?php echo $data['kode_servis']; ?>" target="_blank" class="btn btn-success btn-lg rounded-pill px-4 shadow-sm">
                                    <i class="fab fa-whatsapp me-2"></i> Hubungi Admin via WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        } else {
            echo '
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="alert alert-danger glass text-center border-0 text-danger fw-bold">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Data servis tidak ditemukan. Pastikan Kode Servis dan Nomor HP benar.
                    </div>
                </div>
            </div>';
        }
    }
    ?>
</div>

<!-- Features Section -->
<div class="container mb-5">
    <div class="row text-center mb-5">
        <div class="col-12">
            <h2 class="fw-bold text-primary mb-3">Mengapa Memilih Kami?</h2>
            <p class="text-muted">Layanan servis elektronik terpercaya dengan standar kualitas tinggi.</p>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="glass p-4 h-100 text-center card-hover">
                <div class="mb-3">
                    <i class="fas fa-tools fa-3x text-primary"></i>
                </div>
                <h4 class="fw-bold mb-3">Teknisi Ahli</h4>
                <p class="text-muted">Ditangani oleh teknisi berpengalaman dan bersertifikat di bidangnya.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass p-4 h-100 text-center card-hover">
                <div class="mb-3">
                    <i class="fas fa-stopwatch fa-3x text-warning"></i>
                </div>
                <h4 class="fw-bold mb-3">Pengerjaan Cepat</h4>
                <p class="text-muted">Estimasi waktu pengerjaan yang akurat dan transparan.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass p-4 h-100 text-center card-hover">
                <div class="mb-3">
                    <i class="fas fa-shield-alt fa-3x text-success"></i>
                </div>
                <h4 class="fw-bold mb-3">Bergaransi</h4>
                <p class="text-muted">Setiap perbaikan dilengkapi dengan garansi untuk ketenangan Anda.</p>
            </div>
        </div>
    </div>
</div>

<!-- Services Section -->
<div class="container mb-5">
    <div class="row text-center mb-5">
        <div class="col-12">
            <h2 class="fw-bold text-primary mb-3">Layanan Kami</h2>
        </div>
    </div>
    <div class="row g-4 justify-content-center">
        <div class="col-md-3 col-6">
            <div class="glass p-3 text-center h-100">
                <i class="fas fa-laptop fa-2x text-info mb-3"></i>
                <h5 class="fw-bold">Laptop & PC</h5>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="glass p-3 text-center h-100">
                <i class="fas fa-mobile-alt fa-2x text-success mb-3"></i>
                <h5 class="fw-bold">Smartphone</h5>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="glass p-3 text-center h-100">
                <i class="fas fa-print fa-2x text-dark mb-3"></i>
                <h5 class="fw-bold">Printer</h5>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="glass p-3 text-center h-100">
                <i class="fas fa-hdd fa-2x text-danger mb-3"></i>
                <h5 class="fw-bold">Recovery Data</h5>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
