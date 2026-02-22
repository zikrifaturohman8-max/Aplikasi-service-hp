<?php
session_start();
require_once '../../config/database.php'; // ✅ HANYA INI - HAPUS helpers.php!

requireProvider();

$id_order = intval($_GET['id']);

// Get order details (HANYA ORDER MILIK PROVIDER INI)
$order_query = mysqli_query($conn, "SELECT o.*, s.name as service_name, s.price
    FROM orders o
    JOIN services s ON o.id_service = s.id_service
    WHERE o.id_order = '$id_order' AND o.id_provider = '{$_SESSION['id_user']}'");
$order = mysqli_fetch_assoc($order_query);

if (!$order) {
    header('Location: index.php');
    exit;
}

// HANDLE UPDATE STATUS (HANYA BOLEH: in_progress → completed)
if (isset($_POST['update_status'])) {
    // VALIDASI: Hanya boleh update jika status = in_progress
    if ($order['status'] !== 'in_progress') {
        $error = 'Anda hanya bisa mengupdate status order yang sedang "Dikerjakan"!';
    } else {
        // Update ke completed + set completed_date
        $query = mysqli_query($conn, "UPDATE orders 
            SET status = 'completed', completed_date = NOW() 
            WHERE id_order = '$id_order' AND id_provider = '{$_SESSION['id_user']}'");
        
        if ($query) {
            header('Location: index.php?success=completed');
            exit;
        } else {
            $error = 'Gagal update status: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Order #<?= $order['id_order'] ?> - ServiceFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-in-progress { background: #d1ecf1; color: #0c5460; }
        .status-completed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .btn-konfirmasi {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            padding: 15px 30px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 18px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
            transition: all 0.3s;
        }
        .btn-konfirmasi:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.6);
        }
        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>
    <?php include '../../includes/header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../../includes/sidebar_provider.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Oops!</strong> <?= $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success']) && $_GET['success'] == 'completed'): ?>
                    <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Selamat!</strong> Status order berhasil diupdate menjadi <strong>SELESAI</strong> ✅
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 fw-bold"><i class="fas fa-info-circle text-primary me-2"></i> Detail Order #<?= $order['id_order'] ?></h1>
                        <p class="text-muted mb-0">Informasi lengkap order service HP yang Anda kerjakan</p>
                    </div>
                    <a href="index.php" class="btn btn-outline-secondary px-4">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Order
                    </a>
                </div>

                <div class="row g-4">
                    <!-- Order Information -->
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-primary text-white py-3">
                                <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i> Informasi Order</h5>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-4 fw-bold"><i class="fas fa-calendar me-1"></i> Tanggal Order:</div>
                                    <div class="col-8"><?= formatDate($order['order_date']) ?></div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-4 fw-bold"><i class="fas fa-info-circle me-1"></i> Status Saat Ini:</div>
                                    <div class="col-8">
                                        <?php
                                        $status_class = '';
                                        $status_text = '';
                                        $status_icon = '';
                                        switch($order['status']) {
                                            case 'pending':
                                                $status_class = 'status-pending';
                                                $status_text = 'Menunggu';
                                                $status_icon = 'fa-clock';
                                                break;
                                            case 'in_progress':
                                                $status_class = 'status-in-progress';
                                                $status_text = 'Dikerjakan';
                                                $status_icon = 'fa-tools';
                                                break;
                                            case 'completed':
                                                $status_class = 'status-completed';
                                                $status_text = 'Selesai';
                                                $status_icon = 'fa-check-circle';
                                                break;
                                            case 'cancelled':
                                                $status_class = 'status-cancelled';
                                                $status_text = 'Dibatalkan';
                                                $status_icon = 'fa-times-circle';
                                                break;
                                        }
                                        ?>
                                        <span class="status-badge <?= $status_class ?>">
                                            <i class="fas <?= $status_icon ?>"></i>
                                            <?= $status_text ?>
                                        </span>
                                        <?php if($order['status'] == 'completed'): ?>
                                            <span class="badge bg-success ms-2">
                                                <i class="fas fa-calendar-check me-1"></i>
                                                Selesai: <?= formatDate($order['completed_date']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-4 fw-bold"><i class="fas fa-tasks me-1"></i> Jasa Service:</div>
                                    <div class="col-8"><?= e($order['service_name']) ?></div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-4 fw-bold"><i class="fas fa-tag me-1"></i> Harga:</div>
                                    <div class="col-8"><span class="text-primary fw-bold fs-4"><?= formatRupiah($order['price']) ?></span></div>
                                </div>
                                <div class="row">
                                    <div class="col-4 fw-bold"><i class="fas fa-user-cog me-1"></i> Dikerjakan Oleh:</div>
                                    <div class="col-8">
                                        <span class="badge bg-primary fs-6">
                                            <i class="fas fa-user me-1"></i><?= e($_SESSION['nama_user']) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Information -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-success text-white py-3">
                                <h5 class="mb-0"><i class="fas fa-user me-2"></i> Data Pelanggan</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="text-muted small fw-bold"><i class="fas fa-user-tag me-1"></i> NAMA</div>
                                    <div class="fs-5 fw-bold text-dark"><?= e($order['customer_name']) ?></div>
                                </div>
                                <div class="mb-3">
                                    <div class="text-muted small fw-bold"><i class="fas fa-phone me-1"></i> NO HP</div>
                                    <div>
                                        <a href="tel:<?= e($order['customer_phone']) ?>" class="text-decoration-none text-primary fw-bold">
                                            <i class="fas fa-phone me-1"></i><?= e($order['customer_phone']) ?>
                                        </a>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="text-muted small fw-bold"><i class="fas fa-mobile-alt me-1"></i> DEVICE</div>
                                    <div class="text-muted"><?= e($order['device_info']) ?></div>
                                </div>
                                <?php if($order['device_imei']): ?>
                                <div class="mb-3">
                                    <div class="text-muted small fw-bold"><i class="fas fa-barcode me-1"></i> IMEI</div>
                                    <div class="text-muted small"><?= e($order['device_imei']) ?></div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-info text-white py-3">
                                <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i> Catatan/Kerusakan</h5>
                            </div>
                            <div class="card-body">
                                <?php if($order['notes']): ?>
                                    <div class="bg-light p-3 rounded border">
                                        <i class="fas fa-quote-left text-primary me-1"></i>
                                        <span class="text-dark"><?= nl2br(e($order['notes'])) ?></span>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                                        <p class="text-muted mb-0">Tidak ada catatan untuk order ini</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- STATUS UPDATE SECTION (HANYA TAMPIL JIKA STATUS = in_progress) -->
                    <?php if($order['status'] == 'in_progress'): ?>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-warning text-dark py-3">
                                <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i> Konfirmasi Order Selesai</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info mb-4">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-info-circle fa-2x me-3 mt-1 text-primary"></i>
                                        <div>
                                            <h5 class="alert-heading">Perhatian!</h5>
                                            <p class="mb-0">
                                                <strong>Anda bertanggung jawab penuh atas order ini.</strong><br>
                                                Klik tombol di bawah <strong>HANYA</strong> jika pekerjaan sudah <strong>100% SELESAI</strong> dan siap diambil customer.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                                <form method="POST" onsubmit="return confirm('Apakah Anda YAKIN order ini sudah 100% SELESAI?\\n\\nPastikan:\\n✅ Pekerjaan sudah rampung\\n✅ HP sudah diuji\\n✅ Siap diserahkan ke customer')">
                                    <button type="submit" name="update_status" class="btn btn-konfirmasi w-100">
                                        <i class="fas fa-check-circle fa-2x me-2"></i>
                                        KONFIRMASI ORDER SELESAI
                                    </button>
                                </form>
                                
                                <div class="text-center mt-3 text-muted small">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    Tindakan ini akan mengubah status order menjadi <strong>"Selesai"</strong> dan tidak bisa dibatalkan
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php elseif($order['status'] == 'completed'): ?>
                    <div class="col-12">
                        <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-check-circle fa-3x me-3 text-success"></i>
                                <div>
                                    <h4 class="alert-heading">Order Sudah Selesai! ✅</h4>
                                    <p class="mb-0">
                                        Order ini telah dikonfirmasi selesai oleh Anda pada 
                                        <strong><?= formatDate($order['completed_date']) ?></strong>.
                                        <br><span class="badge bg-success mt-2"><i class="fas fa-trophy me-1"></i> Pekerjaan Anda telah tercatat!</span>
                                    </p>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    </div>
                    
                    <?php elseif($order['status'] == 'pending'): ?>
                    <div class="col-12">
                        <div class="alert alert-warning alert-dismissible fade show mb-0" role="alert">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-clock fa-3x me-3 text-warning"></i>
                                <div>
                                    <h4 class="alert-heading">Order Masih Menunggu! ⏳</h4>
                                    <p class="mb-0">
                                        Order ini belum di-assign ke teknisi. 
                                        <br><strong>Admin</strong> akan meng-assign order ini ke Anda segera.
                                    </p>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    </div>
                    
                    <?php elseif($order['status'] == 'cancelled'): ?>
                    <div class="col-12">
                        <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-times-circle fa-3x me-3 text-danger"></i>
                                <div>
                                    <h4 class="alert-heading">Order Dibatalkan! ❌</h4>
                                    <p class="mb-0">
                                        Order ini telah dibatalkan oleh admin.
                                        <br><span class="text-muted">Silakan hubungi admin untuk informasi lebih lanjut.</span>
                                    </p>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
    
    <script>
        // Auto-dismiss alerts after 8 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 8000);
            });
        });
    </script>
</body>
</html>