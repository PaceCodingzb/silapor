<div class="container-fluid" style="margin-bottom: 100px;">
    <?= $this->session->flashdata('message'); ?>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
    </div>  

    <a class="btn btn-sm btn-success mb-3" href="<?= base_url('admin/DataManajemenPengguna/tambahDatamp/') ?>">
        <i class="fas fa-plus"></i> Tambah Data
    </a>
    <?= $this->session->flashdata('pesan') ?>    

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped mt-2" id="table">
                <thead class="text-center bg-light">
                    <tr>
                        <th>No</th>
                        <th>Nama User</th>
                        <th>Email</th>
                        <th>Foto</th>                            
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th>Level</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($manajemenpengguna as $mp): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $mp->nama_user; ?></td>
                            <td><?= $mp->email; ?></td>
                            <td class="text-center">
                                <?php if (!empty($mp->foto)): ?>
                                    <img src="<?= base_url('assets/upload/') . $mp->foto ?>" width="60" height="60" style="object-fit:cover;border-radius:5px;">
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $mp->status; ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($mp->tgl_dibuat)) ?></td>
                            <td><?= ($mp->level == 1) ? 'Admin' : 'Petugas'; ?></td>
                            <td class="text-center">
                                <a class="btn btn-sm btn-primary" href="<?= base_url('admin/DataManajemenPengguna/updateDatamp/' . $mp->id_user) ?>">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a onclick="return confirm('Yakin Mau Dihapus?')" class="btn btn-sm btn-danger" href="<?= base_url('admin/DataManajemenPengguna/deleteDatamp/' . $mp->id_user) ?>">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#table').DataTable({
        responsive: true,
        autoWidth: false,
        language: {
            search: "🔍 Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan _PAGE_ dari _PAGES_",
            infoEmpty: "Tidak ada data",
            infoFiltered: "(difilter dari total _MAX_ data)"
        }
    });
});
</script>


