<?php
// Daftar data dan hapus.
require_once __DIR__ . '/../includes/helpers.php';
require_login();
$entities = require __DIR__ . '/../includes/entities.php';

$key = (string) ($_GET['e'] ?? '');
if (!isset($entities[$key])) {          // hanya nama dari daftar yang diterima
    http_response_code(404);
    exit('Bagian tidak ditemukan.');
}
$cfg = $entities[$key];

// hapus (POST + CSRF), termasuk berkas terkait
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int) ($_POST['id'] ?? 0);
    $find = db()->prepare("SELECT * FROM `$key` WHERE id = ?");
    $find->execute([$id]);
    if ($row = $find->fetch()) {
        foreach ($cfg['fields'] as $name => $f) {
            if ($f['type'] === 'file') {
                delete_upload($row[$name]);
            }
        }
        db()->prepare("DELETE FROM `$key` WHERE id = ?")->execute([$id]);
    }
    redirect('manage.php?e=' . urlencode($key) . '&ok=deleted');
}

$rows = db()->query("SELECT * FROM `$key` ORDER BY {$cfg['order']}")->fetchAll();
$listFields = array_filter($cfg['fields'], fn($f) => !empty($f['list']));
$notes = ['saved' => 'Data berhasil disimpan.', 'deleted' => 'Data berhasil dihapus.'];

$fileFields = array_filter($cfg['fields'], fn($f) => $f['type'] === 'file');

admin_head($cfg['label'], $key);
if (isset($notes[$_GET['ok'] ?? ''])) {   // hanya teks dari daftar, bukan echo input mentah
    echo '<p class="alert" role="status">' . e($notes[$_GET['ok']]) . '</p>';
}
?>
<div class="toolbar">
  <p class="muted"><?= count($rows) ?> data</p>
  <a class="btn btn--primary" href="form.php?e=<?= e($key) ?>">+ Tambah <?= e($cfg['label']) ?></a>
</div>

<?php if (!$rows): ?>
  <!-- Empty state: tampil saat tabel masih kosong -->
  <div class="card empty">
    <h2>Belum ada data <?= e(strtolower($cfg['label'])) ?></h2>
    <p>Mulai dengan menambahkan data pertama. Data akan langsung tampil di portofolio publik.</p>
    <a class="btn btn--primary" href="form.php?e=<?= e($key) ?>">+ Tambah <?= e($cfg['label']) ?></a>
  </div>
<?php else: ?>
  <div class="card"><div class="table-wrap">
    <table class="data-table">
      <thead><tr>
        <?php foreach ($listFields as $f): ?><th><?= e($f['label']) ?></th><?php endforeach; ?>
        <?php if ($fileFields): ?><th>Berkas</th><?php endif; ?>
        <th>Aksi</th>
      </tr></thead>
      <tbody>
      <?php foreach ($rows as $row): ?>
        <tr>
          <?php foreach ($listFields as $name => $f): $val = (string) $row[$name]; ?>
            <td>
              <?php if ($f['type'] === 'select'): ?>
                <span class="badge badge--<?= e(strtolower($val)) ?>"><?= e($val) ?></span>
              <?php else: ?><?= e($val) ?><?php endif; ?>
            </td>
          <?php endforeach; ?>
          <?php if ($fileFields): ?>
            <td>
              <?php foreach (array_keys($fileFields) as $fn): $file = $row[$fn]; ?>
                <?php if ($file && is_image_file($file)): ?>
                  <a href="../assets/uploads/<?= e($file) ?>" target="_blank" rel="noopener"><img class="thumb" src="../assets/uploads/<?= e($file) ?>" alt="Pratinjau berkas"></a>
                <?php elseif ($file): ?>
                  <a href="../assets/uploads/<?= e($file) ?>" target="_blank" rel="noopener">Lihat berkas</a>
                <?php else: ?><span class="muted">-</span><?php endif; ?>
              <?php endforeach; ?>
            </td>
          <?php endif; ?>
          <td class="actions">
            <a class="btn btn--ghost btn--sm" href="form.php?e=<?= e($key) ?>&id=<?= (int) $row['id'] ?>">Edit</a>
            <!-- data-confirm: dibaca admin.js untuk dialog. onsubmit = cadangan bila JS mati -->
            <form method="post" data-confirm="<?= e((string) $row[$cfg['title']]) ?>" onsubmit="return confirm('Hapus data ini?');">
              <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
              <button class="btn btn--danger-ghost btn--sm">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div></div>
<?php endif; ?>
<?php admin_foot();
