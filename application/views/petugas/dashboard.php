<!-- Begin Page Content -->
<div class="container-fluid" style="margin-bottom: 100px;">
    <?= $this->session->flashdata('message'); ?>

    

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Jumlah Kegiatan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $kegiatan; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
 </div>

    <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Grafik Laporan Kegiatan per Bulan</h6>
        <div>
            <select id="filterTahun" class="form-control form-control-sm">
                <?php foreach($list_tahun as $t): ?>
                    <option value="<?= $t['tahun'] ?>" <?= $t['tahun'] == $tahun ? 'selected' : '' ?>>
                        <?= $t['tahun'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="card-body">
        <canvas id="grafikKegiatan" height="100"></canvas>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('grafikKegiatan').getContext('2d');

    let chartKegiatan = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= $bulan ?>,
            datasets: [{
                label: 'Jumlah Kegiatan',
                data: <?= $total ?>.map(Number), // pastikan data integer
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0, // angka bulat
                        callback: function(value) {
                            return Number(value); // tampilkan tanpa koma
                        }
                    }
                }
            }
        }
    });




    // =============== EVENT PILIH TAHUN ===============
    document.getElementById('filterTahun').addEventListener('change', function () {
        const tahun = this.value;

        fetch('<?= base_url('admin/dashboard/getDataKegiatanByTahun') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'tahun=' + tahun
        })
        .then(response => response.json())
        .then(data => {
            chartKegiatan.data.labels = data.bulan;
            chartKegiatan.data.datasets[0].data = data.total;
            chartKegiatan.update();
        });
    });
});
</script>





</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->