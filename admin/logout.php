<?php
// Logout lewat POST dengan token CSRF.
require_once __DIR__ . '/../includes/helpers.php';
session_boot();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $_SESSION = [];
    session_destroy();
}
redirect('login.php');
