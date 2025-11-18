<?php
// Untuk development boleh tampilkan error, tapi di production sebaiknya dimatikan.
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include "proses/connect.php";

// Pagination settings
$records_per_page = 10;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

// Validate page number
if ($current_page < 1) {
    $current_page = 1;
}

// Get total records count dengan prepared statement
$count_stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total FROM tb_user");
mysqli_stmt_execute($count_stmt);
$count_result = mysqli_stmt_get_result($count_stmt);
$total_records = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_records / $records_per_page);
mysqli_stmt_close($count_stmt);

// Ambil data user dengan pagination menggunakan prepared statement
$result = [];
$query_stmt = mysqli_prepare($conn, "SELECT * FROM tb_user ORDER BY nama ASC LIMIT ?, ?");
mysqli_stmt_bind_param($query_stmt, "ii", $offset, $records_per_page);
mysqli_stmt_execute($query_stmt);
$query_result = mysqli_stmt_get_result($query_stmt);

if (!$query_result) {
    die("Query error: " . mysqli_error($conn));
}

while ($record = mysqli_fetch_assoc($query_result)) {
    $result[] = $record;
}
mysqli_stmt_close($query_stmt);
?>


<div class="col-lg-9 mt-2">
  <div class="card">
    <div class="card-header">
      Halaman User
    </div>
    <div class="card-body">
      <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="bi bi-check-circle"></i> <?= htmlspecialchars($_SESSION['success_message']); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
      <?php endif; ?>

      <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($_SESSION['error_message']); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
      <?php endif; ?>

      <div class="row mb-3">
        <div class="col d-flex justify-content-end">
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalTambahUser">Tambah User</button>
        </div>
      </div>

      <!-- Modal Tambah User (tetap di sini) -->
      <div class="modal fade" id="ModalTambahUser" tabindex="-1" aria-labelledby="ModalTambahUserLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-fullscreen-md-down">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="ModalTambahUserLabel">Tambah User</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form class="needs-validation text-center" novalidate action="proses/proses_input_user.php" method="POST">
                <div class="row">
                  <div class="col-lg-6">
                    <div class="form-floating mb-3">
                      <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama" required minlength="2" maxlength="100">
                      <label for="nama">Nama</label>
                      <div class="invalid-feedback">Masukkan Nama (minimal 2 karakter).</div>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-floating mb-3">
                      <input type="text" class="form-control" id="username" name="username" placeholder="Username" required minlength="3" maxlength="50">
                      <label for="username">Username</label>
                      <div class="invalid-feedback">Masukkan Username (3-50 karakter).</div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-4">
                    <div class="form-floating mb-3">
                      <select class="form-select" id="level" name="level" required>
                        <option selected hidden value="">Pilih Level User</option>
                        <option value="1">Admin</option>
                        <option value="2">Kasir</option>
                        <option value="3">Pelayan</option>
                        <option value="4">Dapur</option>
                      </select>
                      <label for="level">Level User</label>
                      <div class="invalid-feedback">Pilih Level User.</div>
                    </div>
                  </div>

                  <div class="col-lg-8">
                    <div class="form-floating mb-3">
                      <input type="tel" class="form-control" id="nohp" name="nohp" placeholder="Nomor HP" required pattern="[0-9+\-\s]+" minlength="10" maxlength="15">
                      <label for="nohp">No HP</label>
                      <div class="invalid-feedback">Masukkan Nomor HP yang valid (10-15 digit).</div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-lg-12">
                    <div class="form-floating mb-3">
                      <input type="password" class="form-control" id="password" name="password" placeholder="Password" required minlength="6" maxlength="100">
                      <label for="password">Password</label>
                      <div class="invalid-feedback">Masukkan Password (minimal 6 karakter).</div>
                    </div>
                  </div>
                </div>

                <div class="form-floating">
                  <textarea class="form-control" name="alamat" id="alamat" style="height: 100px;" placeholder="Alamat"></textarea>
                  <label for="alamat">Alamat</label>
                </div>

                <div class="modal-footer mt-3">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary" name="input_user_validate" value="12345">Save changes</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Search and Filter -->
      <div class="row mb-3">
        <div class="col-lg-6">
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control" id="searchUser" placeholder="Cari berdasarkan nama atau username...">
          </div>
        </div>
        <div class="col-lg-3">
          <select class="form-select" id="filterLevel">
            <option value="">Semua Level</option>
            <option value="Admin">Admin</option>
            <option value="Kasir">Kasir</option>
            <option value="Pelayan">Pelayan</option>
            <option value="Dapur">Dapur</option>
          </select>
        </div>
        <div class="col-lg-3">
          <button class="btn btn-outline-secondary" id="resetFilter">
            <i class="bi bi-arrow-clockwise"></i> Reset Filter
          </button>
        </div>
      </div>

      <!-- Tabel Data User -->
      <?php if (empty($result)) { ?>
        <p>Data User tidak ada</p>
      <?php } else { ?>
        <div class="table-responsive mt-3">
          <table class="table table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Level</th>
                <th>No HP</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($result as $row) {
                // konversi level
                $levelText = '-';
                if (isset($row['level'])) {
                  if ($row['level'] == 1) $levelText = 'Admin';
                  elseif ($row['level'] == 2) $levelText = 'Kasir';
                  elseif ($row['level'] == 3) $levelText = 'Pelayan';
                  elseif ($row['level'] == 4) $levelText = 'Dapur';
                  else $levelText = htmlspecialchars($row['level']);
                }

                $username = $row['username'] ?? '';
              ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= htmlspecialchars($row['nama'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($username); ?></td>
                  <td><?= $levelText; ?></td>
                  <td><?= htmlspecialchars($row['nohp'] ?? ''); ?></td>
                  <td>
                    <div class="d-flex gap-2">
                      <!-- Tombol View -->
                      <a href="index.php?x=view_user&username=<?= urlencode($username); ?>" 
                         class="btn btn-info btn-sm"
                         style="width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; position:relative; z-index:1; cursor:pointer;"
                         title="View User">
                        <i class="bi bi-eye fs-5 text-white" style="pointer-events:none;"></i>
                      </a>

                      <!-- Tombol Edit -->
                      <a href="index.php?x=edit_user&username=<?= urlencode($username); ?>" 
                         class="btn btn-warning btn-sm"
                         style="width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; position:relative; z-index:1; cursor:pointer;"
                         title="Edit User">
                        <i class="bi bi-pencil-square fs-5 text-dark" style="pointer-events:none;"></i>
                      </a>

                      <!-- Tombol Reset Password -->
                      <a href="index.php?x=reset_password&username=<?= urlencode($username); ?>" 
                         class="btn btn-secondary btn-sm"
                         style="width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; position:relative; z-index:1; cursor:pointer;"
                         title="Reset Password">
                        <i class="bi bi-key fs-5 text-white" style="pointer-events:none;"></i>
                      </a>

                      <!-- Tombol Hapus -->
                      <a href="index.php?x=delete_user&username=<?= urlencode($username); ?>" 
                         class="btn btn-danger btn-sm"
                         style="width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; position:relative; z-index:1; cursor:pointer;"
                         title="Hapus User">
                        <i class="bi bi-trash fs-5 text-white" style="pointer-events:none;"></i>
                      </a>
                    </div>
                  </td>
                </tr>
              <?php } // end foreach ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1) : ?>
        <nav aria-label="Page navigation" class="mt-4">
          <ul class="pagination justify-content-center">
            <!-- Previous Page -->
            <?php if ($current_page > 1) : ?>
              <li class="page-item">
                <a class="page-link" href="?x=user&page=<?= $current_page - 1; ?>">Previous</a>
              </li>
            <?php else : ?>
              <li class="page-item disabled">
                <span class="page-link">Previous</span>
              </li>
            <?php endif; ?>

            <!-- Page Numbers -->
            <?php
            $start_page = max(1, $current_page - 2);
            $end_page = min($total_pages, $current_page + 2);
            
            for ($i = $start_page; $i <= $end_page; $i++) :
            ?>
              <li class="page-item <?= ($i == $current_page) ? 'active' : ''; ?>">
                <a class="page-link" href="?x=user&page=<?= $i; ?>"><?= $i; ?></a>
              </li>
            <?php endfor; ?>

            <!-- Next Page -->
            <?php if ($current_page < $total_pages) : ?>
              <li class="page-item">
                <a class="page-link" href="?x=user&page=<?= $current_page + 1; ?>">Next</a>
              </li>
            <?php else : ?>
              <li class="page-item disabled">
                <span class="page-link">Next</span>
              </li>
            <?php endif; ?>
          </ul>
          
          <!-- Page Info -->
          <div class="text-center text-muted mt-2">
            Menampilkan <?= $offset + 1; ?> - <?= min($offset + $records_per_page, $total_records); ?> dari <?= $total_records; ?> user
          </div>
        </nav>
        <?php endif; ?>

        <!-- Modal removed - now using separate pages for View, Edit, Delete, and Reset Password -->

      <?php } // end else empty result ?>
    </div>
  </div>
</div>

<style>
/* Ensure action buttons are clickable */
td div.d-flex a {
  pointer-events: auto !important;
  cursor: pointer !important;
  text-decoration: none !important;
  position: relative;
  z-index: 10 !important;
}

td div.d-flex a:hover {
  opacity: 0.8;
  transform: scale(1.05);
  transition: all 0.2s ease;
}

td div.d-flex a i {
  pointer-events: none !important;
}
</style>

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

// Search and Filter Functionality
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('searchUser');
  const filterLevel = document.getElementById('filterLevel');
  const resetFilter = document.getElementById('resetFilter');
  const tableRows = document.querySelectorAll('tbody tr');

  function filterTable() {
    const searchTerm = searchInput.value.toLowerCase();
    const selectedLevel = filterLevel.value;

    tableRows.forEach(row => {
      const nama = row.cells[1].textContent.toLowerCase();
      const username = row.cells[2].textContent.toLowerCase();
      const level = row.cells[3].textContent;

      const matchesSearch = nama.includes(searchTerm) || username.includes(searchTerm);
      const matchesLevel = selectedLevel === '' || level === selectedLevel;

      if (matchesSearch && matchesLevel) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }

  searchInput.addEventListener('input', filterTable);
  filterLevel.addEventListener('change', filterTable);
  
  resetFilter.addEventListener('click', function() {
    searchInput.value = '';
    filterLevel.value = '';
    filterTable();
  });

  console.log('✅ User page loaded - Using separate pages for View/Edit/Delete/Reset Password (no more modal issues!)');
  
  // Debug: Log all action buttons
  const actionButtons = document.querySelectorAll('td div.d-flex a');
  console.log('Found action buttons:', actionButtons.length);
  actionButtons.forEach((btn, index) => {
    console.log(`Button ${index}:`, btn.href);
    // Ensure buttons are clickable
    btn.style.pointerEvents = 'auto';
  });
});
</script>