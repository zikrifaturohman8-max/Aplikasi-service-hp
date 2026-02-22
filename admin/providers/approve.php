<?php
session_start();
require_once '../../config/database.php';

requireAdmin();

$id_user = intval($_GET['id']);

// Approve provider
$query = mysqli_query($conn, "UPDATE user SET is_active = 1 WHERE id_user = '$id_user' AND role = 'provider'");

if ($query) {
    header('Location: index.php?success=approved');
    exit;
} else {
    header('Location: index.php?error=approve_failed');
    exit;
}
?>