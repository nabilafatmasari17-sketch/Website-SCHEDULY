<?php
require_once '../includes/auth.php';
requireRole('admin');
require_once '../includes/config.php';
$pageTitle = 'Kelola Users';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $username = trim($_POST['username']); $nama = trim($_POST['nama_lengkap']); $email = trim($_POST['email'] ?? '');
        $role = $_POST['role']; $password = password_hash($_POST['password'] ?? 'password', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, email, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $username, $password, $nama, $email, $role);
        if ($stmt->execute()) $success = 'User berhasil ditambahkan!';
        else $error = 'Gagal: Username mungkin sudah digunakan.';
    } elseif ($action === 'edit') {
        $id = (int)$_POST['id']; $nama = trim($_POST['nama_lengkap']); $email = trim($_POST['email'] ?? '');
        $role = $_POST['role']; $is_active = (int)$_POST['is_active'];
        $stmt = $conn->prepare("UPDATE users SET nama_lengkap=?, email=?, role=?, is_active=? WHERE id=?");
        $stmt->bind_param("sssii", $nama, $email, $role, $is_active, $id);
        if ($stmt->execute()) $success = 'Data user diperbarui!';
        else $error = 'Gagal.';
    } elseif ($action === 'reset_password') {
        $id = (int)$_POST['id'];
        $newPass = password_hash('password', PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password='$newPass' WHERE id=$id");
        $success = 'Password berhasil direset ke "password"!';
    }
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id !== getUserId()) { $conn->query("DELETE FROM users WHERE id=$id"); $success = 'User dihapus!'; }
    else $error = 'Tidak bisa menghapus akun sendiri!';
}

$data = $conn->query("SELECT * FROM users ORDER BY role, nama_lengkap");
$editData = null;
if (isset($_GET['edit'])) $editData = $conn->query("SELECT * FROM users WHERE id=".(int)$_GET['edit'])->fetch_assoc();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="page-header"><h2>Kelola Users</h2><p>Manajemen akun pengguna sistem</p></div>
<?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success;?></div><?php endif;?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error;?></div><?php endif;?>

<div class="card form-card">
    <div class="card-header"><h3><i class="fas fa-<?php echo $editData?'edit':'user-plus';?>"></i> <?php echo $editData?'Edit User':'Tambah User Baru';?></h3></div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="<?php echo $editData?'edit':'add';?>">
            <?php if ($editData): ?><input type="hidden" name="id" value="<?php echo $editData['id'];?>"><?php endif;?>
            <div class="form-row">
                <?php if (!$editData): ?>
                <div class="form-group"><label>Username *</label><input type="text" name="username" required></div>
                <div class="form-group"><label>Password *</label><input type="password" name="password" value="password" required></div>
                <?php endif;?>
                <div class="form-group"><label>Nama Lengkap *</label><input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($editData['nama_lengkap']??'');?>" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo htmlspecialchars($editData['email']??'');?>"></div>
                <div class="form-group"><label>Role *</label><select name="role" required>
                    <option value="admin" <?php if(($editData['role']??'')==='admin')echo'selected';?>>Admin</option>
                    <option value="dosen" <?php if(($editData['role']??'')==='dosen')echo'selected';?>>Dosen</option>
                    <option value="mahasiswa" <?php if(($editData['role']??'')==='mahasiswa')echo'selected';?>>Mahasiswa</option>
                </select></div>
                <?php if ($editData): ?>
                <div class="form-group"><label>Status</label><select name="is_active">
                    <option value="1" <?php if(($editData['is_active']??1)==1)echo'selected';?>>Aktif</option>
                    <option value="0" <?php if(($editData['is_active']??1)==0)echo'selected';?>>Nonaktif</option>
                </select></div>
                <?php endif;?>
            </div>
            <div style="margin-top:20px;display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <?php if ($editData): ?><a href="users.php" class="btn btn-outline">Batal</a><?php endif;?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-list"></i> Daftar Users</h3><span class="badge badge-purple"><?php echo $data->num_rows;?> users</span></div>
    <div class="card-body"><div class="table-responsive">
        <table><thead><tr><th>No</th><th>Username</th><th>Nama Lengkap</th><th>Email</th><th>Role</th><th>Status</th><th>Login Terakhir</th><th>Aksi</th></tr></thead>
        <tbody><?php $no=1;while($row=$data->fetch_assoc()):?>
            <tr><td><?php echo $no++;?></td><td><code style="background:var(--gray-100);padding:2px 8px;border-radius:4px;font-size:13px;"><?php echo htmlspecialchars($row['username']);?></code></td>
            <td><strong><?php echo htmlspecialchars($row['nama_lengkap']);?></strong></td>
            <td><?php echo htmlspecialchars($row['email']??'-');?></td>
            <td><?php echo getRoleBadge($row['role']);?></td>
            <td><span class="badge badge-<?php echo $row['is_active']?'green':'red';?>"><?php echo $row['is_active']?'Aktif':'Nonaktif';?></span></td>
            <td style="font-size:12px;"><?php echo $row['last_login']?date('d M Y H:i', strtotime($row['last_login'])):'-';?></td>
            <td class="actions">
                <a href="?edit=<?php echo $row['id'];?>" class="btn-icon edit" title="Edit"><i class="fas fa-pen"></i></a>
                <form method="POST" style="display:inline;" onsubmit="return confirm('Reset password ke \'password\'?')"><input type="hidden" name="action" value="reset_password"><input type="hidden" name="id" value="<?php echo $row['id'];?>"><button type="submit" class="btn-icon" style="color:var(--warning);" title="Reset Password"><i class="fas fa-key"></i></button></form>
                <?php if ($row['id'] != getUserId()): ?><button onclick="confirmDelete('?delete=<?php echo $row['id'];?>')" class="btn-icon delete" title="Hapus"><i class="fas fa-trash"></i></button><?php endif;?>
            </td></tr>
        <?php endwhile;?></tbody></table>
    </div></div>
</div>

<?php include '../includes/close_layout.php'; include '../includes/footer.php'; ?>
