<?php
session_start();
require_once '../../config/database.php';

requireAdmin();

// Get all providers
$providers_query = mysqli_query($conn, "SELECT * FROM user WHERE role = 'provider' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teknisi - ServiceFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../../includes/header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../../includes/sidebar_admin.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-users"></i> Daftar Teknisi</h2>
                </div>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> 
                        <?php 
                        if ($_GET['success'] == 'approved') echo 'Teknisi berhasil di-approve!';
                        elseif ($_GET['success'] == 'deleted') echo 'Teknisi berhasil dihapus!';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row g-4">
                    <?php while($provider = mysqli_fetch_assoc($providers_query)): ?>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                     style="width: 80px; height: 80px; font-size: 32px; font-weight: 600;">
                                    <?= getAvatarInitial($provider['nama_lengkap']) ?>
                                </div>
                                <h5 class="card-title"><?= e($provider['nama_lengkap']) ?></h5>
                                <p class="text-muted small mb-1">
                                    <i class="fas fa-user-tag"></i> <?= e($provider['username']) ?>
                                </p>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-envelope"></i> <?= e($provider['email']) ?>
                                </p>
                                
                                <?php if($provider['is_active'] == 1): ?>
                                    <span class="badge bg-success mb-3">
                                        <i class="fas fa-check-circle"></i> Aktif
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark mb-3">
                                        <i class="fas fa-clock"></i> Pending Approval
                                    </span>
                                <?php endif; ?>
                                
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-calendar"></i> 
                                    <?= formatDate($provider['created_at']) ?>
                                </p>
                                
                                <div class="d-flex gap-2 justify-content-center">
                                    <?php if($provider['is_active'] == 0): ?>
                                        <a href="approve.php?id=<?= $provider['id_user'] ?>" 
                                           class="btn btn-sm btn-success"
                                           onclick="return confirm('Approve teknisi ini?')">
                                            <i class="fas fa-check"></i> Approve
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="delete.php?id=<?= $provider['id_user'] ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus teknisi ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </main>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>