<?php
// Koneksi PDO. Salin file ini menjadi database.php, lalu sesuaikan akun MySQL.
declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_NAME = 'portfolio_db';
const DB_USER = 'root';   // bawaan XAMPP
const DB_PASS = '';       // bawaan XAMPP: kosong (isi bila kamu sudah membuat password)

function db(): PDO
{
    static $pdo = null;          // koneksi dibuat sekali lalu dipakai ulang
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    try {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // error SQL menjadi exception
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,                  // prepared statement asli
            ]
        );
    } catch (PDOException $e) {
        // detail error hanya ke log
        error_log('Koneksi DB gagal: ' . $e->getMessage());
        http_response_code(500);
        exit('Koneksi database gagal. Pastikan MySQL menyala di XAMPP dan periksa config/database.php.');
    }
    return $pdo;
}
