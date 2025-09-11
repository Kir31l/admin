<?php
// php_includes/get_about_card.php
require_once __DIR__ . '/connection.php';

$row = $con->query("SELECT title, p1, p2 FROM about_page WHERE id=1")->fetch_assoc();

$title = $row['title'] ?? 'About Us';
$p1    = $row['p1'] ?? "Dimple Star Transport has been serving passengers with safe, reliable, and comfortable travel across the Philippines. With a strong commitment to affordable transportation and excellent service, we continue to connect people to destinations that matter most.";
$p2    = $row['p2'] ?? "Our fleet and dedicated staff ensure every journey is smooth and enjoyable — because your comfort and safety are always our priority.";

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!-- About Us card (dynamic) -->
<div id="about" class="fade-in about-section">
  <div class="about-content">
    <div class="about-text">
      <h2><?= e($title) ?></h2>
      <p><?= nl2br(e($p1)) ?></p>
      <p><?= nl2br(e($p2)) ?></p>
    </div>
  </div>
</div>
