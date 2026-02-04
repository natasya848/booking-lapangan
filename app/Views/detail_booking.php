<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Booking</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="<?= base_url('css/dashboard-hijau.css') ?>">

</head>
<body>


<section class="section-hijau">
  <div class="container">
    <div class="col-lg-12 mt-5">
      <div class="card-hijau">

        <div class="mb-4">
          <h3 class="judul-halaman">
            <i class="bi bi-receipt me-2"></i>Detail Booking Lapangan
          </h3>
          <div class="subjudul-halaman">Informasi lengkap reservasi customer</div>
        </div>

        <div class="row">
          <div class="col-md-8">
            <table class="table table-hijau align-middle">
              <tbody>
                <tr>
                  <th width="30%">ID Booking</th>
                  <td>#<?= str_pad($booking->id_booking, 6, '0', STR_PAD_LEFT) ?></td>
                </tr>
                <tr>
                  <th>Nama Customer</th>
                  <td><?= $booking->nama_customer ?></td>
                </tr>
                <tr>
                  <th>Lapangan</th>
                  <td>
                    <strong><?= $booking->nama_lapangan ?></strong><br>
                    <small class="text-muted">Tipe: <?= ucfirst($booking->jenis_lapangan) ?></small>
                  </td>
                </tr>
                <tr>
                  <th>Tanggal Booking</th>
                  <td><?= date('l, d F Y', strtotime($booking->tanggal_booking)) ?></td>
                </tr>
                <tr>
                  <th>Waktu</th>
                  <td>
                    <?= date('H:i', strtotime($booking->jam_mulai)) ?> - <?= date('H:i', strtotime($booking->jam_selesai)) ?><br>
                    <small class="text-muted">
                      Durasi: <?= round((strtotime($booking->jam_selesai) - strtotime($booking->jam_mulai)) / 3600, 1) ?> jam
                    </small>
                  </td>
                </tr>
                <tr>
                  <th>Harga per Jam</th>
                  <td>Rp <?= number_format($booking->harga_per_jam, 0, ',', '.') ?></td>
                </tr>
                <tr>
                  <th>Total Harga</th>
                  <td class="fw-bold text-success fs-5">
                    Rp <?= number_format($booking->total_harga, 0, ',', '.') ?>
                  </td>
                </tr>
                <tr>
                  <th>Status</th>
                  <td>
                    <span class="badge badge-<?= $booking->status_booking ?>">
                      <?= ucfirst($booking->status_booking) ?>
                    </span>
                  </td>
                </tr>

              <?php if ($booking->catatan): ?>
              <tr>
                <td style="padding: 12px; font-weight: 600; background-color: #f8f9fa;">Catatan</td>
                <td style="padding: 12px;"><?= nl2br($booking->catatan) ?></td>
              </tr>
              <?php endif; ?>
              <tr>
                <td style="padding: 12px; font-weight: 600; background-color: #f8f9fa;">Tanggal Dibuat</td>
                <td style="padding: 12px;"><?= date('d/m/Y H:i', strtotime($booking->created_at)) ?></td>
              </tr>
              <?php if ($booking->updated_at): ?>
              <tr>
                <td style="padding: 12px; font-weight: 600; background-color: #f8f9fa;">Terakhir Diupdate</td>
                <td style="padding: 12px;"><?= date('d/m/Y H:i', strtotime($booking->updated_at)) ?></td>
              </tr>
              <?php endif; ?>
            </table>
          </div>
          
          <div class="col-md-4">
            <div class="card-hijau p-3">
  <h5 class="mb-3"><i class="bi bi-credit-card me-2"></i>Informasi Pembayaran</h5>

  <p class="mb-2"><strong>Status:</strong><br>
    <span class="badge badge-<?= $booking->status_booking ?>">
      <?= ucfirst($booking->status_booking) ?>
    </span>
  </p>

  <?php if ($booking->bukti_pembayaran): ?>
  <p class="mb-3">
    <strong>Bukti Pembayaran:</strong><br>
    <a href="<?= base_url('uploads/'.$booking->bukti_pembayaran) ?>" target="_blank" class="btn btn-biru btn-sm">
      <i class="bi bi-eye"></i> Lihat Bukti
    </a>
  </p>
  <?php endif; ?>

  <div class="ringkasan-box">
    <h6 class="fw-bold mb-2">Ringkasan Biaya</h6>
    <div class="d-flex justify-content-between">
      <span>Harga/Jam</span>
      <span>Rp <?= number_format($booking->harga_per_jam, 0, ',', '.') ?></span>
    </div>
    <div class="d-flex justify-content-between">
      <span>Durasi</span>
      <span><?= round((strtotime($booking->jam_selesai) - strtotime($booking->jam_mulai)) / 3600, 1) ?> jam</span>
    </div>
    <hr>
    <div class="d-flex justify-content-between fw-bold text-success">
      <span>Total</span>
      <span>Rp <?= number_format($booking->total_harga, 0, ',', '.') ?></span>
    </div>
  </div>
</div>

          </div>
        </div>

        <div class="text-center mt-4">
  <a href="<?= base_url('/manage-booking') ?>" class="btn btn-hijau me-2">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>

  <?php if ($booking->status_booking === 'pending'): ?>
    <a href="<?= base_url('/manage-pengaduan/edit/'.$booking->id_booking) ?>" class="btn btn-warning">
      <i class="bi bi-pencil"></i> Edit
    </a>
  <?php endif; ?>
</div>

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