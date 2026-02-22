<?php
session_start();
require_once '../config/database.php';

requireProvider();

$user_id = $_SESSION['id_user'];

// Get provider statistics
$my_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE id_provider = '$user_id'"))['total'];
$completed_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE id_provider = '$user_id' AND status = 'completed'"))['total'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE id_provider = '$user_id' AND status = 'pending'"))['total'];
$revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM orders WHERE id_provider = '$user_id' AND status = 'completed'"))['total'];

// Get recent orders (FIXED: Hapus JOIN user, ambil customer_name langsung dari orders)
$recent_orders_query = mysqli_query($conn, "SELECT o.*, s.name as service_name 
    FROM orders o 
    JOIN services s ON o.id_service = s.id_service 
    WHERE o.id_provider = '$user_id'
    ORDER BY o.order_date DESC LIMIT 5");

// ERROR HANDLING: Cek jika query gagal
if (!$recent_orders_query) {
    die('<div class="alert alert-danger m-4">
        <h4><i class="fas fa-exclamation-triangle"></i> Error Query Database!</h4>
        <p><strong>Pesan Error:</strong> ' . mysqli_error($conn) . '</p>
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
    <title>Dashboard Teknisi - ServiceFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --sidebar-width: 260px;
        }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
        }
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary) 0%, #764ba2 100%);
            color: white;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 0;
            z-index: 1000;
        }
        .sidebar-brand {
            padding: 20px 25px;
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 14px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left: 4px solid white;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 25px;
        }
        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 8px 18px;
            border-radius: 50px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            text-align: center;
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            background: rgba(102, 126, 234, 0.15);
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }
        .stat-icon.orders { background: rgba(40, 167, 69, 0.15); color: #28a745; }
        .stat-icon.completed { background: rgba(23, 162, 184, 0.15); color: #17a2b8; }
        .stat-icon.pending { background: rgba(255, 193, 7, 0.15); color: #ffc107; }
        .stat-icon.revenue { background: rgba(220, 53, 69, 0.15); color: #dc3545; }
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #2d3748;
            margin: 10px 0;
        }
        .stat-label {
            color: #718096;
            font-size: 14px;
        }
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-tools"></i> SERVICEFLOW
        </div>
        <ul class="nav flex-column mt-4">
            <li class="nav-item">
                <a class="nav-link active" href="dashboard.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="orders/">
                    <i class="fas fa-shopping-cart"></i> Order Saya
                </a>
            </li>
            <li class="nav-item mt-auto pt-3 border-top border-white border-opacity-10">
                <a class="nav-link text-white" href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold">Halo, <?= e($_SESSION['nama_user']) ?>!</h1>
                <p class="text-muted">Dashboard Teknisi Service HP</p>
            </div>
            <div class="user-profile">
                <div class="user-avatar">
                    <?= getAvatarInitial($_SESSION['nama_user']) ?>
                </div>
                <div class="fw-bold"><?= e($_SESSION['nama_user']) ?></div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon orders">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-value"><?= $my_orders ?></div>
                    <div class="stat-label">Total Order</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon completed">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value"><?= $completed_orders ?></div>
                    <div class="stat-label">Order Selesai</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon pending">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-value"><?= $pending_orders ?></div>
                    <div class="stat-label">Order Pending</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon revenue">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="stat-value"><?= formatRupiah($revenue) ?></div>
                    <div class="stat-label">Total Pendapatan</div>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-history me-2"></i>Order Terbaru Saya</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th>Pelanggan</th>
                            <th>Jasa</th>
                            <th>Harga</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($order = mysqli_fetch_assoc($recent_orders_query)): ?>
                        <tr>
                            <td class="px-4 py-3"><?= $no++ ?></td>
                            <!-- ✅ AMBIL LANGSUNG DARI orders.customer_name (BUKAN DARI user) -->
                            <td>
                                <?php if(!empty($order['customer_name'])): ?>
                                    <?= e($order['customer_name']) ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($order['service_name']) ?></td>
                            <td><?= formatRupiah($order['amount']) ?></td>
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
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.querySelector('.sidebar');
            const menuToggle = document.createElement('button');
            menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
            menuToggle.className = 'btn btn-primary d-md-none position-fixed top-0 start-0 m-3 shadow';
            menuToggle.style.zIndex = '10000';
            menuToggle.onclick = function() {
                sidebar.classList.toggle('show');
                if (!document.querySelector('.sidebar-overlay') && sidebar.classList.contains('show')) {
                    const overlay = document.createElement('div');
                    overlay.className = 'sidebar-overlay';
                    overlay.style.cssText = `position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 999;`;
                    overlay.onclick = function() { sidebar.classList.remove('show'); this.remove(); };
                    document.body.appendChild(overlay);
                } else if (!sidebar.classList.contains('show')) {
                    document.querySelector('.sidebar-overlay')?.remove();
                }
            };
            document.body.appendChild(menuToggle);

            document.addEventListener('click', function(e) {
                if (window.innerWidth < 992 && sidebar.classList.contains('show') && 
                    !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                    document.querySelector('.sidebar-overlay')?.remove();
                }
            });

            document.querySelectorAll('.nav-link').forEach(link => {
                if (window.location.pathname.includes(link.getAttribute('href'))) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>