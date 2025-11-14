<!-- Begin Page Content -->
<div class="container-fluid">
     <?= $this->session->flashdata('message'); ?>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
    </div>

    <div class="card" style="width: 60%" ; margin-bottom:100px>
        <div class="card-body">
            <form method="POST" action="<?= base_url('admin/DataManajemenPengguna/tambahDataAksimp') ?>" enctype="multipart/form-data">
               
                <div class="form-group">
                    <label>Nama User</label>
                    <input type="text" name="nama_user" class="form-control">
                    <?php echo form_error('nama_user', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="email" class="form-control">
                    <?php echo form_error('email', '<div class="text-small text-danger">', '</div>') ?>                   

                <div class="form-group">
                    <label>Password</label>
                    <input type="text" name="password" class="form-control">
                    <?php echo form_error('password', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Level</label>
                    <select name="level" class="form-control">
                        <option value="">--Pilih Level Pengguna--</option>
                        <option value="1">Admin</option>
                        <option value="2">Petugas</option>
                    </select>
                    <?php echo form_error('level', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Bidang</label>
                    <select name="opd" class="form-control">
                        <option value="">--Pilih Singkatan Bidang--</option>
                        <?php foreach ($opd as $o) : ?>
                            <option value="<?= $o->id_opd ?>"><?= $o->singkatan ?></option>
                            <?php endforeach; ?>
                    </select>
                    <?php echo form_error('opd', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">--Pilih Status Pengguna--</option>
                        <option value="1">Aktif</option>
                        <option value="2">Nonaktif</option>
                    </select>
                    <?php echo form_error('status', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control" enctype="multipart/form-data">
                    <?php echo form_error('foto', '<div class="text-small text-danger">', '</div>') ?>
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