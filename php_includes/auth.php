<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: /index.php#login"); exit;
}
if (empty($_SESSION['email']) && empty($_SESSION['admin_email'])) {
    header("Location: /index.php#login"); exit;
}
?>