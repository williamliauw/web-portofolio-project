<?php
// Form tambah dan edit untuk semua bagian (mode edit bila ada ?id=).
require_once __DIR__ . '/../includes/helpers.php';
require_login();
$entities = require __DIR__ . '/../includes/entities.php';

$key = (string) ($_GET['e'] ?? '');
if (!isset($entities[$key])) {
    http_response_code(404);
    exit('Bagian tidak ditemukan.');
}
$cfg = $entities[$key];
$id = (int) ($_GET['id'] ?? 0);

// mode edit: muat data lama
$row = [];
if ($id) {
    $stmt = db()->prepare("SELECT * FROM `$key` WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        http_response_code(404);
        exit('Data tidak ditemukan.');
    }
}

$errors = [];
$data = $row;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data = $_POST + $row;       // isi ulang form bila ada error
    $values = [];
    $newFiles = [];

    // validasi tiap kolom sesuai entities.php
    foreach ($cfg['fields'] as $name => $f) {
        if ($f['type'] === 'file') {
            try {
                $saved = save_upload($_FILES[$name] ?? [], $f['kind']);
                if ($saved) {                 // kolom file hanya diganti bila ada file baru
                    $values[$name] = $saved;
                    $newFiles[] = $saved;
                }
            } catch (RuntimeException $ex) {
                $errors[] = $f['label'] . ': ' . $ex->getMessage();
            }
            continue;
        }
        $v = trim((string) ($_POST[$name] ?? ''));
        if ($v === '') {
            if (!empty($f['required'])) {
                $errors[] = $f['label'] . ' wajib diisi.';
            }
            $values[$name] = $f['type'] === 'number' ? 0 : null;   // kosong -> NULL (angka -> 0)
            continue;
        }
        if (text_length($v) > ($f['max'] ?? 255)) {
            $errors[] = $f['label'] . ' terlalu panjang.';
        }
        if ($f['type'] === 'number' && filter_var($v, FILTER_VALIDATE_INT) === false) {
            $errors[] = $f['label'] . ' harus berupa angka bulat.';
        }
        if ($f['type'] === 'url' && !preg_match('#^https?://#i', $v)) {   // tolak javascript: dll.
            $errors[] = $f['label'] . ' harus diawali http:// atau https://.';
        }
        if ($f['type'] === 'select' && !in_array($v, $f['options'], true)) {
            $errors[] = $f['label'] . ' tidak valid.';
        }
        if (!empty($f['pattern']) && !preg_match($f['pattern'], $v)) {
            $errors[] = $f['label'] . ' formatnya tidak sesuai.';
        }
        $values[$name] = $f['type'] === 'number' ? (int) $v : $v;
    }

    // simpan bila lolos
    if (!$errors) {
        try {
            if ($id) {
                $set = implode(', ', array_map(fn($c) => "`$c` = :$c", array_keys($values)));
                db()->prepare("UPDATE `$key` SET $set WHERE id = :id__")->execute($values + ['id__' => $id]);
                foreach ($cfg['fields'] as $name => $f) {      // hapus file lama yang digantikan
                    if ($f['type'] === 'file' && isset($values[$name])) {
                        delete_upload($row[$name]);
                    }
                }
            } else {
                $cols = implode(', ', array_map(fn($c) => "`$c`", array_keys($values)));
                $marks = implode(', ', array_map(fn($c) => ":$c", array_keys($values)));
                db()->prepare("INSERT INTO `$key` ($cols) VALUES ($marks)")->execute($values);
            }
            redirect('manage.php?e=' . urlencode($key) . '&ok=saved');
        } catch (PDOException $ex) {
            $errors[] = $ex->getCode() === '23000' ? 'Data duplikat (misalnya slug sudah dipakai).' : 'Gagal menyimpan data.';
            error_log($ex->getMessage());
        }
    }
    foreach ($newFiles as $orphan) {      // batalkan upload bila penyimpanan gagal
        delete_upload($orphan);
    }
}

admin_head(($id ? 'Edit ' : 'Tambah ') . $cfg['label'], $key);
foreach ($errors as $msg) {
    echo '<p class="alert alert--error" role="alert">' . e($msg) . '</p>';
}
?>
<form method="post" enctype="multipart/form-data" class="card form">
  <?= csrf_field() ?>
  <?php foreach ($cfg['fields'] as $name => $f):
      $val = (string) ($data[$name] ?? '');
      $req = !empty($f['required']) ? ' required' : ''; ?>
    <label class="field field--<?= e($f['type']) ?>"><span class="field-label"><?= e($f['label']) ?><?= $req ? ' <em>*</em>' : '' ?></span>
      <?php if ($f['type'] === 'textarea'): ?>
        <textarea name="<?= e($name) ?>" rows="5"<?= $req ?>><?= e($val) ?></textarea>
      <?php elseif ($f['type'] === 'select'): ?>
        <select name="<?= e($name) ?>"<?= $req ?>>
          <?php foreach ($f['options'] as $opt): ?>
            <option value="<?= e($opt) ?>"<?= $opt === $val ? ' selected' : '' ?>><?= e($opt) ?></option>
          <?php endforeach; ?>
        </select>
      <?php elseif ($f['type'] === 'file'): ?>
        <input type="file" name="<?= e($name) ?>" data-preview="prev-<?= e($name) ?>"
               accept="<?= $f['kind'] === 'image' ? 'image/jpeg,image/png,image/webp' : 'application/pdf,image/jpeg,image/png' ?>">
        <!-- Pratinjau: berkas lama (mode edit) atau berkas baru yang dipilih (diisi admin.js) -->
        <div class="file-preview" id="prev-<?= e($name) ?>">
          <?php if (!empty($row[$name])): ?>
            <?php if (is_image_file($row[$name])): ?>
              <img src="../assets/uploads/<?= e($row[$name]) ?>" alt="Berkas saat ini">
            <?php else: ?>
              <a href="../assets/uploads/<?= e($row[$name]) ?>" target="_blank" rel="noopener">Lihat berkas saat ini</a>
            <?php endif; ?>
            <small>Berkas saat ini. Pilih berkas baru untuk menggantinya.</small>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <input type="<?= $f['type'] === 'number' ? 'number' : ($f['type'] === 'url' ? 'url' : 'text') ?>"
               name="<?= e($name) ?>" value="<?= e($val) ?>"<?= $req ?>>
      <?php endif; ?>
    </label>
  <?php endforeach; ?>
  <div class="form-actions"><button class="btn btn--primary">Simpan</button><a class="btn btn--ghost" href="manage.php?e=<?= e($key) ?>">Batal</a></div>
</form>
<?php admin_foot();
