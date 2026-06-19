<?php
require_once '../includes/auth.php'; requireRole('mahasiswa'); require_once '../includes/config.php';
$pageTitle='Dashboard Mahasiswa';
$userId=getUserId(); $mhsData=$conn->query("SELECT * FROM mahasiswa WHERE user_id=$userId")->fetch_assoc();
$kelas=$mhsData['kelas']??''; $semester=$mhsData['semester']??'';
$days=['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
$today=$days[date('l')];
$ke=$conn->real_escape_string($kelas); $se=$conn->real_escape_string($semester);
$todaySchedule=$conn->query("SELECT j.*,d.nama_dosen,m.nama_matkul,m.sks,r.nama_ruang FROM jadwal j JOIN dosen d ON j.id_dosen=d.id_dosen JOIN mata_kuliah m ON j.id_matkul=m.id_matkul JOIN ruang r ON j.id_ruang=r.id_ruang WHERE REPLACE(UPPER(j.kelas),' ','')=REPLACE(UPPER('$ke'),' ','') AND j.hari='$today' AND (j.status='Aktif' OR j.status IS NULL) ORDER BY j.jam_mulai");
$totalMK=$conn->query("SELECT COUNT(*) as c FROM jadwal WHERE REPLACE(UPPER(kelas),' ','')=REPLACE(UPPER('$ke'),' ','') AND (status='Aktif' OR status IS NULL)")->fetch_assoc()['c'];
$announcements=$conn->query("SELECT * FROM pengumuman WHERE is_active=1 ORDER BY created_at DESC LIMIT 3");

// Store schedule data for marquee
$scheduleItems = [];
if ($todaySchedule->num_rows > 0) {
    while ($row = $todaySchedule->fetch_assoc()) {
        $scheduleItems[] = $row;
    }
}

include '../includes/header.php'; include '../includes/sidebar.php';
?>

<!-- Animated Schedule Marquee Box -->
<div class="schedule-marquee-container">
    <div class="schedule-marquee-header">
        <i class="fas fa-bolt"></i> Jadwal Hari Ini — <?php echo $today; ?>
        <div class="live-dot"></div>
    </div>
    <?php if (count($scheduleItems) > 0): ?>
    <div class="schedule-marquee-track">
        <?php foreach ($scheduleItems as $item): ?>
        <div class="marquee-item">
            <div class="m-time"><i class="fas fa-clock"></i> <?php echo formatTime($item['jam_mulai']).' - '.formatTime($item['jam_selesai']); ?></div>
            <div class="m-course"><?php echo htmlspecialchars($item['nama_matkul']); ?></div>
            <div class="m-detail"><i class="fas fa-user"></i> <?php echo htmlspecialchars($item['nama_dosen']); ?> · <i class="fas fa-building"></i> <?php echo htmlspecialchars($item['nama_ruang']); ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="marquee-empty">
        <i class="fas fa-coffee"></i>
        Tidak ada jadwal hari ini. Selamat beristirahat! 🎉
    </div>
    <?php endif; ?>
</div>

<div class="page-header"><h2><?php echo getGreeting();?>, <?php echo htmlspecialchars(getUserName());?> 👋</h2><p>Kelas: <?php echo htmlspecialchars($kelas);?> · Semester: <?php echo htmlspecialchars($semester);?></p></div>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-icon purple"><i class="fas fa-book-open"></i></div><div class="stat-info"><div class="stat-value"><?php echo $totalMK;?></div><div class="stat-label">Mata Kuliah Semester Ini</div></div></div>
    <div class="stat-card"><div class="stat-icon gold"><i class="fas fa-calendar-day"></i></div><div class="stat-info"><div class="stat-value"><?php echo count($scheduleItems);?></div><div class="stat-label">Jadwal Hari Ini</div></div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-clock"></i> Detail Jadwal Hari Ini (<?php echo $today;?>)</h3></div>
        <div class="card-body">
            <?php if(count($scheduleItems) > 0):?>
            <div class="today-schedule">
                <?php foreach($scheduleItems as $row):?>
                <div class="today-item">
                    <div class="time-badge"><?php echo formatTime($row['jam_mulai']).' - '.formatTime($row['jam_selesai']);?></div>
                    <div class="course-info">
                        <h4><?php echo htmlspecialchars($row['nama_matkul']);?></h4>
                        <p><i class="fas fa-user"></i> <?php echo htmlspecialchars($row['nama_dosen']);?> · <i class="fas fa-building"></i> <?php echo htmlspecialchars($row['nama_ruang']);?></p>
                    </div>
                </div>
                <?php endforeach;?>
            </div>
            <?php else:?>
            <div class="empty-state"><i class="fas fa-coffee"></i><h4>Tidak ada jadwal hari ini</h4><p>Nikmati waktu luang Anda!</p></div>
            <?php endif;?>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-bullhorn"></i> Pengumuman</h3></div>
        <div class="card-body">
            <?php if($announcements->num_rows>0):?>
            <div class="announcement-list">
                <?php while($ann=$announcements->fetch_assoc()):?>
                <div class="announcement-item">
                    <div class="ann-header">
                        <h4><?php echo htmlspecialchars($ann['judul']);?></h4>
                        <span class="badge badge-blue"><?php echo $ann['kategori'];?></span>
                    </div>
                    <p><?php echo htmlspecialchars(substr($ann['isi'],0,100));?>...</p>
                    <span class="ann-date"><i class="fas fa-clock"></i> <?php echo date('d M Y', strtotime($ann['created_at'])); ?></span>
                </div>
                <?php endwhile;?>
            </div>
            <?php else:?>
            <div class="empty-state"><i class="fas fa-bell-slash"></i><p>Belum ada pengumuman</p></div>
            <?php endif;?>
        </div>
    </div>
</div>
<?php include '../includes/close_layout.php'; include '../includes/footer.php'; ?>
