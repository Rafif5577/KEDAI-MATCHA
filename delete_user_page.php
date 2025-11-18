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

// Convert level to text
$levelText = '-';
switch ($user['level']) {
    case 1: $levelText = 'Admin'; break;
    case 2: $levelText = 'Kasir'; break;
    case 3: $levelText = 'Pelayan'; break;
    case 4: $levelText = 'Dapur'; break;
    default: $levelText = htmlspecialchars($user['level']);
}
?>

<div class="col-lg-9 mt-2">
  <div class="card border-danger">
    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Konfirmasi Hapus User</h5>
      <a href="index.php?x=user" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
    </div>
    <div class="card-body">
      <div class="alert alert-danger">
        <h5><i class="bi bi-exclamation-triangle-fill"></i> Perhatian!</h5>
        <p class="mb-0">Anda akan menghapus user berikut. Tindakan ini <strong>TIDAK DAPAT DIBATALKAN</strong>.</p>
      </div>

      <div class="card mb-3">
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
            <tr>
              <td><strong>Email:</strong></td>
              <td><?= htmlspecialchars($user['email'] ?? '-'); ?></td>
            </tr>
            <tr>
              <td><strong>Level:</strong></td>
              <td>
                <span class="badge bg-primary"><?= $levelText; ?></span>
              </td>
            </tr>
            <tr>
              <td><strong>No HP:</strong></td>
              <td><?= htmlspecialchars($user['nohp'] ?? '-'); ?></td>
            </tr>
            <tr>
              <td><strong>Alamat:</strong></td>
              <td><?= nl2br(htmlspecialchars($user['alamat'] ?? '-')); ?></td>
            </tr>
          </table>
        </div>
      </div>

      <form action="proses/proses_delete_user.php" method="POST">
        <input type="hidden" name="id_user" value="<?= htmlspecialchars($username); ?>">
        
        <div class="alert alert-warning">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="confirmDelete" required>
            <label class="form-check-label" for="confirmDelete">
              <strong>Saya mengerti dan yakin ingin menghapus user ini</strong>
            </label>
          </div>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-danger" name="delete_user_validate" value="12345" id="btnDelete" disabled>
            <i class="bi bi-trash"></i> Ya, Hapus User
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
// Enable delete button only when checkbox is checked
document.getElementById('confirmDelete').addEventListener('change', function() {
  document.getElementById('btnDelete').disabled = !this.checked;
});
</script>
