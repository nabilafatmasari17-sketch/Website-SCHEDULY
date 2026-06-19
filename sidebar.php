<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$role = getUserRole();

$menuItems = [];
$roleLabel = '';

if ($role === 'admin') {
    $roleLabel = 'Administrator';
    $menuItems = [
        ['menu_label' => 'UTAMA'],
        ['url' => 'dashboard.php', 'icon' => 'fas fa-th-large', 'label' => 'Dashboard'],
        ['menu_label' => 'DATA MASTER'],
        ['url' => 'dosen.php', 'icon' => 'fas fa-chalkboard-teacher', 'label' => 'Dosen'],
        ['url' => 'mahasiswa.php', 'icon' => 'fas fa-user-graduate', 'label' => 'Mahasiswa'],
        ['url' => 'matkul.php', 'icon' => 'fas fa-book-open', 'label' => 'Mata Kuliah'],
        ['url' => 'ruang.php', 'icon' => 'fas fa-building', 'label' => 'Ruang Kelas'],
        ['menu_label' => 'PENJADWALAN'],
        ['url' => 'jadwal.php', 'icon' => 'fas fa-calendar-alt', 'label' => 'Jadwal'],
        ['url' => 'pengumuman.php', 'icon' => 'fas fa-bullhorn', 'label' => 'Pengumuman'],
        ['menu_label' => 'SISTEM'],
        ['url' => 'users.php', 'icon' => 'fas fa-users-cog', 'label' => 'Kelola Users'],
    ];
} elseif ($role === 'dosen') {
    $roleLabel = 'Dosen';
    $menuItems = [
        ['menu_label' => 'MENU'],
        ['url' => 'dashboard.php', 'icon' => 'fas fa-th-large', 'label' => 'Dashboard'],
        ['url' => 'jadwal.php', 'icon' => 'fas fa-calendar-alt', 'label' => 'Jadwal Mengajar'],
        ['url' => 'profil.php', 'icon' => 'fas fa-user-circle', 'label' => 'Profil Saya'],
    ];
} elseif ($role === 'mahasiswa') {
    $roleLabel = 'Mahasiswa';
    $menuItems = [
        ['menu_label' => 'MENU'],
        ['url' => 'dashboard.php', 'icon' => 'fas fa-th-large', 'label' => 'Dashboard'],
        ['url' => 'jadwal.php', 'icon' => 'fas fa-calendar-alt', 'label' => 'Jadwal Kuliah'],
        ['url' => 'profil.php', 'icon' => 'fas fa-user-circle', 'label' => 'Profil Saya'],
    ];
}
?>

<button class="mobile-toggle" aria-label="Toggle Menu"><i class="fas fa-bars"></i></button>

<div class="app-layout">
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="logo-icon"><i class="fas fa-calendar-alt"></i></div>
        <div>
            <h1>SCHEDULY</h1>
            <p>Jadwal Kuliah</p>
        </div>
    </div>
    <ul class="sidebar-menu">
        <?php foreach ($menuItems as $item): ?>
            <?php if (isset($item['menu_label'])): ?>
                <li class="menu-label"><?php echo $item['menu_label']; ?></li>
            <?php else: ?>
                <li>
                    <a href="<?php echo $item['url']; ?>" class="<?php echo ($currentPage === $item['url']) ? 'active' : ''; ?>">
                        <i class="<?php echo $item['icon']; ?>"></i>
                        <span><?php echo $item['label']; ?></span>
                    </a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
    <div class="sidebar-user">
        <div class="avatar"><?php echo strtoupper(substr(getUserName(),0,1)); ?></div>
        <div class="user-info">
            <div class="name"><?php echo htmlspecialchars(getUserName()); ?></div>
            <div class="role"><?php echo $roleLabel; ?></div>
        </div>
        <a href="../logout.php" class="btn-logout" title="Keluar"><i class="fas fa-sign-out-alt"></i></a>
    </div>
</aside>
<main class="main-content">
    <div class="top-bar">
        <div class="breadcrumb">
            <i class="fas fa-home"></i>
            <span>/</span>
            <span class="current"><?php echo $pageTitle ?? 'Dashboard'; ?></span>
        </div>
        <div class="top-bar-right">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari data...">
            </div>
        </div>
    </div>
    <div class="content-area">
