<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Booking</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="<?= base_url('css/dashboard-hijau.css') ?>">

</head>
<body>

<section class="page-wrapper">
  <div class="container py-4">

    <div class="card card-green shadow-sm">
      <div class="card-header-green">
        <h4 class="mb-0">Edit Booking Lapangan</h4>
      </div>

      <div class="card-body">
        <form action="<?= base_url('/manage-pengaduan/update') ?>" method="POST">
          <input type="hidden" name="id_booking" value="<?= $booking->id_booking ?>">

          <div class="row g-3">

            <div class="col-md-6">
              <label class="form-label">Pilih Lapangan</label>
              <select class="form-control form-green" id="id_lapangan" name="id_lapangan" required onchange="updatePrice()">
                <option value="">-- Pilih Lapangan --</option>
                <?php foreach($lapangan as $field): ?>
                  <option value="<?= $field['id_lapangan'] ?>"
                          data-price="<?= $field['harga_per_jam'] ?>"
                          data-type="<?= $field['jenis_lapangan'] ?>"
                          <?= ($field['id_lapangan'] == $booking->id_lapangan) ? 'selected' : '' ?>>
                    <?= $field['nama_lapangan'] ?> - <?= ucfirst($field['jenis_lapangan']) ?>
                    (Rp <?= number_format($field['harga_per_jam'], 0, ',', '.') ?>/jam)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Tanggal Booking</label>
              <input type="date" class="form-control form-green" name="tanggal_booking"
                     id="tanggal_booking" min="<?= date('Y-m-d') ?>"
                     value="<?= date('Y-m-d', strtotime($booking->tanggal_booking)) ?>"
                     required onchange="checkAvailability()">
            </div>

            <div class="col-md-6">
              <label class="form-label">Jam Mulai</label>
              <input type="time" class="form-control form-green" name="jam_mulai"
                     id="jam_mulai" value="<?= date('H:i', strtotime($booking->jam_mulai)) ?>"
                     required onchange="updatePrice(); checkAvailability()">
            </div>

            <div class="col-md-6">
              <label class="form-label">Jam Selesai</label>
              <input type="time" class="form-control form-green" name="jam_selesai"
                     id="jam_selesai" value="<?= date('H:i', strtotime($booking->jam_selesai)) ?>"
                     required onchange="updatePrice(); checkAvailability()">
            </div>

            <div class="col-md-6">
              <label class="form-label">Total Harga</label>
              <input type="text" class="form-control form-green readonly"
                     id="total_harga" readonly
                     value="Rp <?= number_format($booking->total_harga, 0, ',', '.') ?>">
            </div>

            <div class="col-12">
              <label class="form-label">Catatan (Opsional)</label>
              <textarea class="form-control form-green" name="catatan" rows="3"
                placeholder="Tambahkan catatan khusus..."><?= $booking->catatan ?></textarea>
            </div>

            <div class="col-12">
              <div id="availability-status" class="mb-2"></div>

              <button type="submit" class="btn btn-green" id="submit-btn">Update Booking</button>
              <button type="reset" class="btn btn-outline-green">Reset</button>
              <button type="button" onclick="window.history.back()" class="btn btn-outline-dark">Kembali</button>
            </div>

          </div>
        </form>
      </div>
    </div>

  </div>
</section>
<!-- JQUERY -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DATATABLES -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<!-- BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>