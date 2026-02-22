<?php
session_start();
require_once '../../config/database.php';

requireAdmin();

$id_order = intval($_GET['id']);

// Get order details
$order_query = mysqli_query($conn, "SELECT o.*, u.nama_lengkap as customer_name, s.name as service_name, s.price,
    p.nama_lengkap as provider_name
    FROM orders o
    LEFT JOIN user u ON o.id_client = u.id_user
    LEFT JOIN user p ON o.id_provider = p.id_user
    JOIN services s ON o.id_service = s.id_service
    WHERE o.id_order = '$id_order'");
$order = mysqli_fetch_assoc($order_query);

if (!$order) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Order - ServiceFlow</title>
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
                    <h2><i class="fas fa-info-circle"></i> Detail Order #<?= $order['id_order'] ?></h2>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="row g-4">
                    <!-- Order Information -->
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Informasi Order</h5>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-4"><strong>Tanggal Order:</strong></div>
                                    <div class="col-8"><?= formatDate($order['order_date']) ?></div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-4"><strong>Status:</strong></div>
                                    <div class="col-8">
                                        <?php
                                        $status_class = '';
                                        $status_text = '';
                                        switch($order['status']) {
                                            case 'pending':
                                                $status_class = 'bg-warning text-dark';
                                                $status_text = 'Menunggu';
                                                break;
                                            case 'in_progress':
                                                $status_class = 'bg-info text-dark';
                                                $status_text = 'Dikerjakan';
                                                break;
                                            case 'completed':
                                                $status_class = 'bg-success';
                                                $status_text = 'Selesai';
                                                break;
                                            case 'cancelled':
                                                $status_class = 'bg-danger';
                                                $status_text = 'Dibatalkan';
                                                break;
                                        }
                                        ?>
                                        <span class="badge <?= $status_class ?> fs-6"><?= $status_text ?></span>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-4"><strong>Jasa Service:</strong></div>
                                    <div class="col-8"><?= e($order['service_name']) ?></div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-4"><strong>Harga:</strong></div>
                                    <div class="col-8"><strong><?= formatRupiah($order['price']) ?></strong></div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-4"><strong>Teknisi:</strong></div>
                                    <div class="col-8">
                                        <?php if($order['provider_name']): ?>
                                            <?= e($order['provider_name']) ?>
                                        <?php else: ?>
                                            <span class="text-muted">Belum di-assign</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Information -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-user"></i> Data Pelanggan</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Nama:</strong><br>
                                    <?= e($order['customer_name']) ?>
                                </div>
                                <div class="mb-3">
                                    <strong>No HP:</strong><br>
                                    <?= e($order['customer_phone']) ?>
                                </div>
                                <div class="mb-3">
                                    <strong>Device:</strong><br>
                                    <?= e($order['device_info']) ?>
                                </div>
                                <?php if($order['device_imei']): ?>
                                <div class="mb-3">
                                    <strong>IMEI:</strong><br>
                                    <?= e($order['device_imei']) ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fas fa-sticky-note"></i> Catatan</h5>
                            </div>
                            <div class="card-body">
                                <?php if($order['notes']): ?>
                                    <p class="mb-0"><?= nl2br(e($order['notes'])) ?></p>
                                <?php else: ?>
                                    <p class="text-muted mb-0">Tidak ada catatan</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <a href="edit.php?id=<?= $order['id_order'] ?>" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Order
                            </a>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>