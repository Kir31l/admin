<?php
session_start();

// 🔹 Database connection
$con = mysqli_connect("localhost","root","","dimplestar");
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// 🔹 Handle registration form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Check password match
    if ($password !== $confirm) {
        $_SESSION['register_error'] = "Passwords do not match.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists
        $check = mysqli_query($con, "SELECT * FROM members WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $_SESSION['register_error'] = "This email is already registered.";
        } else {
            $sql = "INSERT INTO members (email, password) VALUES ('$email', '$hashed')";
            if (mysqli_query($con, $sql)) {
                $_SESSION['success_msg'] = "Registration successful! Please log in.";
                header("Location: index.php#login");
                exit();
            } else {
                $_SESSION['register_error'] = "Error: " . mysqli_error($con);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Dimple Star Transport</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: #f5f5f5;
      margin: 0;
      font-family: Arial, sans-serif;
    }
    .register-card {
      position: relative;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
      padding: 30px;
      width: 350px;
      text-align: center;
    }
    .register-card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
    }
    .register-title {
      flex: 1;
      text-align: center;
      font-size: 1.4rem;
      font-weight: bold;
      color: #218838;
    }
    .back-btn {
      padding: 6px 14px;
      background: #ECBD2F;
      color: #218838;
      font-size: 0.9rem;
      font-weight: bold;
      text-decoration: none;
      border-radius: 6px;
      transition: 0.3s;
    }
    .back-btn:hover {
      background: #218838;
      color: #fff;
    }
    .register-card label {
      display: block;
      text-align: left;
      margin: 10px 0 5px;
      font-weight: bold;
      color: #333;
    }
    .register-card input {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-bottom: 15px;
    }
    .register-card button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 6px;
      background: #ECBD2F;
      color: #218838;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    .register-card button:hover {
      background: #218838;
      color: #fff;
    }
    .error-msg { color: red; margin-bottom: 10px; font-size: 0.9rem; }
    .success-msg { color: green; margin-bottom: 10px; font-size: 0.9rem; }
  </style>
</head>
<body>
  <div class="register-card">
    <div class="register-card-header">
      <a href="index.php" class="back-btn">← Back</a>
      <div class="register-title">Register</div>
    </div>

    <?php
    if (isset($_SESSION['register_error'])) {
        echo '<p class="error-msg">'.$_SESSION['register_error'].'</p>';
        unset($_SESSION['register_error']);
    }
    if (isset($_SESSION['success_msg'])) {
        echo '<p class="success-msg">'.$_SESSION['success_msg'].'</p>';
        unset($_SESSION['success_msg']);
    }
    ?>

    <form method="POST" action="">
      <label for="email">Email</label>
      <input type="email" name="email" required>

      <label for="password">Password</label>
      <input type="password" name="password" required>

      <label for="confirm_password">Confirm Password</label>
      <input type="password" name="confirm_password" required>

      <button type="submit">Register</button>
    </form>
  </div>
</body>
</html>
