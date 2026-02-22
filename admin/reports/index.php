<?php
session_start();
require_once '../../config/database.php';
requireAdmin();

// ERROR HANDLING: Cek koneksi
if (!$conn) {
    die('<div class="alert alert-danger m-4"><h4>Koneksi Database Gagal!</h4><p>' . mysqli_connect_error() . '</p></div>');
}

// Get total statistics (dengan error handling)
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"))['total'] ?? 0;
$total_completed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status = 'completed'"))['total'] ?? 0;
$total_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status = 'pending'"))['total'] ?? 0;
$total_in_progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status = 'in_progress'"))['total'] ?? 0;
$total_cancelled = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status = 'cancelled'"))['total'] ?? 0;
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM orders WHERE status = 'completed'"))['total'] ?? 0;
$avg_order_value = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(amount) as avg FROM orders WHERE status = 'completed'"))['avg'] ?? 0;

// Get monthly revenue (FIXED: Group by both expressions)
$monthly_revenue_query = mysqli_query($conn, "SELECT 
    DATE_FORMAT(order_date, '%Y-%m') as month,
    DATE_FORMAT(MIN(order_date), '%b %Y') as month_label,  -- Gunakan MIN() untuk aggregate
    SUM(amount) as total_revenue,
    COUNT(*) as total_orders
    FROM orders 
    WHERE status = 'completed'
    GROUP BY DATE_FORMAT(order_date, '%Y-%m')
    ORDER BY month DESC
    LIMIT 6");

// Get service statistics (FIXED: Group by all non-aggregated columns)
$service_stats_query = mysqli_query($conn, "SELECT 
    s.id_service,
    s.name,
    s.price,
    COUNT(o.id_order) as total_orders,
    SUM(o.amount) as total_revenue
    FROM services s
    LEFT JOIN orders o ON s.id_service = o.id_service AND o.status = 'completed'
    GROUP BY s.id_service, s.name, s.price  -- Tambahkan semua kolom non-agregat
    ORDER BY total_revenue DESC");

// Get top customers (5 pelanggan dengan order terbanyak)
$top_customers_query = mysqli_query($conn, "SELECT 
    customer_name,
    customer_phone,
    COUNT(*) as total_orders,
    SUM(amount) as total_spent
    FROM orders
    WHERE customer_name IS NOT NULL AND customer_name != ''
    GROUP BY customer_name, customer_phone
    ORDER BY total_orders DESC
    LIMIT 5");

// Get recent completed orders
$recent_completed_query = mysqli_query($conn, "SELECT 
    o.id_order,
    o.customer_name,
    o.customer_phone,
    s.name as service_name,
    o.amount,
    o.order_date,
    o.completed_date
    FROM orders o
    JOIN services s ON o.id_service = s.id_service
    WHERE o.status = 'completed'
    ORDER BY o.completed_date DESC
    LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan & Analitik - ServiceFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
        }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border: none;
            margin-bottom: 20px;
        }
        .card-header {
            border-radius: 15px 15px 0 0 !important;
            border: none;
            padding: 1.25rem 1.5rem;
            font-weight: 600;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 15px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: bold;
        }
        .stat-icon.orders { background: linear-gradient(135deg, #667eea, #764ba2); color: white; }
        .stat-icon.completed { background: linear-gradient(135deg, #28a745, #20c997); color: white; }
        .stat-icon.pending { background: linear-gradient(135deg, #ffc107, #ff9800); color: white; }
        .stat-icon.revenue { background: linear-gradient(135deg, #dc3545, #e83e8c); color: white; }
        .stat-icon.inprogress { background: linear-gradient(135deg, #17a2b8, #00bcd4); color: white; }
        .stat-icon.cancelled { background: linear-gradient(135deg, #6c757d, #343a40); color: white; }
        .stat-value {
            font-size: 36px;
            font-weight: 700;
            color: #2d3748;
            margin: 10px 0;
        }
        .stat-label {
            color: #6c757d;
            font-size: 14px;
            font-weight: 500;
        }
        .chart-container {
            position: relative;
            height: 300px;
            margin-top: 20px;
        }
        .table thead th {
            background: #f8f9fa;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .badge-completed { background: #d4edda; color: #155724; }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-inprogress { background: #d1ecf1; color: #0c5460; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }
        .customer-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-left: 4px solid var(--primary);
        }
        .customer-card h6 {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 5px;
        }
        .customer-card p {
            margin-bottom: 3px;
            font-size: 14px;
        }
        .customer-card .stat {
            font-weight: 600;
            color: var(--primary);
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
                        <h1 class="h3 fw-bold"><i class="fas fa-chart-bar me-2"></i>Laporan & Analitik</h1>
                        <p class="text-muted mb-0">Dashboard analitik lengkap untuk bisnis service HP Anda</p>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-outline-primary dropdown-toggle" type="button" id="periodDropdown" data-bs-toggle="dropdown">
                            <i class="fas fa-calendar-alt me-1"></i> Periode: 6 Bulan Terakhir
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="periodDropdown">
                            <li><a class="dropdown-item" href="#">30 Hari Terakhir</a></li>
                            <li><a class="dropdown-item" href="#">3 Bulan Terakhir</a></li>
                            <li><a class="dropdown-item active" href="#">6 Bulan Terakhir</a></li>
                            <li><a class="dropdown-item" href="#">Tahun Ini</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-2">
                        <div class="stat-card">
                            <div class="stat-icon orders">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div class="stat-value"><?= $total_orders ?></div>
                            <div class="stat-label">Total Order</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stat-card">
                            <div class="stat-icon completed">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="stat-value"><?= $total_completed ?></div>
                            <div class="stat-label">Selesai</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stat-card">
                            <div class="stat-icon inprogress">
                                <i class="fas fa-tools"></i>
                            </div>
                            <div class="stat-value"><?= $total_in_progress ?></div>
                            <div class="stat-label">Dikerjakan</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stat-card">
                            <div class="stat-icon pending">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-value"><?= $total_pending ?></div>
                            <div class="stat-label">Menunggu</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stat-card">
                            <div class="stat-icon cancelled">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div class="stat-value"><?= $total_cancelled ?></div>
                            <div class="stat-label">Dibatalkan</div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stat-card">
                            <div class="stat-icon revenue">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <div class="stat-value"><?= formatRupiah($total_revenue) ?></div>
                            <div class="stat-label">Pendapatan</div>
                        </div>
                    </div>
                </div>

                <!-- Revenue Chart -->
                <div class="card mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Pendapatan Bulanan (6 Bulan Terakhir)</h5>
                        <span class="badge bg-success">Rata-rata: <?= formatRupiah($avg_order_value) ?>/order</span>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Service Statistics -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card mb-4">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Statistik Jasa Service</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="px-4 py-3">No</th>
                                                <th>Jasa Service</th>
                                                <th>Harga Satuan</th>
                                                <th>Total Order</th>
                                                <th>Pendapatan</th>
                                                <th>Kontribusi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $no = 1;
                                            $total_service_revenue = 0;
                                            // Hitung total pendapatan dari semua jasa
                                            $temp_query = mysqli_query($conn, "SELECT SUM(amount) as total FROM orders WHERE status = 'completed'");
                                            $temp_result = mysqli_fetch_assoc($temp_query);
                                            $grand_total = $temp_result['total'] ?? 1; // Hindari pembagian dengan 0
                                            
                                            while($row = mysqli_fetch_assoc($service_stats_query)): 
                                                $contribution = ($row['total_revenue'] / $grand_total) * 100;
                                                $total_service_revenue += $row['total_revenue'];
                                            ?>
                                            <tr>
                                                <td class="px-4 py-3"><?= $no++ ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                             style="width: 36px; height: 36px; font-weight: 600; font-size: 14px;">
                                                            <?= $no-1 ?>
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold"><?= e($row['name']) ?></div>
                                                            <small class="text-muted"><?= $row['total_orders'] ?> order</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?= formatRupiah($row['price']) ?></td>
                                                <td>
                                                    <span class="badge bg-info text-dark"><?= $row['total_orders'] ?></span>
                                                </td>
                                                <td><strong><?= formatRupiah($row['total_revenue']) ?></strong></td>
                                                <td>
                                                    <div class="progress" style="height: 8px; width: 80px;">
                                                        <div class="progress-bar bg-success" role="progressbar" 
                                                             style="width: <?= $contribution ?>%;" 
                                                             aria-valuenow="<?= round($contribution, 1) ?>" 
                                                             aria-valuemin="0" 
                                                             aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                    <small class="text-success fw-bold"><?= round($contribution, 1) ?>%</small>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                        <tfoot class="table-light fw-bold">
                                            <tr>
                                                <td colspan="4" class="text-end px-4 py-3">TOTAL:</td>
                                                <td><?= formatRupiah($total_service_revenue) ?></td>
                                                <td>100%</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Top Customers -->
                        <div class="card mb-4">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Pelanggan Teratas</h5>
                            </div>
                            <div class="card-body">
                                <?php 
                                $rank = 1;
                                while($customer = mysqli_fetch_assoc($top_customers_query)): 
                                ?>
                                <div class="customer-card">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6><?= e($customer['customer_name']) ?></h6>
                                            <p class="text-muted mb-1"><i class="fas fa-phone me-1"></i><?= e($customer['customer_phone']) ?></p>
                                            <p class="mb-0">
                                                <span class="stat"><?= $customer['total_orders'] ?> order</span> | 
                                                <span class="text-success"><?= formatRupiah($customer['total_spent']) ?></span>
                                            </p>
                                        </div>
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 32px; height: 32px; font-weight: bold; font-size: 16px;">
                                            <?= $rank++ ?>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                                
                                <?php if ($rank == 1): ?>
                                <div class="text-center py-4 text-muted">
                                    <i class="fas fa-users fa-3x mb-3"></i>
                                    <p>Belum ada data pelanggan</p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Recent Completed Orders -->
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Order Selesai Terbaru</h5>
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    <?php 
                                    $count = 0;
                                    while($order = mysqli_fetch_assoc($recent_completed_query)): 
                                        $count++;
                                    ?>
                                    <li class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="fw-bold"><?= e($order['customer_name']) ?></div>
                                                <small class="text-muted"><?= e($order['service_name']) ?></small>
                                            </div>
                                            <div class="text-end">
                                                <div class="fw-bold text-success"><?= formatRupiah($order['amount']) ?></div>
                                                <small class="text-muted"><?= formatDate($order['completed_date']) ?></small>
                                            </div>
                                        </div>
                                    </li>
                                    <?php if ($count >= 3) break; endwhile; ?>
                                    
                                    <?php if ($count == 0): ?>
                                    <li class="list-group-item text-center text-muted py-4">
                                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                                        <p>Belum ada order selesai</p>
                                    </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
    
    <script>
        // Revenue Chart
        document.addEventListener('DOMContentLoaded', function() {
            <?php
            // Prepare data for chart
            $months = [];
            $revenues = [];
            $orders_count = [];
            
            if ($monthly_revenue_query) {
                mysqli_data_seek($monthly_revenue_query, 0);
                while($row = mysqli_fetch_assoc($monthly_revenue_query)) {
                    $months[] = $row['month_label'];
                    $revenues[] = (float)$row['total_revenue'];
                    $orders_count[] = (int)$row['total_orders'];
                }
            }
            
            // Reverse arrays to show oldest first
            $months = array_reverse($months);
            $revenues = array_reverse($revenues);
            $orders_count = array_reverse($orders_count);
            ?>
            
            const ctx = document.getElementById('revenueChart').getContext('2d');
            const revenueChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?= json_encode($months) ?>,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: <?= json_encode($revenues) ?>,
                        backgroundColor: 'rgba(102, 126, 234, 0.7)',
                        borderColor: 'rgba(102, 126, 234, 1)',
                        borderWidth: 2,
                        borderRadius: 8,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>