<?php
// ============================================
// KONFIGURASI DATABASE - SCHEDULY
// Sesuaikan dengan pengaturan server Anda
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'jadwal_kuliah');

// App Config
define('APP_NAME', 'SCHEDULY');
define('APP_FULL_NAME', 'Sistem Informasi Manajemen Jadwal Kuliah');
define('APP_VERSION', '2.0');
define('APP_UNIVERSITY', 'Universitas Lampung');
define('APP_PRODI', 'Program Studi Pendidikan Teknologi Informasi');
define('BASE_URL', '/scheduly/');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Database Connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        throw new Exception("Koneksi database gagal: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die('<div style="font-family:sans-serif;text-align:center;padding:60px 20px;"><h2>⚠️ Koneksi Database Gagal</h2><p style="color:#666;">Pastikan MySQL aktif dan database <b>jadwal_kuliah</b> sudah dibuat.</p><p style="color:#999;font-size:13px;">Import file <code>sql/database.sql</code> ke MySQL Anda.</p></div>');
}

// Helper functions
function sanitize($conn, $str) {
    return htmlspecialchars($conn->real_escape_string(trim($str)), ENT_QUOTES, 'UTF-8');
}

function formatTime($time) {
    return substr($time, 0, 5);
}

function getGreeting() {
    $hour = (int)date('H');
    if ($hour < 12) return 'Selamat Pagi';
    if ($hour < 15) return 'Selamat Siang';
    if ($hour < 18) return 'Selamat Sore';
    return 'Selamat Malam';
}

function logActivity($conn, $userId, $action, $desc) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $stmt = $conn->prepare("INSERT INTO activity_log (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $userId, $action, $desc, $ip);
    $stmt->execute();
    $stmt->close();
}
