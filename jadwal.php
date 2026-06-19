<?php
require_once '../includes/auth.php'; requireRole('mahasiswa'); require_once '../includes/config.php';
$pageTitle='Jadwal Kuliah';
$userId=getUserId();
$mhsData=$conn->query("SELECT * FROM mahasiswa WHERE user_id=$userId")->fetch_assoc();
$kelas=trim($mhsData['kelas']??'');
$semester=trim($mhsData['semester']??'');
$ke=$conn->real_escape_string($kelas);

// Cari jadwal berdasarkan KELAS mahasiswa (semester otomatis ikut kelas)
$filterHari=$_GET['hari']??'';
$where="REPLACE(UPPER(j.kelas),' ','')=REPLACE(UPPER('$ke'),' ','') AND (j.status='Aktif' OR j.status IS NULL)";
if($filterHari) $where.=" AND j.hari='".$conn->real_escape_string($filterHari)."'";

$data=$conn->query("SELECT j.*,d.nama_dosen,m.nama_matkul,m.kode_matkul,m.sks,r.nama_ruang FROM jadwal j JOIN dosen d ON j.id_dosen=d.id_dosen JOIN mata_kuliah m ON j.id_matkul=m.id_matkul JOIN ruang r ON j.id_ruang=r.id_ruang WHERE $where ORDER BY j.semester, FIELD(j.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'),j.jam_mulai");

// Group per semester
$grouped = [];
while ($row = $data->fetch_assoc()) {
    $grouped['Semester '.$row['semester']][] = $row;
}

include '../includes/header.php'; include '../includes/sidebar.php';
?>
<div class="page-header">
    <h2>Jadwal Kuliah</h2>
    <p>Kelas: <strong><?php echo htmlspecialchars($kelas);?></strong> · Semester aktif: <strong><?php echo htmlspecialchars($semester);?></strong></p>
</div>

<div class="filter-bar">
    <form method="GET">
        <select name="hari"><option value="">Semua Hari</option>
        <?php foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h):?>
            <option value="<?php echo $h;?>" <?php if($filterHari==$h)echo'selected';?>><?php echo $h;?></option>
        <?php endforeach;?>
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
        <a href="jadwal.php" class="btn btn-outline btn-sm">Reset</a>
    </form>
</div>

<?php if (empty($grouped)): ?>
<div class="card"><div class="card-body"><div class="empty-state"><i class="fas fa-calendar-times"></i><h4>Belum ada jadwal untuk kelas Anda</h4><p>Hubungi admin jika ini terlihat keliru.</p></div></div></div>
<?php else: foreach ($grouped as $gName => $items): ?>
<div class="card" style="margin-top:18px;">
    <div class="card-header"><h3><i class="fas fa-layer-group"></i> <?php echo htmlspecialchars($gName);?></h3><span class="badge badge-purple"><?php echo count($items);?> jadwal</span></div>
    <div class="card-body"><div class="schedule-grid">
        <?php foreach ($items as $row): ?>
        <div class="schedule-card">
            <div class="sc-day"><?php echo $row['hari'];?></div>
            <div class="sc-time"><i class="fas fa-clock"></i> <?php echo formatTime($row['jam_mulai']).' - '.formatTime($row['jam_selesai']);?></div>
            <h4><?php echo htmlspecialchars($row['nama_matkul']);?></h4>
            <p style="color:var(--text-light);font-size:13px;"><?php echo htmlspecialchars($row['kode_matkul']);?> · <?php echo $row['sks'];?> SKS</p>
            <p><i class="fas fa-user"></i> <?php echo htmlspecialchars($row['nama_dosen']);?></p>
            <p><i class="fas fa-building"></i> <?php echo htmlspecialchars($row['nama_ruang']);?></p>
        </div>
        <?php endforeach; ?>
    </div></div>
</div>
<?php endforeach; endif; ?>

<?php include '../includes/close_layout.php'; include '../includes/footer.php'; ?>
