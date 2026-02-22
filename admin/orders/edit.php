<?php
session_start();
require_once '../../config/database.php';

requireAdmin();

$id_order = intval($_GET['id']);

// Get order data
$order_query = mysqli_query($conn, "SELECT * FROM orders WHERE id_order = '$id_order'");
$order = mysqli_fetch_assoc($order_query);

if (!$order) {
    header('Location: index.php');
    exit;
}

// Get all services
$services_query = mysqli_query($conn, "SELECT * FROM services ORDER BY name");

// Get all providers
$providers_query = mysqli_query($conn, "SELECT * FROM user WHERE role = 'provider' AND is_active = 1 ORDER BY nama_lengkap");

if (isset($_POST['submit'])) {
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $customer_phone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
    $device_info = mysqli_real_escape_string($conn, $_POST['device_info']);
    $device_imei = mysqli_real_escape_string($conn, $_POST['device_imei']);
    $id_service = intval($_POST['id_service']);
    $id_provider = !empty($_POST['id_provider']) ? intval($_POST['id_provider']) : NULL;
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Get service price
    $service = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price FROM services WHERE id_service = '$id_service'"));
    $amount = $service['price'];
    
    // Update order
    if ($id_provider) {
        $query = mysqli_query($conn, 
            "UPDATE orders 
            SET id_provider = '$id_provider', 
                id_service = '$id_service', 
                customer_name = '$customer_name', 
                customer_phone = '$customer_phone', 
                device_info = '$device_info', 
                device_imei = '$device_imei', 
                notes = '$notes', 
                status = '$status', 
                amount = '$amount'
            WHERE id_order = '$id_order'");
    } else {
        $query = mysqli_query($conn, 
            "UPDATE orders 
            SET id_provider = NULL, 
                id_service = '$id_service', 
                customer_name = '$customer_name', 
                customer_phone = '$customer_phone', 
                device_info = '$device_info', 
                device_imei = '$device_imei', 
                notes = '$notes', 
                status = '$status', 
                amount = '$amount'
            WHERE id_order = '$id_order'");
    }
    
    if ($query) {
        header('Location: index.php?success=updated');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order - ServiceFlow</title>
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
                    <h2><i class="fas fa-edit"></i> Edit Order</h2>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Pelanggan <span class="text-danger">*</span></label>
                                    <input type="text" name="customer_name" class="form-control" 
                                           value="<?= e($order['customer_name']) ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">No HP <span class="text-danger">*</span></label>
                                    <input type="text" name="customer_phone" class="form-control" 
                                           value="<?= e($order['customer_phone']) ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Merk & Tipe HP <span class="text-danger">*</span></label>
                                    <input type="text" name="device_info" class="form-control" 
                                           value="<?= e($order['device_info']) ?>" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">IMEI (Opsional)</label>
                                    <input type="text" name="device_imei" class="form-control" 
                                           value="<?= e($order['device_imei']) ?>">
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Jasa Service <span class="text-danger">*</span></label>
                                    <select name="id_service" class="form-select" required>
                                        <option value="">-- Pilih Jasa --</option>
                                        <?php 
                                        mysqli_data_seek($services_query, 0);
                                        while($service = mysqli_fetch_assoc($services_query)): 
                                        ?>
                                            <option value="<?= $service['id_service'] ?>" 
                                                    <?= ($service['id_service'] == $order['id_service']) ? 'selected' : '' ?>>
                                                <?= e($service['name']) ?> - <?= formatRupiah($service['price']) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Assign ke Teknisi</label>
                                    <select name="id_provider" class="form-select">
                                        <option value="">-- Belum Assign --</option>
                                        <?php 
                                        mysqli_data_seek($providers_query, 0);
                                        while($provider = mysqli_fetch_assoc($providers_query)): 
                                        ?>
                                            <option value="<?= $provider['id_user'] ?>" 
                                                    <?= ($provider['id_user'] == $order['id_provider']) ? 'selected' : '' ?>>
                                                <?= e($provider['nama_lengkap']) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="pending" <?= ($order['status'] == 'pending') ? 'selected' : '' ?>>Menunggu</option>
                                        <option value="in_progress" <?= ($order['status'] == 'in_progress') ? 'selected' : '' ?>>Dikerjakan</option>
                                        <option value="completed" <?= ($order['status'] == 'completed') ? 'selected' : '' ?>>Selesai</option>
                                        <option value="cancelled" <?= ($order['status'] == 'cancelled') ? 'selected' : '' ?>>Dibatalkan</option>
                                    </select>
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label">Catatan/Kerusakan</label>
                                    <textarea name="notes" class="form-control" rows="4"><?= e($order['notes']) ?></textarea>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" name="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Order
                                </button>
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>