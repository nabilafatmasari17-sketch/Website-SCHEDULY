<?php
require_once '../includes/auth.php';
requireRole('admin');
require_once '../includes/config.php';
$pageTitle = 'Kelola Ruang';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $kode = trim($_POST['kode_ruang']); $nama = trim($_POST['nama_ruang']); $kap = (int)$_POST['kapasitas'];
        $gedung = trim($_POST['gedung'] ?? ''); $lantai = (int)($_POST['lantai'] ?? 1); $fasilitas = trim($_POST['fasilitas'] ?? '');
        $stmt = $conn->prepare("INSERT INTO ruang (kode_ruang, nama_ruang, kapasitas, gedung, lantai, fasilitas) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisis", $kode, $nama, $kap, $gedung, $lantai, $fasilitas);
        if ($stmt->execute()) $success = 'Ruang berhasil ditambahkan!';
        else $error = 'Gagal: ' . $conn->error;
    } elseif ($action === 'edit') {
        $id = (int)$_POST['id_ruang']; $kode = trim($_POST['kode_ruang']); $nama = trim($_POST['nama_ruang']);
        $kap = (int)$_POST['kapasitas']; $gedung = trim($_POST['gedung'] ?? ''); $lantai = (int)($_POST['lantai'] ?? 1);
        $fasilitas = trim($_POST['fasilitas'] ?? ''); $status = $_POST['status'] ?? 'Tersedia';
        $stmt = $conn->prepare("UPDATE ruang SET kode_ruang=?, nama_ruang=?, kapasitas=?, gedung=?, lantai=?, fasilitas=?, status=? WHERE id_ruang=?");
        $stmt->bind_param("ssisissi", $kode, $nama, $kap, $gedung, $lantai, $fasilitas, $status, $id);
        if ($stmt->execute()) $success = 'Data berhasil diperbarui!';
        else $error = 'Gagal.';
    }
}
if (isset($_GET['delete'])) { $conn->query("DELETE FROM ruang WHERE id_ruang=".(int)$_GET['delete']); $success = 'Data dihapus!'; }

$data = $conn->query("SELECT * FROM ruang ORDER BY kode_ruang");
$editData = null;
if (isset($_GET['edit'])) $editData = $conn->query("SELECT * FROM ruang WHERE id_ruang=".(int)$_GET['edit'])->fetch_assoc();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="page-header"><h2>Kelola Ruang Kelas</h2><p>Manajemen data ruang dan laboratorium</p></div>
<?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div><?php endif; ?>

<div class="card form-card">
    <div class="card-header"><h3><i class="fas fa-<?php echo $editData?'edit':'plus-circle';?>"></i> <?php echo $editData?'Edit Ruang':'Tambah Ruang Baru'; ?></h3></div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="<?php echo $editData?'edit':'add';?>">
            <?php if ($editData): ?><input type="hidden" name="id_ruang" value="<?php echo $editData['id_ruang'];?>"><?php endif;?>
            <div class="form-row">
                <div class="form-group"><label>Kode Ruang *</label><input type="text" name="kode_ruang" value="<?php echo htmlspecialchars($editData['kode_ruang']??'');?>" required></div>
                <div class="form-group"><label>Nama Ruang *</label><input type="text" name="nama_ruang" value="<?php echo htmlspecialchars($editData['nama_ruang']??'');?>" required></div>
                <div class="form-group"><label>Kapasitas *</label><input type="number" name="kapasitas" min="1" value="<?php echo htmlspecialchars($editData['kapasitas']??'30');?>" required></div>
            </div>
            <div class="form-row" style="margin-top:16px;">
                <div class="form-group"><label>Gedung</label><input type="text" name="gedung" value="<?php echo htmlspecialchars($editData['gedung']??'');?>"></div>
                <div class="form-group"><label>Lantai</label><input type="number" name="lantai" min="1" value="<?php echo htmlspecialchars($editData['lantai']??'1');?>"></div>
                <div class="form-group"><label>Fasilitas</label><input type="text" name="fasilitas" value="<?php echo htmlspecialchars($editData['fasilitas']??'');?>" placeholder="AC, Proyektor, dll"></div>
            </div>
            <?php if ($editData): ?>
            <div class="form-row" style="margin-top:16px;">
                <div class="form-group"><label>Status</label><select name="status">
                    <option value="Tersedia" <?php if(($editData['status']??'')==='Tersedia')echo'selected';?>>Tersedia</option>
                    <option value="Tidak Tersedia" <?php if(($editData['status']??'')==='Tidak Tersedia')echo'selected';?>>Tidak Tersedia</option>
                    <option value="Maintenance" <?php if(($editData['status']??'')==='Maintenance')echo'selected';?>>Maintenance</option>
                </select></div>
            </div>
            <?php endif;?>
            <div style="margin-top:20px;display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <?php if ($editData): ?><a href="ruang.php" class="btn btn-outline">Batal</a><?php endif;?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-list"></i> Daftar Ruang</h3><span class="badge badge-blue"><?php echo $data->num_rows;?> ruang</span></div>
    <div class="card-body"><div class="table-responsive">
        <table><thead><tr><th>No</th><th>Kode</th><th>Nama Ruang</th><th>Gedung</th><th>Kapasitas</th><th>Fasilitas</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody><?php $no=1;while($row=$data->fetch_assoc()):?>
            <tr><td><?php echo $no++;?></td><td><span class="badge badge-purple"><?php echo htmlspecialchars($row['kode_ruang']);?></span></td><td><strong><?php echo htmlspecialchars($row['nama_ruang']);?></strong></td><td><?php echo htmlspecialchars($row['gedung']??'-');?></td><td><?php echo $row['kapasitas'];?> orang</td><td style="max-width:200px;font-size:12px;"><?php echo htmlspecialchars($row['fasilitas']??'-');?></td>
            <td><span class="badge badge-<?php echo $row['status']==='Tersedia'?'green':($row['status']==='Maintenance'?'gold':'red');?>"><?php echo $row['status'];?></span></td>
            <td class="actions"><a href="?edit=<?php echo $row['id_ruang'];?>" class="btn-icon edit"><i class="fas fa-pen"></i></a><button onclick="confirmDelete('?delete=<?php echo $row['id_ruang'];?>')" class="btn-icon delete"><i class="fas fa-trash"></i></button></td></tr>
        <?php endwhile;?></tbody></table>
    </div></div>
</div>

<?php include '../includes/close_layout.php'; include '../includes/footer.php'; ?>
