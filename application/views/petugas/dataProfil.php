<div class="container-fluid" style="margin-bottom: 100px;">
    <?= $this->session->flashdata('message'); ?>
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="card mb-3 shadow-sm" style="max-width: 540px;">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="<?= base_url('assets/upload/' . ($profil->foto ?? 'default.jpg')) ?>" 
                     class="img-fluid rounded-start" alt="Foto User">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title"><?= $profil->nama_user ?? 'Nama Tidak Diketahui' ?></h5>
                    <p class="card-text"><?= $profil->email ?? '-' ?></p>
                    <p class="card-text">
                        <small class="text-body-secondary">
                            Terdaftar sejak <?= isset($profil->tgl_dibuat) ? date('d F Y', strtotime($profil->tgl_dibuat)) : '-' ?>
                        </small>
                    </p>

                    <!-- 🟢 Tombol buka modal -->
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editProfilModal">
                        <i class="fas fa-user-edit"></i> Edit Profil
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 🧱 MODAL EDIT PROFIL -->
<div class="modal fade" id="editProfilModal" tabindex="-1" aria-labelledby="editProfilModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="editProfilModalLabel">Edit Profil</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form method="post" action="<?= base_url('petugas/dataProfil/update'); ?>" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="form-group">
            <label for="nama_user">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama_user" name="nama_user"
                   value="<?= $profil->nama_user ?? '' ?>" required>
          </div>

          <div class="form-group">
            <label for="email">Email (tidak bisa diubah)</label>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?= $profil->email ?? '' ?>" readonly>
          </div>

          <div class="form-group">
            <label for="foto">Foto Profil (opsional)</label>
            <input type="file" class="form-control-file" id="foto" name="foto">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>



 