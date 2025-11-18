<?php
// --- Mulai session lebih dulu ---
if(session_status() !== PHP_SESSION_ACTIVE) session_start();

// --- Cek apakah user sudah login ---
if (!isset($_SESSION['id_kedaimatcha'])) {
  header("Location: login.php");
  exit;
}

include "proses/connect.php";

// --- Ambil ID user dari session ---
$user_id = $_SESSION['id_kedaimatcha'];

// --- Ambil data user dari database ---
$query_user = mysqli_prepare($conn, "SELECT * FROM tb_user WHERE id = ?");
mysqli_stmt_bind_param($query_user, "i", $user_id);
mysqli_stmt_execute($query_user);
$result_user = mysqli_stmt_get_result($query_user);
$user = mysqli_fetch_assoc($result_user);
mysqli_stmt_close($query_user);

// --- Jika data user tidak ditemukan ---
if (!$user) {
  $_SESSION['error'] = "Data pengguna tidak ditemukan.";
  header("Location: logout.php");
  exit;
}

// --- Hitung total order milik user ---
$query_total_order = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM tb_order WHERE pelayan = ?");
mysqli_stmt_bind_param($query_total_order, "s", $user['username']);
mysqli_stmt_execute($query_total_order);
$total_result = mysqli_stmt_get_result($query_total_order);
$total_order = mysqli_fetch_assoc($total_result)['total'] ?? 0;
mysqli_stmt_close($query_total_order);
?>

<!-- Konten halaman profil -->
<div class="row">
  <!-- Profil Card -->
  <div class="col-lg-4">
    <div class="card mb-4 shadow-sm">
      <div class="card-body text-center">

        <!-- Foto Profil -->
        <div class="position-relative d-flex justify-content-center mb-3">
          <div class="rounded-circle overflow-hidden" style="width: 150px; height: 150px; border: 4px solid #f8f9fa;">
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['nama']) ?>&background=4e73df&color=fff&size=150"
                 alt="Profile" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
          <div class="position-absolute bottom-0 end-50 translate-middle">
            <button class="btn btn-primary btn-sm rounded-circle shadow" data-bs-toggle="modal" data-bs-target="#uploadPhotoModal" style="width: 40px; height: 40px;">
              <i class="bi bi-camera"></i>
            </button>
          </div>
        </div>

        <h5 class="mb-1"><?= htmlspecialchars($user['nama']) ?></h5>
        <p class="text-muted mb-3">@<?= htmlspecialchars($user['username']) ?></p>

        <div class="d-flex justify-content-center gap-2 mb-3">
          <span class="badge bg-primary"><?= ucfirst($user['level']) ?></span>
          <span class="badge bg-success">Aktif</span>
        </div>

        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-outline-primary btn-sm"><i class="bi bi-envelope me-1"></i> Pesan</button>
          <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#editProfileModal">
            <i class="bi bi-pencil-square me-1"></i> Edit
          </button>
        </div>
      </div>
    </div>

    <!-- Statistik -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-light">
        <h6 class="mb-0">Statistik</h6>
      </div>
      <div class="card-body">
        <div class="d-flex justify-content-between mb-2">
          <span>Total Order</span>
          <strong><?= number_format($total_order) ?></strong>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span>Bergabung</span>
          <strong><?= date('d M Y', strtotime($user['created_at'])) ?></strong>
        </div>
        <div class="d-flex justify-content-between">
          <span>Status</span>
          <span class="badge bg-success">Aktif</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Informasi Akun -->
  <div class="col-lg-8">
    <div class="card mb-4 shadow-sm">
      <div class="card-header d-flex justify-content-between align-items-center bg-light">
        <h6 class="mb-0">Informasi Akun</h6>
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
          <i class="bi bi-pencil-square me-1"></i> Edit
        </button>
      </div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($user['nama']) ?>" readonly>
          </div>
          <div class="col-md-6">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" readonly>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? 'Belum diatur') ?>" readonly>
          </div>
          <div class="col-md-6">
            <label class="form-label">No. Telepon</label>
            <input type="tel" class="form-control" value="<?= htmlspecialchars($user['no_hp'] ?? 'Belum diatur') ?>" readonly>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <label class="form-label">Alamat</label>
            <textarea class="form-control" rows="2" readonly><?= htmlspecialchars($user['alamat'] ?? 'Belum diatur') ?></textarea>
          </div>
        </div>
      </div>
    </div>

    <!-- Ganti Password -->
    <div class="card shadow-sm">
      <div class="card-header bg-light">
        <h6 class="mb-0">Ubah Password</h6>
      </div>
      <div class="card-body">
        <?php if(isset($_SESSION['error'])): ?>
          <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php elseif(isset($_SESSION['success'])): ?>
          <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <form action="proses/proses_ubah_password.php" method="POST" class="needs-validation" novalidate>
          <input type="hidden" name="username" value="<?= htmlspecialchars($user['username']) ?>">
          <div class="mb-3">
            <label class="form-label">Password Lama</label>
            <input type="password" class="form-control" name="old_password" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password Baru</label>
            <input type="password" class="form-control" name="new_password" required minlength="6">
          </div>
          <div class="mb-3">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password" class="form-control" name="confirm_password" required minlength="6">
          </div>
          <div class="d-flex justify-content-end gap-2">
            <a href="home" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary" name="ubah_password_validate" value="1">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
// --- Preview foto sebelum upload ---
document.getElementById('formFile')?.addEventListener('change', function() {
  const file = this.files[0];
  if (file && file.size <= 2 * 1024 * 1024) { // max 2MB
    const reader = new FileReader();
    reader.onload = e => document.getElementById('previewFoto').src = e.target.result;
    reader.readAsDataURL(file);
  } else {
    alert('Ukuran file maksimal 2MB!');
    this.value = '';
  }
});

// --- Validasi Bootstrap ---
(() => {
  'use strict';
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', e => {
      if (!form.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }
      const newPass = form.querySelector('[name="new_password"]');
      const confirmPass = form.querySelector('[name="confirm_password"]');
      if (newPass && confirmPass && newPass.value !== confirmPass.value) {
        alert('Konfirmasi password tidak cocok!');
        e.preventDefault();
        e.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>
