<?php
require_once '../includes/auth.php'; requireRole('mahasiswa'); require_once '../includes/config.php';
$pageTitle='Profil Saya'; $success=$error='';
$userId=getUserId(); $mhsData=$conn->query("SELECT * FROM mahasiswa WHERE user_id=$userId")->fetch_assoc();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $newPass=$_POST['new_password']??''; $confirmPass=$_POST['confirm_password']??'';
    if(!empty($newPass)){
        if($newPass!==$confirmPass){$error='Password tidak cocok!';}
        elseif(strlen($newPass)<6){$error='Password minimal 6 karakter!';}
        else{$hash=password_hash($newPass,PASSWORD_DEFAULT);$conn->query("UPDATE users SET password='$hash' WHERE id=$userId");$success='Password berhasil diubah!';}
    }
}
include '../includes/header.php'; include '../includes/sidebar.php';
?>
<div class="page-header"><h2>Profil Saya</h2><p>Informasi akun Anda</p></div>
<?php if($success):?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success;?></div><?php endif;?>
<?php if($error):?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error;?></div><?php endif;?>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
<div class="card"><div class="card-header"><h3><i class="fas fa-user-circle"></i> Informasi Mahasiswa</h3></div><div class="card-body">
<div style="text-align:center;margin-bottom:24px;"><div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--primary-500),var(--primary-300));display:flex;align-items:center;justify-content:center;font-size:32px;color:#fff;font-weight:700;margin:0 auto 12px;"><?php echo strtoupper(substr(getUserName(),0,1));?></div><h3><?php echo htmlspecialchars(getUserName());?></h3><span class="badge badge-green">Mahasiswa</span></div>
<div style="display:flex;flex-direction:column;gap:12px;">
<div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--gray-100);"><span style="color:var(--text-light);font-size:13px;">NPM</span><strong><?php echo htmlspecialchars($mhsData['npm']??'-');?></strong></div>
<div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--gray-100);"><span style="color:var(--text-light);font-size:13px;">Email</span><strong><?php echo htmlspecialchars($mhsData['email']??'-');?></strong></div>
<div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--gray-100);"><span style="color:var(--text-light);font-size:13px;">Kelas</span><strong><?php echo htmlspecialchars($mhsData['kelas']??'-');?></strong></div>
<div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--gray-100);"><span style="color:var(--text-light);font-size:13px;">Semester</span><span class="badge badge-gold"><?php echo $mhsData['semester']??'-';?></span></div>
<div style="display:flex;justify-content:space-between;padding:10px 0;"><span style="color:var(--text-light);font-size:13px;">Status</span><span class="badge badge-<?php echo ($mhsData['status']??'')==='Aktif'?'green':'red';?>"><?php echo $mhsData['status']??'-';?></span></div>
</div></div></div>
<div class="card"><div class="card-header"><h3><i class="fas fa-key"></i> Ubah Password</h3></div><div class="card-body">
<form method="POST"><div class="form-group"><label>Password Baru</label><input type="password" name="new_password" required minlength="6" placeholder="Minimal 6 karakter"></div><div class="form-group"><label>Konfirmasi Password</label><input type="password" name="confirm_password" required placeholder="Ulangi password baru"></div><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Ubah Password</button></form></div></div>
</div>
<?php include '../includes/close_layout.php'; include '../includes/footer.php'; ?>
