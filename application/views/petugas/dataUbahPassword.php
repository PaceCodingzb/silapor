<!-- Begin Page Content -->
<div class="container-fluid" style="margin-bottom:100px;">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <?= $this->session->flashdata('message'); ?>

    <div class="row">
        <div class="col-lg-6">
            <form method="post" action="<?= base_url('petugas/dataUbahPassword'); ?>">

                <div class="form-group">
                    <label for="password_lama">Password Lama</label>
                    <input type="password" class="form-control" id="password_lama" name="password_lama">
                    <?= form_error('password_lama', '<small class="text-danger pl-2">', '</small>'); ?>
                </div>

                <div class="form-group">
                    <label for="password_baru1">Password Baru</label>
                    <input type="password" class="form-control" id="password_baru1" name="password_baru1">
                    <?= form_error('password_baru1', '<small class="text-danger pl-2">', '</small>'); ?>
                </div>

                <div class="form-group">
                    <label for="password_baru2">Ulangi Password Baru</label>
                    <input type="password" class="form-control" id="password_baru2" name="password_baru2">
                    <?= form_error('password_baru2', '<small class="text-danger pl-2">', '</small>'); ?>
                </div>

                <button type="submit" class="btn btn-primary">Ubah Password</button>
            </form>
        </div>
    </div>
</div>
<!-- End Page Content -->
