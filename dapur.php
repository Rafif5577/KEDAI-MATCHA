<?php
include "proses/connect.php";

// Pagination settings
$records_per_page = isset($_GET['entries']) ? (int)$_GET['entries'] : 10;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

if ($current_page < 1) $current_page = 1;

// Get total records - hanya order yang SUDAH dibayar
$count_stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total FROM tb_order_item oi 
                                      INNER JOIN tb_order o ON oi.kode_order = o.kode_order 
                                      WHERE o.status = 'dibayar'");
mysqli_stmt_execute($count_stmt);
$count_result = mysqli_stmt_get_result($count_stmt);
$total_records = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_records / $records_per_page);
mysqli_stmt_close($count_stmt);

// Get order items data dengan join
$result = [];
$query = "SELECT oi.*, o.waktu_order, m.nama_menu, 
          COALESCE(oi.status_dapur, 'menunggu') as status_dapur
          FROM tb_order_item oi 
          INNER JOIN tb_order o ON oi.kode_order = o.kode_order 
          LEFT JOIN tb_menu m ON oi.id_menu = m.id
          WHERE o.status = 'dibayar'
          ORDER BY o.waktu_order DESC, oi.id_order_item ASC 
          LIMIT ?, ?";
$query_stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($query_stmt, "ii", $offset, $records_per_page);
mysqli_stmt_execute($query_stmt);
$query_result = mysqli_stmt_get_result($query_stmt);

while ($record = mysqli_fetch_assoc($query_result)) {
    $result[] = $record;
}
mysqli_stmt_close($query_stmt);
?>

<div class="col-lg-9 mt-2">
  <div class="card">
    <div class="card-header">
      Halaman Dapur
    </div>
    <div class="card-body">
      <!-- Entries and Search -->
      <div class="row mb-3">
        <div class="col-md-6">
          <div class="d-flex align-items-center">
            <select class="form-select form-select-sm" style="width: auto;" onchange="window.location.href='?x=dapur&entries='+this.value">
              <option value="0" <?= $records_per_page == 0 ? 'selected' : ''; ?>>0</option>
              <option value="10" <?= $records_per_page == 10 ? 'selected' : ''; ?>>10</option>
              <option value="25" <?= $records_per_page == 25 ? 'selected' : ''; ?>>25</option>
              <option value="50" <?= $records_per_page == 50 ? 'selected' : ''; ?>>50</option>
              <option value="100" <?= $records_per_page == 100 ? 'selected' : ''; ?>>100</option>
            </select>
            <span class="ms-2">entries</span>
          </div>
        </div>
        <div class="col-md-6">
          <div class="d-flex justify-content-end">
            <label class="me-2 align-self-center">Search:</label>
            <input type="text" class="form-control form-control-sm" id="searchDapur" style="max-width: 200px;">
          </div>
        </div>
      </div>

      <!-- Table -->
      <?php if (empty($result)) { ?>
        <p>Tidak ada order yang sudah dibayar. Bayar order terlebih dahulu untuk masuk ke dapur.</p>
      <?php } else { ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Kode Order</th>
                <th>Waktu Order</th>
                <th>Menu</th>
                <th>Qty</th>
                <th>Catatan</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($result as $row) : 
                $status_dapur = $row['status_dapur'];
                $statusClass = '';
                $statusText = '';
                
                switch($status_dapur) {
                  case 'diterima':
                    $statusClass = 'bg-warning';
                    $statusText = 'Diproses';
                    break;
                  case 'siap':
                    $statusClass = 'bg-success text-white';
                    $statusText = 'Siap';
                    break;
                  default:
                    $statusClass = 'bg-secondary text-white';
                    $statusText = 'Menunggu';
                }
              ?>
              <tr>
                <td><?= htmlspecialchars($row['kode_order']); ?></td>
                <td><?= date('Y-m-d H:i:s', strtotime($row['waktu_order'])); ?></td>
                <td><?= htmlspecialchars($row['nama_menu'] ?? '-'); ?></td>
                <td><?= htmlspecialchars($row['jumlah']); ?></td>
                <td><?= htmlspecialchars($row['catatan'] ?? '-'); ?></td>
                <td>
                  <span class="badge <?= $statusClass; ?> px-2 py-1">
                    <?= $statusText; ?>
                  </span>
                </td>
                <td>
                  <?php if ($status_dapur == 'menunggu') : ?>
                    <button class="btn btn-primary btn-sm" onclick="updateStatus(<?= $row['id_order_item']; ?>, 'diterima')">
                      Terima
                    </button>
                  <?php elseif ($status_dapur == 'diterima') : ?>
                    <button class="btn btn-secondary btn-sm" onclick="updateStatus(<?= $row['id_order_item']; ?>, 'siap')">
                      Siap Saji
                    </button>
                  <?php else : ?>
                    <span class="badge bg-success">Selesai</span>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1) : ?>
        <nav class="mt-4">
          <ul class="pagination justify-content-center">
            <?php if ($current_page > 1) : ?>
              <li class="page-item">
                <a class="page-link" href="?x=dapur&entries=<?= $records_per_page; ?>&page=<?= $current_page - 1; ?>">Previous</a>
              </li>
            <?php else : ?>
              <li class="page-item disabled"><span class="page-link">Previous</span></li>
            <?php endif; ?>

            <?php
            $start_page = max(1, $current_page - 2);
            $end_page = min($total_pages, $current_page + 2);
            for ($i = $start_page; $i <= $end_page; $i++) :
            ?>
              <li class="page-item <?= ($i == $current_page) ? 'active' : ''; ?>">
                <a class="page-link" href="?x=dapur&entries=<?= $records_per_page; ?>&page=<?= $i; ?>"><?= $i; ?></a>
              </li>
            <?php endfor; ?>

            <?php if ($current_page < $total_pages) : ?>
              <li class="page-item">
                <a class="page-link" href="?x=dapur&entries=<?= $records_per_page; ?>&page=<?= $current_page + 1; ?>">Next</a>
              </li>
            <?php else : ?>
              <li class="page-item disabled"><span class="page-link">Next</span></li>
            <?php endif; ?>
          </ul>
        </nav>
        <?php endif; ?>

      <?php } ?>
    </div>
  </div>
</div>

<script>
// Update status dapur
function updateStatus(idOrderItem, status) {
  const statusText = status === 'diterima' ? 'Terima dan Proses' : 'Tandai Siap Saji';
  if (confirm(`${statusText} item ini?`)) {
    // Add loading state to prevent multiple clicks
    const buttons = document.querySelectorAll('button');
    buttons.forEach(btn => btn.disabled = true);
    
    // Redirect
    window.location.href = 'proses/proses_update_status_dapur.php?id=' + idOrderItem + '&status=' + status;
  }
}

// Search functionality
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('searchDapur');
  const tableRows = document.querySelectorAll('tbody tr');

  if (searchInput) {
    searchInput.addEventListener('input', function() {
      const searchTerm = this.value.toLowerCase();
      tableRows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
      });
    });
  }
});
</script>
