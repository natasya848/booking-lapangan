<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Lapangan</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    
    <link rel="stylesheet" href="<?= base_url('css/dashboard-hijau.css') ?>">

</head>
<body>

<section class="section-hijau">
  <div class="container">
    <div class="col-lg-8 mx-auto mt-5">
      <div class="card-hijau">

        <div class="mb-4">
          <h3 class="judul-halaman">
            <i class="bi bi-plus-circle me-2"></i>Tambah Lapangan
          </h3>
          <div class="subjudul-halaman">Tambahkan data lapangan baru ke sistem</div>
        </div>

        <form action="<?= base_url('/simpanlapangan') ?>" method="POST" enctype="multipart/form-data">
          
          <div class="row g-3">

            <div class="col-md-12">
              <label class="form-label">Nama Lapangan</label>
              <input type="text" name="nama_lapangan" class="form-control input-hijau" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Jenis Lapangan</label>
              <select name="jenis_lapangan" class="form-select input-hijau" required>
                <option value="">-- Pilih --</option>
                <option value="futsal">Futsal</option>
                <option value="mini soccer">Mini Soccer</option>
                <option value="full soccer">Full Soccer</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Harga / Jam</label>
              <input type="number" name="harga_per_jam" class="form-control input-hijau" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Status Lapangan</label>
              <select name="status_lapangan" class="form-select input-hijau">
                <option value="tersedia">Tersedia</option>
                <option value="dalam perbaikan">Dalam Perbaikan</option>
                <option value="tidak tersedia">Tidak Tersedia</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Foto Lapangan</label>
              <input type="file" name="foto_lapangan" class="form-control input-hijau" accept="image/*">
            </div>

            <div class="col-md-12">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" rows="3" class="form-control input-hijau"></textarea>
            </div>

          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" onclick="history.back()" class="btn btn-outline-hijau">
              Kembali
            </button>
            <button type="submit" class="btn btn-hijau">
              <i class="bi bi-save me-1"></i> Simpan Lapangan
            </button>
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
