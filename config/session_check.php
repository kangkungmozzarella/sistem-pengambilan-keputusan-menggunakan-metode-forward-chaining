<?php
// Pastikan session sudah dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    // Jika belum login, hancurkan session dan redirect ke login
    session_destroy();
    header("Cache-Control: no-cache, no-store, must-revalidate");
    header("Pragma: no-cache");
    header("Expires: 0");
    header("Location: ../../index.php?error=not_logged_in");
    exit();
}

// Optional: Cek timeout session (contoh: 30 menit)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    session_unset();
    session_destroy();
    header("Location: ../../index.php?error=session_timeout");
    exit();
}

// Update last activity time
$_SESSION['last_activity'] = time();
?>