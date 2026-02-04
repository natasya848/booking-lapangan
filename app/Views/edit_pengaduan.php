<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">

        <h3 style="color: #292F36; font-weight: bold; margin-bottom: 1.5rem;">Edit Pengaduan</h3>

        <form action="<?= base_url('/manage-pengaduan/update') ?>" method="POST">
          <input type="hidden" name="id_pengaduan" value="<?= $pengaduan->id_pengaduan ?>">
          
          <table style="width: 100%;">
            <tr>
              <td style="padding-bottom: 10px;"><label for="judul" style="font-weight: 500; color: #292F36;">Judul Pengaduan</label></td>
              <td style="padding-bottom: 10px;">
                <input type="text" class="form-control" id="judul" name="judul" value="<?= $pengaduan->judul ?>" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;">
                <label for="kronologi">Kronologi</label>
              </td>
              <td style="padding-bottom: 10px;">
                <textarea class="form-control" name="kronologi" rows="4" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required><?= $pengaduan->kronologi ?></textarea>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;">
                <label for="lokasi">Lokasi</label>
              </td>
              <td style="padding-bottom: 10px;">
                <input type="text" class="form-control" name="lokasi" value="<?= $pengaduan->lokasi ?>" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;">
                <label for="tanggal">Tanggal Kejadian</label>
              </td>
              <td style="padding-bottom: 10px;">
                <input type="date" class="form-control" name="tanggal" value="<?= $pengaduan->tanggal ?>" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;">
                <label for="anonim">Anonim</label>
              </td>
              <td style="padding-bottom: 10px;">
                <select class="form-control" name="anonim" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
                  <option value="1" <?= ($pengaduan->anonim == '1') ? 'selected' : '' ?>>Ya</option>
                  <option value="0" <?= ($pengaduan->anonim == '0') ? 'selected' : '' ?>>Tidak</option>
                </select>
              </td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-top: 10px;">
                <button type="submit" class="btn" style="background-color: #A41F13; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600;">Simpan</button>
                <button type="button" class="btn" style="background-color: #8F7A6E; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px;" onclick="window.history.back()">Kembali</button>
              </td>
            </tr>
          </table>
        </form>

      </div>
    </div>
  </div>
</section>
