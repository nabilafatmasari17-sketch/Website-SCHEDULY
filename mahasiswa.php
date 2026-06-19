<?php
require_once '../includes/auth.php';
requireRole('admin');
require_once '../includes/config.php';
$pageTitle = 'Kelola Mahasiswa';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $npm = trim($_POST['npm']); $nama = trim($_POST['nama_mahasiswa']); $email = trim($_POST['email'] ?? '');
        $telp = trim($_POST['no_telp'] ?? ''); $kelas = trim($_POST['kelas']); $semester = trim($_POST['semester']);
        $createUser = isset($_POST['create_user']);
        $conn->begin_transaction();
        try {
            $userId = null;
            if ($createUser) {
                $pass = password_hash('password', PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, email, role) VALUES (?, ?, ?, ?, 'mahasiswa')");
                $stmt->bind_param("ssss", $npm, $pass, $nama, $email);
                $stmt->execute(); $userId = $conn->insert_id; $stmt->close();
            }
            $stmt = $conn->prepare("INSERT INTO mahasiswa (user_id, npm, nama_mahasiswa, email, no_telp, kelas, semester, id_prodi) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
            $stmt->bind_param("issssss", $userId, $npm, $nama, $email, $telp, $kelas, $semester);
            $stmt->execute(); $stmt->close();
            $conn->commit();
            $success = 'Mahasiswa berhasil ditambahkan!';
            logActivity($conn, getUserId(), 'tambah_mhs', "Menambahkan mahasiswa: $nama");
        } catch (Exception $e) {
            $conn->rollback(); $error = 'Gagal: ' . $e->getMessage();
        }
    } elseif ($action === 'edit') {
        $id = (int)$_POST['id_mahasiswa']; $npm = trim($_POST['npm']); $nama = trim($_POST['nama_mahasiswa']);
        $email = trim($_POST['email'] ?? ''); $telp = trim($_POST['no_telp'] ?? '');
        $kelas = trim($_POST['kelas']); $semester = trim($_POST['semester']); $status = $_POST['status'] ?? 'Aktif';
        $stmt = $conn->prepare("UPDATE mahasiswa SET npm=?, nama_mahasiswa=?, email=?, no_telp=?, kelas=?, semester=?, status=? WHERE id_mahasiswa=?");
        $stmt->bind_param("sssssssi", $npm, $nama, $email, $telp, $kelas, $semester, $status, $id);
        if ($stmt->execute()) { $success = 'Data berhasil diperbarui!'; } else $error = 'Gagal.';
        $stmt->close();
    }
}
if (isset($_GET['delete'])) { $conn->query("DELETE FROM mahasiswa WHERE id_mahasiswa=".(int)$_GET['delete']); $success = 'Data dihapus!'; }

$data = $conn->query("SELECT m.*, u.username FROM mahasiswa m LEFT JOIN users u ON m.user_id=u.id ORDER BY m.npm");
$editData = null;
if (isset($_GET['edit'])) $editData = $conn->query("SELECT * FROM mahasiswa WHERE id_mahasiswa=".(int)$_GET['edit'])->fetch_assoc();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="page-header"><h2>Kelola Mahasiswa</h2><p>Manajemen data mahasiswa</p></div>
<?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div><?php endif; ?>

<div class="card form-card">
    <div class="card-header"><h3><i class="fas fa-<?php echo $editData?'edit':'plus-circle'; ?>"></i> <?php echo $editData?'Edit Mahasiswa':'Tambah Mahasiswa Baru'; ?></h3></div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="<?php echo $editData?'edit':'add'; ?>">
            <?php if ($editData): ?><input type="hidden" name="id_mahasiswa" value="<?php echo $editData['id_mahasiswa']; ?>"><?php endif; ?>
            <div class="form-row">
                <div class="form-group"><label>NPM *</label><input type="text" name="npm" value="<?php echo htmlspecialchars($editData['npm']??''); ?>" required></div>
                <div class="form-group"><label>Nama Lengkap *</label><input type="text" name="nama_mahasiswa" value="<?php echo htmlspecialchars($editData['nama_mahasiswa']??''); ?>" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo htmlspecialchars($editData['email']??''); ?>"></div>
            </div>
            <div class="form-row" style="margin-top:16px;">
                <div class="form-group"><label>No. Telepon</label><input type="text" name="no_telp" value="<?php echo htmlspecialchars($editData['no_telp']??''); ?>"></div>
                <div class="form-group"><label>Kelas *</label><input type="text" name="kelas" value="<?php echo htmlspecialchars($editData['kelas']??''); ?>" required placeholder="PTI 24 A"></div>
                <div class="form-group"><label>Semester *</label><input type="text" name="semester" value="<?php echo htmlspecialchars($editData['semester']??''); ?>" required></div>
            </div>
            <?php if ($editData): ?>
            <div class="form-row" style="margin-top:16px;">
                <div class="form-group"><label>Status</label><select name="status">
                    <option value="Aktif" <?php if(($editData['status']??'')==='Aktif')echo'selected';?>>Aktif</option>
                    <option value="Nonaktif" <?php if(($editData['status']??'')==='Nonaktif')echo'selected';?>>Nonaktif</option>
                    <option value="Cuti" <?php if(($editData['status']??'')==='Cuti')echo'selected';?>>Cuti</option>
                    <option value="Lulus" <?php if(($editData['status']??'')==='Lulus')echo'selected';?>>Lulus</option>
                </select></div>
            </div>
            <?php else: ?>
            <div style="margin-top:16px;"><label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;"><input type="checkbox" name="create_user" value="1" checked style="width:auto;"> Buat akun login (password: password)</label></div>
            <?php endif; ?>
            <div style="margin-top:20px;display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <?php if ($editData): ?><a href="mahasiswa.php" class="btn btn-outline">Batal</a><?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-list"></i> Daftar Mahasiswa</h3><span class="badge badge-gold"><?php echo $data->num_rows; ?> mahasiswa</span></div>
    <div class="card-body"><div class="table-responsive">
        <table><thead><tr><th>No</th><th>NPM</th><th>Nama</th><th>Kelas</th><th>Semester</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody><?php $no=1; while($row=$data->fetch_assoc()): ?>
            <tr><td><?php echo $no++;?></td>
            <td><span class="badge badge-purple"><?php echo htmlspecialchars($row['npm']);?></span></td>
            <td><strong><?php echo htmlspecialchars($row['nama_mahasiswa']);?></strong></td>
            <td><?php echo htmlspecialchars($row['kelas']);?></td>
            <td><span class="badge badge-gold"><?php echo $row['semester'];?></span></td>
            <td><span class="badge badge-<?php echo $row['status']==='Aktif'?'green':'red';?>"><?php echo $row['status'];?></span></td>
            <td class="actions"><a href="?edit=<?php echo $row['id_mahasiswa'];?>" class="btn-icon edit"><i class="fas fa-pen"></i></a><button onclick="confirmDelete('?delete=<?php echo $row['id_mahasiswa'];?>')" class="btn-icon delete"><i class="fas fa-trash"></i></button></td></tr>
        <?php endwhile;?></tbody></table>
    </div></div>
</div>

<?php include '../includes/close_layout.php'; include '../includes/footer.php'; ?>
