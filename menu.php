<?php
// Ambil data menu dari database
$query_minuman = mysqli_query($conn, "SELECT * FROM tb_menu WHERE kategori='minuman' ORDER BY nama_menu ASC");
$query_makanan = mysqli_query($conn, "SELECT * FROM tb_menu WHERE kategori='makanan' ORDER BY nama_menu ASC");
?>

<div class="col-lg-9 mt-2">
  <?php if ($hasil['level'] == 1): ?>
    <div class="row mb-3">
      <div class="col d-flex justify-content-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalTambahMenu">
          <i class="bi bi-plus-circle"></i> Tambah Menu
        </button>
      </div>
    </div>
  <?php endif; ?>

  <div class="card">
    <div class="card-header">
      Menu Matcha
    </div>
    <div class="card-body">
      <!-- Minuman -->
      <h5 class="mb-3">Minuman</h5>
      <div class="row g-3">
        <?php
        if (mysqli_num_rows($query_minuman) > 0) {
          while ($menu = mysqli_fetch_assoc($query_minuman)) {
            ?>
            <div class="col-md-6 col-xl-4">
              <div class="border rounded p-3 h-100 position-relative">
                <?php if (!empty($menu['gambar']) && file_exists($menu['gambar'])): ?>
                  <img src="<?php echo htmlspecialchars($menu['gambar']); ?>" class="img-fluid rounded mb-2"
                    alt="<?php echo htmlspecialchars($menu['nama_menu']); ?>"
                    style="max-height: 150px; object-fit: cover; width: 100%;">
                <?php endif; ?>
                <div class="d-flex justify-content-between">
                  <strong><?php echo htmlspecialchars($menu['nama_menu']); ?></strong>
                  <span class="badge text-bg-success">Rp <?php echo number_format($menu['harga'], 0, ',', '.'); ?></span>
                </div>
                <div class="small text-muted mt-1"><?php echo htmlspecialchars($menu['deskripsi']); ?></div>
                <div class="mt-2">
                  <?php if (($menu['stok'] ?? 0) > 0): ?>
                    <span class="badge text-bg-info">Stok: <?php echo $menu['stok']; ?></span>
                  <?php else: ?>
                    <span class="badge text-bg-danger">Stok Habis</span>
                  <?php endif; ?>
                </div>
                <?php if ($hasil['level'] == 1): ?>
                  <div class="mt-2">
                    <button class="btn btn-sm btn-warning"
                      onclick="editMenu(<?php echo $menu['id']; ?>, '<?php echo addslashes($menu['nama_menu']); ?>', '<?php echo $menu['kategori']; ?>', <?php echo $menu['harga']; ?>, <?php echo $menu['stok']; ?>, '<?php echo addslashes($menu['deskripsi']); ?>', '<?php echo addslashes($menu['gambar'] ?? ''); ?>')">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <button class="btn btn-sm btn-danger"
                      onclick="deleteMenu(<?php echo $menu['id']; ?>, '<?php echo addslashes($menu['nama_menu']); ?>')">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                <?php endif; ?>
              </div>
            </div>
            <?php
          }
        } else {
          echo '<div class="col-12"><p class="text-muted">Belum ada menu minuman.</p></div>';
        }
        ?>
      </div>

      <hr class="my-4">

      <!-- Makanan -->
      <h5 class="mb-3">Makanan</h5>
      <div class="row g-3">
        <?php
        if (mysqli_num_rows($query_makanan) > 0) {
          while ($menu = mysqli_fetch_assoc($query_makanan)) {
            ?>
            <div class="col-md-6 col-xl-4">
              <div class="border rounded p-3 h-100 position-relative">
                <?php if (!empty($menu['gambar']) && file_exists($menu['gambar'])): ?>
                  <img src="<?php echo htmlspecialchars($menu['gambar']); ?>" class="img-fluid rounded mb-2"
                    alt="<?php echo htmlspecialchars($menu['nama_menu']); ?>"
                    style="max-height: 150px; object-fit: cover; width: 100%;">
                <?php endif; ?>
                <div class="d-flex justify-content-between">
                  <strong><?php echo htmlspecialchars($menu['nama_menu']); ?></strong>
                  <span class="badge text-bg-primary">Rp <?php echo number_format($menu['harga'], 0, ',', '.'); ?></span>
                </div>
                <div class="small text-muted mt-1"><?php echo htmlspecialchars($menu['deskripsi']); ?></div>
                <div class="mt-2">
                  <?php if (($menu['stok'] ?? 0) > 0): ?>
                    <span class="badge text-bg-info">Stok: <?php echo $menu['stok']; ?></span>
                  <?php else: ?>
                    <span class="badge text-bg-danger">Stok Habis</span>
                  <?php endif; ?>
                </div>
                <?php if ($hasil['level'] == 1): ?>
                  <div class="mt-2">
                    <button class="btn btn-sm btn-warning"
                      onclick="editMenu(<?php echo $menu['id']; ?>, '<?php echo addslashes($menu['nama_menu']); ?>', '<?php echo $menu['kategori']; ?>', <?php echo $menu['harga']; ?>, <?php echo $menu['stok']; ?>, '<?php echo addslashes($menu['deskripsi']); ?>', '<?php echo addslashes($menu['gambar'] ?? ''); ?>')">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <button class="btn btn-sm btn-danger"
                      onclick="deleteMenu(<?php echo $menu['id']; ?>, '<?php echo addslashes($menu['nama_menu']); ?>')">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                <?php endif; ?>
              </div>
            </div>
            <?php
          }
        } else {
          echo '<div class="col-12"><p class="text-muted">Belum ada menu makanan.</p></div>';
        }
        ?>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah Menu -->
<div class="modal fade" id="ModalTambahMenu" tabindex="-1" aria-labelledby="ModalTambahMenuLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ModalTambahMenuLabel">Tambah Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="needs-validation" novalidate action="proses/proses_input_menu.php" method="POST"
          enctype="multipart/form-data">
          <div class="row">
            <div class="col-lg-6">
              <div class="form-floating mb-3">
                <input type="text" class="form-control" id="nama_menu" name="nama_menu" placeholder="Nama Menu" required
                  minlength="3" maxlength="100">
                <label for="nama_menu">Nama Menu</label>
                <div class="invalid-feedback">Masukkan nama menu (minimal 3 karakter).</div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-floating mb-3">
                <select class="form-select" id="kategori" name="kategori" required>
                  <option selected hidden value="">Pilih Kategori</option>
                  <option value="minuman">Minuman</option>
                  <option value="makanan">Makanan</option>
                </select>
                <label for="kategori">Kategori</label>
                <div class="invalid-feedback">Pilih kategori menu.</div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="form-floating mb-3">
                <input type="number" class="form-control" id="harga" name="harga" placeholder="Harga" required
                  min="1000" max="1000000">
                <label for="harga">Harga (Rp)</label>
                <div class="invalid-feedback">Masukkan harga minimal Rp 1.000.</div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-floating mb-3">
                <input type="number" class="form-control" id="stok" name="stok" placeholder="Stok" required min="0">
                <label for="stok">Stok</label>
                <div class="invalid-feedback">Masukkan jumlah stok (minimal 0).</div>
              </div>
            </div>
          </div>
          <div class="form-floating mb-3">
            <textarea class="form-control" name="deskripsi" id="deskripsi" style="height: 100px;"
              placeholder="Deskripsi"></textarea>
            <label for="deskripsi">Deskripsi</label>
          </div>
          <div class="mb-3">
            <label for="gambar" class="form-label">Gambar Menu (Opsional)</label>
            <input type="file" class="form-control" id="gambar" name="gambar"
              accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
            <div class="form-text">Format: JPG, JPEG, PNG, GIF, WEBP. Max 5MB.</div>
          </div>
          <div class="modal-footer mt-3">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" name="input_menu_validate" value="12345">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit Menu -->
<div class="modal fade" id="ModalEditMenu" tabindex="-1" aria-labelledby="ModalEditMenuLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ModalEditMenuLabel">Edit Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="needs-validation" novalidate action="proses/proses_edit_menu.php" method="POST"
          enctype="multipart/form-data">
          <input type="hidden" id="edit_id_menu" name="id_menu">
          <input type="hidden" id="edit_gambar_lama" name="gambar_lama">
          <div class="row">
            <div class="col-lg-6">
              <div class="form-floating mb-3">
                <input type="text" class="form-control" id="edit_nama_menu" name="nama_menu" placeholder="Nama Menu"
                  required minlength="3" maxlength="100">
                <label for="edit_nama_menu">Nama Menu</label>
                <div class="invalid-feedback">Masukkan nama menu (minimal 3 karakter).</div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-floating mb-3">
                <select class="form-select" id="edit_kategori" name="kategori" required>
                  <option value="">Pilih Kategori</option>
                  <option value="minuman">Minuman</option>
                  <option value="makanan">Makanan</option>
                </select>
                <label for="edit_kategori">Kategori</label>
                <div class="invalid-feedback">Pilih kategori menu.</div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="form-floating mb-3">
                <input type="number" class="form-control" id="edit_harga" name="harga" placeholder="Harga" required
                  min="1000" max="1000000">
                <label for="edit_harga">Harga (Rp)</label>
                <div class="invalid-feedback">Masukkan harga minimal Rp 1.000.</div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-floating mb-3">
                <input type="number" class="form-control" id="edit_stok" name="stok" placeholder="Stok" required
                  min="0">
                <label for="edit_stok">Stok</label>
                <div class="invalid-feedback">Masukkan jumlah stok (minimal 0).</div>
              </div>
            </div>
          </div>
          <div class="form-floating mb-3">
            <textarea class="form-control" name="deskripsi" id="edit_deskripsi" style="height: 100px;"
              placeholder="Deskripsi"></textarea>
            <label for="edit_deskripsi">Deskripsi</label>
          </div>
          <div class="mb-3">
            <label class="form-label">Gambar Saat Ini</label>
            <div id="edit_preview_gambar" class="mb-2"></div>
            <label for="edit_gambar" class="form-label">Ganti Gambar (Opsional)</label>
            <input type="file" class="form-control" id="edit_gambar" name="gambar"
              accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
            <div class="form-text">Format: JPG, JPEG, PNG, GIF, WEBP. Max 5MB. Kosongkan jika tidak ingin mengganti.
            </div>
          </div>
          <div class="modal-footer mt-3">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" name="edit_menu_validate" value="12345">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Delete Menu -->
<div class="modal fade" id="ModalDeleteMenu" tabindex="-1" aria-labelledby="ModalDeleteMenuLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ModalDeleteMenuLabel">Hapus Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="proses/proses_delete_menu.php" method="POST">
          <input type="hidden" id="delete_id_menu" name="id_menu">
          <p>Apakah Anda yakin ingin menghapus menu <strong id="delete_nama_menu"></strong>?</p>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger" name="delete_menu_validate" value="12345">Hapus</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  // Validation
  (function () {
    'use strict';
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  })();

  // Edit Menu
  function editMenu(id, nama, kategori, harga, stok, deskripsi, gambar) {
    document.getElementById('edit_id_menu').value = id;
    document.getElementById('edit_nama_menu').value = nama;
    document.getElementById('edit_kategori').value = kategori;
    document.getElementById('edit_harga').value = harga;
    document.getElementById('edit_stok').value = stok;
    document.getElementById('edit_deskripsi').value = deskripsi;
    document.getElementById('edit_gambar_lama').value = gambar || '';

    // Preview gambar
    var previewDiv = document.getElementById('edit_preview_gambar');
    if (gambar) {
      previewDiv.innerHTML = '<img src="' + gambar + '" class="img-thumbnail" style="max-height: 150px;">';
    } else {
      previewDiv.innerHTML = '<p class="text-muted">Tidak ada gambar</p>';
    }

    var modal = new bootstrap.Modal(document.getElementById('ModalEditMenu'));
    modal.show();
  }

  // Delete Menu
  function deleteMenu(id, nama) {
    document.getElementById('delete_id_menu').value = id;
    document.getElementById('delete_nama_menu').textContent = nama;
    var modal = new bootstrap.Modal(document.getElementById('ModalDeleteMenu'));
    modal.show();
  }
</script>