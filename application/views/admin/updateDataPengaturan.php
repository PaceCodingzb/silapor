<!-- Begin Page Content -->
<div class="container-fluid">
     <?= $this->session->flashdata('message'); ?>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
    </div>

    <div class="card" style="width: 60%"; margin-bottom: 100px>
        <div class="card-body">
            <?php foreach ($pengaturan as $p) : ?>
            <form method="POST" action="<?= base_url('admin/DataPengaturan/updateDataAksip') ?>" enctype="multipart/form-data">             
                  
                <!-- Nama Kegiatan -->
                <div class="form-group">
                    <label>Nama Aplikasi</label>
                    <input type="hidden" name="id_pengaturan" class="form-control" value="<?= $p->id_pengaturan ?>">
                    <input type="text" name="nama_aplikasi" class="form-control" value="<?= $p->nama_aplikasi?>">
                    <?= form_error('nama_aplikasi', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <!-- Nama Instansi -->
                <div class="form-group">
                    <label>Nama Instansi</label>
                    <input type="text" name="nama_instansi" class="form-control" value="<?= $p->nama_instansi?>">
                    <?php echo form_error('nama_instansi', '<div class="text-small text-danger">', '</div>') ?>
                </div>
              

                <!-- Logo -->
                <div class="form-group">
                    <label>Logo</label>
                    <input type="file" name="logo" class="form-control">
                    <?php if ($p->logo): ?>
                        <small>Logo saat ini: <a href="<?= base_url('assets/upload/' . $p->logo) ?>" target="_blank"><?= $p->logo ?></a></small>
                    <?php endif; ?>
                    <?= form_error('logo', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <!-- Tanggal Dibuat -->
                <div class="form-group">
                    <label>Tanggal Dibuat</label>
                    <input type="text" name="tgl_dibuat" class="form-control" 
                           value="<?= $p->tgl_dibuat ?>" readonly>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn btn-success">Submit</button>
            </form>
            <?php endforeach ?>
        </div>
    </div>
</div>