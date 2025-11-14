<!-- Begin Page Content -->
<div class="container-fluid" style="margin-bottom: 100px;">
     <?= $this->session->flashdata('message'); ?>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        
    </div>  

            <a class="btn btn-sm btn-success mb-3" href="<?= base_url('admin/DataJenisKegiatan/tambahDatajk/') ?>"><i class="fas fa-plus"></i> Tambah Data</a>
            <?= $this->session->flashdata('pesan') ?>    

                <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-bordered table-striped mt-2" id="table">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Nama Jenis Kegiatan</th>
                            <th class="text-center">Keterangan</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <body>
  
                        <?php $no = 1; ?>
                        <?php foreach ($jeniskegiatan as $jk) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $jk->nama_jenis; ?></td>
                                <td><?= $jk->keterangan; ?></td>
                                <td>
                                    <center>
                                        <a class="btn btn-sm btn-primary" href="<?= base_url('admin/DataJenisKegiatan/updateDatajk/' . $jk->id_jenis) ?>"><i class="fas fa-edit"></i></a>
                                        <a onclick="return confirm('Yakin Mau Dihapus')" class="btn btn-sm btn-danger" href="<?= base_url('admin/DataJenisKegiatan/deleteDatajk/' . $jk->id_jenis) ?>"><i class="fas fa-trash"></i></a>
                                    </center>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </body>

                </table>
                </div>

    </div>        
</div>

<!-- Script DataTables -->
<script>
    $(document).ready(function() {
        $('#table').DataTable({
            responsive: true,
            autoWidth: false,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Data tidak ditemukan",
                info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                infoEmpty: "Tidak ada data",
                infoFiltered: "(difilter dari total _MAX_ data)"
            }
        });
    });

    function showImage(src) {
        const win = window.open("", "_blank");
        win.document.write(`<img src="${src}" style="max-width:100%">`);
    }
</script>
