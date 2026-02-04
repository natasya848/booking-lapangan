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

<style>
  /* Input theme lembut */
.form-soft {
    border-radius: 10px;
    border: 1px solid #d6cfc9;
    background-color: #fff;
    padding: 10px 12px;
}

.form-soft:focus {
    border-color: #b08968;
    box-shadow: 0 0 0 0.15rem rgba(176, 137, 104, 0.25);
}

/* Tombol utama */
.btn-theme {
    background: #b08968;
    color: white;
    border-radius: 10px;
    font-weight: 600;
}

.btn-theme:hover {
    background: #9c6f4f;
    color: white;
}

/* Tombol outline */
.btn-outline-theme {
    border: 1px solid #b08968;
    color: #6d4c41;
    border-radius: 10px;
    font-weight: 500;
}

.btn-outline-theme:hover {
    background: #b08968;
    color: white;
}

/* Preview gambar */
.img-preview {
    width: 160px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}
</style>

<section class="py-5" style="background:#E0DBD8; min-height:100vh;">
  <div class="container" style="max-width:820px;">
    
    <div class="card shadow-sm border-0" style="border-radius:18px; background:#FAF5F1;">
      <div class="card-body p-4 p-md-5">

        <h3 class="mb-4 fw-bold" style="color:#4b3f3a;">Edit Lapangan</h3>

        <form action="<?= base_url('/savelapangan') ?>" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="id_lapangan" value="<?= $lapangan['id_lapangan'] ?>">

          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lapangan</label>
            <input type="text" name="nama_lapangan" class="form-control form-soft"
              value="<?= $lapangan['nama_lapangan'] ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Jenis Lapangan</label>
            <select name="jenis_lapangan" class="form-select form-soft">
              <option value="futsal" <?= $lapangan['jenis_lapangan']=='futsal'?'selected':'' ?>>Futsal</option>
              <option value="mini soccer" <?= $lapangan['jenis_lapangan']=='mini soccer'?'selected':'' ?>>Mini Soccer</option>
              <option value="full soccer" <?= $lapangan['jenis_lapangan']=='full soccer'?'selected':'' ?>>Full Soccer</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Harga / Jam</label>
            <input type="number" name="harga_per_jam" class="form-control form-soft"
              value="<?= $lapangan['harga_per_jam'] ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Status Lapangan</label>
            <select name="status_lapangan" class="form-select form-soft">
              <option value="tersedia" <?= $lapangan['status_lapangan']=='tersedia'?'selected':'' ?>>Tersedia</option>
              <option value="dalam perbaikan" <?= $lapangan['status_lapangan']=='dalam perbaikan'?'selected':'' ?>>Dalam Perbaikan</option>
              <option value="tidak tersedia" <?= $lapangan['status_lapangan']=='tidak tersedia'?'selected':'' ?>>Tidak Tersedia</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Foto Lapangan</label><br>
            <?php if ($lapangan['foto_lapangan']): ?>
              <img src="<?= base_url('uploads/lapangan/'.$lapangan['foto_lapangan']) ?>" 
                   class="img-preview mb-2">
            <?php endif; ?>
            <input type="file" name="foto_lapangan" class="form-control form-soft" accept="image/*">
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi" class="form-control form-soft" rows="3"><?= $lapangan['deskripsi'] ?></textarea>
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-theme px-4">Update</button>
            <button type="button" class="btn btn-outline-theme" onclick="history.back()">Kembali</button>
          </div>

        </form>

      </div>
    </div>

  </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>