<?php
session_start();
require_once '../../config/database.php';
require_once '../../config/helpers.php';

requireAdmin();

$id_order = intval($_GET['id']);

// Delete order
$query = mysqli_query($conn, "DELETE FROM orders WHERE id_order = '$id_order'");

if ($query) {
    header('Location: index.php?success=deleted');
    exit;
} else {
    header('Location: index.php?error=delete_failed');
    exit;
}
?>