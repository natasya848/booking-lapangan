<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Booking</title>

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

      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-hijau">
          <?= session()->getFlashdata('success') ?>
        </div>
      <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h3 class="judul-halaman mb-1">
              <i class="bi bi-calendar-check me-2"></i>Manajemen Booking Lapangan
            </h3>
            <div class="subjudul-halaman">Kelola semua booking customer</div>
          </div>

          <a href="<?= base_url('/pengaduan') ?>" class="btn btn-hijau">
            <i class="bi bi-plus-circle me-1"></i> Booking Baru
          </a>
        </div>

        <div class="table-responsive">
          <table id="tableBooking" class="table table-hijau align-middle">
            <thead>
              <tr class="text-center">
                <th>No</th>
                <th>Nama Customer</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach($booking as $book): ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= $book->nama_customer ?? 'Customer ' . ($book->id_customer ?? '-') ?></td>
                <td><?= $book->nama_lapangan ?? 'Lapangan ' . ($book->id_lapangan ?? '-') ?></td>
                <td class="text-center"><?= isset($book->tanggal_booking) ? date('d/m/Y', strtotime($book->tanggal_booking)) : '-' ?></td>
                <td class="text-center"><?= isset($book->jam_mulai,$book->jam_selesai) ? $book->jam_mulai . ' - ' . $book->jam_selesai : '-' ?></td>
                <td class="text-end">Rp <?= isset($book->total_harga) ? number_format($book->total_harga,0,',','.') : '0' ?></td>
                <td class="text-center">
                  <?php
                    $status = $book->status_booking ?? 'unknown';
                    ?>
                    <span class="badge badge-<?= $status ?>">
                        <?= ucfirst($status) ?>
                    </span>
                </td>
                <td class="text-center">
                  <div class="d-flex justify-content-center gap-1">
                    <a href="<?= base_url('/manage-pengaduan/detail/'.($book->id_booking ?? 0)) ?>" class="btn btn-sm btn-hijau">
                      <i class="bi bi-eye"></i>
                    </a>

                    <?php if($status === 'pending' && empty($book->bukti_pembayaran)): ?>
                      <a href="<?= base_url('/manage-pengaduan/bayar/'.$book->id_booking) ?>" class="btn btn-sm btn-biru">
                        <i class="bi bi-credit-card"></i>
                      </a>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>

              <?php if(empty($booking)): ?>
              <tr>
                <td colspan="8" class="text-center text-muted">Belum ada data booking</td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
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

<script>
$(document).ready(function () {
    $('#tableBooking').DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 5,
        language: {
            search: "Cari Booking:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ booking",
            paginate: {
                first: "Awal",
                last: "Akhir",
                next: "›",
                previous: "‹"
            },
            zeroRecords: "Data tidak ditemukan",
        },
        columnDefs: [
            { orderable: false, targets: [6] } // kolom Aksi tidak bisa disort
        ]
    });
});
</script>

