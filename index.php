<?php
// Halaman publik, datanya dari database.
require_once __DIR__ . '/includes/helpers.php';
$entities = require __DIR__ . '/includes/entities.php';

// Foto profil dibaca dari assets/images/profil.(jpg|png|webp). Kalau belum ada, tampil inisial.
$profilePhoto = find_image('assets/images/profil');
$profileAlt = 'Foto profil William Liauw';  // TODO: deskripsikan foto aslimu

// Mengambil semua baris satu tabel sesuai urutan di entities.php
function rows(string $table, array $entities): array
{
    return db()->query("SELECT * FROM `$table` ORDER BY {$entities[$table]['order']}")->fetchAll();
}
$courses       = rows('courses', $entities);
$projects      = rows('projects', $entities);
$certificates  = rows('certificates', $entities);
$organizations = rows('organizations', $entities);

// Kelas badge sesuai status proyek
function badge_class(string $status): string
{
    return ['Selesai' => 'badge--done', 'Berjalan' => 'badge--progress'][$status] ?? '';
}

// Data untuk modal detail (dibaca script.js). Disusun di PHP, di-encode aman.
$details = [];
foreach ($projects as $p) {
    $metrics = [];
    if ($p['role']) { $metrics[] = ['label' => 'Peran', 'value' => $p['role']]; }
    if ($p['tech']) { $metrics[] = ['label' => 'Teknologi', 'value' => $p['tech']]; }
    $detail = ['title' => $p['title'], 'summary' => $p['description'], 'metrics' => $metrics];
    if ($p['code_snippet']) {
        $detail['code'] = ['language' => $p['code_language'] ?: 'Kode', 'caption' => 'Cuplikan kode', 'text' => $p['code_snippet']];
    }
    if ($p['repo_url']) { $detail['links'] = [['label' => 'Repositori', 'href' => $p['repo_url']]]; }
    $details[$p['slug']] = $detail;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- TODO: judul tab browser dan deskripsi untuk mesin pencari -->
  <title>William Liauw | Portofolio Sistem Informasi</title>
  <meta name="description" content="Portofolio mahasiswa Sistem Informasi: profil, capaian akademik, proyek, sertifikat, dan pengalaman organisasi.">

  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/script.js" defer></script>
</head>

<body>
  <!-- skip link -->
  <a class="skip-link" href="#konten">Lewati ke konten utama</a>

  <div class="layout">

    <!-- Header + navigasi -->
    <header class="sidebar">
      <div class="sidebar-inner">

        <div class="identity">
          <p class="identity-name">William Liauw</p>
            <p class="identity-role">Mahasiswa Sistem Informasi</p>
        </div>

        <!-- tombol menu, tampil di layar kecil bila JS aktif -->
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-menu">Menu</button>

        <nav class="nav" id="nav-menu" aria-label="Navigasi utama">
          <ul>
            <li><a href="#tentang-akademik">Tentang &amp; Akademik</a></li>
            <li><a href="#proyek">Proyek</a></li>
            <li><a href="#sertifikat-organisasi">Sertifikat &amp; Organisasi</a></li>
            <li><a href="#kontak">Kontak</a></li>
          </ul>
        </nav>

      </div>
    </header>

    <!-- Konten utama -->
    <main id="konten" class="content">

      <!-- ---------- HERO ---------- -->
      <section class="hero" aria-labelledby="judul-hero">
        <p class="hero-context">S1 Sistem Informasi, Universitas Tarumanagara</p>
        <!-- TODO: satu kalimat yang paling menggambarkan fokus kamu -->
        <h1 id="judul-hero">[Satu kalimat tentang fokus kamu, misalnya: Saya mengubah data yang berantakan menjadi keputusan yang bisa dipakai]</h1>
        <!-- TODO: 2 sampai 3 kalimat pendukung -->
        <p class="hero-lead">[Jelaskan bidang yang sedang kamu dalami, jenis posisi atau magang yang kamu cari, dan satu hal yang membuat kamu berbeda dari kandidat lain.]</p>
        <ul class="hero-actions">
          <li><a class="button" href="#proyek">Lihat proyek</a></li>
          <li><a class="button button--ghost" href="assets/docs/cv.pdf">Unduh CV</a></li>
        </ul>
      </section>


      <!-- Tentang saya & akademik -->
      <section id="tentang-akademik" class="section" aria-labelledby="judul-tentang">
        <h2 id="judul-tentang">Tentang Saya dan Akademik</h2>

        <!-- Profil singkat -->
        <article class="subsection" aria-labelledby="judul-profil">
          <h3 id="judul-profil">Profil singkat</h3>
          <div class="profile-grid">
            <figure class="profile-photo">
              <?php if ($profilePhoto): ?>
                <div class="media media--portrait"><img src="<?= e($profilePhoto) ?>" alt="<?= e($profileAlt) ?>" width="800" height="1000" decoding="async"></div>
              <?php else: ?>
                <div class="media media--portrait media--placeholder" role="img" aria-label="Tempat foto profil"><span>WL</span></div>
              <?php endif; ?>
            </figure>
            <div class="prose">
            <!-- TODO: tulis dengan gaya bahasa kamu sendiri -->
            <p>[Paragraf 1: siapa kamu, apa yang kamu pelajari, dan masalah apa yang kamu suka selesaikan.]</p>
            <p>[Paragraf 2: pengalaman yang paling membentuk cara kerja kamu, misalnya proyek, organisasi, atau riset.]</p>
          </div>
          </div>
          <dl class="facts">
            <div><dt>Kampus</dt><dd>Universitas Tarumanagara, Fakultas Teknologi Informasi</dd></div>
            <div><dt>Program studi</dt><dd>S1 Sistem Informasi</dd></div>
            <div><dt>Angkatan</dt><dd>[Tahun masuk]</dd></div>
            <div><dt>Minat</dt><dd>[Contoh: data engineering, manajemen proyek TI, analitik data]</dd></div>
            <div><dt>Bahasa</dt><dd>Indonesia, Inggris</dd></div>
            <div><dt>Domisili</dt><dd>[Kota, Provinsi]</dd></div>
          </dl>
        </article>

        <!-- Riwayat pendidikan -->
        <article class="subsection" aria-labelledby="judul-pendidikan">
          <h3 id="judul-pendidikan">Riwayat pendidikan</h3>
          <ol class="timeline">
            <li>
              <p class="timeline-date"><time datetime="[YYYY]">[Tahun masuk]</time> sampai sekarang</p>
              <h4>S1 Sistem Informasi, Universitas Tarumanagara</h4>
              <p>[Fokus atau peminatan, skripsi/tugas akhir bila sudah ada.]</p>
            </li>
            <li>
              <p class="timeline-date">[Tahun masuk] sampai [Tahun lulus]</p>
              <h4>[Nama SMA/SMK]</h4>
              <p>[Jurusan dan catatan singkat.]</p>
            </li>
          </ol>
        </article>

        <!-- Capaian akademik -->
        <article class="subsection" aria-labelledby="judul-capaian">
          <h3 id="judul-capaian">Capaian akademik</h3>
          <dl class="stats">
            <div><dt>IPK</dt><dd>[X,XX] <span class="stat-note">dari 4,00</span></dd></div>
            <div><dt>SKS ditempuh</dt><dd>[XXX]</dd></div>
            <div><dt>Semester saat ini</dt><dd>[X]</dd></div>
            <div><dt>Penghargaan akademik</dt><dd>[Beasiswa atau penghargaan, hapus bila belum ada]</dd></div>
          </dl>
        </article>

        <!-- Mata kuliah relevan -->
        <article class="subsection" aria-labelledby="judul-matkul">
          <h3 id="judul-matkul">Mata kuliah relevan</h3>
          <div class="table-wrap" tabindex="0" role="region" aria-label="Tabel mata kuliah relevan, dapat digeser ke samping">
            <table>
              <caption class="visually-hidden">Mata kuliah relevan beserta semester, nilai, dan hasil utama</caption>
              <thead>
                <tr>
                  <th scope="col">Mata kuliah</th>
                  <th scope="col">Semester</th>
                  <th scope="col">Nilai</th>
                  <th scope="col">Hasil atau topik utama</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($courses as $c): ?>
                <tr>
                  <td><?= e($c['name']) ?></td>
                  <td><?= (int) $c['semester'] ?></td>
                  <td><?= e($c['grade'] ?: '-') ?></td>
                  <td><?= e($c['topic']) ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <p class="note">Tips: tampilkan nilai hanya bila memperkuat profil. Kolom nilai boleh dihapus tanpa mengubah bagian lain.</p>
        </article>
      </section>


      <!-- Proyek -->
      <section id="proyek" class="section" aria-labelledby="judul-proyek">
        <h2 id="judul-proyek">Proyek</h2>
        <p class="section-intro">Proyek akademik dan mandiri, diurutkan dari yang paling relevan dengan target karier saya.</p>

        <!-- filter dan pencarian proyek, tersembunyi tanpa JS -->
        <div class="toolbar">
          <div class="filters" role="group" aria-label="Filter kategori proyek">
            <button class="chip is-active" type="button" data-filter="semua" aria-pressed="true">Semua</button>
            <button class="chip" type="button" data-filter="data" aria-pressed="false">Data</button>
            <button class="chip" type="button" data-filter="web" aria-pressed="false">Web</button>
            <button class="chip" type="button" data-filter="bisnis" aria-pressed="false">Bisnis</button>
          </div>
          <label class="search">
            <span class="visually-hidden">Cari proyek berdasarkan kata kunci</span>
            <input id="project-search" type="search" placeholder="Cari proyek atau teknologi">
          </label>
        </div>
        <p class="empty" id="project-empty" hidden>Tidak ada proyek yang cocok. Coba kata kunci atau kategori lain.</p>

        <div class="project-list" id="project-list">
          <?php foreach ($projects as $p): ?>
          <article class="project" data-category="<?= e($p['category']) ?>">
            <div class="project-meta">
              <span class="badge <?= e(badge_class($p['status'])) ?>"><?= e($p['status']) ?></span>
              <p><?= e($p['period_label']) ?></p>
            </div>
            <div class="project-body">
              <h3><?= e($p['title']) ?></h3>
              <p><?= e($p['description']) ?></p>
              <dl class="facts facts--compact">
                <?php if ($p['role']): ?><div><dt>Peran</dt><dd><?= e($p['role']) ?></dd></div><?php endif; ?>
                <?php if ($p['tech']): ?><div><dt>Teknologi</dt><dd><?= e($p['tech']) ?></dd></div><?php endif; ?>
              </dl>
              <?php if ($p['image']): ?>
                <div class="media media--cover project-image"><img src="assets/uploads/<?= e($p['image']) ?>" alt="Tampilan proyek <?= e($p['title']) ?>" width="1280" height="720" loading="lazy" decoding="async"></div>
              <?php endif; ?>
              <ul class="links">
                <li><button class="link-button" type="button" data-detail="<?= e($p['slug']) ?>">Lihat detail</button></li>
                <?php if ($p['repo_url']): ?><li><a href="<?= e($p['repo_url']) ?>" rel="noopener">Repositori</a></li><?php endif; ?>
              </ul>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>


      <!-- Sertifikat & organisasi -->
      <section id="sertifikat-organisasi" class="section" aria-labelledby="judul-sertifikat">
        <h2 id="judul-sertifikat">Sertifikat dan Organisasi</h2>

        <!-- Sertifikat -->
        <article class="subsection" aria-labelledby="judul-sertifikat-daftar">
          <h3 id="judul-sertifikat-daftar">Sertifikat pelatihan dan kompetensi</h3>
          <div class="table-wrap" tabindex="0" role="region" aria-label="Tabel sertifikat, dapat digeser ke samping">
            <table>
              <caption class="visually-hidden">Daftar sertifikat beserta penerbit, tahun, dan tautan bukti</caption>
              <thead>
                <tr>
                  <th scope="col">Sertifikat</th>
                  <th scope="col">Penerbit</th>
                  <th scope="col">Tahun</th>
                  <th scope="col">Bukti</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($certificates as $c): ?>
                <tr>
                  <td><?= e($c['name']) ?></td>
                  <td><?= e($c['issuer']) ?></td>
                  <td><?= (int) $c['year'] ?></td>
                  <td>
                    <?php if ($c['file'] && is_image_file($c['file'])): ?>
                      <a class="media media--doc cert-thumb" href="assets/uploads/<?= e($c['file']) ?>" target="_blank" rel="noopener"><img src="assets/uploads/<?= e($c['file']) ?>" alt="Pratinjau sertifikat <?= e($c['name']) ?>" width="160" height="120" loading="lazy" decoding="async"></a>
                    <?php elseif ($c['file']): ?><a href="assets/uploads/<?= e($c['file']) ?>">Lihat</a>
                    <?php elseif ($c['verify_url']): ?><a href="<?= e($c['verify_url']) ?>" rel="noopener">Verifikasi daring</a>
                    <?php else: ?>-<?php endif; ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </article>

        <!-- Organisasi -->
        <article class="subsection" aria-labelledby="judul-organisasi">
          <h3 id="judul-organisasi">Pengalaman organisasi</h3>
          <ol class="timeline">
            <?php foreach ($organizations as $o): ?>
            <li>
              <p class="timeline-date"><?= e($o['period_label']) ?></p>
              <h4><?= e($o['role']) ?><?= $o['event_name'] ? ', ' . e($o['event_name']) : '' ?></h4>
              <p class="timeline-org"><?= e($o['org_name']) ?></p>
              <?php if ($o['description']): ?><p><?= e($o['description']) ?></p><?php endif; ?>
              <?php if (!empty($o['photo'])): ?>
                <div class="media media--wide org-photo"><img src="assets/uploads/<?= e($o['photo']) ?>" alt="Dokumentasi kegiatan <?= e($o['role']) ?> di <?= e($o['org_name']) ?>" width="1200" height="800" loading="lazy" decoding="async"></div>
              <?php endif; ?>
            </li>
            <?php endforeach; ?>
          </ol>
        </article>

        <!-- Pencapaian lain -->
        <article class="subsection" aria-labelledby="judul-pencapaian">
          <h3 id="judul-pencapaian">Pencapaian pendukung</h3>
          <ul class="plain-list">
            <li>[Lomba, publikasi, beasiswa, atau kontribusi lain, lengkap dengan tahun.]</li>
            <li>[Pencapaian lain, hapus bila tidak ada.]</li>
          </ul>
        </article>
      </section>

    </main>

    <!-- Footer ada di dalam .layout agar sejajar dengan kolom konten dan sidebar tetap menempel sampai bawah -->
    <footer id="kontak" class="site-footer">
      <div class="footer-inner">
        <div class="footer-grid">
          <div class="footer-about">
            <p class="footer-name">William Liauw</p>
            <p>Mahasiswa S1 Sistem Informasi, Universitas Tarumanagara.</p>
          </div>
          <nav aria-label="Navigasi footer">
            <h2>Jelajahi</h2>
            <ul class="footer-links">
              <li><a href="#tentang-akademik">Tentang &amp; Akademik</a></li>
              <li><a href="#proyek">Proyek</a></li>
              <li><a href="#sertifikat-organisasi">Sertifikat &amp; Organisasi</a></li>
            </ul>
          </nav>
          <div>
            <h2>Kontak</h2>
            <ul class="footer-links">
              <!-- TODO: tautan di bawah dengan milik kamu -->
              <li><a href="mailto:email@contoh.com">email@contoh.com</a></li>
              <li><a href="https://www.linkedin.com/in/username-kamu" rel="noopener">LinkedIn</a></li>
              <li><a href="https://github.com/username-kamu" rel="noopener">GitHub</a></li>
              <li><a href="assets/docs/cv.pdf">Unduh CV (PDF)</a></li>
            </ul>
          </div>
        </div>
        <div class="footer-bottom">
          <p>&copy; 2026 William Liauw. Dibuat dengan HTML, CSS, JavaScript, dan PHP.</p>
          <a href="#top">Kembali ke atas</a>
        </div>
      </div>
    </footer>
  </div>


  <!-- modal detail proyek, diisi script.js -->
  <dialog class="dialog" id="detail-dialog" aria-labelledby="detail-title">
    <div class="dialog-inner">
      <div class="dialog-head">
        <h2 id="detail-title"></h2>
        <button class="chip" type="button" data-close>Tutup</button>
      </div>
      <div class="dialog-body" id="detail-body"></div>
    </div>
  </dialog>
  <!-- Data modal detail proyek, dibaca oleh script.js -->
  <script type="application/json" id="project-data"><?= json_encode($details, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
</body>
</html>
