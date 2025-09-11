<?php
// admin/about.php
require __DIR__ . '/../php_includes/connection.php';   // provides $con
require __DIR__ . '/_header.php';                      // admin shell + auth

// --------- HARDENED DB SETUP (create table + seed row safely) ---------
$notice = "";

// Create table (use TIMESTAMP for broad compatibility)
$createSql = "
CREATE TABLE IF NOT EXISTS about_page (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  title VARCHAR(191) NOT NULL,
  p1 MEDIUMTEXT NOT NULL,
  p2 MEDIUMTEXT NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";
if (!$con->query($createSql)) {
  $notice .= '<div class="alert alert-danger">Table create failed: '.htmlspecialchars($con->error).'</div>';
}

// Seed default row id=1 if missing
$seedSql = "INSERT INTO about_page (id, title, p1, p2) VALUES (1, ?, ?, ?)
            ON DUPLICATE KEY UPDATE id = id";
$defTitle = "About Us";
$defP1 = "Dimple Star Transport has been serving passengers with safe, reliable, and comfortable travel across the Philippines. With a strong commitment to affordable transportation and excellent service, we continue to connect people to destinations that matter most.";
$defP2 = "Our fleet and dedicated staff ensure every journey is smooth and enjoyable — because your comfort and safety are always our priority.";
if ($stmt = $con->prepare($seedSql)) {
  $stmt->bind_param("sss", $defTitle, $defP1, $defP2);
  if (!$stmt->execute()) {
    $notice .= '<div class="alert alert-danger">Seeding failed: '.htmlspecialchars($stmt->error).'</div>';
  }
  $stmt->close();
} else {
  $notice .= '<div class="alert alert-danger">Seed prepare failed: '.htmlspecialchars($con->error).'</div>';
}

// --------- CSRF ---------
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }

// --------- HANDLE SAVE ---------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    $notice .= '<div class="alert alert-danger">Invalid CSRF token.</div>';
  } else {
    $title = trim($_POST['title'] ?? '');
    $p1    = trim($_POST['p1'] ?? '');
    $p2    = trim($_POST['p2'] ?? '');

    if ($title === '' || $p1 === '' || $p2 === '') {
      $notice .= '<div class="alert alert-warning">Please fill in all fields.</div>';
    } else {
      $upd = $con->prepare("UPDATE about_page SET title=?, p1=?, p2=? WHERE id=1");
      if (!$upd) {
        $notice .= '<div class="alert alert-danger">Update prepare failed: '.htmlspecialchars($con->error).'</div>';
      } else {
        $upd->bind_param("sss", $title, $p1, $p2);
        if ($upd->execute()) {
          // audit log using your (actor, action) schema
          if (!function_exists('audit_log')) {
            require_once __DIR__ . '/../php_includes/audit.php';
          }
          audit_log($con, $_SESSION['email'] ?? 'unknown', 'about_update');
          $notice .= '<div class="alert alert-success">Saved! About page updated.</div>';
        } else {
          $notice .= '<div class="alert alert-danger">Save failed: '.htmlspecialchars($upd->error).'</div>';
        }
        $upd->close();
      }
    }
  }
}

// --------- FETCH CURRENT CONTENT (with guards) ---------
$title = 'About Us';
$p1 = $defP1;
$p2 = $defP2;
$updated_at = null;

$selectSql = "SELECT title, p1, p2, updated_at FROM about_page WHERE id=1";
if ($res = $con->query($selectSql)) {
  if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $title = $row['title'];
    $p1 = $row['p1'];
    $p2 = $row['p2'];
    $updated_at = $row['updated_at'];
  }
  $res->close();
} else {
  $notice .= '<div class="alert alert-danger">Select failed: '.htmlspecialchars($con->error).'</div>';
}

// Helper for safe output
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <h2 class="mb-0"><i class="bi bi-info-circle"></i> Edit About Us</h2>
  <?php if ($updated_at): ?>
    <small class="text-muted">Last updated: <?= e($updated_at) ?></small>
  <?php endif; ?>
</div>

<?= $notice ?>

<div class="row g-4">
  <!-- Editor -->
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <form method="post" novalidate>
          <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" value="<?= e($title) ?>" maxlength="191" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Paragraph 1</label>
            <textarea name="p1" class="form-control" rows="5" required><?= e($p1) ?></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Paragraph 2</label>
            <textarea name="p2" class="form-control" rows="5" required><?= e($p2) ?></textarea>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Save</button>
            <a class="btn btn-outline-secondary" href="about.php"><i class="bi bi-arrow-clockwise"></i> Reset</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Live Preview -->
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <div id="about" class="fade-in about-section">
          <div class="about-content">
            <div class="about-text">
              <h2 id="prev-title"><?= e($title) ?></h2>
              <p id="prev-p1"><?= nl2br(e($p1)) ?></p>
              <p id="prev-p2"><?= nl2br(e($p2)) ?></p>
            </div>
          </div>
        </div>
        <small class="text-muted">This preview uses the same markup as your site’s About card.</small>
      </div>
    </div>
  </div>
</div>

<script>
  // Live preview as you type
  const $ = (s)=>document.querySelector(s);
  const title = document.querySelector('input[name="title"]');
  const p1 = document.querySelector('textarea[name="p1"]');
  const p2 = document.querySelector('textarea[name="p2"]');
  function esc(html){ const d=document.createElement('div'); d.textContent=html; return d.innerHTML; }
  function nl2br(s){ return esc(s).replace(/\n/g,'<br>'); }

  title?.addEventListener('input', ()=> { $('#prev-title').innerText = title.value; });
  p1?.addEventListener('input', ()=> { $('#prev-p1').innerHTML = nl2br(p1.value); });
  p2?.addEventListener('input', ()=> { $('#prev-p2').innerHTML = nl2br(p2.value); });
</script>

<?php require __DIR__ . '/_footer.php'; ?>
