<?php
session_start();
require_once '../../config/database.php';

requireProvider();

$user_id = $_SESSION['id_user'];

// Get provider's orders
$orders_query = mysqli_query($conn, "SELECT o.*, s.name as service_name, s.price
    FROM orders o
    JOIN services s ON o.id_service = s.id_service
    WHERE o.id_provider = '$user_id'
    ORDER BY o.order_date DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Saya - ServiceFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <?php include '../../includes/header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include '../../includes/sidebar_provider.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-shopping-cart"></i> Order Saya</h2>
                </div>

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
                                        <td><?= e($order['customer_name']) ?></td>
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
                                            <span class="badge <?= $status_class ?>"><?= $status_text ?></span>
                                        </td>
                                        <td>
                                            <a href="detail.php?id=<?= $order['id_order'] ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i> Detail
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
</body>
</html>