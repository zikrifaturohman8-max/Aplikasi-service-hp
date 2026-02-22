<?php
session_start();
require_once '../../config/database.php';
requireAdmin();

// Get all services with error handling
$services_query = mysqli_query($conn, "SELECT * FROM services ORDER BY created_at DESC");

if (!$services_query) {
    die('<div class="alert alert-danger m-4"><h4><i class="fas fa-exclamation-triangle"></i> Error Query!</h4><p>' . mysqli_error($conn) . '</p></div>');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Jasa - ServiceFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .service-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #e9ecef;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-color: #667eea;
        }
        .price-badge {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
    </style>
</head>
<body>
    <?php include '../../includes/header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../../includes/sidebar_admin.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 fw-bold"><i class="fas fa-tasks text-primary me-2"></i>Manajemen Jasa Service</h1>
                        <p class="text-muted mb-0">Kelola daftar jasa service yang tersedia</p>
                    </div>
                    <a href="create.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Jasa Baru
                    </a>
                </div>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i> 
                        <?php 
                        if ($_GET['success'] == 'created') echo '<strong>Berhasil!</strong> Jasa baru telah ditambahkan.';
                        elseif ($_GET['success'] == 'updated') echo '<strong>Berhasil!</strong> Jasa telah diupdate.';
                        elseif ($_GET['success'] == 'deleted') echo '<strong>Berhasil!</strong> Jasa telah dihapus.';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-triangle me-2"></i> 
                        <?php 
                        if ($_GET['error'] == 'delete_failed') echo 'Gagal menghapus jasa. Pastikan jasa tidak sedang digunakan di order.';
                        elseif ($_GET['error'] == 'not_found') echo 'Jasa tidak ditemukan.';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (mysqli_num_rows($services_query) > 0): ?>
                <div class="row g-4">
                    <?php while($service = mysqli_fetch_assoc($services_query)): ?>
                    <div class="col-md-4">
                        <div class="card service-card h-100 border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="card-title mb-2">
                                            <i class="fas fa-wrench text-primary me-2"></i>
                                            <?= e($service['name']) ?>
                                        </h5>
                                        <span class="badge bg-info text-dark">
                                            <i class="fas fa-clock me-1"></i> Ditambahkan: <?= formatDate($service['created_at']) ?>
                                        </span>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                                id="menu<?= $service['id_service'] ?>" 
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="menu<?= $service['id_service'] ?>">
                                            <li>
                                                <a class="dropdown-item" href="edit.php?id=<?= $service['id_service'] ?>">
                                                    <i class="fas fa-edit me-2 text-warning"></i>Edit Jasa
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="delete.php?id=<?= $service['id_service'] ?>" 
                                                   onclick="return confirm('Yakin hapus jasa \"<?= addslashes($service['name']) ?>\"?')">
                                                    <i class="fas fa-trash me-2"></i>Hapus Jasa
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <p class="card-text text-muted mb-4"><?= e($service['description']) ?></p>
                                
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <div>
                                        <small class="text-muted">Harga:</small>
                                        <div class="price-badge"><?= formatRupiah($service['price']) ?></div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="edit.php?id=<?= $service['id_service'] ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete.php?id=<?= $service['id_service'] ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Hapus jasa ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-tasks fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted mb-3">Belum ada jasa service</h4>
                        <p class="text-muted mb-4">Tambahkan jasa service pertama Anda sekarang!</p>
                        <a href="create.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Jasa Pertama
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
    
    <script>
        // Auto-dismiss alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>