<?php
session_start();
require_once '../../config/database.php';
requireAdmin();

$spareparts_query = mysqli_query($conn, "SELECT * FROM spare_parts ORDER BY created_at DESC");

if (!$spareparts_query) {
    die('<div class="alert alert-danger m-4"><h4>Error Query!</h4><p>' . mysqli_error($conn) . '</p></div>');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spare Parts - ServiceFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .sparepart-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #e9ecef;
        }
        .sparepart-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-color: #667eea;
        }
        .sparepart-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
        }
        .no-image {
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 180px;
            border-radius: 10px 10px 0 0;
            color: white;
            font-size: 48px;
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
                        <h1 class="h3 fw-bold"><i class="fas fa-cogs text-primary me-2"></i>Manajemen Spare Parts</h1>
                        <p class="text-muted mb-0">Kelola stok spare parts untuk service HP</p>
                    </div>
                    <a href="create.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Spare Part
                    </a>
                </div>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i> 
                        <?php 
                        if ($_GET['success'] == 'created') echo '<strong>Berhasil!</strong> Spare part baru telah ditambahkan.';
                        elseif ($_GET['success'] == 'updated') echo '<strong>Berhasil!</strong> Spare part telah diupdate.';
                        elseif ($_GET['success'] == 'deleted') echo '<strong>Berhasil!</strong> Spare part telah dihapus.';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row g-4">
                    <?php while($sparepart = mysqli_fetch_assoc($spareparts_query)): ?>
                    <div class="col-md-4">
                        <div class="card sparepart-card h-100 border-0 shadow-sm">
                            <!-- Image or Placeholder -->
                            <?php if (!empty($sparepart['image']) && file_exists('../../uploads/spareparts/' . $sparepart['image'])): ?>
                                <img src="<?= BASE_PATH ?>uploads/spareparts/<?= e($sparepart['image']) ?>" 
                                     class="sparepart-image" alt="<?= e($sparepart['name']) ?>">
                            <?php else: ?>
                                <div class="no-image">
                                    <i class="fas fa-cogs"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-body p-4">
                                <h5 class="card-title mb-2">
                                    <i class="fas fa-microchip text-primary me-2"></i>
                                    <?= e($sparepart['name']) ?>
                                </h5>
                                
                                <p class="card-text text-muted small mb-3"><?= e($sparepart['description']) ?></p>
                                
                                <div class="mb-3">
                                    <small class="text-muted">Harga:</small>
                                    <div class="h5 text-primary fw-bold"><?= formatRupiah($sparepart['price']) ?></div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <div>
                                        <span class="badge <?= ($sparepart['stock'] > 0) ? 'bg-success' : 'bg-danger' ?>">
                                            <i class="fas fa-box me-1"></i> Stok: <?= $sparepart['stock'] ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="edit.php?id=<?= $sparepart['id_part'] ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete.php?id=<?= $sparepart['id_part'] ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Hapus spare part ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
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