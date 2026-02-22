<?php
session_start();
require_once '../../config/database.php';

requireAdmin();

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
    
    // Get service price
    $service = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price FROM services WHERE id_service = '$id_service'"));
    $amount = $service['price'];
    
    // Insert order
    if ($id_provider) {
        $query = mysqli_query($conn, 
            "INSERT INTO orders (id_client, id_provider, id_service, customer_name, customer_phone, device_info, device_imei, notes, status, amount) 
            VALUES ('{$_SESSION['id_user']}', '$id_provider', '$id_service', '$customer_name', '$customer_phone', '$device_info', '$device_imei', '$notes', 'pending', '$amount')");
    } else {
        $query = mysqli_query($conn, 
            "INSERT INTO orders (id_client, id_service, customer_name, customer_phone, device_info, device_imei, notes, status, amount) 
            VALUES ('{$_SESSION['id_user']}', '$id_service', '$customer_name', '$customer_phone', '$device_info', '$device_imei', '$notes', 'pending', '$amount')");
    }
    
    if ($query) {
        header('Location: index.php?success=created');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Order - ServiceFlow</title>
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
                    <h2><i class="fas fa-plus-circle"></i> Tambah Order Baru</h2>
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
                                           placeholder="Budi Santoso" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">No HP <span class="text-danger">*</span></label>
                                    <input type="text" name="customer_phone" class="form-control" 
                                           placeholder="081234567890" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Merk & Tipe HP <span class="text-danger">*</span></label>
                                    <input type="text" name="device_info" class="form-control" 
                                           placeholder="iPhone 11" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">IMEI (Opsional)</label>
                                    <input type="text" name="device_imei" class="form-control" 
                                           placeholder="35278910...">
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Jasa Service <span class="text-danger">*</span></label>
                                    <select name="id_service" class="form-select" required>
                                        <option value="">-- Pilih Jasa --</option>
                                        <?php while($service = mysqli_fetch_assoc($services_query)): ?>
                                            <option value="<?= $service['id_service'] ?>">
                                                <?= e($service['name']) ?> - <?= formatRupiah($service['price']) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">Assign ke Teknisi</label>
                                    <select name="id_provider" class="form-select">
                                        <option value="">-- Belum Assign --</option>
                                        <?php while($provider = mysqli_fetch_assoc($providers_query)): ?>
                                            <option value="<?= $provider['id_user'] ?>">
                                                <?= e($provider['nama_lengkap']) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label">Catatan/Kerusakan</label>
                                    <textarea name="notes" class="form-control" rows="4" 
                                              placeholder="Deskripsikan kerusakan atau catatan lainnya..."></textarea>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" name="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Order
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