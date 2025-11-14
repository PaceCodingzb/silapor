<!-- Begin Page Content -->
<div class="container-fluid" style="margin-bottom: 100px;">
     <?= $this->session->flashdata('message'); ?>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        
    </div>  

            <a class="btn btn-sm btn-success mb-3" href="
            <?= base_url('admin/DataPengaturan/tambahDatap/') ?>">
            <i class="fas fa-plus"></i> Tambah Data</a>
            <?= $this->session->flashdata('pesan') ?>  

            <div class="card shadow-sm">
                    <div class="card-body">
                <table class="table table-bordered table-striped mt-2" id="table">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Nama Aplikasi</th>
                            <th class="text-center">Nama Instansi</th>
                            <th class="text-center">Tanggal Dibuat</th>
                            <th class="text-center">Logo</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <body>
  
                        <?php $no = 1; ?>
                        <?php foreach ($pengaturan as $p) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $p->nama_aplikasi; ?></td>
                                <td><?= $p->nama_instansi; ?></td>                              
                                <td><?= date('d-m-Y H:i', strtotime($p->tgl_dibuat)) ?></td>
                                <td class="text-center">
                                   <?php if (!empty($p->logo)): ?>
                                       <img src="<?= base_url('assets/upload/' . $p->logo) ?>" 
                                       alt="Logo" width="100" height="70" 
                                       style="object-fit: cover; border-radius: 5px; cursor: pointer;"
                                       onclick="showImage('<?= base_url('assets/upload/' . $p->logo) ?>')">
                                    <?php else: ?>
                                  <span class="text-muted">Tidak ada foto</span>
                                   <?php endif; ?>
                                </td>
                                <td>
                                    <center>
                                        <a class="btn btn-sm btn-primary" href="<?= base_url('admin/DataPengaturan/updateDatap/' . $p->id_pengaturan) ?>"><i class="fas fa-edit"></i></a>
                                        <a onclick="return confirm('Yakin Mau Dihapus')" class="btn btn-sm btn-danger" href="<?= base_url('admin/DataPengaturan/deleteDatap/' . $p->id_pengaturan) ?>"><i class="fas fa-trash"></i></a>
                                    </center>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </body>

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