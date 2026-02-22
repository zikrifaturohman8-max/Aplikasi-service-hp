<?php
session_start();
require_once '../../config/database.php';
requireAdmin();

$error = '';
$success = '';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price = floatval($_POST['price']);
    
    // Validasi
    if (empty($name)) {
        $error = 'Nama jasa tidak boleh kosong!';
    } elseif (empty($description)) {
        $error = 'Deskripsi tidak boleh kosong!';
    } elseif ($price <= 0) {
        $error = 'Harga harus lebih dari 0!';
    } else {
        // Cek duplikat nama
        $check = mysqli_query($conn, "SELECT * FROM services WHERE name = '$name'");
        if (mysqli_num_rows($check) > 0) {
            $error = 'Jasa dengan nama ini sudah ada!';
        } else {
            // Insert ke database
            $query = mysqli_query($conn, "INSERT INTO services (name, description, price, created_at) 
                                          VALUES ('$name', '$description', '$price', NOW())");
            
            if ($query) {
                header('Location: index.php?success=created');
                exit;
            } else {
                $error = 'Gagal menambahkan jasa: ' . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jasa - ServiceFlow</title>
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
                    <div>
                        <h1 class="h3 fw-bold"><i class="fas fa-plus-circle text-primary me-2"></i>Tambah Jasa Baru</h1>
                        <p class="text-muted mb-0">Isi form di bawah untuk menambahkan jasa service baru</p>
                    </div>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-triangle me-2"></i><?= e($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <form method="POST" class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Nama Jasa <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control form-control-lg" 
                                       placeholder="Contoh: Ganti Layar LCD" 
                                       value="<?= isset($_POST['name']) ? e($_POST['name']) : '' ?>" 
                                       required autofocus>
                                <div class="form-text">Nama jasa yang akan ditampilkan ke customer</div>
                            </div>
                            
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Deskripsi <span class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" rows="4" 
                                          placeholder="Deskripsikan jasa secara detail..." required><?= isset($_POST['description']) ? e($_POST['description']) : '' ?></textarea>
                                <div class="form-text">Jelaskan apa yang termasuk dalam jasa ini</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Harga (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="price" class="form-control form-control-lg" 
                                           placeholder="0" min="1" step="1000" required
                                           value="<?= isset($_POST['price']) ? e($_POST['price']) : '' ?>">
                                </div>
                                <div class="form-text">Harga dalam Rupiah (tanpa titik)</div>
                            </div>
                            
                            <div class="col-12">
                                <div class="d-flex gap-3 pt-2">
                                    <button type="submit" name="submit" class="btn btn-primary btn-lg px-5">
                                        <i class="fas fa-save me-2"></i>Simpan Jasa
                                    </button>
                                    <a href="index.php" class="btn btn-outline-secondary btn-lg px-5">
                                        <i class="fas fa-times me-2"></i>Batal
                                    </a>
                                </div>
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