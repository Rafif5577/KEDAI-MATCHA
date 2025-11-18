<?php
include "proses/connect.php";

// Get order data
$kode_order = $_GET['kode_order'] ?? '';

if (empty($kode_order)) {
    header('Location: index.php?x=order');
    exit();
}

// Fetch order data
$stmt = mysqli_prepare($conn, "SELECT * FROM tb_order WHERE kode_order = ?");
mysqli_stmt_bind_param($stmt, "s", $kode_order);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$order) {
    header('Location: index.php?x=order');
    exit();
}
?>

<div class="col-lg-9 mt-2">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">✏️ Edit Order</h5>
      <a href="index.php?x=order" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
    </div>
    <div class="card-body">
      <form action="proses/proses_edit_order.php" method="POST" class="needs-validation" novalidate>
        <input type="hidden" name="kode_order" value="<?= htmlspecialchars($kode_order); ?>">
        
        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Kode Order</label>
              <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($kode_order); ?>" readonly>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Waktu Order</label>
              <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($order['waktu_order']); ?>" readonly>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Pelanggan <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="pelanggan" value="<?= htmlspecialchars($order['pelanggan']); ?>" required>
              <div class="invalid-feedback">Nama pelanggan harus diisi.</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Meja <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="meja" value="<?= htmlspecialchars($order['meja']); ?>" required min="1">
              <div class="invalid-feedback">Nomor meja harus diisi.</div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Pelayan <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="pelayan" value="<?= htmlspecialchars($order['pelayan']); ?>" required>
              <div class="invalid-feedback">Nama pelayan harus diisi.</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Status <span class="text-danger">*</span></label>
              <select class="form-select" name="status" required>
                <option value="">Pilih Status...</option>
                <option value="menunggu" <?= $order['status'] == 'menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                <option value="diproses" <?= $order['status'] == 'diproses' ? 'selected' : ''; ?>>Diproses</option>
                <option value="selesai" <?= $order['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                <option value="dibayar" <?= $order['status'] == 'dibayar' ? 'selected' : ''; ?>>Dibayar</option>
              </select>
              <div class="invalid-feedback">Status harus dipilih.</div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Total Harga</label>
              <input type="text" class="form-control bg-light" value="Rp <?= number_format($order['total_harga'], 0, ',', '.'); ?>" readonly>
            </div>
          </div>
        </div>

        <div class="d-flex gap-2 mt-4">
          <button type="submit" class="btn btn-warning" name="edit_order_validate" value="12345">
            <i class="bi bi-save"></i> Update Order
          </button>
          <a href="index.php?x=order" class="btn btn-secondary">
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
