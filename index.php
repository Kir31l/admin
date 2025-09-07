<?php
session_start();
include("db.php"); // connect to dimplestar DB
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dimple Star Transport</title>
<link rel="stylesheet" type="text/css" href="style.css" />
<link rel="icon" href="images/icon.ico" type="image/x-con">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css">
</head>
<body>
<div id="wrapper">

    <!-- Navigation menu -->
    <ul id="mainnav">
        <!-- Logo on the left -->
        <li class="nav-logo">
            <a href="#home"><img src="images/logo.png" class="logo" alt="Dimple Star Transport" /></a>
        </li>

        <!-- Hamburger for mobile -->
        <li class="hamburger" onclick="toggleMenu()">&#9776;</li>

        <!-- Links -->
        <div class="nav-right" id="navLinks">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About Us</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="#book">Book Now</a></li>
            <li class="nav-login">
                <?php if(isset($_SESSION['email'])): ?>
                    <div class="user-menu">
                        <button class="user-btn"><?php echo htmlspecialchars($_SESSION['email']); ?> ▾</button>
                        <div class="dropdown">
                            <a href="history.php">Booking History</a>
                            <a href="logout.php">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Login dropdown -->
                    <div class="login-dropdown">
                        <button class="login-btn">Login ▾</button>
                        <div class="login-form-dropdown">
                            <?php
                            if (isset($_SESSION['login_error'])) {
                                echo '<p class="error-msg">'.$_SESSION['login_error'].'</p>';
                                unset($_SESSION['login_error']);
                            }
                            ?>
                            <form method="POST" action="login.php">
                                <label>Email</label>
                                <input type="email" name="email" required>

                                <label>Password</label>
                                <div class="password-field">
                                    <input type="password" name="password" id="loginPassword" required>
                                    <button type="button" class="view-pass" onclick="togglePassword('loginPassword', this)">👁</button>
                                </div>

                                <button type="submit" class="hero-btn">Login</button>
                            </form>
                            <p class="forgot-link"><a href="forgot-password.php">Forgot Password?</a></p>
                            <p class="register-link">Don’t have an account? <a href="register.php">Register here</a></p>
                        </div>
                    </div>
                <?php endif; ?>
            </li>
        </div>
    </ul>

    <!-- Hero slider using Swiper -->
    <div id="home" class="hero">
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide"><img src="slide/images/b1.png" alt="Slide 1"></div>
          <div class="swiper-slide"><img src="slide/images/b2.png" alt="Slide 2"></div>
          <div class="swiper-slide"><img src="slide/images/b3.png" alt="Slide 3"></div>
          <div class="swiper-slide"><img src="slide/images/b4.png" alt="Slide 4"></div>
        </div>
        <!-- Progress bar -->
        <div class="swiper-progressbar"></div>
      </div>

      <!-- Gradient overlay -->
      <div class="hero-gradient"></div>

      <!-- Text + CTA -->
      <div class="hero-overlay">
          <h1>Fly with Dimple Star</h1>
          <p>Comfortable and affordable travel across the Philippines</p>
          <a href="#book" class="hero-btn">Book Now</a>
      </div>
    </div>

    <!-- About Us card -->
    <div id="about" class="fade-in about-section">
        <div class="about-content">
            <div class="about-text">
                <h2>About Us</h2>
                <p>
                    Dimple Star Transport has been serving passengers with safe, reliable, and comfortable travel across the Philippines.
                    With a strong commitment to affordable transportation and excellent service, we continue to connect people to destinations that matter most.
                </p>
                <p>
                    Our fleet and dedicated staff ensure every journey is smooth and enjoyable — because your comfort and safety are always our priority.
                </p>
            </div>
        </div>
    </div>

    <!-- Contact Us card -->
    <div id="contact" class="fade-in">
        <div class="contact-card">
            <h2>Contact Us</h2>
            <div class="contact-content">
                <div class="contact-map">
                    <img src="images/route.png" alt="Route Map">
                </div>
                <div class="contact-info">
                    <p>📍 Block 1 Lot 10, Southpoint Subd, Brgy Banay-Banay, Cabuyao, Laguna</p>
                    <p>📞 0929 209 0712</p>
                    <p>✉️ info@dimplestartransport.com</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking card -->
    <div id="book" class="fade-in">
        <div class="booking-card">
            <h2>Book Now</h2>
            <div class="booking-steps">
                <div class="step active" id="step1">Step 1: Trip Details</div>
                <div class="step" id="step2">Step 2: Travel Info</div>
            </div>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="booking-form">
                <div class="form-column">
                    <h3>Trip Details</h3>
                    <label>
                        <input type="radio" name="way" value="2" onclick="document.getElementById('datepick2').disabled=false"> Two Way
                    </label>
                    <label>
                        <input type="radio" name="way" value="1" onclick="document.getElementById('datepick2').disabled=true" checked> One Way
                    </label>

                    <label>Origin:</label>
                    <select name="Origin" required>
                        <option value="">Select</option>
                        <option value="San Lazaro">San Lazaro</option>
                        <option value="Espana">Espana</option>
                        <option value="Alabang">Alabang</option>
                        <option value="Cabuyao">Cabuyao</option>
                        <option value="Naujan">Naujan</option>
                        <option value="Victoria">Victoria</option>
                        <option value="Pinamalayan">Pinamalayan</option>
                        <option value="Gloria">Gloria</option>
                        <option value="Bongabong">Bongabong</option>
                        <option value="Roxas">Roxas</option>
                        <option value="Mansalay">Mansalay</option>
                        <option value="Bulalacao">Bulalacao</option>
                        <option value="Magsaysay">Magsaysay</option>
                        <option value="San Jose">San Jose</option>
                        <option value="Pola">Pola</option>
                        <option value="Soccoro">Soccoro</option>
                    </select>

                    <label>Destination:</label>
                    <select name="Destination" required>
                        <option value="">Select</option>
                        <option value="San Lazaro">San Lazaro</option>
                        <option value="Espana">Espana</option>
                        <option value="Alabang">Alabang</option>
                        <option value="Cabuyao">Cabuyao</option>
                        <option value="Naujan">Naujan</option>
                        <option value="Victoria">Victoria</option>
                        <option value="Pinamalayan">Pinamalayan</option>
                        <option value="Gloria">Gloria</option>
                        <option value="Bongabong">Bongabong</option>
                        <option value="Roxas">Roxas</option>
                        <option value="Mansalay">Mansalay</option>
                        <option value="Bulalacao">Bulalacao</option>
                        <option value="Magsaysay">Magsaysay</option>
                        <option value="San Jose">San Jose</option>
                        <option value="Pola">Pola</option>
                        <option value="Soccoro">Soccoro</option>
                    </select>
                </div>

                <div class="form-column right-col">
                    <h3>Travel Info</h3>
                    <label>Departure Date:</label>
                    <input type="date" id="datepick1" name="departure_date" required>

                    <label>Return Date:</label>
                    <input type="date" id="datepick2" name="return_date" disabled>

                    <label>Passengers:</label>
                    <input type="number" name="passengers" min="1" max="10" value="1">
                </div>

                <input type="submit" value="Submit Booking" class="hero-btn">
            </form>
        </div>
    </div>

    <!-- Footer -->
    <div id="footer">
        <a href="index.php"><img src="images/footer-logo.jpg" alt="Dimple Star Transport" /></a>
        <p>&copy; Dimple Star Transport<br /></p>
    </div>
</div>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
<script>
  var swiper = new Swiper(".mySwiper", {
    loop: true,
    autoplay: { delay: 4000, disableOnInteraction: false },
    effect: "fade",
    speed: 1200,
    pagination: { el: ".swiper-progressbar", type: "progressbar" }
  });

  // Fade-in effect
  const elements = document.querySelectorAll('.fade-in');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });
  elements.forEach(el => observer.observe(el));

  // Nav shrink on scroll
  const nav = document.getElementById("mainnav");
  window.addEventListener("scroll", () => {
    if (window.scrollY > 50) {
      nav.classList.add("scrolled");
    } else {
      nav.classList.remove("scrolled");
    }
  });

  // Dropdown toggle
  document.querySelectorAll(".login-btn").forEach(btn => {
    btn.addEventListener("click", function(e) {
      e.preventDefault();
      const dropdown = this.nextElementSibling;
      dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    });
  });
  window.addEventListener("click", function(e) {
    document.querySelectorAll(".login-form-dropdown").forEach(dropdown => {
      if (!e.target.closest(".login-dropdown")) {
        dropdown.style.display = "none";
      }
    });
  });

  function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    if (input.type === "password") {
      input.type = "text";
      btn.textContent = "🙈";
    } else {
      input.type = "password";
      btn.textContent = "👁";
    }
  }

  // Hamburger toggle
  function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("open");
  }
  document.addEventListener("DOMContentLoaded", () => {
    const navLinks = document.querySelectorAll("#navLinks a");
    navLinks.forEach(link => {
      link.addEventListener("click", () => {
        document.getElementById("navLinks").classList.remove("open");
      });
    });
  });
</script>
</body>
</html>