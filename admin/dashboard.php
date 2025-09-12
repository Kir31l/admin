<?php
require __DIR__ . '/../php_includes/connection.php';
require __DIR__ . '/_header.php';

// quick stats
$counts = ['members'=>0,'logs'=>0];
$res1 = $con->query("SELECT COUNT(*) c FROM members");
if ($res1) { $counts['members'] = (int)$res1->fetch_assoc()['c']; }
$res2 = $con->query("SELECT COUNT(*) c FROM audit_log");
if ($res2) { $counts['logs'] = (int)$res2->fetch_assoc()['c']; }
?>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted">Members</div>
            <div class="h3 mb-0"><?php echo $counts['members']; ?></div>
          </div>
          <i class="bi bi-people h1"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted">Audit Logs</div>
            <div class="h3 mb-0"><?php echo $counts['logs']; ?></div>
          </div>
          <i class="bi bi-clipboard-data h1"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <a class="card shadow-sm text-decoration-none" href="/admin/audit_trail.php">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <div class="text-muted">Go to</div>
          <div class="h3 mb-0">Audit Trail</div>
        </div>
        <i class="bi bi-arrow-right-circle h1"></i>
      </div>
    </a>
  </div>
</div>

<hr class="my-4">

<h5 class="mb-3">Quick Links</h5>
<div class="d-flex flex-wrap gap-2">
  <a class="btn btn-outline-primary" href="/admin/slide.php"><i class="bi bi-sliders"></i> Slide Bar</a>
  <a class="btn btn-outline-secondary" href="/admin/audit_trail.php"><i class="bi bi-clipboard-data"></i> Audit Trail</a>
</div>

<?php require __DIR__ . '/_footer.php'; ?>
