<!-- Begin Page Content -->
<div class="container-fluid">
     <?= $this->session->flashdata('message'); ?>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
    </div>

    <div class="card" style="width: 60%" ; margin-bottom:100px>
        <div class="card-body">
            <form method="POST" action="<?= base_url('admin/DataPengaturan/tambahDataAksip') ?>" enctype="multipart/form-data">
               
                <div class="form-group">
                    <label>Nama Aplikasi</label>
                    <input type="text" name="nama_aplikasi" class="form-control">
                    <?php echo form_error('nama_aplikasi', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Nama Instansi</label>
                    <input type="text" name="nama_instansi" class="form-control">
                    <?php echo form_error('nama_instansi', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Logo</label>
                    <input type="file" name="logo" class="form-control" enctype="multipart/form-data">
                    <?php echo form_error('logo', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Tanggal Dibuat</label>
                    <input type="text" name="tgl_dibuat" class="form-control" 
                     value="<?= date('Y-m-d H:i:s') ?>" readonly>
                </div>


                <button type="submit" class="btn btn-success">Submit</button>

                <div class="form-group" style="margin-bottom: 20px;">
                    <input hidden>
                </div>

            </form>

        </div>
    </div>
</div>