<!-- Begin Page Content -->
<div class="container-fluid">
     <?= $this->session->flashdata('message'); ?>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
    </div>

    <div class="card" style="width: 60%" ; margin-bottom:100px>
        <div class="card-body">
            <form method="POST" action="<?= base_url('admin/dataJenisKegiatan/tambahDataAksijk') ?>" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Nama jenis Kegiatan</label>
                    <input type="text" name="nama_jenis" class="form-control">
                    <?= form_error('nama_jenis', '<div class="text-small text-danger"></div>') ?>
                </div>

                <div class="form-group">
                    <label>keterangan</label>
                    <input type="text" name="keterangan" class="form-control">
                    <?php echo form_error('keterangan', '<div class="text-small text-danger"></div>') ?>
                </div>


                <button type="submit" class="btn btn-success">Submit</button>

                <div class="form-group" style="margin-bottom: 20px;">
                    <input hidden>
                </div>

            </form>

        </div>
    </div>
</div>