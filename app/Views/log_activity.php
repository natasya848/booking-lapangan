<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Log</title>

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
            <i class="bi bi-clock-history me-2"></i>Activity Logs
          </h3>
          <span class="subjudul-halaman">Riwayat aktivitas pengguna sistem</span>
        </div>

        <div class="table-responsive">
            <table id="tableLogs" class="table table-hijau align-middle">
                <thead>
                <tr class="text-center">
                    <th>Tanggal & Waktu</th>
                    <th>Username</th>
                    <th>Level</th>
                    <th>Aktivitas</th>
                    <th>IP Address</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= date('d M Y H:i:s', strtotime($log->happens_at)) ?></td>
                    <td class="fw-semibold"><?= esc($log->username) ?></td>
                    <td class="text-center">
                        <span class="level-badge <?= strtolower($log->nama_level) ?>">
                            <?= esc($log->nama_level) ?>
                        </span>
                    </td>
                    <td class="text-muted small"><?= esc($log->what_happen) ?></td>
                    <td class="text-center"><code><?= esc($log->ip_address) ?></code></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>


                <?php if (isset($pagination) && $pagination['total'] > 0): ?>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted">
                            Menampilkan <?= ($pagination['current_page'] - 1) * $pagination['per_page'] + 1 ?> 
                            sampai <?= min($pagination['current_page'] * $pagination['per_page'], $pagination['total']) ?> 
                            dari <?= $pagination['total'] ?> data
                        </div>
                        <nav>
                            <ul class="pagination mb-0">
                                <?php if ($pagination['current_page'] > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $pagination['current_page'] - 1 ?>&per_page=<?= $pagination['per_page'] ?>" tabindex="-1">
                                            <i class="bi bi-chevron-left"></i> Sebelumnya
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <?php
                                $startPage = max(1, $pagination['current_page'] - 2);
                                $endPage = min($pagination['last_page'], $pagination['current_page'] + 2);
                                
                                if ($startPage > 1) {
                                    echo '<li class="page-item"><a class="page-link" href="?page=1&per_page=' . $pagination['per_page'] . '">1</a></li>';
                                    if ($startPage > 2) {
                                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                    }
                                }
                                
                                for ($i = $startPage; $i <= $endPage; $i++):
                                ?>
                                    <li class="page-item <?= $i == $pagination['current_page'] ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>&per_page=<?= $pagination['per_page'] ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                                
                                <?php
                                if ($endPage < $pagination['last_page']) {
                                    if ($endPage < $pagination['last_page'] - 1) {
                                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                                    }
                                    echo '<li class="page-item"><a class="page-link" href="?page=' . $pagination['last_page'] . '&per_page=' . $pagination['per_page'] . '">' . $pagination['last_page'] . '</a></li>';
                                }
                                ?>
                                
                                <?php if ($pagination['current_page'] < $pagination['last_page']): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $pagination['current_page'] + 1 ?>&per_page=<?= $pagination['per_page'] ?>">
                                            Selanjutnya <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <label class="form-label mb-0 me-2">Tampilkan:</label>
                                <select class="form-select form-select-sm" style="width: auto;" onchange="window.location.href='?page=1&per_page='+this.value">
                                    <option value="10" <?= $pagination['per_page'] == 10 ? 'selected' : '' ?>>10</option>
                                    <option value="25" <?= $pagination['per_page'] == 25 ? 'selected' : '' ?>>25</option>
                                    <option value="50" <?= $pagination['per_page'] == 50 ? 'selected' : '' ?>>50</option>
                                    <option value="100" <?= $pagination['per_page'] == 100 ? 'selected' : '' ?>>100</option>
                                </select>
                                <span class="ms-2 text-muted">data per halaman</span>
                            </div>
                        </div>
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
