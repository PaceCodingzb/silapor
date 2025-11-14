<!-- Begin Page Content -->
<div class="container-fluid" style="margin-bottom: 100px;">
     <?= $this->session->flashdata('message'); ?>

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        
    </div>

    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            Filter Data Rekapitulasi
        </div>

        <div class="card-body">
            <form class="form-inline">
                <div class="form-group mb-2">
                    <label for="staticEmail2">Bulan:</label>
                    <select class="form-control ml-3" name="bulan">                    
                    <option value="">--Pilih Bulan--</option>
                    <option value="01">Januari</option>
                    <option value="02">Februari</option>
                    <option value="03">Maret</option>
                    <option value="04">April</option>
                    <option value="05">Mei</option>
                    <option value="06">Juni</option>
                    <option value="07">Juli</option>
                    <option value="08">Agustus</option>
                    <option value="09">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                    </select>
                </div>

                <div class="form-group mb-2 ml-5">
                    <label for="staticEmail2">Tahun: </label>
                    <select class="form-control ml-3" name="tahun">                    
                    <option value="">--Pilih Tahun--</option>
                    <?php $tahun = date('Y');
                    for($i=2024;$i<$tahun+1;$i++) { ?>
                         <option value="<?php echo $i ?>"><?php echo $i ?>
                        </option>
                    <?php } ?>
                    </select>
                </div>

                <?php
    if((isset($_GET['bulan']) && $_GET['bulan']!='') && (isset($_GET['tahun']) && $_GET['tahun']!='')){
        $bulan = $_GET['bulan'];
        $tahun = $_GET['tahun'];
        $bulantahun = $bulan.$tahun;
    } else {
        $bulan = date('m');
        $tahun = date('Y');
        $bulantahun = $bulan.$tahun;
    }

    ?>
        <button type="submit" class="btn btn-primary mb-2 ml-auto"><i class="fas fa-eye"></i> Tampilkan Data</button>
            <?php if(count($datarekapitulasi) > 0 ) { ?>
                <a href="<?= base_url('admin/DataRekapitulasi/cetakLaporanRekapitulasi?bulan=' . $bulan . '&tahun=' . $tahun) ?>" 
                    target="_blank"
                    class="btn btn-success mb-2 ml-3">
                    <i class="fas fa-print"></i> Cetak Data Rekapitulasi
                </a>

            <?php }else{ ?>
                <button type="button" class="btn btn-success mb-2 ml-3" data-toggle="modal" data-target="#exampleModal">
	  	    <i class="fas fa-print"></i> Cetak Data Rekapitulasi</button>
	<?php } ?>
            </form>
        </div>          
    </div>

    	<?php
		if((isset($_GET['bulan']) && $_GET['bulan']!='') && (isset($_GET['tahun']) && $_GET['tahun']!='')){
			$bulan = $_GET['bulan'];
			$tahun = $_GET['tahun'];
			$bulantahun = $bulan.$tahun;
		}else{
			$bulan = date('m');
			$tahun = date('Y');
			$bulantahun = $bulan.$tahun;
		}
	?>
    
   

    <div class="alert alert-info">
        Menampilkan Data Rekapitulasi Laporan Kegiatan Bulan: <span class="
        font-weight-bold"><?php echo $bulan ?></span> Tahun: <span class="
        font-weight-bold"><?php echo $tahun ?></span> 
    </div>

      <?php
      $jml_data = count($datarekapitulasi);
      if($jml_data > 0) { ?>
        
    <div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-bordered table-striped mt-2" id="table">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">Nama Kegiatan</th>
                    <th class="text-center">User</th>
                    <th class="text-center">Bidang</th>
                    <th class="text-center">Jenis</th>
                    <th class="text-center">Tanggal Mulai</th>
                    <th class="text-center">Tanggal Selesai</th>
                    <th class="text-center">Lokasi</th>
                    <th class="text-center">Deskripsi</th>
                    <th class="text-center">Dokumentasi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; foreach ($datarekapitulasi as $dr): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $dr->nama_kegiatan; ?></td>
                        <td><?= $dr->nama_user; ?></td>
                        <td><?= $dr->nama_opd; ?></td>
                        <td><?= $dr->nama_jenis; ?></td>
                        <td><?= $dr->tanggal_mulai; ?></td>
                        <td><?= $dr->tanggal_selesai; ?></td>
                        <td><?= $dr->lokasi; ?></td>
                        <td><?= $dr->deskripsi; ?></td>
                        <td class="text-center">
                            <?php if (!empty($dr->dokumentasi)): ?>
                                <img src="<?= base_url('assets/upload/' . $dr->dokumentasi) ?>"
                                     alt="Dokumentasi"
                                     width="100" height="70"
                                     style="object-fit: cover; border-radius: 5px; cursor: pointer;"
                                     onclick="showImage('<?= base_url('assets/upload/' . $dr->dokumentasi) ?>')">
                            <?php else: ?>
                                <span class="text-muted">Tidak ada foto</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</div>

<?php }else{ ?>
    <span class="badge badge-danger"><i class="fas fa-into-circle"></i>Data Rekapitulasi bulan dan tahun yang dicari tidak ada.
</span>

<?php } ?>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Informasi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Data Rekapitulasi masih kosong, silahkan input Laporan Kegiatan terlebih dahulu pada bulan dan tahun yang Anda pilih.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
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

