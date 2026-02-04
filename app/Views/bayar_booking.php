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

<section class="page-wrapper">
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <div class="card card-green shadow-sm">
          <div class="card-header-green">
            <h4 class="mb-0">Pembayaran Booking</h4>
          </div>

          <div class="card-body">

            <!-- DETAIL BOOKING -->
            <div class="table-responsive mb-4">
              <table class="table table-green-detail align-middle">
                <tr>
                  <td class="label">ID Booking</td>
                  <td>#<?= str_pad($booking->id_booking, 6, '0', STR_PAD_LEFT) ?></td>
                </tr>
                <tr>
                  <td class="label">Nama Customer</td>
                  <td><?= $booking->nama_customer ?></td>
                </tr>
                <tr>
                  <td class="label">Lapangan</td>
                  <td>
                    <strong><?= $booking->nama_lapangan ?></strong><br>
                    <span class="badge badge-green-soft"><?= ucfirst($booking->jenis_lapangan) ?></span>
                  </td>
                </tr>
                <tr>
                  <td class="label">Tanggal Booking</td>
                  <td><?= date('l, d F Y', strtotime($booking->tanggal_booking)) ?></td>
                </tr>
                <tr>
                  <td class="label">Waktu</td>
                  <td>
                    <?= date('H:i', strtotime($booking->jam_mulai)) ?> - <?= date('H:i', strtotime($booking->jam_selesai)) ?>
                    <br><small class="text-muted">
                      Durasi: <?= round((strtotime($booking->jam_selesai) - strtotime($booking->jam_mulai))/3600,1) ?> jam
                    </small>
                  </td>
                </tr>
                <tr>
                  <td class="label">Total Harga</td>
                  <td class="price-highlight">
                    Rp <?= number_format($booking->total_harga,0,',','.') ?>
                  </td>
                </tr>
              </table>
            </div>

            <!-- FORM UPLOAD -->
            <div class="payment-box">
              <h5 class="section-title">Upload Bukti Pembayaran</h5>

              <form action="<?= base_url('/manage-pengaduan/simpan-bukti') ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_booking" value="<?= $booking->id_booking ?>">

                <div class="mb-3">
                  <label class="form-label">Metode Pembayaran</label>
                  <select name="metode_pembayaran" class="form-control form-green" required>
                    <option value="">-- Pilih Metode --</option>
                    <option value="VA Bank">Virtual Account Bank</option>
                    <option value="GoPay">GoPay</option>
                    <option value="OVO">OVO</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label">Upload Bukti Pembayaran</label>
                  <input type="file" name="bukti_pembayaran" class="form-control form-green" accept="image/*" required>
                </div>

                <div class="d-flex gap-2 mt-3">
                  <button type="submit" class="btn btn-green">
                    <i class="fas fa-upload me-1"></i> Kirim Bukti
                  </button>
                  <a href="<?= base_url('/manage-booking') ?>" class="btn btn-outline-green">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                  </a>
                </div>
              </form>
            </div>

          </div>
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