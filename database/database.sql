-- Skema portofolio (MySQL/MariaDB).
-- Buat database portfolio_db di phpMyAdmin, pilih database itu, lalu Import file ini.

-- password_hash berisi hash bcrypt, bukan password asli.
CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Mata kuliah dan nilai. Nilai berupa huruf (A, A-, B+, ...), jadi VARCHAR.
CREATE TABLE courses (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(150) NOT NULL,
  semester   TINYINT UNSIGNED NOT NULL,
  grade      VARCHAR(3)   NULL,
  topic      VARCHAR(255) NULL,
  sort_order INT          NOT NULL DEFAULT 0,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Proyek. slug dipakai sebagai kunci tombol "Lihat detail" di JavaScript.
CREATE TABLE projects (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title         VARCHAR(150) NOT NULL,
  slug          VARCHAR(80)  NOT NULL UNIQUE,
  category      ENUM('data','web','bisnis') NOT NULL DEFAULT 'data',
  status        ENUM('Selesai','Berjalan','Rencana') NOT NULL DEFAULT 'Berjalan',
  period_label  VARCHAR(50)  NULL,
  description   TEXT         NOT NULL,
  role          VARCHAR(150) NULL,
  tech          VARCHAR(255) NULL,
  code_language VARCHAR(20)  NULL,
  code_snippet  TEXT         NULL,
  repo_url      VARCHAR(255) NULL,
  image         VARCHAR(255) NULL,
  sort_order    INT          NOT NULL DEFAULT 0,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Sertifikat. year bertipe SMALLINT agar mudah diurutkan.
CREATE TABLE certificates (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(150) NOT NULL,
  issuer     VARCHAR(150) NOT NULL,
  year       SMALLINT UNSIGNED NOT NULL,
  verify_url VARCHAR(255) NULL,
  file       VARCHAR(255) NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Pengalaman organisasi.
CREATE TABLE organizations (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role         VARCHAR(150) NOT NULL,
  event_name   VARCHAR(150) NULL,
  org_name     VARCHAR(150) NOT NULL,
  period_label VARCHAR(50)  NULL,
  description  TEXT         NULL,
  photo        VARCHAR(255) NULL,
  sort_order   INT          NOT NULL DEFAULT 0,
  created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Data contoh. TODO: ganti atau hapus sebelum deploy.

-- Akun awal: admin / Admin#12345. TODO: ganti sebelum deploy.
INSERT INTO users (username, password_hash) VALUES
('admin', '$2y$10$ySQEXJSJkRxjnpLoOPF6y.qbB6ZjwQesW8UTe3.VCk7yMJlUqcTsW');

INSERT INTO courses (name, semester, grade, topic, sort_order) VALUES
('Data Warehouse', 5, 'A', 'Contoh: merancang skema bintang dan proses ETL', 1),
('Big Data', 6, 'A-', 'Contoh: pemrosesan data berskala besar', 2),
('Metodologi Penelitian', 4, 'A', 'Contoh: menyusun proposal penelitian', 3);

INSERT INTO projects (title, slug, category, status, period_label, description, role, tech, code_language, code_snippet, repo_url, sort_order) VALUES
('Peramalan Harga Beras Antarprovinsi', 'harga-beras', 'data', 'Berjalan', '2026',
 'Contoh: membandingkan model LSTM, XGBoost, dan SARIMA pada data harga beras 34 provinsi.',
 'Analis data', 'Python, pandas, statsmodels', 'Python',
 'import pandas as pd\n# Contoh kode, ganti dengan milikmu\ndf = pd.read_csv("harga_beras.csv")\nprint(df.head())',
 'https://github.com/username/repo', 1),
('Data Warehouse dan ETL', 'data-warehouse', 'data', 'Selesai', '2026',
 'Contoh: membangun skema bintang dan proses ETL untuk menjawab pertanyaan bisnis.',
 'Perancang data warehouse', 'MySQL, SQL', 'SQL',
 'SELECT d.tahun, SUM(f.jumlah) AS total\nFROM fact_penjualan f\nJOIN dim_waktu d ON d.id_waktu = f.id_waktu\nGROUP BY d.tahun;',
 NULL, 2);

INSERT INTO certificates (name, issuer, year, verify_url) VALUES
('Contoh Sertifikat Dasar SQL', 'Lembaga Contoh', 2026, 'https://example.com/verifikasi');

INSERT INTO organizations (role, event_name, org_name, period_label, description, sort_order) VALUES
('Panitia (isi divisi)', 'Contoh Acara', 'UKM Contoh', '2026', 'Contoh: mengelola logistik untuk 200 peserta.', 1);
