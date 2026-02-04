<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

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
              <i class="bi bi-people-fill me-2"></i>Manajemen User
            </h3>
            <div class="subjudul-halaman">Kelola akun pengguna sistem</div>
          </div>

          <a href="<?= base_url('user/create') ?>" class="btn btn-hijau">
            <i class="bi bi-plus-circle me-1"></i> Tambah User
          </a>
        </div>

        <div class="table-responsive">
          <table id="tableUser" class="table table-hijau align-middle">
            <thead>
              <tr class="text-center">
                <th>No</th>
                <th>Foto</th>
                <th>Username</th>
                <th>Email</th>
                <th>Level</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no=1; foreach($users as $u): ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="text-center">
                  <?php if ($u['foto']): ?>
                    <img src="<?= base_url('uploads/user/'.$u['foto']) ?>" class="rounded-circle" width="40" height="40" style="object-fit:cover;">
                  <?php else: ?>
                    <i class="bi bi-person-circle fs-3 text-secondary"></i>
                  <?php endif; ?>
                </td>
                <td class="fw-semibold"><?= esc($u['username']) ?></td>
                <td><?= esc($u['email']) ?></td>
                <td class="text-center">
                  <span class="badge bg-success"><?= esc($u['nama_level']) ?></span>
                </td>
                <td class="text-center">
                  <a href="<?= base_url('user/edit/'.$u['id_user']) ?>" class="btn btn-sm btn-edit">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <a href="<?= base_url('user/delete/'.$u['id_user']) ?>" 
                     class="btn btn-sm btn-hapus"
                     onclick="return confirm('Hapus user ini?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>

              <?php if (empty($users)): ?>
              <tr>
                <td colspan="6" class="text-center text-muted">Belum ada data user</td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</section>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#tableUser').DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 5,
        language: {
            search: "Cari User:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ user",
            paginate: {
                first: "Awal",
                last: "Akhir",
                next: "›",
                previous: "‹"
            },
            zeroRecords: "Data tidak ditemukan",
        },
        columnDefs: [
            { orderable: false, targets: [1,5] }
        ]
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
