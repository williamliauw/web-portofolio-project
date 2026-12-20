<?php
// Definisi tiap bagian yang dikelola admin, dipakai manage.php dan form.php.
// Nama tabel dan kolom hanya boleh datang dari file ini, bukan dari input pengguna.
return [
    'courses' => [
        'label' => 'Mata Kuliah', 'title' => 'name', 'order' => 'sort_order, id',
        'fields' => [
            'name'       => ['label' => 'Nama mata kuliah', 'type' => 'text', 'required' => true, 'list' => true, 'max' => 150],
            'semester'   => ['label' => 'Semester', 'type' => 'number', 'required' => true, 'list' => true],
            'grade'      => ['label' => 'Nilai (mis. A-)', 'type' => 'text', 'list' => true, 'max' => 3],
            'topic'      => ['label' => 'Hasil atau topik utama', 'type' => 'text'],
            'sort_order' => ['label' => 'Urutan tampil (angka kecil tampil lebih dulu)', 'type' => 'number'],
        ],
    ],
    'projects' => [
        'label' => 'Proyek', 'title' => 'title', 'order' => 'sort_order, id',
        'fields' => [
            'title'         => ['label' => 'Judul proyek', 'type' => 'text', 'required' => true, 'list' => true, 'max' => 150],
            'slug'          => ['label' => 'Slug unik (huruf kecil, angka, tanda minus)', 'type' => 'text', 'required' => true, 'max' => 80, 'pattern' => '/^[a-z0-9-]+$/'],
            'category'      => ['label' => 'Kategori', 'type' => 'select', 'required' => true, 'list' => true, 'options' => ['data', 'web', 'bisnis']],
            'status'        => ['label' => 'Status', 'type' => 'select', 'required' => true, 'list' => true, 'options' => ['Selesai', 'Berjalan', 'Rencana']],
            'period_label'  => ['label' => 'Periode (mis. 2026)', 'type' => 'text', 'max' => 50],
            'description'   => ['label' => 'Deskripsi', 'type' => 'textarea', 'required' => true, 'max' => 3000],
            'role'          => ['label' => 'Peran', 'type' => 'text', 'max' => 150],
            'tech'          => ['label' => 'Teknologi (pisahkan dengan koma)', 'type' => 'text'],
            'code_language' => ['label' => 'Bahasa kode (Python/SQL/lainnya)', 'type' => 'text', 'max' => 20],
            'code_snippet'  => ['label' => 'Potongan kode (opsional)', 'type' => 'textarea', 'max' => 3000],
            'repo_url'      => ['label' => 'Tautan repositori (https://...)', 'type' => 'url'],
            'image'         => ['label' => 'Gambar proyek (JPG/PNG/WebP, maks 2 MB)', 'type' => 'file', 'kind' => 'image'],
            'sort_order'    => ['label' => 'Urutan tampil', 'type' => 'number'],
        ],
    ],
    'certificates' => [
        'label' => 'Sertifikat', 'title' => 'name', 'order' => 'year DESC, id DESC',
        'fields' => [
            'name'       => ['label' => 'Nama sertifikat', 'type' => 'text', 'required' => true, 'list' => true, 'max' => 150],
            'issuer'     => ['label' => 'Penerbit', 'type' => 'text', 'required' => true, 'list' => true, 'max' => 150],
            'year'       => ['label' => 'Tahun', 'type' => 'number', 'required' => true, 'list' => true],
            'verify_url' => ['label' => 'Tautan verifikasi (https://...)', 'type' => 'url'],
            'file'       => ['label' => 'Bukti (PDF/JPG/PNG, maks 2 MB)', 'type' => 'file', 'kind' => 'doc'],
        ],
    ],
    'organizations' => [
        'label' => 'Organisasi', 'title' => 'role', 'order' => 'sort_order, id',
        'fields' => [
            'role'         => ['label' => 'Jabatan atau divisi', 'type' => 'text', 'required' => true, 'list' => true, 'max' => 150],
            'event_name'   => ['label' => 'Acara (mis. DWP 2026)', 'type' => 'text', 'list' => true, 'max' => 150],
            'org_name'     => ['label' => 'Nama organisasi', 'type' => 'text', 'required' => true, 'max' => 150],
            'period_label' => ['label' => 'Periode', 'type' => 'text', 'max' => 50],
            'description'  => ['label' => 'Deskripsi tanggung jawab', 'type' => 'textarea', 'max' => 3000],
            'photo'        => ['label' => 'Foto dokumentasi (JPG/PNG/WebP, maks 2 MB)', 'type' => 'file', 'kind' => 'image'],
            'sort_order'   => ['label' => 'Urutan tampil', 'type' => 'number'],
        ],
    ],
];
