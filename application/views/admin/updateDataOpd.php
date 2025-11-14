<!-- Begin Page Content -->
<div class="container-fluid">
     <?= $this->session->flashdata('message'); ?>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
    </div>

    <div class="card" style="width: 60%" ; margin-bottom:100px>
        <div class="card-body">
            <?php foreach ($opd as $o) : ?>
            <form method="POST" action="<?= base_url('admin/dataOpd/updateDataAksio') ?>" enctype="multipart/form-data">

                <div class="form-group">
                    <label>Nama Bidang</label>
                    <input type="hidden" name="id_opd" class="form-control" value="<?= $o->id_opd ?>">
                    <input type="text" name="nama_opd" class="form-control" value="<?= $o->nama_opd ?>">
                    <?= form_error('nama_opd', '<div class="text-small text-danger"></div>') ?>
                </div>


                <div class="form-group">
                    <label>Singkatan</label>
                    <input type="text" name="singkatan" class="form-control" value="<?= $o->singkatan ?>">
                    <?php echo form_error('singkatan', '<div class="text-small text-danger"></div>') ?>
                </div>


                <button type="submit" class="btn btn-success">Submit</button>

                <div class="form-group" style="margin-bottom: 20px;">
                    <input hidden>
                </div>

            </form>
            <?php endforeach ?>

        </div>
    </div>
</div>
