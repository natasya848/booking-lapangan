<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lapangan Bola</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- DATATABLES CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?= base_url('css/dashboard-hijau.css') ?>">

</head>
<body>
<section class="section-hijau">
  <div class="container">
    <div class="col-lg-12 mt-5">
      <div class="card-hijau">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h3 class="judul-halaman mb-1">
              <i class="bi bi-dribbble me-2"></i>Manajemen Lapangan
            </h3>
            <div class="subjudul-halaman">Kelola data lapangan futsal/sepak bola</div>
          </div>

          <a href="<?= base_url('inputlapangan') ?>" class="btn btn-hijau">
            <i class="bi bi-plus-circle me-1"></i> Tambah Lapangan
          </a>
        </div>


        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-hijau">
            <?= session()->getFlashdata('success') ?>
          </div>
        <?php endif; ?>

        <div class="table-responsive">
          <table id="tableLapangan" class="table table-hijau align-middle">
            <thead>
              <tr class="text-center">
                <th>No</th>
                <th>Nama Lapangan</th>
                <th>Jenis</th>
                <th>Harga/Jam</th>
                <th>Status</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no=1; foreach($lapangan as $lp): ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="fw-semibold"><?= $lp['nama_lapangan'] ?></td>
                <td><?= ucfirst($lp['jenis_lapangan']) ?></td>
                <td class="text-end">Rp <?= number_format($lp['harga_per_jam'],0,',','.') ?></td>
                <td class="text-center">
                  <span class="badge status-<?= $lp['status_lapangan'] ?>">
                    <?= ucfirst($lp['status_lapangan']) ?>
                  </span>
                </td>
                <td class="text-muted small"><?= $lp['deskripsi'] ?></td>
                <td class="text-center">
                  <a href="<?= base_url('editlapangan/'.$lp['id_lapangan']) ?>" class="btn btn-sm btn-edit">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <a href="<?= base_url('deletelapangan/'.$lp['id_lapangan']) ?>"
                     class="btn btn-sm btn-hapus"
                     onclick="return confirm('Hapus lapangan ini?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>

              <?php if (empty($lapangan)): ?>
              <tr>
                <td colspan="7" class="text-center text-muted">Belum ada data lapangan</td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- JQUERY (WAJIB untuk DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DATATABLES -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#tableLapangan').DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 5,
        language: {
            search: "Cari Lapangan:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ lapangan",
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


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>