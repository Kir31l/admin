<?php
function audit_log(mysqli $con, $actor, $action) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

    $sql = "INSERT INTO audit_trail (actor, action, ip_address, user_agent) 
            VALUES (?,?,?,?)";
    $stmt = $con->prepare($sql);
    if (!$stmt) {
        die("Audit prepare failed: " . $con->error);
    }
    $stmt->bind_param("ssss", $actor, $action, $ip, $ua);
    $stmt->execute();
    $stmt->close();
}
