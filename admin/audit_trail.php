<?php
require __DIR__ . '/../php_includes/connection.php';
require __DIR__ . '/_header.php';

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

// count rows
$total = 0;
$cnt = $con->query("SELECT COUNT(*) c FROM audit_trail");
if ($cnt) {
    $total = (int)$cnt->fetch_assoc()['c'];
}

// fetch logs
$sql = "SELECT id, actor, action, ip_address, user_agent, created_at
        FROM audit_trail
        ORDER BY id DESC
        LIMIT ?, ?";
$stmt = $con->prepare($sql);
if (!$stmt) {
    die("SQL prepare failed: " . $con->error);
}
$stmt->bind_param("ii", $offset, $perPage);
$stmt->execute();
$res = $stmt->get_result();
?>

<h2 class="mb-3"><i class="bi bi-clipboard-data"></i> Audit Trail</h2>
<div class="table-responsive">
  <table class="table table-sm table-striped align-middle">
    <thead class="table-light">
      <tr>
        <th>ID</th>
        <th>Actor</th>
        <th>Action</th>
        <th>IP</th>
        <th>User Agent</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= (int)$row['id'] ?></td>
        <td><?= htmlspecialchars($row['actor']) ?></td>
        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['action']) ?></span></td>
        <td><code><?= htmlspecialchars($row['ip_address']) ?></code></td>
        <td class="text-truncate" style="max-width:320px;"><?= htmlspecialchars($row['user_agent']) ?></td>
        <td><?= htmlspecialchars($row['created_at']) ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php
$stmt->close();
$pages = (int)ceil($total / $perPage);
if ($pages > 1): ?>
<nav><ul class="pagination">
  <?php for($p=1;$p<=$pages;$p++): ?>
    <li class="page-item <?= $p===$page?'active':''; ?>">
      <a class="page-link" href="?page=<?= $p ?>"><?= $p ?></a>
    </li>
  <?php endfor; ?>
</ul></nav>
<?php endif; ?>

<?php require __DIR__ . '/_footer.php'; ?>
