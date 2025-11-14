<!-- Begin Page Content -->
<div class="container-fluid" style="margin-bottom: 100px;">
    <?= $this->session->flashdata('message'); ?>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
    </div>

    <!-- Tombol Tambah Data -->
    <a class="btn btn-sm btn-success mb-3" href="<?= base_url('petugas/DataKegiatan/tambahDatadk/') ?>">
        <i class="fas fa-plus"></i> Tambah Data
    </a>
    <?= $this->session->flashdata('pesan') ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped mt-2" id="table">
                <thead class="text-center bg-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>User</th>
                        <th>Bidang</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <th>Deskripsi</th>
                        <th>Dokumentasi</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php 
                    $no = 1;
                    $id_user_login = $this->session->userdata('id_user');
                    $role = $this->session->userdata('level'); // 1 = admin, 2 = petugas
                    ?>
                    
                    <?php foreach ($datakegiatan as $dk): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td><?= htmlspecialchars($dk->nama_kegiatan); ?></td>
                            <td><?= htmlspecialchars($dk->nama_user); ?></td>
                            <td><?= htmlspecialchars($dk->singkatan); ?></td>
                            <td><?= htmlspecialchars($dk->nama_jenis); ?></td>
                            <td><?= htmlspecialchars($dk->lokasi); ?></td>
                            <td><?= htmlspecialchars($dk->deskripsi); ?></td>

                            <!-- Dokumentasi -->
                            <td class="text-center">
                                <?php if (!empty($dk->dokumentasi)): ?>
                                    <img src="<?= base_url('assets/upload/' . $dk->dokumentasi) ?>" 
                                         alt="Dokumentasi" width="100" height="70"
                                         style="object-fit: cover; border-radius: 6px; cursor: pointer;"
                                         onclick="showImage('<?= base_url('assets/upload/' . $dk->dokumentasi) ?>')">
                                <?php else: ?>
                                    <span class="text-muted">Tidak ada foto</span>
                                <?php endif; ?>
                            </td>

                            <!-- Action -->
                            <td class="text-center">
                                <?php if ($role == 1): ?>
                                    <!-- Admin: bisa edit dan hapus semua -->
                                    <a class="btn btn-sm btn-primary" 
                                       href="<?= base_url('petugas/DataKegiatan/updateDatadk/' . $dk->id_kegiatan) ?>">
                                       <i class="fas fa-edit"></i>
                                    </a>
                                    <a onclick="return confirm('Yakin Mau Dihapus?')" 
                                       class="btn btn-sm btn-danger" 
                                       href="<?= base_url('petugas/DataKegiatan/deleteDatadk/' . $dk->id_kegiatan) ?>">
                                       <i class="fas fa-trash"></i>
                                    </a>

                                <?php elseif ($role == 2 && $dk->id_user == $id_user_login): ?>
                                    <!-- Petugas: hanya bisa edit/hapus miliknya sendiri -->
                                    <a class="btn btn-sm btn-primary" 
                                       href="<?= base_url('petugas/DataKegiatan/updateDatadk/' . $dk->id_kegiatan) ?>">
                                       <i class="fas fa-edit"></i>
                                    </a>
                                    <a onclick="return confirm('Yakin Mau Dihapus?')" 
                                       class="btn btn-sm btn-danger" 
                                       href="<?= base_url('petugas/DataKegiatan/deleteDatadk/' . $dk->id_kegiatan) ?>">
                                       <i class="fas fa-trash"></i>
                                    </a>
                                <?php else: ?>
                                    <!-- Tidak ada tombol untuk data milik orang lain -->
                                    <span class="text-muted"><i>Hanya lihat</i></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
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



