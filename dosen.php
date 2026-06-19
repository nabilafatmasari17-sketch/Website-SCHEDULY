<?php
require_once '../includes/auth.php';
requireRole('admin');
require_once '../includes/config.php';
$pageTitle = 'Kelola Dosen';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $nip = trim($_POST['nip']); $nama = trim($_POST['nama_dosen']); $email = trim($_POST['email']);
        $telp = trim($_POST['no_telp'] ?? ''); $keahlian = trim($_POST['bidang_keahlian'] ?? '');
        $createUser = isset($_POST['create_user']);
        
        $conn->begin_transaction();
        try {
            $userId = null;
            if ($createUser) {
                $pass = password_hash('password', PASSWORD_DEFAULT);
                $uname = strtolower(str_replace(' ', '', substr($nama, 0, 20)));
                $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, email, role) VALUES (?, ?, ?, ?, 'dosen')");
                $stmt->bind_param("ssss", $nip, $pass, $nama, $email);
                $stmt->execute();
                $userId = $conn->insert_id;
                $stmt->close();
            }
            $stmt = $conn->prepare("INSERT INTO dosen (user_id, nip, nama_dosen, email, no_telp, bidang_keahlian, id_prodi) VALUES (?, ?, ?, ?, ?, ?, 1)");
            $stmt->bind_param("isssss", $userId, $nip, $nama, $email, $telp, $keahlian);
            $stmt->execute(); $stmt->close();
            $conn->commit();
            $success = 'Dosen berhasil ditambahkan!';
            logActivity($conn, getUserId(), 'tambah_dosen', "Menambahkan dosen: $nama");
        } catch (Exception $e) {
            $conn->rollback();
            $error = 'Gagal: ' . $e->getMessage();
        }
    } elseif ($action === 'edit') {
        $id = (int)$_POST['id_dosen']; $nip = trim($_POST['nip']); $nama = trim($_POST['nama_dosen']);
        $email = trim($_POST['email']); $telp = trim($_POST['no_telp'] ?? '');
        $keahlian = trim($_POST['bidang_keahlian'] ?? ''); $status = $_POST['status'] ?? 'Aktif';
        $stmt = $conn->prepare("UPDATE dosen SET nip=?, nama_dosen=?, email=?, no_telp=?, bidang_keahlian=?, status=? WHERE id_dosen=?");
        $stmt->bind_param("ssssssi", $nip, $nama, $email, $telp, $keahlian, $status, $id);
        if ($stmt->execute()) { $success = 'Data berhasil diperbarui!'; logActivity($conn, getUserId(), 'edit_dosen', "Mengubah data dosen: $nama"); }
        else $error = 'Gagal memperbarui.';
        $stmt->close();
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $nama = $conn->query("SELECT nama_dosen FROM dosen WHERE id_dosen=$id")->fetch_assoc()['nama_dosen'] ?? '';
    $conn->query("DELETE FROM dosen WHERE id_dosen=$id");
    $success = 'Data dihapus!';
    logActivity($conn, getUserId(), 'hapus_dosen', "Menghapus dosen: $nama");
}

$data = $conn->query("SELECT d.*, u.username, u.is_active as user_active FROM dosen d LEFT JOIN users u ON d.user_id=u.id ORDER BY d.nama_dosen");
$editData = null;
if (isset($_GET['edit'])) $editData = $conn->query("SELECT * FROM dosen WHERE id_dosen=".(int)$_GET['edit'])->fetch_assoc();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="page-header"><h2>Kelola Dosen</h2><p>Manajemen data dosen pengajar</p></div>

<?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div><?php endif; ?>

<div class="card form-card">
    <div class="card-header"><h3><i class="fas fa-<?php echo $editData ? 'edit' : 'plus-circle'; ?>"></i> <?php echo $editData ? 'Edit Data Dosen' : 'Tambah Dosen Baru'; ?></h3></div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="<?php echo $editData ? 'edit' : 'add'; ?>">
            <?php if ($editData): ?><input type="hidden" name="id_dosen" value="<?php echo $editData['id_dosen']; ?>"><?php endif; ?>
            <div class="form-row">
                <div class="form-group"><label>NIP <span style="color:var(--danger);">*</span></label><input type="text" name="nip" value="<?php echo htmlspecialchars($editData['nip'] ?? ''); ?>" required placeholder="Masukkan NIP"></div>
                <div class="form-group"><label>Nama Lengkap <span style="color:var(--danger);">*</span></label><input type="text" name="nama_dosen" value="<?php echo htmlspecialchars($editData['nama_dosen'] ?? ''); ?>" required placeholder="Nama lengkap dosen"></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo htmlspecialchars($editData['email'] ?? ''); ?>" placeholder="email@unila.ac.id"></div>
            </div>
            <div class="form-row" style="margin-top:16px;">
                <div class="form-group"><label>No. Telepon</label><input type="text" name="no_telp" value="<?php echo htmlspecialchars($editData['no_telp'] ?? ''); ?>" placeholder="08xxxxxxxxxx"></div>
                <div class="form-group"><label>Bidang Keahlian</label><input type="text" name="bidang_keahlian" value="<?php echo htmlspecialchars($editData['bidang_keahlian'] ?? ''); ?>" placeholder="Contoh: Basis Data, AI"></div>
                <?php if ($editData): ?>
                <div class="form-group"><label>Status</label><select name="status">
                    <option value="Aktif" <?php if(($editData['status']??'')==='Aktif') echo 'selected'; ?>>Aktif</option>
                    <option value="Nonaktif" <?php if(($editData['status']??'')==='Nonaktif') echo 'selected'; ?>>Nonaktif</option>
                    <option value="Cuti" <?php if(($editData['status']??'')==='Cuti') echo 'selected'; ?>>Cuti</option>
                </select></div>
                <?php else: ?>
                <div class="form-group" style="display:flex;align-items:flex-end;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;"><input type="checkbox" name="create_user" value="1" checked style="width:auto;"> Buat akun login (password: password)</label>
                </div>
                <?php endif; ?>
            </div>
            <div style="margin-top:20px;display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <?php if ($editData): ?><a href="dosen.php" class="btn btn-outline">Batal</a><?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-list"></i> Daftar Dosen</h3><span class="badge badge-purple"><?php echo $data->num_rows; ?> dosen</span></div>
    <div class="card-body"><div class="table-responsive">
        <table>
            <thead><tr><th>No</th><th>NIP</th><th>Nama Dosen</th><th>Email</th><th>Keahlian</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $no=1; while($row=$data->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><span class="badge badge-purple"><?php echo htmlspecialchars($row['nip']); ?></span></td>
                    <td><strong><?php echo htmlspecialchars($row['nama_dosen']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['email'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($row['bidang_keahlian'] ?? '-'); ?></td>
                    <td><span class="badge badge-<?php echo $row['status']==='Aktif'?'green':($row['status']==='Cuti'?'gold':'red'); ?>"><?php echo $row['status']; ?></span></td>
                    <td class="actions">
                        <a href="?edit=<?php echo $row['id_dosen']; ?>" class="btn-icon edit" title="Edit"><i class="fas fa-pen"></i></a>
                        <button onclick="confirmDelete('?delete=<?php echo $row['id_dosen']; ?>')" class="btn-icon delete" title="Hapus"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div></div>
</div>

<?php include '../includes/close_layout.php'; include '../includes/footer.php'; ?>
