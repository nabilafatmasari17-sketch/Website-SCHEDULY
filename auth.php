<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . getBaseUrl() . 'index.php');
        exit;
    }
}

function requireRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        header('Location: ' . getBaseUrl() . 'index.php');
        exit;
    }
}

function getUserRole() {
    return $_SESSION['role'] ?? null;
}

function getUserName() {
    return $_SESSION['nama_lengkap'] ?? 'Guest';
}

function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getUserEmail() {
    return $_SESSION['email'] ?? '';
}

function getBaseUrl() {
    $script = $_SERVER['SCRIPT_NAME'];
    $depth = substr_count(str_replace(dirname(dirname($script)), '', $script), '/') - 1;
    return str_repeat('../', max(0, $depth));
}

function getRoleBadge($role) {
    $map = [
        'admin' => ['Administrator', 'badge-purple'],
        'dosen' => ['Dosen', 'badge-blue'],
        'mahasiswa' => ['Mahasiswa', 'badge-green']
    ];
    $r = $map[$role] ?? ['Unknown', 'badge-gold'];
    return '<span class="badge ' . $r[1] . '">' . $r[0] . '</span>';
}
