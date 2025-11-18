<?php
include "proses/connect.php";

// Get user data (already validated in index.php)
$username = $_GET['username'] ?? '';

// Fetch user data
$stmt = mysqli_prepare($conn, "SELECT nama, username FROM tb_user WHERE username = ?");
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
  <div class="card border-secondary">
    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0"><i class="bi bi-key"></i> Reset Password User</h5>
      <a href="index.php?x=user" class="btn btn-light btn-sm">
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

      <div class="alert alert-info">
        <h6><i class="bi bi-info-circle"></i> Informasi</h6>
        <p class="mb-0">Anda akan mereset password untuk user berikut. Pastikan password baru mudah diingat oleh user.</p>
      </div>

      <div class="card mb-4">
        <div class="card-body">
          <h6 class="card-title">👤 Detail User</h6>
          <table class="table table-borderless mb-0">
            <tr>
              <td width="150"><strong>Nama:</strong></td>
              <td><?= htmlspecialchars($user['nama']); ?></td>
            </tr>
            <tr>
              <td><strong>Username:</strong></td>
              <td><?= htmlspecialchars($user['username']); ?></td>
            </tr>
          </table>
        </div>
      </div>

      <form action="proses/proses_reset_password.php" method="POST" class="needs-validation" novalidate>
        <input type="hidden" name="id_user" value="<?= htmlspecialchars($username); ?>">
        
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Password Baru <span class="text-danger">*</span></label>
              <input type="password" class="form-control" name="new_password" id="new_password" required minlength="6" maxlength="100">
              <div class="invalid-feedback">Password minimal 6 karakter.</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
              <input type="password" class="form-control" name="confirm_password" id="confirm_password" required minlength="6" maxlength="100">
              <div class="invalid-feedback">Konfirmasi password harus sama dengan password baru.</div>
            </div>
          </div>
        </div>

        <div class="alert alert-warning">
          <i class="bi bi-exclamation-triangle"></i> <strong>Perhatian:</strong> Setelah password direset, informasikan password baru kepada user yang bersangkutan.
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-secondary" name="reset_password_validate" value="12345">
            <i class="bi bi-key"></i> Reset Password
          </button>
          <a href="index.php?x=user" class="btn btn-outline-secondary">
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

// Password match validation
const newPassword = document.getElementById('new_password');
const confirmPassword = document.getElementById('confirm_password');

function validatePasswordMatch() {
  if (newPassword.value !== confirmPassword.value) {
    confirmPassword.setCustomValidity('Password tidak sama');
  } else {
    confirmPassword.setCustomValidity('');
  }
}

newPassword.addEventListener('input', validatePasswordMatch);
confirmPassword.addEventListener('input', validatePasswordMatch);
</script>
