<?php
include "proses/connect.php";

// Ambil jumlah data per halaman
$records_per_page = isset($_GET['entries']) ? (int) $_GET['entries'] : 10;
$current_page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($current_page - 1) * $records_per_page;
if ($current_page < 1) $current_page = 1;

// Hitung total data
$count_query = $conn->query("SELECT COUNT(*) as total FROM tb_order");
$total_records = $count_query->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// Ambil data order (dengan limit dan offset)
$query_stmt = $conn->prepare("SELECT * FROM tb_order ORDER BY waktu_order DESC LIMIT ?, ?");
$query_stmt->bind_param("ii", $offset, $records_per_page);
$query_stmt->execute();
$query_result = $query_stmt->get_result();

$result = [];
while ($record = $query_result->fetch_assoc()) {
  $result[] = $record;
}
$query_stmt->close();

// Fungsi buat kode order otomatis
function generateKodeOrder()
{
  return date('ymdHis') . rand(100, 999);
}
$kode_order_baru = generateKodeOrder();
?>

<div class="col-lg-9 mt-2">
  <div class="card">
    <div class="card-header fw-bold">
      Halaman Order
    </div>
    <div class="card-body">
      <!-- Tombol tambah -->
      <div class="row mb-3">
        <div class="col d-flex justify-content-end">
          <button class="btn btn-primary" id="btn-add" data-bs-toggle="modal" data-bs-target="#ModalTambahOrder">
            <i class="bi bi-plus-circle me-1"></i> Tambah Order
          </button>
        </div>
      </div>

      <!-- Modal Tambah Order -->
      <div class="modal fade" id="ModalTambahOrder" tabindex="-1" aria-labelledby="ModalTambahOrderLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="ModalTambahOrderLabel">Tambah Order Makanan dan Minuman</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form id="formTambahOrder" class="needs-validation" novalidate action="proses/proses_input_order.php"
                method="POST">
                <div class="row g-3">
                  <div class="col-md-4">
                    <label for="kode_order" class="form-label">Kode Order</label>
                    <input type="text" class="form-control" id="kode_order" name="kode_order"
                      value="<?= $kode_order_baru; ?>" readonly>
                  </div>
                  <div class="col-md-4">
                    <label for="meja" class="form-label">Meja</label>
                    <input type="number" class="form-control" id="meja" name="meja" required min="1">
                    <div class="invalid-feedback">Nomor meja wajib diisi.</div>
                  </div>
                  <div class="col-md-4">
                    <label for="pelanggan" class="form-label">Nama Pelanggan</label>
                    <input type="text" class="form-control" id="pelanggan" name="pelanggan" required>
                    <div class="invalid-feedback">Nama pelanggan wajib diisi.</div>
                  </div>
                </div>
                <div class="modal-footer mt-3">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                  <button type="submit" class="btn btn-primary" name="input_order_validate" value="12345">Buat
                    Order</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Show entries dan search -->
      <div class="row mb-3">
        <div class="col-md-6">
          <div class="d-flex align-items-center">
            <label class="me-2">Show</label>
            <select class="form-select form-select-sm" style="width: auto;"
              onchange="window.location.href='?entries='+this.value">
              <option value="10" <?= $records_per_page == 10 ? 'selected' : ''; ?>>10</option>
              <option value="25" <?= $records_per_page == 25 ? 'selected' : ''; ?>>25</option>
              <option value="50" <?= $records_per_page == 50 ? 'selected' : ''; ?>>50</option>
              <option value="100" <?= $records_per_page == 100 ? 'selected' : ''; ?>>100</option>
            </select>
            <span class="ms-2">entries</span>
          </div>
        </div>
        <div class="col-md-6">
          <div class="input-group">
            <span class="input-group-text">Search:</span>
            <input type="text" class="form-control" id="searchOrder" placeholder="Cari order...">
          </div>
        </div>
      </div>

      <!-- Tabel Data Order -->
      <?php if (empty($result)) { ?>
        <p class="text-center text-muted">Data Order tidak ada.</p>
      <?php } else { ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr class="text-center">
                <th>No</th>
                <th>Kode Order</th>
                <th>Pelanggan</th>
                <th>Meja</th>
                <th>Total Harga</th>
                <th>Pelayan</th>
                <th>Status</th>
                <th>Waktu Order</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = $offset + 1;
              foreach ($result as $row) {
                $kode_order = $row['kode_order'] ?? '';
                $statusText = $row['status'] ?? '';
                switch ($statusText) {
                  case 'dibayar':
                    $statusClass = 'bg-success text-white';
                    break;
                  case 'diproses':
                    $statusClass = 'bg-warning';
                    break;
                  case 'selesai':
                    $statusClass = 'bg-info text-white';
                    break;
                  default:
                    $statusClass = 'bg-secondary text-white';
                }
                ?>
                <tr class="text-center">
                  <td><?= $no++; ?></td>
                  <td><?= htmlspecialchars($kode_order); ?></td>
                  <td><?= htmlspecialchars($row['pelanggan'] ?? ''); ?></td>
                  <td><?= htmlspecialchars($row['meja'] ?? ''); ?></td>
                  <td><?= number_format($row['total_harga'] ?? 0, 0, ',', '.'); ?></td>
                  <td><?= htmlspecialchars($row['pelayan'] ?? ''); ?></td>
                  <td>
                    <span class="badge <?= $statusClass; ?> px-2 py-1">
                      <?= htmlspecialchars($statusText ?: 'belum diproses'); ?>
                    </span>
                  </td>
                  <td><?= htmlspecialchars($row['waktu_order'] ?? '-'); ?></td>
                  <td class="d-flex justify-content-center gap-2">
                    <!-- Lihat item -->
                    <a href="index.php?x=orderitem&kode_order=<?= urlencode($kode_order); ?>&meja=<?= urlencode($row['meja']); ?>&pelanggan=<?= urlencode($row['pelanggan']); ?>"
                      class="btn btn-info btn-sm d-flex align-items-center justify-content-center"
                      style="width:40px; height:40px; border-radius:10px;" title="Lihat Item">
                      <i class="bi bi-eye fs-5 text-white"></i>
                    </a>

                    <!-- Edit -->
                    <a href="index.php?x=edit_order&kode_order=<?= urlencode($kode_order); ?>"
                      class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                      style="width:40px; height:40px; border-radius:10px;" title="Edit Order">
                      <i class="bi bi-pencil-square fs-5 text-dark"></i>
                    </a>

                    <!-- Hapus -->
                    <a href="index.php?x=delete_order&kode_order=<?= urlencode($kode_order); ?>"
                      onclick="return confirm('Yakin ingin menghapus order <?= htmlspecialchars($kode_order); ?> ?');"
                      class="btn btn-danger btn-sm d-flex align-items-center justify-content-center"
                      style="width:40px; height:40px; border-radius:10px;" title="Hapus Order">
                      <i class="bi bi-trash fs-5 text-white"></i>
                    </a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
          <nav class="mt-4">
            <ul class="pagination justify-content-center">
              <?php if ($current_page > 1): ?>
                <li class="page-item">
                  <a class="page-link" href="index.php?x=order&entries=<?= $records_per_page; ?>&page=<?= $current_page - 1; ?>">Previous</a>
                </li>
              <?php else: ?>
                <li class="page-item disabled"><span class="page-link">Previous</span></li>
              <?php endif; ?>

              <?php
              $start_page = max(1, $current_page - 2);
              $end_page = min($total_pages, $current_page + 2);
              for ($i = $start_page; $i <= $end_page; $i++):
                ?>
                <li class="page-item <?= ($i == $current_page) ? 'active' : ''; ?>">
                  <a class="page-link" href="index.php?x=order&entries=<?= $records_per_page; ?>&page=<?= $i; ?>"><?= $i; ?></a>
                </li>
              <?php endfor; ?>

              <?php if ($current_page < $total_pages): ?>
                <li class="page-item">
                  <a class="page-link" href="index.php?x=order&entries=<?= $records_per_page; ?>&page=<?= $current_page + 1; ?>">Next</a>
                </li>
              <?php else: ?>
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
  // Validasi form tambah order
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

  // Fitur pencarian
  document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchOrder');
    const tableRows = document.querySelectorAll('tbody tr');

    if (searchInput) {
      searchInput.addEventListener('input', function () {
        const searchTerm = this.value.toLowerCase();
        tableRows.forEach(row => {
          const text = row.textContent.toLowerCase();
          row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
      });
    }

    console.log('✅ Order page loaded - versi perbaikan dengan validasi & konfirmasi hapus');
  });
</script>
