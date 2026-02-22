<?php
session_start();
require_once '../../config/database.php';
require_once '../../config/helpers.php';

requireAdmin();

$id_user = intval($_GET['id']);

// Check if provider has active orders
$check_orders = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE id_provider = '$id_user' AND status != 'completed'");
$order_count = mysqli_fetch_assoc($check_orders)['total'];

if ($order_count > 0) {
    header('Location: index.php?error=has_orders');
    exit;
}

// Delete provider
$query = mysqli_query($conn, "DELETE FROM user WHERE id_user = '$id_user' AND role = 'provider'");

if ($query) {
    header('Location: index.php?success=deleted');
    exit;
} else {
    header('Location: index.php?error=delete_failed');
    exit;
}
?>