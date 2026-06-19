<?php
session_start();
require_once 'includes/config.php';

if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    header("Location: $role/dashboard.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? '';

    // Role-specific fields
    $npm = trim($_POST['npm'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $semester = trim($_POST['semester'] ?? '');
    $nip = trim($_POST['nip'] ?? '');
    $bidang = trim($_POST['bidang_keahlian'] ?? '');
    $no_telp = trim($_POST['no_telp'] ?? '');

    // Validation
    if (empty($nama) || empty($username) || empty($password) || empty($role)) {
        $error = 'Semua field wajib harus diisi!';
    } elseif (!in_array($role, ['dosen', 'mahasiswa'])) {
        $error = 'Role tidak valid! Pilih Dosen atau Mahasiswa.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok!';
    } elseif ($role === 'mahasiswa' && (empty($npm) || empty($kelas) || empty($semester))) {
        $error = 'NPM, Kelas, dan Semester wajib diisi untuk Mahasiswa!';
    } elseif ($role === 'dosen' && empty($nip)) {
        $error = 'NIP wajib diisi untuk Dosen!';
    } else {
        // Check duplicate username
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Username sudah digunakan!';
        }
        $stmt->close();

        // Check duplicate NPM/NIP
        if (!$error && $role === 'mahasiswa') {
            $stmt = $conn->prepare("SELECT id_mahasiswa FROM mahasiswa WHERE npm = ?");
            $stmt->bind_param("s", $npm);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) { $error = 'NPM sudah terdaftar!'; }
            $stmt->close();
        }
        if (!$error && $role === 'dosen') {
            $stmt = $conn->prepare("SELECT id_dosen FROM dosen WHERE nip = ?");
            $stmt->bind_param("s", $nip);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) { $error = 'NIP sudah terdaftar!'; }
            $stmt->close();
        }

        if (!$error) {
            $conn->begin_transaction();
            try {
                // Create user
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, email, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $username, $hash, $nama, $email, $role);
                $stmt->execute();
                $userId = $conn->insert_id;
                $stmt->close();

                // Create role-specific record
                if ($role === 'mahasiswa') {
                    $stmt = $conn->prepare("INSERT INTO mahasiswa (user_id, npm, nama_mahasiswa, email, no_telp, kelas, semester, id_prodi) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
                    $stmt->bind_param("issssss", $userId, $npm, $nama, $email, $no_telp, $kelas, $semester);
                    $stmt->execute();
                    $stmt->close();
                } elseif ($role === 'dosen') {
                    $stmt = $conn->prepare("INSERT INTO dosen (user_id, nip, nama_dosen, email, no_telp, bidang_keahlian, id_prodi) VALUES (?, ?, ?, ?, ?, ?, 1)");
                    $stmt->bind_param("isssss", $userId, $nip, $nama, $email, $no_telp, $bidang);
                    $stmt->execute();
                    $stmt->close();
                }

                $conn->commit();
                logActivity($conn, $userId, 'register', "Registrasi akun baru: $nama ($role)");
                $success = 'Registrasi berhasil! Silakan login dengan akun Anda.';
            } catch (Exception $e) {
                $conn->rollback();
                $error = 'Registrasi gagal: ' . $e->getMessage();
            }
        }
    }
}

// Get prodi list for form
$prodiList = $conn->query("SELECT * FROM program_studi ORDER BY nama_prodi");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SCHEDULY</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-page">
        <div class="register-container">
            <div class="register-card">
                <div class="login-logo">
                    <div class="logo-icon"><i class="fas fa-calendar-alt"></i></div>
                    <h1>Daftar Akun</h1>
                    <p>Bergabunglah dengan SCHEDLUY</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?> <a href="login.php" style="font-weight:700;text-decoration:underline;">Login sekarang →</a></div>
                <?php endif; ?>

                <form method="POST" action="" id="registerForm">
                    <!-- Step 1: Choose Role -->
                    <div class="role-selector">
                        <label class="role-option" data-role="mahasiswa">
                            <input type="radio" name="role" value="mahasiswa" <?php if(($_POST['role']??'')==='mahasiswa')echo'checked';?> required>
                            <div class="role-option-content">
                                <i class="fas fa-user-graduate"></i>
                                <strong>Mahasiswa</strong>
                                <span>Lihat jadwal kuliah</span>
                            </div>
                        </label>
                        <label class="role-option" data-role="dosen">
                            <input type="radio" name="role" value="dosen" <?php if(($_POST['role']??'')==='dosen')echo'checked';?>>
                            <div class="role-option-content">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <strong>Dosen</strong>
                                <span>Lihat jadwal mengajar</span>
                            </div>
                        </label>
                    </div>

                    <!-- Common Fields -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nama Lengkap <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" name="nama_lengkap" placeholder="Nama lengkap Anda" value="<?php echo htmlspecialchars($_POST['nama_lengkap'] ?? ''); ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <div class="input-wrapper">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" placeholder="email@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Username <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-at"></i>
                                <input type="text" name="username" placeholder="Username untuk login" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>No. Telepon</label>
                            <div class="input-wrapper">
                                <i class="fas fa-phone"></i>
                                <input type="text" name="no_telp" placeholder="08xxxxxxxxxx" value="<?php echo htmlspecialchars($_POST['no_telp'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Mahasiswa Fields -->
                    <div class="role-fields" id="fields-mahasiswa" style="display:none;">
                        <div class="role-fields-label"><i class="fas fa-user-graduate"></i> Data Mahasiswa</div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>NPM <span class="required">*</span></label>
                                <div class="input-wrapper">
                                    <i class="fas fa-id-card"></i>
                                    <input type="text" name="npm" placeholder="Nomor Pokok Mahasiswa" value="<?php echo htmlspecialchars($_POST['npm'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Kelas <span class="required">*</span></label>
                                <div class="input-wrapper">
                                    <i class="fas fa-users"></i>
                                    <input type="text" name="kelas" placeholder="Contoh: PTI 24 A" value="<?php echo htmlspecialchars($_POST['kelas'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Semester <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-layer-group"></i>
                                <select name="semester">
                                    <option value="">-- Pilih Semester --</option>
                                    <?php for($i=1;$i<=8;$i++):?>
                                    <option value="<?php echo $i;?>" <?php if(($_POST['semester']??'')==$i)echo'selected';?>>Semester <?php echo $i;?></option>
                                    <?php endfor;?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Dosen Fields -->
                    <div class="role-fields" id="fields-dosen" style="display:none;">
                        <div class="role-fields-label"><i class="fas fa-chalkboard-teacher"></i> Data Dosen</div>
                        <div class="form-group">
                            <label>NIP <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-id-badge"></i>
                                <input type="text" name="nip" placeholder="Nomor Induk Pegawai" value="<?php echo htmlspecialchars($_POST['nip'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Bidang Keahlian</label>
                            <div class="input-wrapper">
                                <i class="fas fa-flask"></i>
                                <input type="text" name="bidang_keahlian" placeholder="Contoh: Pemrograman Web" value="<?php echo htmlspecialchars($_POST['bidang_keahlian'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Password <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" placeholder="Minimal 6 karakter" required minlength="6">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Konfirmasi Password <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="confirm_password" placeholder="Ulangi password" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary no-loading" style="width:100%;">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                    </button>
                </form>

                <div class="login-register-link">
                    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
                    <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
    <script src="js/main.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleRadios = document.querySelectorAll('input[name="role"]');
        const mhsFields = document.getElementById('fields-mahasiswa');
        const dosenFields = document.getElementById('fields-dosen');
        
        function toggleFields() {
            const selected = document.querySelector('input[name="role"]:checked');
            if (!selected) { mhsFields.style.display='none'; dosenFields.style.display='none'; return; }
            mhsFields.style.display = selected.value === 'mahasiswa' ? 'block' : 'none';
            dosenFields.style.display = selected.value === 'dosen' ? 'block' : 'none';
            
            document.querySelectorAll('.role-option').forEach(el => el.classList.remove('selected'));
            selected.closest('.role-option').classList.add('selected');
        }
        
        roleRadios.forEach(r => r.addEventListener('change', toggleFields));
        toggleFields();
    });
    </script>
</body>
</html>
