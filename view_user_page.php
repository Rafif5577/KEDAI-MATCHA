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
  <div class="card border-info">
    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0"><i class="bi bi-person-circle"></i> Detail User</h5>
      <a href="index.php?x=user" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-6">
          <div class="card mb-3">
            <div class="card-body">
              <h6 class="card-title text-info"><i class="bi bi-person-badge"></i> Informasi Pribadi</h6>
              <table class="table table-borderless mb-0">
                <tr>
                  <td width="150"><strong>Nama:</strong></td>
                  <td><?= htmlspecialchars($user['nama'] ?? ''); ?></td>
                </tr>
                <tr>
                  <td><strong>Username:</strong></td>
                  <td><?= htmlspecialchars($user['username'] ?? ''); ?></td>
                </tr>
                <tr>
                  <td><strong>No HP:</strong></td>
                  <td><?= htmlspecialchars($user['nohp'] ?? '-'); ?></td>
                </tr>
              </table>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card mb-3">
            <div class="card-body">
              <h6 class="card-title text-info"><i class="bi bi-shield-check"></i> Informasi Akun</h6>
              <table class="table table-borderless mb-0">
                <tr>
                  <td width="150"><strong>Level User:</strong></td>
                  <td>
                    <span class="badge bg-primary"><?= $levelText; ?></span>
                  </td>
                </tr>
                <tr>
                  <td><strong>Status:</strong></td>
                  <td>
                    <span class="badge bg-success">Aktif</span>
                  </td>
                </tr>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <h6 class="card-title text-info"><i class="bi bi-geo-alt"></i> Alamat</h6>
          <p class="mb-0"><?= nl2br(htmlspecialchars($user['alamat'] ?? '-')); ?></p>
        </div>
      </div>

      <div class="d-flex gap-2 mt-4">
        <a href="index.php?x=edit_user&username=<?= urlencode($username); ?>" class="btn btn-warning">
          <i class="bi bi-pencil-square"></i> Edit User
        </a>
        <a href="index.php?x=reset_password&username=<?= urlencode($username); ?>" class="btn btn-secondary">
          <i class="bi bi-key"></i> Reset Password
        </a>
        <a href="index.php?x=delete_user&username=<?= urlencode($username); ?>" class="btn btn-danger">
          <i class="bi bi-trash"></i> Hapus User
        </a>
        <a href="index.php?x=user" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
      </div>
    </div>
  </div>
</div>
