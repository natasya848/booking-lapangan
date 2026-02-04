<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>My Logs</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">\
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="<?= base_url('css/dashboard-hijau.css') ?>">

</head>
<body>

<section class="section-hijau">
  <div class="container">
    <div class="col-lg-12 mt-5">
      <div class="card-hijau">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <h3 class="judul-halaman">
            <i class="bi bi-person-lines-fill me-2"></i>Aktivitas Saya
          </h3>
          <span class="subjudul-halaman">Riwayat aktivitas Anda dalam sistem</span>
        </div>

        <?php if (empty($logs)): ?>
          <div class="alert alert-hijau">
            Tidak ada data aktivitas yang ditemukan.
          </div>
        <?php else: ?>

        <div class="table-responsive">
          <table id="tableAktivitasSaya" class="table table-hijau align-middle">
            <thead>
              <tr class="text-center">
                <th>Tanggal & Waktu</th>
                <th>Aktivitas</th>
                <th>IP Address</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($logs as $log): ?>
              <tr>
                <td class="text-center">
                  <?= date('d M Y H:i:s', strtotime($log->happens_at)) ?>
                </td>
                <td class="text-muted small"><?= esc($log->what_happen) ?></td>
                <td class="text-center"><code><?= esc($log->ip_address) ?></code></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <?php endif; ?>

      </div>
    </div>
  </div>
</section>

<!-- JQUERY (WAJIB buat DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DATATABLES -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#tableAktivitasSaya').DataTable({
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            zeroRecords: "Tidak ada data ditemukan",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            paginate: {
                first: "Awal",
                last: "Akhir",
                next: "›",
                previous: "‹"
            }
        }
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>
