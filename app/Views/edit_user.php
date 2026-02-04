<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/dashboard-hijau.css') ?>">
</head>
<body>

<section class="section-hijau">
  <div class="container">
    <div class="col-lg-8 mx-auto mt-5">
      <div class="card-hijau">

        <div class="mb-4">
          <h3 class="judul-halaman">
            <i class="bi bi-pencil-square me-2"></i>Edit User
          </h3>
          <div class="subjudul-halaman">Perbarui data pengguna</div>
        </div>

        <form action="<?= base_url('/user/update/'.$user['id_user']) ?>" method="POST" enctype="multipart/form-data">
          
          <div class="row g-3">

            <div class="col-md-6">
              <label class="form-label">Username</label>
              <input type="text" name="username" value="<?= esc($user['username']) ?>" class="form-control input-hijau" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" value="<?= esc($user['email']) ?>" class="form-control input-hijau">
            </div>

            <div class="col-md-6">
              <label class="form-label">Password Baru (Opsional)</label>
              <input type="password" name="password" class="form-control input-hijau" placeholder="Kosongkan jika tidak diubah">
            </div>

            <div class="col-md-6">
              <label class="form-label">Level User</label>
              <select name="level" class="form-select input-hijau" required>
                <?php foreach($levels as $lvl): ?>
                  <option value="<?= $lvl['id_level'] ?>" <?= $lvl['id_level']==$user['level']?'selected':'' ?>>
                    <?= $lvl['nama_level'] ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-12">
              <label class="form-label">Foto Profil</label>
              <input type="file" name="foto" class="form-control input-hijau" accept="image/*">
              
              <?php if($user['foto']): ?>
                <div class="mt-2">
                  <img src="<?= base_url('uploads/user/'.$user['foto']) ?>" width="80" class="rounded shadow-sm">
                </div>
              <?php endif; ?>
            </div>

          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="<?= base_url('/user') ?>" class="btn btn-outline-hijau">
              Batal
            </a>
            <button type="submit" class="btn btn-hijau">
              <i class="bi bi-save me-1"></i> Update User
            </button>
          </div>

        </form>

      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
