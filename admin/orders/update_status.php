<?php
session_start();
require_once '../../config/database.php';
requireAdmin();

if (!isset($_GET['id']) || !isset($_GET['status'])) {
    header('Location: index.php?error=invalid_request');
    exit;
}

$id_order = intval($_GET['id']);
$status = mysqli_real_escape_string($conn, $_GET['status']);

// Validasi status
$valid_statuses = ['pending', 'in_progress', 'completed', 'cancelled'];
if (!in_array($status, $valid_statuses)) {
    header('Location: index.php?error=invalid_status');
    exit;
}

// Update status
$query = mysqli_query($conn, "UPDATE orders SET status = '$status' WHERE id_order = '$id_order'");

if ($query) {
    // Redirect dengan pesan sukses
    header('Location: index.php?success=status_updated&status=' . $status);
} else {
    header('Location: index.php?error=update_failed');
}
exit;
?>