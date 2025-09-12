<?php
require __DIR__ . '/_header.php';

/* ---- Auto-detect base paths (no hardcoded /admin/ … ) ---- */
$scriptDir  = str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '')); // e.g. /DimpleStar/round3/admin
$adminBase  = rtrim($scriptDir, '/');                   // /…/admin
$rootBase   = rtrim(dirname($adminBase), '/');          // /… (one level up)
$dashUrl    = $adminBase . '/dashboard.php';
$auditUrl   = $adminBase . '/audit_trail.php';
$aboutUrl   = $adminBase . '/about.php';   // ✅ new about page
$publicUrl  = $rootBase . '/index.php';
$logoutUrl  = $rootBase . '/logout.php';
?>
<h2 class="mb-3"><i class="bi bi-sliders"></i> Slide Bar</h2>
<p class="text-muted">Swipe / drag horizontally or use Shift + mousewheel. Fully responsive.</p>

<style>
  .action-rail { overflow-x:auto; padding-bottom:.5rem; -webkit-overflow-scrolling:touch; scroll-snap-type:x mandatory; scrollbar-width:thin; }
  .action-rail::-webkit-scrollbar { height:6px; }
  .action-rail::-webkit-scrollbar-thumb { background:#cbd5e1; border-radius:999px; }
  .action-card { min-width:220px; scroll-snap-align:start; }
  .action-card .card-body { display:flex; align-items:center; gap:.75rem; }
</style>

<div class="pb-2" style="overflow:hidden;">
  <div class="d-flex gap-3 flex-nowrap action-rail" id="actionRail">
    <a href="<?= htmlspecialchars($dashUrl) ?>" class="card text-decoration-none shadow-sm action-card">
      <div class="card-body">
        <i class="bi bi-grid-1x2 fs-2"></i>
        <div><div class="fw-semibold">Dashboard</div><small class="text-muted">Overview &amp; stats</small></div>
      </div>
    </a>

    <a href="<?= htmlspecialchars($auditUrl) ?>" class="card text-decoration-none shadow-sm action-card">
      <div class="card-body">
        <i class="bi bi-clipboard-data fs-2"></i>
        <div><div class="fw-semibold">Audit Trail</div><small class="text-muted">Login/activity logs</small></div>
      </div>
    </a>

    <!-- ✅ New About card -->
    <a href="<?= htmlspecialchars($aboutUrl) ?>" class="card text-decoration-none shadow-sm action-card">
      <div class="card-body">
        <i class="bi bi-info-circle fs-2"></i>
        <div><div class="fw-semibold">About Page</div><small class="text-muted">Edit About Us</small></div>
      </div>
    </a>

    <a href="<?= htmlspecialchars($publicUrl) ?>" class="card text-decoration-none shadow-sm action-card">
      <div class="card-body">
        <i class="bi bi-house-door fs-2"></i>
        <div><div class="fw-semibold">Public Site</div><small class="text-muted">View website</small></div>
      </div>
    </a>

    <a href="<?= htmlspecialchars($logoutUrl) ?>" class="card text-decoration-none shadow-sm action-card">
      <div class="card-body">
        <i class="bi bi-box-arrow-right fs-2"></i>
        <div><div class="fw-semibold">Logout</div><small class="text-muted">Sign out</small></div>
      </div>
    </a>
  </div>
</div>

<hr class="my-4">

<div id="miniAdminCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <div class="p-4 bg-light rounded border">
        <h5 class="mb-1"><i class="bi bi-person-check"></i> Review new members</h5>
        <p class="mb-0 text-muted">Check registrations and set roles.</p>
      </div>
    </div>
    <div class="carousel-item">
      <div class="p-4 bg-light rounded border">
        <h5 class="mb-1"><i class="bi bi-shield-lock"></i> Monitor security</h5>
        <p class="mb-0 text-muted">Open Audit Trail for failed logins.</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#miniAdminCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#miniAdminCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<script>
  // Shift + wheel scrolls horizontally
  const rail = document.getElementById('actionRail');
  rail?.addEventListener('wheel', (e) => {
    if (e.shiftKey) { e.preventDefault(); rail.scrollLeft += e.deltaY; }
  }, { passive: false });
</script>

<?php require __DIR__ . '/_footer.php'; ?>
