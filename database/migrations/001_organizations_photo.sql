-- Untuk database yang sudah terlanjur di-import sebelum kolom foto ada.
-- Jalankan sekali di phpMyAdmin (tab SQL) setelah memilih portfolio_db.
ALTER TABLE organizations ADD COLUMN photo VARCHAR(255) NULL AFTER description;
