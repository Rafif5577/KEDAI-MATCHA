<?php
include "proses/connect.php";

// Get user data (already validated in index.php)
$username = $_GET['username'] ?? '';

// Fetch user data
$stmt = mysqli_prepare($conn, "SELECT * FROM tb_user WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    echo '<div class="col-lg-9 mt-2"><div class="alert alert-danger">User tidak ditemukan. <a href="index.php?x=user">Kembali ke daftar user</a></div></div>';
    return;
}
?>

<div class="col-lg-9 mt-2">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">✏️ Edit User</h5>
      <a href="index.php?x=user" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
    </div>
    <div class="card-body">
      <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($_SESSION['error_message']); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
      <?php endif; ?>

      <form action="proses/proses_edit_user.php" method="POST" class="needs-validation" novalidate>
        <input type="hidden" name="id_user" value="<?= htmlspecialchars($user['id']); ?>">
        
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Nama <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($user['nama']); ?>" required minlength="2" maxlength="100">
              <div class="invalid-feedback">Nama harus diisi (minimal 2 karakter).</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Username <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($user['username']); ?>" required minlength="3" maxlength="50">
              <div class="invalid-feedback">Username harus diisi (3-50 karakter).</div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-4">
            <div class="mb-3">
              <label class="form-label">Level User <span class="text-danger">*</span></label>
              <select class="form-select" name="level" required>
                <option value="">Pilih Level User</option>
                <option value="1" <?= $user['level'] == 1 ? 'selected' : ''; ?>>Admin</option>
                <option value="2" <?= $user['level'] == 2 ? 'selected' : ''; ?>>Kasir</option>
                <option value="3" <?= $user['level'] == 3 ? 'selected' : ''; ?>>Pelayan</option>
                <option value="4" <?= $user['level'] == 4 ? 'selected' : ''; ?>>Dapur</option>
              </select>
              <div class="invalid-feedback">Level user harus dipilih.</div>
            </div>
          </div>
          <div class="col-md-8">
            <div class="mb-3">
              <label class="form-label">No HP <span class="text-danger">*</span></label>
              <input type="tel" class="form-control" name="nohp" value="<?= htmlspecialchars($user['nohp']); ?>" required pattern="[0-9+\-\s]+" minlength="10" maxlength="15">
              <div class="invalid-feedback">Nomor HP harus diisi (10-15 digit).</div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12">
            <div class="mb-3">
              <label class="form-label">Password Baru</label>
              <input type="password" class="form-control" name="password" minlength="6" maxlength="100">
              <div class="form-text">Kosongkan jika tidak ingin mengubah password</div>
              <div class="invalid-feedback">Password minimal 6 karakter.</div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12">
            <div class="mb-3">
              <label class="form-label">Alamat</label>
              <textarea class="form-control" name="alamat" rows="4" placeholder="Masukkan alamat lengkap"><?= htmlspecialchars($user['alamat']); ?></textarea>
            </div>
          </div>
        </div>

        <div class="d-flex gap-2 mt-4">
          <button type="submit" class="btn btn-warning" name="edit_user_validate" value="12345">
            <i class="bi bi-save"></i> Update User
          </button>
          <a href="index.php?x=user" class="btn btn-secondary">
            <i class="bi bi-x-circle"></i> Batal
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Form validation
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>
