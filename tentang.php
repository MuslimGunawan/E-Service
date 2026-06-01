<?php
session_start();
include 'config/database.php';
include 'includes/header.php';
?>

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="col-md-8">
            <div class="card glass border-0 p-4">
                <div class="card-body text-center">
                    <h2 class="fw-bold text-primary mb-4">Tentang E-Service</h2>
                    <p class="lead text-muted mb-4">
                        E-Service adalah penyedia jasa layanan perbaikan komputer dan laptop terpercaya. 
                        Kami berkomitmen memberikan pelayanan terbaik dengan teknisi berpengalaman dan transparan.
                    </p>
                    
                    <div class="row mt-5 text-start">
                        <div class="col-md-6 mb-4">
                            <h5 class="fw-bold"><i class="fas fa-map-marker-alt text-danger me-2"></i> Alamat Kami</h5>
                            <p class="text-muted">
                                Jalan Medan - Banda Aceh No.1<br>
                                Lhokseumawe, Kabupaten Aceh Utara<br>
                                Aceh 24374
                            </p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <h5 class="fw-bold"><i class="fas fa-clock text-primary me-2"></i> Jam Operasional</h5>
                            <p class="text-muted">
                                Senin - Jumat: 09:00 - 17:00<br>
                                Sabtu: 09:00 - 14:00<br>
                                Minggu: Libur
                            </p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <h5 class="fw-bold"><i class="fas fa-phone text-success me-2"></i> Kontak</h5>
                            <p class="text-muted">
                                WhatsApp: <?php echo defined('ADMIN_WA_DISPLAY') ? ADMIN_WA_DISPLAY : ADMIN_WA; ?><br>
                                Email: muslim.240170036@mhs.unimal.ac.id
                            </p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="index.php" class="btn btn-primary rounded-pill px-4">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
