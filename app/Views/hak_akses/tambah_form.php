<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Form</title>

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
                        <h3 class="dashboard-title mb-1">Tambah Form Baru</h3>
                        <p class="dashboard-subtitle mb-0">Tambahkan menu/form baru ke dalam sistem</p>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb dashboard-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="<?= base_url('hak_akses') ?>">Hak Akses</a></li>
                            <li class="breadcrumb-item active">Tambah Form</li>
                        </ol>
                    </nav>
                </div>

                <div class="card dashboard-inner-card">
                    <div class="card-header dashboard-card-header">
                        <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Form Tambah Menu/Form</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('hak_akses/aksi_tambah_form') ?>" method="post">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label">Deskripsi Form</label>
                                    <input type="text" name="deskripsi" class="form-control form-dashboard" placeholder="Contoh: Data User" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Route</label>
                                    <input type="text" name="route" class="form-control form-dashboard" placeholder="Contoh: user" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Icon</label>
                                    <input type="text" name="icon" class="form-control form-dashboard" placeholder="Contoh: bi bi-person" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Jenis Form</label>
                                    <select name="jenis_form" class="form-select form-dashboard" required>
                                        <option value="">Pilih Jenis Form</option>
                                        <option value="table">Table</option>
                                        <option value="input">Input</option>
                                    </select>
                                </div>

                                <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                                    <button type="submit" class="btn btn-dashboard">
                                        <i class="bi bi-check-circle me-1"></i> Simpan
                                    </button>
                                    <a href="<?= base_url('hak_akses') ?>" class="btn btn-dashboard-outline">
                                        Batal
                                    </a>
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

<!-- BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>