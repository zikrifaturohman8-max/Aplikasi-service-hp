<?php
session_start();
require_once '../../config/database.php';

requireAdmin();

// Get all orders (FIXED: Hapus double $)
$orders_query = mysqli_query($conn, "SELECT o.*, s.name as service_name, s.price 
    FROM orders o 
    JOIN services s ON o.id_service = s.id_service 
    ORDER BY o.order_date DESC");

// ERROR HANDLING: Cek jika query gagal
if (!$orders_query) {
    die('<div class="alert alert-danger m-4">
        <h4><i class="fas fa-exclamation-triangle"></i> Error Query Database!</h4>
        <p><strong>Pesan Error:</strong> ' . mysqli_error($conn) . '</p>
        <p><strong>Query:</strong> SELECT o.*, s.name as service_name...</p>
        <a href="javascript:history.back()" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Service - ServiceFlow</title>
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
                    <h2><i class="fas fa-shopping-cart"></i> Daftar Order Service</h2>
                    <a href="create.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Order
                    </a>
                </div>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> 
                        <?php 
                        if ($_GET['success'] == 'created') echo 'Order berhasil dibuat!';
                        elseif ($_GET['success'] == 'updated') echo 'Order berhasil diupdate!';
                        elseif ($_GET['success'] == 'deleted') echo 'Order berhasil dihapus!';
                        elseif ($_GET['success'] == 'status_updated') {
                            $status_text = '';
                            switch($_GET['status']) {
                                case 'pending': $status_text = 'Menunggu'; break;
                                case 'in_progress': $status_text = 'Dikerjakan'; break;
                                case 'completed': $status_text = 'Selesai'; break;
                                case 'cancelled': $status_text = 'Dibatalkan'; break;
                            }
                            echo 'Status berhasil diubah menjadi <strong>' . $status_text . '</strong>!';
                        }
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <?php 
                        if ($_GET['error'] == 'update_failed') echo 'Gagal update status!';
                        elseif ($_GET['error'] == 'invalid_request') echo 'Request tidak valid!';
                        elseif ($_GET['error'] == 'invalid_status') echo 'Status tidak valid!';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-4 py-3">No</th>
                                        <th>Pelanggan</th>
                                        <th>No HP</th>
                                        <th>Device</th>
                                        <th>Jasa</th>
                                        <th>Harga</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; while($order = mysqli_fetch_assoc($orders_query)): ?>
                                    <tr>
                                        <td class="px-4 py-3"><?= $no++ ?></td>
                                        <td>
                                            <?php if(!empty($order['customer_name'])): ?>
                                                <?= e($order['customer_name']) ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= e($order['customer_phone']) ?></td>
                                        <td><?= e($order['device_info']) ?></td>
                                        <td><?= e($order['service_name']) ?></td>
                                        <td><?= formatRupiah($order['price']) ?></td>
                                        <td><?= formatDate($order['order_date']) ?></td>
                                        <td>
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
                                            
                                            <!-- Badge Status + Dropdown Update -->
                                            <div class="dropdown">
                                                <button class="btn btn-sm <?= $status_class ?> dropdown-toggle" type="button" 
                                                        id="statusDropdown<?= $order['id_order'] ?>" 
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fas fa-circle me-1" style="font-size: 8px;"></i> <?= $status_text ?>
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="statusDropdown<?= $order['id_order'] ?>">
                                                    <li>
                                                        <a class="dropdown-item text-warning <?= ($order['status'] == 'pending') ? 'disabled' : '' ?>" 
                                                           href="update_status.php?id=<?= $order['id_order'] ?>&status=pending">
                                                            <i class="fas fa-clock me-2"></i>Menunggu
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item text-info <?= ($order['status'] == 'in_progress') ? 'disabled' : '' ?>" 
                                                           href="update_status.php?id=<?= $order['id_order'] ?>&status=in_progress">
                                                            <i class="fas fa-tools me-2"></i>Dikerjakan
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item text-success <?= ($order['status'] == 'completed') ? 'disabled' : '' ?>" 
                                                           href="update_status.php?id=<?= $order['id_order'] ?>&status=completed">
                                                            <i class="fas fa-check-circle me-2"></i>Selesai
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <a class="dropdown-item text-danger <?= ($order['status'] == 'cancelled') ? 'disabled' : '' ?>" 
                                                           href="update_status.php?id=<?= $order['id_order'] ?>&status=cancelled"
                                                           onclick="return confirm('Batalkan order ini?')">
                                                            <i class="fas fa-times-circle me-2"></i>Batalkan
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="detail.php?id=<?= $order['id_order'] ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="edit.php?id=<?= $order['id_order'] ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete.php?id=<?= $order['id_order'] ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Hapus order ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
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