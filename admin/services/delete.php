<?php
session_start();
require_once '../../config/database.php';
requireAdmin();

$id_service = intval($_GET['id'] ?? 0);

if ($id_service <= 0) {
    header('Location: index.php?error=not_found');
    exit;
}

// Cek apakah jasa sedang digunakan di order
$check_orders = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE id_service = '$id_service'");
$order_count = mysqli_fetch_assoc($check_orders)['total'];

if ($order_count > 0) {
    // Tidak bisa dihapus karena sedang digunakan
    header('Location: index.php?error=delete_failed');
    exit;
}

// Hapus jasa
$query = mysqli_query($conn, "DELETE FROM services WHERE id_service = '$id_service'");

if ($query) {
    header('Location: index.php?success=deleted');
} else {
    header('Location: index.php?error=delete_failed');
}
exit;
?>