<!-- Begin Page Content -->
<div class="container-fluid">
     <?= $this->session->flashdata('message'); ?>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title ?></h1>
    </div>

    <div class="card" style="width: 60%" ; margin-bottom:100px>
        <div class="card-body">
        <?php foreach ($manajemenpengguna as $mp) : ?>
            <form method="POST" action="<?= base_url('admin/DataManajemenPengguna/updateDataAksimp') ?>" enctype="multipart/form-data">
               
                <div class="form-group">
                    <label>Nama User</label>
                    <input type="hidden" name="id_user" class="form-control" value="<?= $mp->id_user ?>">
                    <input type="text" name="nama_user" class="form-control" value="<?= $mp->nama_user ?>">
                    <?= form_error('nama_user', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="email" class="form-control" value="<?= $mp->email ?>">
                    <?= form_error('email', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="text" name="password" class="form-control" value="<?= $mp->password ?>">
                    <?= form_error('password', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Level</label>
                    <select name="level" class="form-control">
                        <option value="<?php echo $mp->level ?>">
                        <?php if($mp->level=='1')  {
                            echo "Admin";
                        }else{
                            echo "Petugas";
                        } ?>
                        </option>
                        <option value="1">Admin</option>
                        <option value="2">Petugas</option>
                    </select>
                    <?= form_error('level', '<div class="text-small text-danger">', '</div>') ?>
                </div>


                <div class="form-group">
                    <label>Bidang</label>
                    <select name="opd" class="form-control">
                        <option value="">--Pilih Bidang--</option>
                        <?php foreach ($opd as $o) : ?>
                            <option value="<?= $o->id_opd ?>" <?= ($mp->opd == $o->id_opd) ? 'selected' : '' ?>>
                                <?= $o->singkatan ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?= form_error('opd', '<div class="text-small text-danger">', '</div>') ?>
                </div>


                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="<?= $mp->status ?>"><?= $mp->status ?></option>
                        <option value="1" <?= ($mp->status == '1') ? 'selected' : '' ?>>Aktif</option>
                        <option value="2" <?= ($mp->status == '2') ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                    <?= form_error('status', '<div class="text-small text-danger">', '</div>') ?>
                </div>


                 <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control">
                    <?php if ($mp->foto): ?>
                        <small>Foto saat ini: <a href="<?= base_url('assets/upload/' . $mp->foto) ?>" target="_blank"><?= $mp->foto ?></a></small>
                    <?php endif; ?>
                    <?= form_error('foto', '<div class="text-small text-danger">', '</div>') ?>
                </div>

                <div class="form-group">
                    <label>Tanggal Dibuat</label>
                    <input type="text" name="tgl_dibuat" class="form-control" 
                        value="<?= $mp->tgl_dibuat ?>" readonly>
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



