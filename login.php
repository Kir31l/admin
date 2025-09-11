<?php
// round3/login.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/php_includes/connection.php'; // <-- makes $con
require_once __DIR__ . '/php_includes/audit.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // make sure $con exists
    if (!isset($con) || !$con) {
        die("Database connection not initialized.");
    }

    $stmt = $con->prepare("SELECT id, email, password, role FROM members WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res  = $stmt->get_result();
    $user = $res->fetch_assoc();
    $stmt->close();

    if (!$user || !password_verify($password, $user['password'])) {
        $_SESSION['login_error'] = "⚠️ Invalid email or password.";
        audit_log($con, $email, "login_failed");

        header("Location: index.php#login"); exit;
    }

    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['email']   = $user['email'];
    $_SESSION['role']    = $user['role']; // 'admin' or 'user'

 audit_log($con, $_SESSION['email'], "login_success");


    header("Location: " . ($user['role'] === 'admin' ? "admin/dashboard.php" : "index.php"));
    exit;
}

// If direct GET access:
header("Location: index.php#login");
exit;
