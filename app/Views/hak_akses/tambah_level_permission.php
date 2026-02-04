<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Level</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- DATATABLES CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?= base_url('css/dashboard-hijau.css') ?>">

</head>
<body>

<section class="py-5 bg-dashboard">
    <div class="container">
        <div class="col-12 mt-5 mb-4">
            <div class="dashboard-card p-4">

                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h3 class="dashboard-title mb-1">Buat Level & Permission</h3>
                        <p class="dashboard-subtitle mb-0">Buat level baru dan tetapkan permission untuk form/menu</p>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb dashboard-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?= base_url('hak_akses') ?>">Hak Akses</a></li>
                            <li class="breadcrumb-item active">Buat Level</li>
                        </ol>
                    </nav>
                </div>

                <div class="card dashboard-inner-card">
                    <div class="card-header dashboard-card-header">
                        <h5 class="mb-0"><i class="bi bi-shield-plus me-2"></i>Form Buat Level Baru</h5>
                    </div>
                    <div class="card-body">

                <form class="form form-horizontal" action="<?= base_url('hak_akses/aksi_tambah_level') ?>" method="post">
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-12">
                                <label for="nama_level">Nama Level</label>
                                <div class="form-group">
                                    <input type="text" id="nama_level" class="form-control" name="nama_level" placeholder="Contoh: Admin, Manager, Staff" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <h5 class="mt-3">Assign Permissions</h5>
                                <p class="text-muted">Pilih form/menu yang dapat diakses oleh level ini</p>

                                <div class="table-responsive">
                                    <table class="table table-dashboard table-permission">
                                        <thead>
                                            <tr>
                                                <th>Select</th>
                                                <th>Form/Menu</th>
                                                <th>Can Read</th>
                                                <th>Can Create</th>
                                                <th>Can Approve</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($forms as $form): ?>
                                            <tr>
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input master-checkbox" type="checkbox" id="select_<?= $form['id_form'] ?>" data-form-id="<?= $form['id_form'] ?>" data-jenis="<?= $form['jenis_form'] ?>">
                                                        <label class="form-check-label" for="select_<?= $form['id_form'] ?>"></label>
                                                    </div>
                                                    <div id="hidden_<?= $form['id_form'] ?>"></div>
                                                </td>
                                                <td>
                                                    <strong><?= esc($form['deskripsi']) ?></strong>
                                                    <br><small class="text-muted">Route: <?= esc($form['route']) ?> | Type: <?= esc($form['jenis_form']) ?></small>
                                                </td>
                                                <td>
                                                    <?php if ($form['jenis_form'] == 'table'): ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input sub-checkbox" type="checkbox" name="permissions[<?= $form['id_form'] ?>][can_read]" id="read_<?= $form['id_form'] ?>" value="1" data-form-id="<?= $form['id_form'] ?>">
                                                        <label class="form-check-label" for="read_<?= $form['id_form'] ?>"></label>
                                                    </div>
                                                    <?php else: ?>
                                                    <span class="text-muted">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($form['jenis_form'] == 'table'): ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input sub-checkbox" type="checkbox" name="permissions[<?= $form['id_form'] ?>][can_create]" id="create_<?= $form['id_form'] ?>" value="1" data-form-id="<?= $form['id_form'] ?>">
                                                        <label class="form-check-label" for="create_<?= $form['id_form'] ?>"></label>
                                                    </div>
                                                    <?php else: ?>
                                                    <span class="text-muted">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($form['jenis_form'] == 'table'): ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input sub-checkbox" type="checkbox" name="permissions[<?= $form['id_form'] ?>][can_approve]" id="approve_<?= $form['id_form'] ?>" value="1" data-form-id="<?= $form['id_form'] ?>">
                                                        <label class="form-check-label" for="approve_<?= $form['id_form'] ?>"></label>
                                                    </div>
                                                    <?php else: ?>
                                                    <span class="text-muted">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        document.querySelectorAll('.master-checkbox').forEach(function(master) {
                                            master.addEventListener('change', function() {
                                                const formId = this.getAttribute('data-form-id');
                                                const jenis = this.getAttribute('data-jenis');
                                                const hiddenDiv = document.getElementById('hidden_' + formId);
                                                if (jenis === 'table') {
                                                    const subCheckboxes = document.querySelectorAll(`.sub-checkbox[data-form-id="${formId}"]`);
                                                    subCheckboxes.forEach(function(sub) {
                                                        sub.checked = master.checked;
                                                    });
                                                } else {
                                                    if (master.checked) {
                                                        hiddenDiv.innerHTML = '<input type="hidden" name="permissions[' + formId + '][can_read]" value="1"><input type="hidden" name="permissions[' + formId + '][can_create]" value="1"><input type="hidden" name="permissions[' + formId + '][can_approve]" value="1">';
                                                    } else {
                                                        hiddenDiv.innerHTML = '';
                                                    }
                                                }
                                            });
                                        });
                                    });
                                </script>
                            </div>

                            <div class="col-12 d-flex justify-content-end gap-2">
                                <button type="submit" class="btn btn-dashboard">
                                    <i class="bi bi-check-circle me-1"></i> Simpan Level
                                </button>
                                <a href="<?= base_url('hak_akses') ?>" class="btn btn-dashboard-outline">
                                    Batal
                                </a>
                            </div>

                        </div>
                    </div>
                </form>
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

<!-- BOOTSTRAP JS (INI YANG KURANG) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>