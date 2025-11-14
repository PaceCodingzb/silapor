<!DOCTYPE html>
<html>
<head>
     <?= $this->session->flashdata('message'); ?>
    <title><?= $title; ?></title>
    <style type="text/css">
        body {
            font-family: Arial, sans-serif;
            color: black;
            font-size: 13px;
        }

        h1, h2 {
            margin: 0;
            padding: 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            text-align: center;
            background-color: #f2f2f2;
        }

        .no-border {
            border: none !important;
        }

        .text-center {
            text-align: center;
        }

        .signature {
            width: 200px;
            float: right;
            margin-top: 30px;
            text-align: center;
        }

        .signature p {
            margin: 5px 0;
        }

        img {
            border-radius: 5px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <center>
        <h1>Damkar, BPBD, dan Satpol PP Provinsi Papua Tengah</h1>
        <h2>Daftar Rekapitulasi Laporan Kegiatan</h2>
    </center>

    <?php
    if ((isset($_GET['bulan']) && $_GET['bulan']!='') && (isset($_GET['tahun']) && $_GET['tahun']!='')) {
        $bulan = $_GET['bulan'];
        $tahun = $_GET['tahun'];
    } else {
        $bulan = date('m');
        $tahun = date('Y');
    }
    ?>

    <table class="no-border">
        <tr>
            <td width="100px">Bulan</td>
            <td width="10px">:</td>
            <td><?= $bulan; ?></td>
        </tr>
        <tr>
            <td>Tahun</td>
            <td>:</td>
            <td><?= $tahun; ?></td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kegiatan</th>
                <th>User</th>
                <th>Bidang</th>
                <th>Jenis</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Lokasi</th>
                <th>Deskripsi</th>
                <th>Dokumentasi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($datarekapitulasi) > 0): ?>
                <?php $no = 1; foreach ($datarekapitulasi as $dr): ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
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
                                <img src="<?= base_url('assets/upload/' . $dr->dokumentasi); ?>" 
                                     alt="Dokumentasi" width="80" height="60">
                            <?php else: ?>
                                <span class="text-muted">Tidak ada</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" class="text-center text-danger">Data tidak ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <?php
    $bulanIndo = [
        '01' => 'Januari',
        '02' => 'Februari',
        '03' => 'Maret',
        '04' => 'April',
        '05' => 'Mei',
        '06' => 'Juni',
        '07' => 'Juli',
        '08' => 'Agustus',
        '09' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'Desember'
    ];

    $tanggal = date('d');
    $bulan = $bulanIndo[date('m')];
    $tahun = date('Y');
    ?>

    <div class="signature">
        <p>Nabire, <?= $tanggal . ' ' . $bulan . ' ' . $tahun; ?></p>
        <p><b>Admin</b></p>
        <br><br><br>
        <p>_____________________</p>
    </div>


    <script type="text/javascript">
        window.print();
    </script>
</body>
</html>
