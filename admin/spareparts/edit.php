<?php
session_start();
require_once '../../config/database.php';
requireAdmin();

$id_part = intval($_GET['id'] ?? 0);

// Get spare part data
$sparepart_query = mysqli_query($conn, "SELECT * FROM spare_parts WHERE id_part = '$id_part'");
$sparepart = mysqli_fetch_assoc($sparepart_query);

if (!$sparepart) {
    header('Location: index.php?error=not_found');
    exit;
}

$error = '';
$success = '';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image = $sparepart['image']; // Keep existing image
    
    // Validasi
    if (empty($name)) {
        $error = 'Nama spare part tidak boleh kosong!';
    } elseif ($price <= 0) {
        $error = 'Harga harus lebih dari 0!';
    } elseif ($stock < 0) {
        $error = 'Stok tidak boleh negatif!';
    } else {
        // Handle new image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../../uploads/spareparts/';
            
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file = $_FILES['image'];
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (!in_array($file_ext, $allowed_ext)) {
                $error = 'Format gambar tidak valid! Gunakan JPG, PNG, GIF, atau WEBP.';
            } else {
                if ($file['size'] > 2 * 1024 * 1024) {
                    $error = 'Ukuran gambar terlalu besar! Maksimal 2MB.';
                } else {
                    // Delete old image if exists
                    if (!empty($sparepart['image']) && file_exists($upload_dir . $sparepart['image'])) {
                        unlink($upload_dir . $sparepart['image']);
                    }
                    
                    // Upload new image
                    $new_filename = 'sp_' . time() . '_' . uniqid() . '.' . $file_ext;
                    $upload_path = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                        $image = $new_filename;
                    } else {
                        $error = 'Gagal mengupload gambar!';
                    }
                }
            }
        }
        
        // Update database
        if (empty($error)) {
            $query = mysqli_query($conn, 
                "UPDATE spare_parts 
                SET name = '$name', 
                    description = '$description', 
                    price = '$price', 
                    stock = '$stock',
                    image = '$image',
                    updated_at = NOW()
                WHERE id_part = '$id_part'");
            
            if ($query) {
                header('Location: index.php?success=updated');
                exit;
            } else {
                $error = 'Gagal mengupdate spare part: ' . mysqli_error($conn);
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
    <title>Edit Spare Part - ServiceFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .current-image {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #667eea;
            margin-bottom: 10px;
        }
        .image-preview {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid #28a745;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .upload-area {
            border: 2px dashed #667eea;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            background: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s;
        }
        .upload-area:hover {
            background: #e9ecef;
            border-color: #5568d3;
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
                        <h1 class="h3 fw-bold"><i class="fas fa-edit text-warning me-2"></i>Edit Spare Part: <?= e($sparepart['name']) ?></h1>
                        <p class="text-muted mb-0">Perbarui informasi spare part</p>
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
                        <form method="POST" enctype="multipart/form-data" class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Spare Part <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control form-control-lg" 
                                       value="<?= e($sparepart['name']) ?>" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Harga (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="price" class="form-control form-control-lg" 
                                           value="<?= $sparepart['price'] ?>" min="1" step="1000" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Stok <span class="text-danger">*</span></label>
                                <input type="number" name="stock" class="form-control form-control-lg" 
                                       value="<?= $sparepart['stock'] ?>" min="0" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Foto Spare Part</label>
                                <?php if (!empty($sparepart['image'])): ?>
                                <div class="mb-3">
                                    <img src="<?= BASE_PATH ?>uploads/spareparts/<?= e($sparepart['image']) ?>" 
                                         class="current-image" alt="Current Image">
                                    <p class="text-muted small">Foto saat ini</p>
                                </div>
                                <?php endif; ?>
                                
                                <div class="upload-area" id="uploadArea">
                                    <i class="fas fa-sync-alt fa-2x text-primary mb-2"></i>
                                    <h6 class="mb-2">Ganti Foto (Opsional)</h6>
                                    <p class="text-muted small mb-2">Klik untuk upload gambar baru</p>
                                    <input type="file" name="image" id="imageInput" class="d-none" accept="image/*">
                                    <div id="imagePreviewContainer" class="mt-3"></div>
                                </div>
                                <div class="form-text">Upload foto baru untuk mengganti foto lama</div>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label fw-bold">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="4"><?= e($sparepart['description']) ?></textarea>
                            </div>
                            
                            <div class="col-12">
                                <div class="d-flex gap-3 pt-2">
                                    <button type="submit" name="submit" class="btn btn-warning btn-lg px-5">
                                        <i class="fas fa-save me-2"></i>Update Spare Part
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
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const uploadArea = document.getElementById('uploadArea');
            const imageInput = document.getElementById('imageInput');
            const imagePreviewContainer = document.getElementById('imagePreviewContainer');
            
            uploadArea.addEventListener('click', function(e) {
                if (e.target !== imageInput) {
                    imageInput.click();
                }
            });
            
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                    if (!validTypes.includes(file.type)) {
                        alert('Format gambar tidak valid!');
                        imageInput.value = '';
                        imagePreviewContainer.innerHTML = '';
                        return;
                    }
                    
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran gambar terlalu besar! Maksimal 2MB.');
                        imageInput.value = '';
                        imagePreviewContainer.innerHTML = '';
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        imagePreviewContainer.innerHTML = `
                            <div class="text-center">
                                <img src="${event.target.result}" class="image-preview mb-2" alt="Preview">
                                <p class="text-muted small mb-0">${file.name}</p>
                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeImage()">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        `;
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
        
        function removeImage() {
            document.getElementById('imageInput').value = '';
            document.getElementById('imagePreviewContainer').innerHTML = '';
        }
    </script>
</body>
</html>