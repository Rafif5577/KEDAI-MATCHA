<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "proses/connect.php";

$kode_order = isset($_GET['kode_order']) ? $_GET['kode_order'] : '';
$meja = isset($_GET['meja']) ? $_GET['meja'] : '';
$pelanggan = isset($_GET['pelanggan']) ? $_GET['pelanggan'] : '';

// Get order items
$result = [];
try {
    $query_stmt = mysqli_prepare($conn, "SELECT oi.id_order_item, oi.kode_order, oi.id_menu, oi.jumlah, 
                                          oi.harga, oi.subtotal, oi.catatan, m.nama_menu,
                                          COALESCE(oi.status_dapur, 'menunggu') as status_dapur
                                          FROM tb_order_item oi 
                                          LEFT JOIN tb_menu m ON oi.id_menu = m.id 
                                          WHERE oi.kode_order = ?");
    
    if (!$query_stmt) {
        die("Query Error: " . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($query_stmt, "s", $kode_order);
    mysqli_stmt_execute($query_stmt);
    $query_result = mysqli_stmt_get_result($query_stmt);

    while ($record = mysqli_fetch_assoc($query_result)) {
        $result[] = $record;
    }
    mysqli_stmt_close($query_stmt);
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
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
      Halaman View Item
    </div>
    <div class="card-body">
      <!-- Back Button -->
      <div class="mb-3">
        <a href="index.php?x=report" class="btn btn-info btn-sm rounded-circle d-flex align-items-center justify-content-center" 
           style="width: 40px; height: 40px;">
          <i class="bi bi-arrow-left fs-5 text-white"></i>
        </a>
      </div>

      <!-- Order Info -->
      <div class="row mb-4 g-3">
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

      <!-- Items Table -->
      <?php if (!empty($result)) { ?>
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead class="table-light">
              <tr>
                <th>Menu</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Status</th>
                <th>Catatan</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($result as $row) : 
                $subtotal = $row['subtotal'] ?? 0;
                $status_dapur = $row['status_dapur'] ?? 'menunggu';
                
                // Status badge styling
                $statusClass = '';
                $statusText = '';
                switch($status_dapur) {
                  case 'diterima':
                    $statusClass = 'bg-warning';
                    $statusText = 'Diproses';
                    break;
                  case 'siap':
                    $statusClass = 'bg-primary text-white';
                    $statusText = 'Siap saji';
                    break;
                  default:
                    $statusClass = 'bg-secondary text-white';
                    $statusText = 'Menunggu';
                }
              ?>
              <tr>
                <td><?= htmlspecialchars($row['nama_menu'] ?? '-'); ?></td>
                <td><?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td><?= htmlspecialchars($row['jumlah']); ?></td>
                <td>
                  <span class="badge <?= $statusClass; ?> px-2 py-1">
                    <?= $statusText; ?>
                  </span>
                </td>
                <td><?= htmlspecialchars($row['catatan'] ?? '-'); ?></td>
                <td><?= number_format($subtotal, 0, ',', '.'); ?></td>
              </tr>
              <?php endforeach; ?>
              <tr>
                <th colspan="5" class="text-end">Total harga</th>
                <th><?= number_format($total_harga, 0, ',', '.'); ?></th>
              </tr>
            </tbody>
          </table>
        </div>
      <?php } else { ?>
        <p class="text-muted">Tidak ada item dalam order ini.</p>
      <?php } ?>

    </div>
  </div>
</div>
