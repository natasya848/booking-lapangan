<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/dashboard-hijau.css') ?>">
</head>
<body class="bg-dashboard">

<div class="container py-5">
  <div class="row mb-4">
    <h3 class="fw-bold text-dashboard">Dashboard Saya</h3>
    <p class="text-muted">Ringkasan aktivitas booking lapangan kamu</p>
  </div>

  <!-- STAT CARDS -->
  <div class="row g-4 mb-5">
    <div class="col-md-3">
      <div class="card shadow-sm border-0 rounded-4 card-dashboard">
        <div class="card-body">
          <h6 class="text-muted">Total Booking</h6>
          <h2 class="fw-bold text-dashboard"><?= $total_booking ?? 0 ?></h2>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card shadow-sm border-0 rounded-4 card-dashboard">
        <div class="card-body">
          <h6 class="text-muted">Booking Selesai</h6>
          <h2 class="fw-bold text-success"><?= $booking_selesai ?? 0 ?></h2>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card shadow-sm border-0 rounded-4 card-dashboard">
        <div class="card-body">
          <h6 class="text-muted">Menunggu Konfirmasi</h6>
          <h2 class="fw-bold text-warning"><?= $booking_pending ?? 0 ?></h2>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card shadow-sm border-0 rounded-4 card-dashboard">
        <div class="card-body">
          <h6 class="text-muted">Total Pengeluaran</h6>
          <h2 class="fw-bold text-primary">Rp <?= number_format($total_pengeluaran ?? 0,0,',','.') ?></h2>
        </div>
      </div>
    </div>
  </div>

  <!-- CHART SECTION -->
  <div class="row g-4">

    <!-- BOOKING BULANAN -->
    <div class="col-md-8">
      <div class="card shadow-sm border-0 rounded-4 card-dashboard">
        <div class="card-body">
          <h5 class="fw-bold mb-3 text-dashboard">Booking Bulanan</h5>
          <canvas id="bookingChart" height="100"></canvas>
        </div>
      </div>
    </div>

    <!-- TIPE LAPANGAN FAVORIT -->
    <div class="col-md-4">
      <div class="card shadow-sm border-0 rounded-4 card-dashboard">
        <div class="card-body">
          <h5 class="fw-bold mb-3 text-dashboard">Jenis Lapangan Favorit</h5>
          <canvas id="fieldTypeChart"></canvas>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // DATA DARI CONTROLLER (CONTOH)
  const bookingBulanan = <?= json_encode($booking_bulanan ?? [2,4,3,5,6,4]) ?>;
  const jenisLapangan = <?= json_encode($jenis_lapangan ?? [5,3]) ?>;

  // BAR CHART - Booking Bulanan
  new Chart(document.getElementById('bookingChart'), {
    type: 'bar',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
      datasets: [{
        label: 'Jumlah Booking',
        data: bookingBulanan,
        backgroundColor: '#66bb6a'
      }]
    },
    options: {
      responsive: true,
      borderRadius: 8,
      plugins: {
        legend: { display: false }
      }
    }
  });

  // DOUGHNUT - Jenis Lapangan
  new Chart(document.getElementById('fieldTypeChart'), {
    type: 'doughnut',
    data: {
      labels: ['Sintetis', 'Vinyl'],
      datasets: [{
        data: jenisLapangan,
        backgroundColor: ['#43a047', '#a5d6a7']
      }]
    },
    options: {
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });
</script>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
