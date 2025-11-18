<?php
include "proses/connect.php";

// Get order data
$kode_order = $_GET['kode_order'] ?? '';

if (empty($kode_order)) {
    header('Location: index.php?x=order');
    exit();
}

// Fetch order data with items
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

// Get order items
$items_stmt = mysqli_prepare($conn, "SELECT oi.*, m.nama_menu FROM tb_order_item oi 
                                     LEFT JOIN tb_menu m ON oi.id_menu = m.id 
                                     WHERE oi.kode_order = ?");
mysqli_stmt_bind_param($items_stmt, "s", $kode_order);
mysqli_stmt_execute($items_stmt);
$items_result = mysqli_stmt_get_result($items_stmt);
$items = [];
while ($item = mysqli_fetch_assoc($items_result)) {
    $items[] = $item;
}
mysqli_stmt_close($items_stmt);
?>

<div class="col-lg-9 mt-2">
  <div class="card border-danger">
    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Konfirmasi Hapus Order</h5>
      <a href="index.php?x=order" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>
    </div>
    <div class="card-body">
      <div class="alert alert-danger">
        <h5><i class="bi bi-exclamation-triangle-fill"></i> Perhatian!</h5>
        <p class="mb-0">Anda akan menghapus order berikut. Tindakan ini <strong>TIDAK DAPAT DIBATALKAN</strong>.</p>
      </div>

      <div class="card mb-3">
        <div class="card-body">
          <h6 class="card-title">📋 Detail Order</h6>
          <table class="table table-borderless mb-0">
            <tr>
              <td width="150"><strong>Kode Order:</strong></td>
              <td><?= htmlspecialchars($kode_order); ?></td>
            </tr>
            <tr>
              <td><strong>Pelanggan:</strong></td>
              <td><?= htmlspecialchars($order['pelanggan']); ?></td>
            </tr>
            <tr>
              <td><strong>Meja:</strong></td>
              <td><?= htmlspecialchars($order['meja']); ?></td>
            </tr>
            <tr>
              <td><strong>Pelayan:</strong></td>
              <td><?= htmlspecialchars($order['pelayan']); ?></td>
            </tr>
            <tr>
              <td><strong>Status:</strong></td>
              <td>
                <?php
                $statusClass = '';
                switch($order['status']) {
                  case 'dibayar': $statusClass = 'bg-success'; break;
                  case 'diproses': $statusClass = 'bg-warning'; break;
                  case 'selesai': $statusClass = 'bg-info'; break;
                  default: $statusClass = 'bg-secondary';
                }
                ?>
                <span class="badge <?= $statusClass; ?> text-white"><?= htmlspecialchars($order['status']); ?></span>
              </td>
            </tr>
            <tr>
              <td><strong>Total Harga:</strong></td>
              <td><strong>Rp <?= number_format($order['total_harga'], 0, ',', '.'); ?></strong></td>
            </tr>
            <tr>
              <td><strong>Waktu Order:</strong></td>
              <td><?= htmlspecialchars($order['waktu_order']); ?></td>
            </tr>
          </table>
        </div>
      </div>

      <?php if (!empty($items)) : ?>
      <div class="card mb-3">
        <div class="card-body">
          <h6 class="card-title">🍽️ Item Order (<?= count($items); ?> items)</h6>
          <div class="table-responsive">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Menu</th>
                  <th>Qty</th>
                  <th>Harga</th>
                  <th>Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($items as $item) : ?>
                <tr>
                  <td><?= htmlspecialchars($item['nama_menu'] ?? '-'); ?></td>
                  <td><?= htmlspecialchars($item['jumlah']); ?></td>
                  <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                  <td>Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <form action="proses/proses_delete_order.php" method="POST">
        <input type="hidden" name="kode_order" value="<?= htmlspecialchars($kode_order); ?>">
        
        <div class="alert alert-warning">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="confirmDelete" required>
            <label class="form-check-label" for="confirmDelete">
              <strong>Saya mengerti dan yakin ingin menghapus order ini</strong>
            </label>
          </div>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-danger" name="delete_order_validate" value="12345" id="btnDelete" disabled>
            <i class="bi bi-trash"></i> Ya, Hapus Order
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
// Enable delete button only when checkbox is checked
document.getElementById('confirmDelete').addEventListener('change', function() {
  document.getElementById('btnDelete').disabled = !this.checked;
});
</script>
