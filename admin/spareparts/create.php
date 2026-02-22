<?php
session_start();
require_once '../../config/database.php';
requireAdmin();

$error = '';
$success = '';

// Handle form submission
if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image = '';
    
    // Validasi dasar
    if (empty($name)) {
        $error = 'Nama spare part tidak boleh kosong!';
    } elseif ($price <= 0) {
        $error = 'Harga harus lebih dari 0!';
    } elseif ($stock < 0) {
        $error = 'Stok tidak boleh negatif!';
    } else {
        // Handle file upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../../uploads/spareparts/';
            
            // Buat direktori jika belum ada
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file = $_FILES['image'];
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            // Validasi ekstensi
            if (!in_array($file_ext, $allowed_ext)) {
                $error = 'Format gambar tidak valid! Gunakan JPG, PNG, GIF, atau WEBP.';
            } else {
                // Generate nama file unik
                $new_filename = 'sp_' . time() . '_' . uniqid() . '.' . $file_ext;
                $upload_path = $upload_dir . $new_filename;
                
                // Validasi ukuran file (max 2MB)
                if ($file['size'] > 2 * 1024 * 1024) {
                    $error = 'Ukuran gambar terlalu besar! Maksimal 2MB.';
                } else {
                    // Upload file
                    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                        $image = $new_filename;
                    } else {
                        $error = 'Gagal mengupload gambar!';
                    }
                }
            }
        }
        
        // Jika tidak ada error, insert ke database
        if (empty($error)) {
            $query = mysqli_query($conn, 
                "INSERT INTO spare_parts (name, description, price, stock, image, created_at) 
                VALUES ('$name', '$description', '$price', '$stock', '$image', NOW())");
            
            if ($query) {
                header('Location: index.php?success=created');
                exit;
            } else {
                $error = 'Gagal menambahkan spare part: ' . mysqli_error($conn);
                
                // Hapus file jika insert gagal
                if (!empty($image) && file_exists($upload_path)) {
                    unlink($upload_path);
                }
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
    <title>Tambah Spare Part - ServiceFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .image-preview {
            max-width: 200px;
            max-height: 200px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid #667eea;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .upload-area {
            border: 2px dashed #667eea;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            background: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s;
        }
        .upload-area:hover {
            background: #e9ecef;
            border-color: #5568d3;
        }
        .upload-icon {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 10px;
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
                        <h1 class="h3 fw-bold"><i class="fas fa-plus-circle text-primary me-2"></i>Tambah Spare Part Baru</h1>
                        <p class="text-muted mb-0">Isi form di bawah untuk menambahkan spare part baru</p>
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
                                       placeholder="Contoh: LCD iPhone 11" 
                                       value="<?= isset($_POST['name']) ? e($_POST['name']) : '' ?>" 
                                       required autofocus>
                                <div class="form-text">Nama spare part yang akan ditampilkan</div>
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
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Stok <span class="text-danger">*</span></label>
                                <input type="number" name="stock" class="form-control form-control-lg" 
                                       placeholder="0" min="0" required
                                       value="<?= isset($_POST['stock']) ? e($_POST['stock']) : '' ?>">
                                <div class="form-text">Jumlah stok yang tersedia</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Foto Spare Part</label>
                                <div class="upload-area" id="uploadArea">
                                    <i class="fas fa-cloud-upload-alt upload-icon"></i>
                                    <h6 class="mb-2">Klik untuk Upload Gambar</h6>
                                    <p class="text-muted small mb-2">JPG, PNG, GIF, WEBP (Max 2MB)</p>
                                    <input type="file" name="image" id="imageInput" class="d-none" accept="image/*">
                                    <div id="imagePreviewContainer" class="mt-3"></div>
                                </div>
                                <div class="form-text">Foto opsional, tapi disarankan untuk identifikasi</div>
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label fw-bold">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="4" 
                                          placeholder="Deskripsikan spare part secara detail..."><?= isset($_POST['description']) ? e($_POST['description']) : '' ?></textarea>
                                <div class="form-text">Informasi tambahan tentang spare part</div>
                            </div>
                            
                            <div class="col-12">
                                <div class="d-flex gap-3 pt-2">
                                    <button type="submit" name="submit" class="btn btn-primary btn-lg px-5">
                                        <i class="fas fa-save me-2"></i>Simpan Spare Part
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
        // Image upload preview
        document.addEventListener('DOMContentLoaded', function() {
            const uploadArea = document.getElementById('uploadArea');
            const imageInput = document.getElementById('imageInput');
            const imagePreviewContainer = document.getElementById('imagePreviewContainer');
            
            // Click upload area to trigger file input
            uploadArea.addEventListener('click', function(e) {
                if (e.target !== imageInput) {
                    imageInput.click();
                }
            });
            
            // Handle file selection
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validate file type
                    const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                    if (!validTypes.includes(file.type)) {
                        alert('Format gambar tidak valid! Gunakan JPG, PNG, GIF, atau WEBP.');
                        imageInput.value = '';
                        imagePreviewContainer.innerHTML = '';
                        return;
                    }
                    
                    // Validate file size (max 2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran gambar terlalu besar! Maksimal 2MB.');
                        imageInput.value = '';
                        imagePreviewContainer.innerHTML = '';
                        return;
                    }
                    
                    // Create preview
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        imagePreviewContainer.innerHTML = `
                            <div class="text-center">
                                <img src="${event.target.result}" class="image-preview mb-2" alt="Preview">
                                <p class="text-muted small mb-0">${file.name} (${(file.size / 1024).toFixed(0)} KB)</p>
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
        
        // Remove image
        function removeImage() {
            document.getElementById('imageInput').value = '';
            document.getElementById('imagePreviewContainer').innerHTML = '';
        }
    </script>
</body>
</html>