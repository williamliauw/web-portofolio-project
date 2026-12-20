<?php
// Dashboard admin.
require_once __DIR__ . '/../includes/helpers.php';
require_login();
$entities = require __DIR__ . '/../includes/entities.php';

// $key berasal dari entities.php, bukan input pengguna
$counts = [];
foreach ($entities as $key => $cfg) {
    $counts[$key] = (int) db()->query("SELECT COUNT(*) FROM `$key`")->fetchColumn();
}

admin_head('Dashboard', 'dashboard');
?>
<div class="stats">
  <?php foreach ($entities as $key => $cfg): ?>
    <a class="card stat" href="manage.php?e=<?= e($key) ?>">
      <strong><?= $counts[$key] ?></strong>
      <span><?= e($cfg['label']) ?></span>
    </a>
  <?php endforeach; ?>
</div>
<h2 class="section-title">Aksi cepat</h2>
<div class="quick">
  <?php foreach ($entities as $key => $cfg): ?>
    <a class="btn btn--ghost" href="form.php?e=<?= e($key) ?>">+ <?= e($cfg['label']) ?></a>
  <?php endforeach; ?>
</div>
<?php admin_foot();
