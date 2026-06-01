<?php
session_start();
include 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: admin/dashboard.php");
    exit();
}

include 'includes/header.php';
?>

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="col-md-5">
            <div class="card glass border-0 p-3">
                <div class="card-header bg-transparent text-center border-bottom-0">
                    <div class="mb-3">
                        <i class="fas fa-user-shield fa-3x text-primary"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Login Admin</h3>
                    <p class="text-muted">Silakan masuk untuk mengelola data servis</p>
                </div>
                <div class="card-body">
                    <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger text-center py-2 rounded-pill">
                            <small><i class="fas fa-exclamation-circle me-1"></i> Username atau Password salah!</small>
                        </div>
                    <?php endif; ?>

                    <form action="proses_login.php" method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small">USERNAME</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" name="username" class="form-control border-start-0 ps-0" placeholder="Masukkan username" required autofocus>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small">PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 rounded-start"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="Masukkan password" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill fw-bold shadow-sm">
                            LOGIN SEKARANG <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>
                </div>
                <div class="card-footer bg-transparent border-top-0 text-center">
                    <small class="text-muted">E-Service System &copy; <?php echo date('Y'); ?></small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
