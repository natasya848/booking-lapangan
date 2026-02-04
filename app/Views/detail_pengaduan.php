<section class="d-flex align-items-center justify-content-center pb-5" style="padding-top: 100px; background-color:#E0DBD8;">
    <div class="container">
        <div class="col-lg-12 col-12 mt-5 mb-4 mb-lg-4">
            <div class="custom-block d-flex flex-column" style="background-color:#FAF5F1; border-radius:16px; box-shadow:0 4px 10px rgba(0,0,0,0.1); padding: 2rem;">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 style="color: #292F36; font-weight: bold;">Detail Pengaduan</h3>
                    <a href="<?= base_url('/manage-pengaduan') ?>" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <?php if ($pengaduan): ?>
                    <!-- Detail Pengaduan -->
                    <div class="card mb-4" style="border-radius: 10px; border: none; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <div class="card-header" style="background-color: #A41F13; color: white; border-radius: 10px 10px 0 0;">
                            <h5 class="mb-0 text-white"><i class="fa fa-exclamation-triangle"></i> Informasi Pengaduan</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Nama Pelapor:</strong> 
                                        <?php if ($pengaduan->anonim == '1'): ?>
                                            <span class="text-muted">Anonymous</span>
                                        <?php else: ?>
                                            <?= $pengaduan->nama_siswa ?>
                                        <?php endif; ?>
                                    </p>
                                    <p><strong>Judul:</strong> <?= $pengaduan->judul ?></p>
                                    <p><strong>Lokasi:</strong> <?= $pengaduan->lokasi ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Tanggal:</strong> <?= $pengaduan->tanggal ?></p>
                                    <p><strong>Status:</strong> 
                                        <span class="badge bg-<?php 
                                            if ($pengaduan->status == 'diajukan') echo 'warning';
                                            elseif ($pengaduan->status == 'disetujui') echo 'info';
                                            elseif ($pengaduan->status == 'ditindak') echo 'primary';
                                            elseif ($pengaduan->status == 'ditutup') echo 'success';
                                            else echo 'danger';
                                        ?>">
                                            <?= ucfirst($pengaduan->status) ?>
                                        </span>
                                    </p>
                                    <p><strong>Anonymous:</strong> 
                                        <span class="badge bg-<?php echo $pengaduan->anonim == '1' ? 'success' : 'secondary'; ?>">
                                            <?= $pengaduan->anonim == '1' ? 'Ya' : 'Tidak' ?>
                                        </span>
                                    </p>
                                </div>
                            </div>
                            <div class="mt-3">
                                <p><strong>Kronologi:</strong></p>
                                <div class="p-3" style="background-color: #f8f9fa; border-radius: 5px; border-left: 4px solid #A41F13;">
                                    <?= nl2br(htmlspecialchars($pengaduan->kronologi)) ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Tindakan -->
                    <div class="card" style="border-radius: 10px; border: none; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <div class="card-header" style="background-color: #292F36; color: white; border-radius: 10px 10px 0 0;">
                            <h5 class="mb-0 text-white"><i class="fa fa-tasks"></i> Tindak Lanjut</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($tindakan)): ?>
                                <?php foreach ($tindakan as $t): ?>
                                    <div class="border-bottom pb-3 mb-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>Nama Guru:</strong> <?= $t->nama_guru ?></p>
                                                <p><strong>Tanggal Tindakan:</strong> <?= $t->tanggal ?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <?php if ($t->foto_bukti): ?>
                                                    <p><strong>Foto Bukti:</strong></p>
                                                    <img src="<?= base_url('uploads/' . $t->foto_bukti) ?>" 
                                                         alt="Foto Bukti" 
                                                         class="img-thumbnail" 
                                                         style="max-width: 200px; cursor: pointer;"
                                                         onclick="window.open('<?= base_url('uploads/' . $t->foto_bukti) ?>', '_blank')">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <p><strong>Catatan Tindakan:</strong></p>
                                            <div class="p-3" style="background-color: #f8f9fa; border-radius: 5px; border-left: 4px solid #292F36;">
                                                <?= nl2br(htmlspecialchars($t->catatan)) ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center text-muted py-4">
                                    <i class="fa fa-info-circle fa-3x mb-3"></i>
                                    <p>Belum ada tindak lanjut untuk pengaduan ini.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger">
                        <i class="fa fa-exclamation-circle"></i> Data pengaduan tidak ditemukan.
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>
