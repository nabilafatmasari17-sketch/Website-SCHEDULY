<?php
require_once '../includes/auth.php';
requireRole('admin');
require_once '../includes/config.php';
$pageTitle = 'Kelola Mata Kuliah';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $kode = trim($_POST['kode_matkul']); $nama = trim($_POST['nama_matkul']); $sks = (int)$_POST['sks'];
        $jenis = $_POST['jenis'] ?? 'Wajib'; $sem = trim($_POST['semester_matkul'] ?? '');
        $desc = trim($_POST['deskripsi'] ?? '');
        $stmt = $conn->prepare("INSERT INTO mata_kuliah (kode_matkul, nama_matkul, sks, jenis, semester_matkul, deskripsi, id_prodi) VALUES (?, ?, ?, ?, ?, ?, 1)");
        $stmt->bind_param("ssisss", $kode, $nama, $sks, $jenis, $sem, $desc);
        if ($stmt->execute()) $success = 'Mata kuliah berhasil ditambahkan!';
        else $error = 'Gagal: ' . $conn->error;
    } elseif ($action === 'edit') {
        $id = (int)$_POST['id_matkul']; $kode = trim($_POST['kode_matkul']); $nama = trim($_POST['nama_matkul']);
        $sks = (int)$_POST['sks']; $jenis = $_POST['jenis'] ?? 'Wajib'; $sem = trim($_POST['semester_matkul'] ?? '');
        $desc = trim($_POST['deskripsi'] ?? '');
        $stmt = $conn->prepare("UPDATE mata_kuliah SET kode_matkul=?, nama_matkul=?, sks=?, jenis=?, semester_matkul=?, deskripsi=? WHERE id_matkul=?");
        $stmt->bind_param("ssisssi", $kode, $nama, $sks, $jenis, $sem, $desc, $id);
        if ($stmt->execute()) $success = 'Data berhasil diperbarui!';
        else $error = 'Gagal.';
    }
}
if (isset($_GET['delete'])) { $conn->query("DELETE FROM mata_kuliah WHERE id_matkul=".(int)$_GET['delete']); $success = 'Data dihapus!'; }

$filterSem = $_GET['semester'] ?? '';
$where = "1=1";
if ($filterSem !== '') $where .= " AND semester_matkul='".$conn->real_escape_string($filterSem)."'";

$data = $conn->query("SELECT * FROM mata_kuliah WHERE $where ORDER BY semester_matkul, kode_matkul");
$semOptions = $conn->query("SELECT DISTINCT semester_matkul FROM mata_kuliah WHERE semester_matkul IS NOT NULL AND semester_matkul<>'' ORDER BY semester_matkul");

$grouped = [];
while ($row = $data->fetch_assoc()) {
    $key = $row['semester_matkul'] ? 'Semester '.$row['semester_matkul'] : 'Tanpa Semester';
    $grouped[$key][] = $row;
}

$editData = null;
if (isset($_GET['edit'])) $editData = $conn->query("SELECT * FROM mata_kuliah WHERE id_matkul=".(int)$_GET['edit'])->fetch_assoc();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="page-header"><h2>Kelola Mata Kuliah</h2><p>Mata kuliah dikelompokkan berdasarkan semester</p></div>
<?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div><?php endif; ?>

<div class="card form-card">
    <div class="card-header"><h3><i class="fas fa-<?php echo $editData?'edit':'plus-circle';?>"></i> <?php echo $editData?'Edit Mata Kuliah':'Tambah Mata Kuliah'; ?></h3></div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="<?php echo $editData?'edit':'add';?>">
            <?php if ($editData): ?><input type="hidden" name="id_matkul" value="<?php echo $editData['id_matkul'];?>"><?php endif;?>
            <div class="form-row">
                <div class="form-group"><label>Kode MK *</label><input type="text" name="kode_matkul" value="<?php echo htmlspecialchars($editData['kode_matkul']??'');?>" required></div>
                <div class="form-group"><label>Nama Mata Kuliah *</label><input type="text" name="nama_matkul" value="<?php echo htmlspecialchars($editData['nama_matkul']??'');?>" required></div>
                <div class="form-group"><label>SKS *</label><input type="number" name="sks" min="1" max="6" value="<?php echo htmlspecialchars($editData['sks']??'3');?>" required></div>
            </div>
            <div class="form-row" style="margin-top:16px;">
                <div class="form-group"><label>Jenis</label><select name="jenis">
                    <option value="Wajib" <?php if(($editData['jenis']??'')==='Wajib')echo'selected';?>>Wajib</option>
                    <option value="Pilihan" <?php if(($editData['jenis']??'')==='Pilihan')echo'selected';?>>Pilihan</option>
                </select></div>
                <div class="form-group"><label>Semester *</label><input type="text" name="semester_matkul" value="<?php echo htmlspecialchars($editData['semester_matkul']??'');?>" placeholder="Contoh: 2" required></div>
                <div class="form-group"><label>Deskripsi</label><input type="text" name="deskripsi" value="<?php echo htmlspecialchars($editData['deskripsi']??'');?>" placeholder="Deskripsi singkat"></div>
            </div>
            <div style="margin-top:20px;display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <?php if ($editData): ?><a href="matkul.php" class="btn btn-outline">Batal</a><?php endif;?>
            </div>
        </form>
    </div>
</div>

<div class="filter-bar">
    <form method="GET" style="display:flex;gap:10px;">
        <select name="semester"><option value="">Semua Semester</option>
            <?php while($s=$semOptions->fetch_assoc()):?><option value="<?php echo $s['semester_matkul'];?>" <?php if($filterSem===$s['semester_matkul'])echo'selected';?>>Semester <?php echo $s['semester_matkul'];?></option><?php endwhile;?>
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
        <a href="matkul.php" class="btn btn-outline btn-sm">Reset</a>
    </form>
</div>

<?php if (empty($grouped)): ?>
<div class="card"><div class="card-body"><div class="empty-state"><i class="fas fa-book"></i><p>Belum ada mata kuliah.</p></div></div></div>
<?php else: foreach ($grouped as $gName => $items): ?>
<div class="card" style="margin-top:18px;">
    <div class="card-header"><h3><i class="fas fa-layer-group"></i> <?php echo htmlspecialchars($gName);?></h3><span class="badge badge-green"><?php echo count($items);?> matkul</span></div>
    <div class="card-body"><div class="table-responsive">
        <table><thead><tr><th>No</th><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Jenis</th><th>Aksi</th></tr></thead>
        <tbody><?php $no=1; foreach($items as $row):?>
            <tr><td><?php echo $no++;?></td><td><span class="badge badge-purple"><?php echo htmlspecialchars($row['kode_matkul']);?></span></td><td><strong><?php echo htmlspecialchars($row['nama_matkul']);?></strong></td><td><span class="badge badge-gold"><?php echo $row['sks'];?></span></td><td><span class="badge badge-<?php echo $row['jenis']==='Wajib'?'blue':'green';?>"><?php echo $row['jenis'];?></span></td>
            <td class="actions"><a href="?edit=<?php echo $row['id_matkul'];?>" class="btn-icon edit"><i class="fas fa-pen"></i></a><button onclick="confirmDelete('?delete=<?php echo $row['id_matkul'];?>')" class="btn-icon delete"><i class="fas fa-trash"></i></button></td></tr>
        <?php endforeach;?></tbody></table>
    </div></div>
</div>
<?php endforeach; endif; ?>

<?php include '../includes/close_layout.php'; include '../includes/footer.php'; ?>
