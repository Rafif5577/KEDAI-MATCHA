<?php
include "proses/connect.php";

// Pagination settings
$records_per_page = isset($_GET['entries']) ? (int)$_GET['entries'] : 10;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;

if ($current_page < 1) $current_page = 1;

// Get total records - hanya order yang sudah dibayar
$count_stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total FROM tb_order WHERE status = 'dibayar'");
mysqli_stmt_execute($count_stmt);
$count_result = mysqli_stmt_get_result($count_stmt);
$total_records = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_records / $records_per_page);
mysqli_stmt_close($count_stmt);

// Get order data
$result = [];
$query_stmt = mysqli_prepare($conn, "SELECT * FROM tb_order WHERE status = 'dibayar' ORDER BY waktu_order DESC LIMIT ?, ?");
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
      Halaman Report
    </div>
    <div class="card-body">
      <!-- Entries and Search -->
      <div class="row mb-3">
        <div class="col-md-6">
          <div class="d-flex align-items-center">
            <select class="form-select form-select-sm" style="width: auto;" onchange="window.location.href='index.php?x=report&entries='+this.value">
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
            <input type="text" class="form-control form-control-sm" id="searchReport" style="max-width: 200px;">
          </div>
        </div>
      </div>

      <!-- Table -->
      <?php if (empty($result)) { ?>
        <p>Belum ada laporan order yang dibayar</p>
      <?php } else { ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Kode Order</th>
                <th>Waktu Order</th>
                <th>Waktu Bayar</th>
                <th>Pelanggan</th>
                <th>Meja</th>
                <th>Total Harga</th>
                <th>Pelayan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($result as $row) : ?>
              <tr>
                <td><?= htmlspecialchars($row['kode_order']); ?></td>
                <td><?= date('Y-m-d H:i:s', strtotime($row['waktu_order'])); ?></td>
                <td><?= isset($row['waktu_bayar']) ? date('Y-m-d H:i:s', strtotime($row['waktu_bayar'])) : date('Y-m-d H:i:s', strtotime($row['updated_at'])); ?></td>
                <td><?= htmlspecialchars($row['pelanggan']); ?></td>
                <td><?= htmlspecialchars($row['meja']); ?></td>
                <td><?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                <td><?= htmlspecialchars($row['pelayan']); ?></td>
                <td>
                  <a href="index.php?x=viewitem&kode_order=<?= urlencode($row['kode_order']); ?>&meja=<?= urlencode($row['meja']); ?>&pelanggan=<?= urlencode($row['pelanggan']); ?>" 
                     class="btn btn-info btn-sm rounded-circle d-flex align-items-center justify-content-center"
                     style="width: 35px; height: 35px;">
                    <i class="bi bi-eye text-white"></i>
                  </a>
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
                <a class="page-link" href="index.php?x=report&entries=<?= $records_per_page; ?>&page=<?= $current_page - 1; ?>">Previous</a>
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
                <a class="page-link" href="index.php?x=report&entries=<?= $records_per_page; ?>&page=<?= $i; ?>"><?= $i; ?></a>
              </li>
            <?php endfor; ?>

            <?php if ($current_page < $total_pages) : ?>
              <li class="page-item">
                <a class="page-link" href="index.php?x=report&entries=<?= $records_per_page; ?>&page=<?= $current_page + 1; ?>">Next</a>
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
// Search functionality
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('searchReport');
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