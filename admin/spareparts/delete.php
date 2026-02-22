<?php
session_start();
require_once '../../config/database.php';

requireAdmin();

$id_part = intval($_GET['id']);

// Delete spare part
$query = mysqli_query($conn, "DELETE FROM spare_parts WHERE id_part = '$id_part'");

if ($query) {
    header('Location: index.php?success=deleted');
    exit;
} else {
    header('Location: index.php?error=delete_failed');
    exit;
}
?>