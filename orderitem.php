<?php
include "proses/connect.php";

$kode_order = isset($_GET['kode_order']) ? $_GET['kode_order'] : '';
$meja = isset($_GET['meja']) ? $_GET['meja'] : '';
$pelanggan = isset($_GET['pelanggan']) ? $_GET['pelanggan'] : '';

// Get order items
$result = [];
$query_stmt = mysqli_prepare($conn, "SELECT oi.*, m.nama_menu FROM tb_order_item oi 
                                      LEFT JOIN tb_menu m ON oi.id_menu = m.id 
                                      WHERE oi.kode_order = ?");
mysqli_stmt_bind_param($query_stmt, "s", $kode_order);
mysqli_stmt_execute($query_stmt);
$query_result = mysqli_stmt_get_result($query_stmt);

while ($record = mysqli_fetch_assoc($query_result)) {
  $result[] = $record;
}
mysqli_stmt_close($query_stmt);

// Get menu list for dropdown
$menu_list = [];
$menu_query = mysqli_query($conn, "SELECT * FROM tb_menu ORDER BY nama_menu");
while ($menu = mysqli_fetch_assoc($menu_query)) {
  $menu_list[] = $menu;
}

// Calculate total
$total_harga = 0;
foreach ($result as $item) {
  $total_harga += $item['subtotal'];
}

?>

<div class="col-lg-9 mt-2">
  <div class="card">
    <div class="card-header">
      Halaman Order Item
    </div>
    <div class="card-body">
      <!-- Back Button -->
      <div class="mb-3">
        <a href="index.php?x=order"
          class="btn btn-info btn-sm rounded-circle d-flex align-items-center justify-content-center"
          style="width: 40px; height: 40px;">
          <i class="bi bi-arrow-left fs-5 text-white"></i>
        </a>
      </div>

      <!-- Order Info -->
      <div class="row mb-3 g-3">
        <div class="col-md-4">
          <label class="form-label">Kode Order</label>
          <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($kode_order); ?>" readonly>
        </div>
        <div class="col-md-4">
          <label class="form-label">Meja</label>
          <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($meja); ?>" readonly>
        </div>
        <div class="col-md-4">
          <label class="form-label">Pelanggan</label>
          <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($pelanggan); ?>" readonly>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="mb-3">
        <?php if (empty($result)) {
          echo '<p class="mb-3">Data menu makanan atau minuman tidak ada</p>';
        } ?>
        <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#ModalTambahItem"
          <?= empty($kode_order) ? 'disabled' : '' ?>>
          <i class="bi bi-plus-circle"></i> Item
        </button>
        <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#ModalBayar" <?= empty($result) ? 'disabled' : '' ?>>
          <i class="bi bi-credit-card"></i> Bayar
        </button>
        <button class="btn btn-info" onclick="cetakStruk('<?= htmlspecialchars($kode_order); ?>')">
          <i class="bi bi-printer"></i> Cetak Struk
        </button>
      </div>

      <!-- Modal Tambah Menu Makanan dan Minuman -->
      <div class="modal fade" id="ModalTambahItem" tabindex="-1">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Tambah Menu Makanan dan Minuman</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <form action="proses/proses_input_order_item.php" method="POST" class="needs-validation" novalidate>
                <input type="hidden" name="kode_order" value="<?= htmlspecialchars($kode_order); ?>">
                <input type="hidden" name="meja" value="<?= htmlspecialchars($meja); ?>">
                <input type="hidden" name="pelanggan" value="<?= htmlspecialchars($pelanggan); ?>">

                <div class="row g-3 mb-3">
                  <div class="col-md-4">
                    <label class="form-label">Kode Order</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($kode_order); ?>"
                      readonly>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label">Meja</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($meja); ?>" readonly>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label">Pelanggan</label>
                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($pelanggan); ?>"
                      readonly>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Pilih Menu <span class="text-danger">*</span></label>
                  <select class="form-select" name="id_menu" required>
                    <option value="" selected hidden>Pilih Menu...</option>
                    <?php foreach ($menu_list as $menu): ?>
                      <?php $disabled = $menu['stok'] <= 0 ? 'disabled' : ''; ?>
                      <option value="<?= $menu['id']; ?>" data-harga="<?= $menu['harga']; ?>" <?= $disabled; ?>>
                        <?= htmlspecialchars($menu['nama_menu']); ?> - Rp
                        <?= number_format($menu['harga'], 0, ',', '.'); ?>
                        (Stok: <?= $menu['stok']; ?>)
                      </option>
                    <?php endforeach; ?>
                  </select>
                  <div class="invalid-feedback">Pilih menu terlebih dahulu.</div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" name="jumlah" min="1" value="1" required>
                  <div class="invalid-feedback">Masukkan jumlah minimal 1.</div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Catatan</label>
                  <textarea class="form-control" name="catatan" rows="2"
                    placeholder="Catatan tambahan (opsional)"></textarea>
                </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary" name="input_item_validate" value="12345">Simpan</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Bayar -->
      <div class="modal fade" id="ModalBayar" tabindex="-1">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Pembayaran</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="table-responsive">
                <table class="table table-striped table-sm">
                  <thead>
                    <tr>
                      <th>Menu</th>
                      <th class="text-center">Qty</th>
                      <th class="text-end">Harga</th>
                      <th class="text-end">Subtotal</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($result as $item): ?>
                      <tr>
                        <td><?= htmlspecialchars($item['nama_menu']) ?></td>
                        <td class="text-center"><?= htmlspecialchars($item['jumlah']) ?></td>
                        <td class="text-end">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td class="text-end">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                  <tfoot>
                    <tr class="fw-bold">
                      <td colspan="3" class="text-end">Total Bayar</td>
                      <td class="text-end">Rp <?= number_format($total_harga, 0, ',', '.') ?></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
              <hr>
              <form action="proses/proses_bayar_order.php" method="GET" class="needs-validation" novalidate>
                <input type="hidden" name="kode_order" value="<?= htmlspecialchars($kode_order); ?>">
                <div class="row">
                  <div class="col-md-6">
                    <label class="form-label">Nominal Uang</label>
                    <input type="number" class="form-control" id="nominalUang" required>
                    <div class="invalid-feedback">Masukkan nominal uang yang dibayarkan.</div>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Kembalian</label>
                    <input type="text" class="form-control bg-light" id="kembalian" readonly>
                  </div>
                </div>
                <div class="modal-footer mt-3">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-primary" id="btnProsesBayar" disabled>Proses Pembayaran</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Order Items Table -->
      <?php if (!empty($result)) { ?>
        <div class="table-responsive mt-3">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Menu</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Catatan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($result as $row) {
                $subtotal = $row['subtotal'] ?? 0;
                ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= htmlspecialchars($row['nama_menu'] ?? ''); ?></td>
                  <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                  <td><?= htmlspecialchars($row['jumlah']); ?></td>
                  <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                  <td><?= htmlspecialchars($row['catatan'] ?? ''); ?></td>
                  <td>
                    <form action="proses/proses_delete_order_item.php" method="POST" style="display:inline;">
                      <input type="hidden" name="id_order_item" value="<?= $row['id_order_item']; ?>">
                      <input type="hidden" name="kode_order" value="<?= $kode_order; ?>">
                      <button type="submit" class="btn btn-danger btn-sm" name="delete_item_validate" value="12345">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php } ?>
              <tr>
                <th colspan="4" class="text-end">Total:</th>
                <th>Rp <?= number_format($total_harga, 0, ',', '.'); ?></th>
                <th colspan="2"></th>
              </tr>
            </tbody>
          </table>
        </div>
      <?php } ?>

    </div>
  </div>
</div>

<script>

  function cetakStruk(kodeOrder) {
    window.open('cetak_struk.php?kode_order=' + kodeOrder, '_blank');
  }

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
  })();

  // Payment Modal Logic
  document.addEventListener('DOMContentLoaded', function () {
    const modalBayar = document.getElementById('ModalBayar');
    if (modalBayar) {
      const nominalUangInput = document.getElementById('nominalUang');
      const kembalianInput = document.getElementById('kembalian');
      const btnProsesBayar = document.getElementById('btnProsesBayar');
      const totalBayar = <?= $total_harga; ?>;

      nominalUangInput.addEventListener('input', function () {
        const uang = parseFloat(this.value) || 0;
        const kembalian = uang - totalBayar;

        if (kembalian >= 0) {
          kembalianInput.value = 'Rp ' + kembalian.toLocaleString('id-ID');
          btnProsesBayar.disabled = false;
        } else {
          kembalianInput.value = 'Uang tidak cukup';
          btnProsesBayar.disabled = true;
        }
      });

      // Reset on modal close
      modalBayar.addEventListener('hidden.bs.modal', function () {
        nominalUangInput.value = '';
        kembalianInput.value = '';
        btnProsesBayar.disabled = true;
      });
    }
  });
</script>