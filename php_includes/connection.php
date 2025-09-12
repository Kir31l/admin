<?php
// php_includes/connection.php
mysqli_report(MYSQLI_REPORT_OFF);

$con = @mysqli_connect("localhost", "root", "", "dimplestar");
if (!$con) {
    die("DB connection failed: " . mysqli_connect_error());
}
$con->set_charset("utf8mb4");
