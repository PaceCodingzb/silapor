<div class="container-fluid" style="margin-bottom: 100px;">
    <?= $this->session->flashdata('message'); ?>
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="card shadow-sm p-4" style="max-width: 600px;">

        <form action="<?= base_url('petugas/dataProfil/update'); ?>" method="post" enctype="multipart/form-data">

            <div class="form-group mb-3">
                <label for="nama_user">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama_user" name="nama_user"
                       value="<?= $pro->nama_user ?>" required>
            </div>

            <div class="form-group mb-3">
                <label for="email">Email (tidak bisa diubah)</label>
                <input type="email" class="form-control" id="email" name="email"
                       value="<?= $pro->email ?>" readonly>
            </div>

            <div class="form-group mb-3">
                <label for="foto">Foto Profil</label><br>
                <img src="<?= base_url('assets/upload/' . ($pro->foto ?? 'default.jpg')) ?>" 
                     alt="Foto Profil" width="100" class="mb-2 rounded"><br>
                <input type="file" name="foto" id="foto" class="form-control-file">
                <small class="text-muted">Maks. ukuran 2MB (format jpg/png/jpeg)</small>
            </div>

            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="<?= base_url('petugas/dataProfil'); ?>" class="btn btn-secondary">Batal</a>
        </form>

    </div>
</div>
