<div class="col-lg-9 mt-2">
  <!-- Carousel -->
  <div id="carouselKedaiMatcha" class="carousel slide mb-3" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselKedaiMatcha" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#carouselKedaiMatcha" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#carouselKedaiMatcha" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner rounded">
      <div class="carousel-item active">
        <img src="https://images.unsplash.com/photo-1594007759138-855170ec8dc0?w=800&h=300&fit=crop" class="d-block w-100" alt="Nasi Lemak" style="height: 300px; object-fit: cover;">
        <div class="carousel-caption d-md-block" style="background-color: rgba(0,0,0,0.5); padding: 10px; border-radius: 5px;">
          <h5>Nasi Lemak</h5>
          <p>Toping terupuk udang dan ikan mujair</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&h=300&fit=crop" class="d-block w-100" alt="Makanan 2" style="height: 300px; object-fit: cover;">
        <div class="carousel-caption d-md-block" style="background-color: rgba(0,0,0,0.5); padding: 10px; border-radius: 5px;">
          <h5>Menu Spesial</h5>
          <p>Berbagai menu favorit pilihan</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=800&h=300&fit=crop" class="d-block w-100" alt="Makanan 3" style="height: 300px; object-fit: cover;">
        <div class="carousel-caption d-md-block" style="background-color: rgba(0,0,0,0.5); padding: 10px; border-radius: 5px;">
          <h5>Hidangan Lezat</h5>
          <p>Cita rasa yang tak terlupakan</p>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselKedaiMatcha" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselKedaiMatcha" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- Deskripsi Aplikasi -->
  <div class="card mb-3">
    <div class="card-body text-center">
      <h4 class="card-title mb-3">🍵 KEDAI MATCHA - MINUMAN DAN MAKANAN MATCHA</h4>
      <p class="card-text">
        Selamat datang di Kedai Matcha! Nikmati berbagai macam minuman dan makanan matcha berkualitas tinggi. Pesan dengan mudah, bayar dan lacak pesanan Anda melalui aplikasi ini. Rasakan kesegaran matcha premium di setiap sajian.
      </p>
      <a href="order" class="btn btn-primary btn-lg">Buat Order</a>
    </div>
  </div>

  <!-- Chart Jumlah Porsi Terjual -->
  <div class="card">
    <div class="card-body">
      <h5 class="card-title mb-4">Laporan Penjualan</h5>
      <canvas id="salesChart" style="max-height: 400px;"></canvas>
    </div>
  </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data untuk chart (contoh data)
const ctx = document.getElementById('salesChart');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: [
      'Matcha Latte', 'Iced Matcha', 'Matcha Frappe', 'Matcha Tiramisu', 'Matcha Cheesecake', 'Matcha Mochi',
      'Matcha Affogato', 'Matcha Brownies', 'Matcha Smoothie Bowl', 'Matcha Croissant'
    ],
    datasets: [{
      label: 'Jumlah Porsi Terjual',
      data: [
        1850, 2260, 1930, 870, 940, 1120, 760, 680, 540, 450
      ],
      backgroundColor: [
        '#7CB342', '#AED581', '#66BB6A', '#81C784', '#A5D6A7',
        '#9CCC65', '#8BC34A', '#76D275', '#4CAF50', '#5DAE61'
      ],
      borderWidth: 1
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: true,
    scales: {
      y: {
        beginAtZero: true,
        ticks: {
          callback: function(value) {
            return value.toLocaleString();
          }
        }
      },
      x: {
        ticks: {
          maxRotation: 90,
          minRotation: 45,
          font: {
            size: 9
          }
        }
      }
    },
    plugins: {
      legend: {
        display: true,
        position: 'top'
      },
      tooltip: {
        callbacks: {
          label: function(context) {
            return context.dataset.label + ': ' + context.parsed.y.toLocaleString();
          }
        }
      }
    }
  }
});
</script>