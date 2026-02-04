<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hak Akses</title>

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

                <!-- HEADER -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h3 class="dashboard-title mb-1">Hak Akses</h3>
                        <p class="dashboard-subtitle mb-0">Kelola hak akses pengguna</p>
                    </div>
                </div>

                <!-- MAIN TABS -->
                <ul class="nav nav-tabs nav-tabs-dashboard mb-3" id="hakAksesTabs">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#forms">
                            <i class="bi bi-file-earmark-plus me-2"></i> Menu/Form
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#permissions">
                            <i class="bi bi-shield-check me-2"></i> Level & Permission
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#assign">
                            <i class="bi bi-person-check me-2"></i> Assign User
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#deleted">
                            <i class="bi bi-trash me-2"></i> Deleted
                        </button>
                    </li>
                </ul>

                <div class="tab-content">

                    <!-- ================= FORM TAB ================= -->
                    <div class="tab-pane fade show active" id="forms">
                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="section-title">Daftar Menu/Form</h5>
                            <a href="<?= base_url('hak_akses/tambah_form') ?>" class="btn btn-dashboard">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Form
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-dashboard" id="table-forms">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Icon</th>
                                        <th>Deskripsi</th>
                                        <th>Route</th>
                                        <th>Jenis</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no=1; foreach ($forms as $form): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><i class="<?= esc($form['icon']) ?>"></i></td>
                                        <td><?= esc($form['deskripsi']) ?></td>
                                        <td><span class="badge bg-light text-dark"><?= esc($form['route']) ?></span></td>
                                        <td><?= esc($form['jenis_form']) ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-edit" onclick="editForm(<?= $form['id_form'] ?>)">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-delete" onclick="confirmDeleteForm(<?= $form['id_form'] ?>, '<?= esc($form['deskripsi']) ?>')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ================= LEVEL TAB ================= -->
                    <div class="tab-pane fade" id="permissions">
                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="section-title">Level & Permission</h5>
                            <a href="<?= base_url('hak_akses/tambah_level_permission') ?>" class="btn btn-dashboard">
                                <i class="bi bi-plus-circle me-1"></i> Level Baru
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-dashboard" id="table-levels">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Level</th>
                                        <th>Jumlah Permission</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no=1; foreach ($levels as $level): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($level['nama_level']) ?></td>
                                        <td><span class="badge badge-dashboard"><?= count($level['permissions'] ?? []) ?></span></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-view" onclick="viewPermissions(<?= $level['id_level'] ?>)">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-edit" onclick="editLevel(<?= $level['id_level'] ?>)">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-delete" onclick="confirmDeleteLevel(<?= $level['id_level'] ?>, '<?= esc($level['nama_level']) ?>')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ================= USER TAB ================= -->
                    <div class="tab-pane fade" id="assign">
                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="section-title">Assign Level ke User</h5>
                            <button class="btn btn-dashboard" data-bs-toggle="modal" data-bs-target="#assignModal">
                                <i class="bi bi-plus-circle me-1"></i> Assign Level
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-dashboard" id="table-users">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama User</th>
                                        <th>Email</th>
                                        <th>Level</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no=1; foreach ($users as $user): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($user['username']) ?></td>
                                        <td><?= esc($user['email']) ?></td>
                                        <td><span class="badge bg-secondary"><?= esc($user['level_name'] ?? 'Belum ada') ?></span></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-edit" onclick="editUserLevel(<?= $user['id_user'] ?>)">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="assignModal" tabindex="-1" data-bs-backdrop="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Assign Level ke User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('hak_akses/aksi_assign_user_level') ?>" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="id_user" class="form-label">Pilih User</label>
                        <select name="id_user" id="id_user" class="form-select" required>
                            <option value="">Pilih User</option>
                            <?php foreach ($users as $user): ?>
                            <option value="<?= $user['id_user'] ?>"><?= esc($user['username']) ?> (<?= esc($user['email']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="id_level" class="form-label">Pilih Level</label>
                        <select name="id_level" id="id_level" class="form-select" required>
                            <option value="">Pilih Level</option>
                            <?php foreach ($levels as $level): ?>
                            <option value="<?= $level['id_level'] ?>"><?= esc($level['nama_level']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Assign Level</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for Edit Form -->
<div class="modal fade" id="editFormModal" tabindex="-1" data-bs-backdrop="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editFormForm" action="<?= base_url('hak_akses/aksi_edit_form') ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id_form" id="edit_id_form">
                    <div class="mb-3">
                        <label for="edit_deskripsi" class="form-label">Deskripsi Form</label>
                        <input type="text" id="edit_deskripsi" name="deskripsi" class="form-control" placeholder="Contoh: Data User" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_route" class="form-label">Route</label>
                        <input type="text" id="edit_route" name="route" class="form-control" placeholder="Contoh: user" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_icon" class="form-label">Icon</label>
                        <input type="text" id="edit_icon" name="icon" class="form-control" placeholder="Contoh: bi bi-person" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_jenis_form" class="form-label">Jenis Form</label>
                        <select id="edit_jenis_form" name="jenis_form" class="form-select" required>
                            <option value="">Pilih Jenis Form</option>
                            <option value="table">Table</option>
                            <option value="input">Input</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for Edit Level -->
<div class="modal fade" id="editLevelModal" tabindex="-1" data-bs-backdrop="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Level & Permission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editLevelForm" action="<?= base_url('hak_akses/aksi_edit_level') ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id_level" id="edit_id_level">
                    <div class="mb-3">
                        <label for="edit_nama_level" class="form-label">Nama Level</label>
                        <input type="text" id="edit_nama_level" name="nama_level" class="form-control" placeholder="Contoh: Admin, Manager, Staff" required>
                    </div>
                    
                    <h6 class="mt-4">Assign Permissions</h6>
                    <p class="text-muted">Pilih form/menu yang dapat diakses oleh level ini</p>
                    
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead>
                                <tr>
                                    <th>Select</th>
                                    <th>Form/Menu</th>
                                    <th>Can Read</th>
                                    <th>Can Create</th>
                                    <th>Can Approve</th>
                                </tr>
                            </thead>
                            <tbody id="edit_permissions_tbody">
                                <!-- Will be populated by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update Level & Simpan Permission</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- JQUERY -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DATATABLES -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<!-- BOOTSTRAP JS (INI YANG KURANG) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
    if ($('#table-forms').length) $('#table-forms').DataTable();
    if ($('#table-levels').length) $('#table-levels').DataTable();
    if ($('#table-users').length) $('#table-users').DataTable();
});

function viewPermissions(levelId) {
    // AJAX call to get permissions
    $.get('<?= base_url('hak_akses/get_permissions_by_level') ?>/' + levelId, function(data) {
        let modalContent = `<div class="modal fade" id="permissionsModal" tabindex="-1" data-bs-backdrop="false" aria-labelledby="permissionsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="permissionsModalLabel">Permissions for Level: ${data.level_name}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        ${data.permissions.length > 0 ? `
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Form/Menu</th>
                                            <th>Can Read</th>
                                            <th>Can Create</th>
                                            <th>Can Approve</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${data.permissions.map(perm => `
                                            <tr>
                                                <td>${perm.deskripsi}</td>
                                                <td><span class="badge ${perm.can_read == 1 ? 'bg-success' : 'bg-danger'}">${perm.can_read == 1 ? 'Yes' : 'No'}</span></td>
                                                <td><span class="badge ${perm.can_create == 1 ? 'bg-success' : 'bg-danger'}">${perm.can_create == 1 ? 'Yes' : 'No'}</span></td>
                                                <td><span class="badge ${perm.can_approve == 1 ? 'bg-success' : 'bg-danger'}">${perm.can_approve == 1 ? 'Yes' : 'No'}</span></td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        ` : '<p class="text-muted">No permissions assigned to this level.</p>'}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>`;

        // Remove existing modal if present
        $('#permissionsModal').remove();
        // Append new modal to body
        $('body').append(modalContent);
        // Show the modal
        $('#permissionsModal').modal('show');
    });
}

function editUserLevel(userId) {
    // Get current level and populate modal
    $.get('<?= base_url('hak_akses/get_user_level') ?>/' + userId, function(data) {
        $('#id_user').val(userId);
        $('#id_level').val(data ? data.id_level : '');
        $('#assignModal').modal('show');
    });
}

function editForm(formId) {
    // Get form data and populate modal
    $.get('<?= base_url('hak_akses/get_form_data') ?>/' + formId, function(data) {
        $('#edit_id_form').val(data.id_form);
        $('#edit_deskripsi').val(data.deskripsi);
        $('#edit_route').val(data.route);
        $('#edit_icon').val(data.icon);
        $('#edit_jenis_form').val(data.jenis_form);
        $('#editFormModal').modal('show');
    }).fail(function() {
        // Fallback: find form data from the table
        const row = $(`button[onclick="editForm(${formId})"]`).closest('tr');
        const cells = row.find('td');
        $('#edit_id_form').val(formId);
        $('#edit_deskripsi').val(cells.eq(2).text().trim());
        $('#edit_route').val(cells.eq(3).text().trim());
        $('#edit_jenis_form').val(cells.eq(4).text().trim());
        $('#editFormModal').modal('show');
    });
}

function editLevel(levelId) {
    // Get level data and populate modal
    $.get('<?= base_url('hak_akses/get_level_data') ?>/' + levelId, function(data) {
        $('#edit_id_level').val(data.id_level);
        $('#edit_nama_level').val(data.nama_level);
        
        // Populate permissions table
        const tbody = $('#edit_permissions_tbody');
        tbody.empty();
        
        // Get all forms
        $.get('<?= base_url('hak_akses/get_all_forms') ?>', function(forms) {
            forms.forEach(form => {
                const existingPermission = data.permissions.find(p => p.id_form == form.id_form);
                const isChecked = existingPermission ? 'checked' : '';
                const canRead = existingPermission && existingPermission.can_read == 1 ? 'checked' : '';
                const canCreate = existingPermission && existingPermission.can_create == 1 ? 'checked' : '';
                const canApprove = existingPermission && existingPermission.can_approve == 1 ? 'checked' : '';
                
                const row = `
                    <tr>
                        <td>
                            <input type="checkbox" name="permissions[${form.id_form}][selected]" ${isChecked}>
                        </td>
                        <td>${form.deskripsi}</td>
                        <td>
                            <input type="checkbox" name="permissions[${form.id_form}][can_read]" ${canRead} ${form.jenis_form == 'table' ? '' : 'disabled'}>
                        </td>
                        <td>
                            <input type="checkbox" name="permissions[${form.id_form}][can_create]" ${canCreate} ${form.jenis_form == 'table' ? '' : 'disabled'}>
                        </td>
                        <td>
                            <input type="checkbox" name="permissions[${form.id_form}][can_approve]" ${canApprove} ${form.jenis_form == 'table' ? '' : 'disabled'}>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });
        });
        
        $('#editLevelModal').modal('show');
    }).fail(function() {
        alert('Error loading level data. Please try again.');
    });
}

function confirmDeleteForm(formId, formName) {
    if (confirm('Apakah Anda yakin ingin menghapus form "' + formName + '"?')) {
        window.location.href = '<?= base_url('hak_akses/aksi_delete_form') ?>/' + formId;
    }
}

function confirmDeleteLevel(levelId, levelName) {
    if (confirm('Apakah Anda yakin ingin menghapus level "' + levelName + '"?')) {
        window.location.href = '<?= base_url('hak_akses/aksi_delete_level') ?>/' + levelId;
    }
}

function confirmRestoreForm(formId, formName) {
    if (confirm('Apakah Anda yakin ingin merestore form "' + formName + '"?')) {
        window.location.href = '<?= base_url('hak_akses/aksi_restore_form') ?>/' + formId;
    }
}

function confirmRestoreLevel(levelId, levelName) {
    if (confirm('Apakah Anda yakin ingin merestore level "' + levelName + '"?')) {
        window.location.href = '<?= base_url('hak_akses/aksi_restore_level') ?>/' + levelId;
    }
}

function confirmRestoreUserLevel(idHakAkses, assignmentName) {
    if (confirm('Apakah Anda yakin ingin merestore assignment "' + assignmentName + '"?')) {
        window.location.href = '<?= base_url('hak_akses/aksi_restore_user_level') ?>/' + idHakAkses;
    }
}

function confirmPermanentDeleteForm(formId, formName) {
    if (confirm('Apakah Anda yakin ingin menghapus permanen form "' + formName + '"? Tindakan ini tidak dapat dibatalkan.')) {
        window.location.href = '<?= base_url('hak_akses/aksi_permanent_delete_form') ?>/' + formId;
    }
}

function confirmPermanentDeleteLevel(levelId, levelName) {
    if (confirm('Apakah Anda yakin ingin menghapus permanen level "' + levelName + '"? Tindakan ini tidak dapat dibatalkan.')) {
        window.location.href = '<?= base_url('hak_akses/aksi_permanent_delete_level') ?>/' + levelId;
    }
}

function confirmPermanentDeleteUserLevel(idHakAkses, assignmentName) {
    if (confirm('Apakah Anda yakin ingin menghapus permanen assignment "' + assignmentName + '"? Tindakan ini tidak dapat dibatalkan.')) {
        window.location.href = '<?= base_url('hak_akses/aksi_permanent_delete_user_level') ?>/' + idHakAkses;
    }
}
</script>
