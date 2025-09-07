<?php
session_start();
$con = mysqli_connect("localhost","root","","dimplestar");
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];

    // ✅ First check admins table
    $adminResult = mysqli_query($con, "SELECT * FROM admins WHERE email='$email'") 
        or die("Admin query failed: " . mysqli_error($con));

    if ($adminResult && mysqli_num_rows($adminResult) > 0) {
        $row = mysqli_fetch_assoc($adminResult);
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_email'] = $row['email'];
            header("Location: dash.php");
            exit();
        } else {
            $_SESSION['login_error'] = "❌ Incorrect password for admin.";
            header("Location: index.php#login");
            exit();
        }
    }

    // ✅ If not admin, check members table
    $memberResult = mysqli_query($con, "SELECT * FROM members WHERE email='$email'") 
        or die("Members query failed: " . mysqli_error($con));

    if ($memberResult && mysqli_num_rows($memberResult) > 0) {
        $row = mysqli_fetch_assoc($memberResult);
        if (password_verify($password, $row['password'])) {
            $_SESSION['email'] = $row['email'];
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['login_error'] = "❌ Incorrect password for member.";
            header("Location: index.php#login");
            exit();
        }
    }

    // ❌ If neither matched
    $_SESSION['login_error'] = "⚠️ Invalid email or password.";
    header("Location: index.php#login");
    exit();
}
?>
