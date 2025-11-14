<!-- Begin Page Content -->
<div class="container-fluid">
     <?= $this->session->flashdata('message'); ?>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
    </div>

    <div class="card" style="width: 60%"; margin-bottom: 100px>
        <div class="card-body">
            <?php foreach ($datakegiatan as $dk) : ?>
            <form method="POST" action="<?= base_url('petugas/DataKegiatan/updateDataAksidk') ?>" 
            enctype="multipart/form-data">
               
                <!-- Nama Kegiatan -->
                <div class="form-group">
                    <label>Nama Kegiatan</label>
                    <input type="hidden" name="id_kegiatan" class="form-control" value="<?= $dk->id_kegiatan ?>">
                    <input type="text" name="nama_kegiatan" class="form-control" value="<?= $dk->nama_kegiatan ?>">
                    <?= form_error('nama_kegiatan', '<div class="text-small text-danger">', '</div>') ?>
                </div>
                
                <div class="form-group">
                    <label>User</label>
                    <select name="id_user" class="form-control">
                        <option value="">--Pilih User Pengguna--</option>
                        <?php foreach ($manajemenpengguna as $mp) : ?>
                            <option value="<?= $mp->id_user ?>" <?= ($dk->id_user == $mp->id_user) ? 'selected' : '' ?>>
                                <?= $mp->nama_user ?>
                                </option>
                            <?php endforeach; ?>
                    </select>
                    <?php echo form_error('id_user', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Bidang</label>
                    <select name="id_opd" class="form-control">
                        <option value="">--Pilih Bidang--</option>
                        <?php foreach ($opd as $o) : ?>
                            <option value="<?= $o->id_opd ?>" <?= ($dk->id_opd == $o->id_opd) ? 'selected' : '' ?>>
                                <?= $o->singkatan ?>
                                </option>
                            <?php endforeach; ?>
                    </select>
                    <?php echo form_error('id_opd', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Jenis Kegiatan</label>
                    <select name="id_jenis" class="form-control">
                        <option value="">--Pilih Jenis Kegiatan--</option>
                        <?php foreach ($jeniskegiatan as $jk) : ?>
                            <option value="<?= $jk->id_jenis ?>" <?= ($dk->id_jenis == $jk->id_jenis) ? 'selected' : '' ?>>
                            <?= $jk->nama_jenis ?>
                        </option>
                            <?php endforeach; ?>
                    </select>
                    <?php echo form_error('id_jenis', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                
                <!-- Tanggal Mulai -->
                <div class="form-group">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="<?= $dk->tanggal_mulai?>">
                    <?= form_error('tanggal_mulai', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <!-- Tanggal Selesai -->
                <div class="form-group">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="<?= $dk->tanggal_selesai?>">
                    <?= form_error('tanggal_selesai', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <!-- Lokasi -->
                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" value="<?= $dk->lokasi?>">
                    <?= form_error('lokasi', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <!-- Deskripsi -->
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= $dk->deskripsi ?></textarea>
                    <?= form_error('deskripsi', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <!-- Dokumentasi -->
                <div class="form-group">
                    <label>Dokumentasi</label>
                    <input type="file" name="dokumentasi" class="form-control">
                    <?php if ($dk->dokumentasi): ?>
                        <small>Dokumentasi saat ini: <a href="<?= base_url('assets/upload/' . $dk->dokumentasi) ?>" target="_blank"><?= $dk->dokumentasi ?></a></small>
                    <?php endif; ?>
                    <?= form_error('dokumentasi', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <!-- Tanggal Dibuat -->
                <div class="form-group">
                    <label>Tanggal Dibuat</label>
                    <input type="text" name="tgl_dibuat" class="form-control" 
                           value="<?= $dk->tgl_dibuat ?>" readonly>
                </div>

                <!-- Tanggal Update -->
                <div class="form-group">
                    <label>Tanggal Update</label>
                    <input type="text" name="tgl_update" class="form-control" 
                            value="<?= $dk->tgl_update ?>" readonly>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn btn-success">Submit</button>
            </form>
            <?php endforeach ?>
        </div>
    </div>
</div>