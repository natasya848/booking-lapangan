<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color: #E0DBD8;">
  <div class="container">
    <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
      <div class="d-flex flex-column" style="background-color: #FAF5F1; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); color: #292F36;">

        <h3 style="color: #292F36; font-weight: bold; margin-bottom: 1.5rem;">Input Pengaduan</h3>

        <form action="<?= base_url('/pengaduan/input') ?>" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="id_pelapor" value="<?= session()->get('id_siswa') ?>">
          <input type="hidden" name="tanggal" value="<?= date('Y-m-d') ?>">
          <input type="hidden" name="status" value="diajukan">
          
          <table style="width: 100%;">
            <tr>
              <td style="padding-bottom: 10px;"><label for="judul" style="font-weight: 500; color: #292F36;">Judul Pengaduan</label></td>
              <td style="padding-bottom: 10px;">
                <input type="text" class="form-control" id="judul" name="judul" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;">
                <label for="kronologi">Kronologi</label>
              </td>
              <td style="padding-bottom: 10px;">
                <textarea class="form-control" name="kronologi" rows="4" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required></textarea>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;">
                <label for="lokasi">Lokasi</label>
              </td>
              <td style="padding-bottom: 10px;">
                <input type="text" class="form-control" name="lokasi" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
              </td>
            </tr>
            <tr>
              <td style="padding-bottom: 10px;">
                <label for="anonim">Anonim</label>
              </td>
              <td style="padding-bottom: 10px;">
                <select class="form-control" name="anonim" style="border: 1px solid #8F7A6E; border-radius: 8px; padding: 0.6rem; width: 100%;" required>
                  <option value="">-- Pilih --</option>
                  <option value="1">Ya</option>
                  <option value="0">Tidak</option>
                </select>
              </td>
            </tr>
            <tr>
              <td></td>
              <td style="padding-top: 10px;">
                <button type="submit" class="btn" style="background-color: #A41F13; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600;">Simpan</button>
                <button type="reset" class="btn" style="background-color: #8F7A6E; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px;">Reset</button>
                <button type="button" class="btn" style="background-color: #8F7A6E; color: white; border: none; padding: 0.5rem 1rem; border-radius: 6px;" onclick="window.history.back()">Kembali</button>
              </td>
            </tr>
          </table>
        </form>

      </div>
    </div>
  </div>
</section>
