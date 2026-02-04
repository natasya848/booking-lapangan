<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Booking</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    
    <link rel="stylesheet" href="<?= base_url('css/dashboard-hijau.css') ?>">

</head>
<body>

<section class="d-flex align-items-center justify-content-center pb-5 pt-5 bg-dashboard">
  <div class="container">
    <div class="col-lg-10 col-12 mx-auto mt-5">
      <div class="card shadow-lg border-0 card-dashboard">
        <div class="card-body p-4">

          <h3 class="fw-bold text-dashboard mb-4">Booking Lapangan Soccer</h3>

          <form action="<?= base_url('/pengaduan/input') ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_customer" value="<?= session()->get('id_customer') ?>">

            <div class="row g-3">

              <div class="col-md-6">
                <label class="form-label">Pilih Lapangan</label>
                <select class="form-select input-dashboard" id="id_lapangan" name="id_lapangan" required onchange="updatePrice()">
                  <option value="">-- Pilih Lapangan --</option>
                  <?php foreach($lapangan as $field): ?>
                    <option value="<?= $field['id_lapangan'] ?>"
                            data-price="<?= $field['harga_per_jam'] ?>"
                            data-type="<?= $field['jenis_lapangan'] ?>">
                      <?= $field['nama_lapangan'] ?> - <?= ucfirst($field['jenis_lapangan']) ?>
                      (Rp <?= number_format($field['harga_per_jam'], 0, ',', '.') ?>/jam)
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label">Tanggal Booking</label>
                <input type="date" class="form-control input-dashboard" name="tanggal_booking" id="tanggal_booking" min="<?= date('Y-m-d') ?>" required onchange="checkAvailability()">
              </div>

              <div class="col-md-6">
                <label class="form-label">Jam Mulai</label>
                <input type="time" class="form-control input-dashboard" name="jam_mulai" id="jam_mulai" required onchange="updatePrice(); checkAvailability()">
              </div>

              <div class="col-md-6">
                <label class="form-label">Jam Selesai</label>
                <input type="time" class="form-control input-dashboard" name="jam_selesai" id="jam_selesai" required onchange="updatePrice(); checkAvailability()">
              </div>

              <div class="col-md-6">
                <label class="form-label">Total Harga</label>
                <input type="text" class="form-control bg-light" id="total_harga" readonly value="Rp 0">
              </div>

              <div class="col-12">
                <label class="form-label">Catatan (Opsional)</label>
                <textarea class="form-control input-dashboard" name="catatan" rows="3" placeholder="Tambahkan catatan khusus..."></textarea>
              </div>

              <div class="col-12">
                <div id="availability-status" class="mb-2 small"></div>

                <button type="submit" class="btn btn-dashboard me-2" id="submit-btn">
                  Booking Sekarang
                </button>

                <button type="reset" class="btn btn-secondary me-2">
                  Reset
                </button>

                <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
                  Kembali
                </button>
              </div>

            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>
