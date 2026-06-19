<?php
require_once '../includes/auth.php'; requireRole('admin'); require_once '../includes/config.php';
$pageTitle = 'Kelola Pengumuman'; $success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $judul=trim($_POST['judul']); $isi=trim($_POST['isi']); $kat=$_POST['kategori'];
        $stmt=$conn->prepare("INSERT INTO pengumuman (judul,isi,kategori,user_id) VALUES (?,?,?,?)");
        $uid=getUserId(); $stmt->bind_param("sssi",$judul,$isi,$kat,$uid);
        if($stmt->execute()) $success='Pengumuman berhasil ditambahkan!'; else $error='Gagal.';
    } elseif ($action === 'edit') {
        $id=(int)$_POST['id_pengumuman']; $judul=trim($_POST['judul']); $isi=trim($_POST['isi']); $kat=$_POST['kategori']; $active=(int)$_POST['is_active'];
        $stmt=$conn->prepare("UPDATE pengumuman SET judul=?,isi=?,kategori=?,is_active=? WHERE id_pengumuman=?");
        $stmt->bind_param("sssii",$judul,$isi,$kat,$active,$id);
        if($stmt->execute()) $success='Pengumuman diperbarui!'; else $error='Gagal.';
    }
}
if(isset($_GET['delete'])){$conn->query("DELETE FROM pengumuman WHERE id_pengumuman=".(int)$_GET['delete']);$success='Dihapus!';}
$data=$conn->query("SELECT p.*,u.nama_lengkap FROM pengumuman p JOIN users u ON p.user_id=u.id ORDER BY p.created_at DESC");
$editData=null; if(isset($_GET['edit'])) $editData=$conn->query("SELECT * FROM pengumuman WHERE id_pengumuman=".(int)$_GET['edit'])->fetch_assoc();
include '../includes/header.php'; include '../includes/sidebar.php';
?>
<div class="page-header"><h2>Kelola Pengumuman</h2><p>Buat dan kelola pengumuman untuk civitas akademika</p></div>
<?php if($success):?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success;?></div><?php endif;?>
<?php if($error):?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error;?></div><?php endif;?>
<div class="card form-card"><div class="card-header"><h3><i class="fas fa-<?php echo $editData?'edit':'plus-circle';?>"></i> <?php echo $editData?'Edit':'Tambah';?> Pengumuman</h3></div><div class="card-body">
<form method="POST"><input type="hidden" name="action" value="<?php echo $editData?'edit':'add';?>">
<?php if($editData):?><input type="hidden" name="id_pengumuman" value="<?php echo $editData['id_pengumuman'];?>"><?php endif;?>
<div class="form-row"><div class="form-group"><label>Judul *</label><input type="text" name="judul" value="<?php echo htmlspecialchars($editData['judul']??'');?>" required></div>
<div class="form-group"><label>Kategori</label><select name="kategori"><option value="Umum" <?php if(($editData['kategori']??'')==='Umum')echo'selected';?>>Umum</option><option value="Akademik" <?php if(($editData['kategori']??'')==='Akademik')echo'selected';?>>Akademik</option><option value="Jadwal" <?php if(($editData['kategori']??'')==='Jadwal')echo'selected';?>>Jadwal</option><option value="Penting" <?php if(($editData['kategori']??'')==='Penting')echo'selected';?>>Penting</option></select></div>
<?php if($editData):?><div class="form-group"><label>Status</label><select name="is_active"><option value="1" <?php if($editData['is_active'])echo'selected';?>>Aktif</option><option value="0" <?php if(!$editData['is_active'])echo'selected';?>>Nonaktif</option></select></div><?php endif;?>
</div><div class="form-group" style="margin-top:16px;"><label>Isi Pengumuman *</label><textarea name="isi" required><?php echo htmlspecialchars($editData['isi']??'');?></textarea></div>
<div style="margin-top:20px;display:flex;gap:10px;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button><?php if($editData):?><a href="pengumuman.php" class="btn btn-outline">Batal</a><?php endif;?></div></form></div></div>
<div class="card"><div class="card-header"><h3><i class="fas fa-list"></i> Daftar Pengumuman</h3></div><div class="card-body"><div class="table-responsive">
<table><thead><tr><th>No</th><th>Judul</th><th>Kategori</th><th>Dibuat Oleh</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
<tbody><?php $no=1;while($row=$data->fetch_assoc()):?><tr><td><?php echo $no++;?></td><td><strong><?php echo htmlspecialchars($row['judul']);?></strong></td><td><span class="badge badge-<?php echo $row['kategori']==='Penting'?'red':'blue';?>"><?php echo $row['kategori'];?></span></td><td><?php echo htmlspecialchars($row['nama_lengkap']);?></td><td style="font-size:12px;"><?php echo date('d M Y',strtotime($row['created_at']));?></td><td><span class="badge badge-<?php echo $row['is_active']?'green':'red';?>"><?php echo $row['is_active']?'Aktif':'Nonaktif';?></span></td>
<td class="actions"><a href="?edit=<?php echo $row['id_pengumuman'];?>" class="btn-icon edit"><i class="fas fa-pen"></i></a><button onclick="confirmDelete('?delete=<?php echo $row['id_pengumuman'];?>')" class="btn-icon delete"><i class="fas fa-trash"></i></button></td></tr><?php endwhile;?></tbody></table></div></div></div>
<?php include '../includes/close_layout.php'; include '../includes/footer.php'; ?>
