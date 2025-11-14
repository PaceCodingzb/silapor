<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DataRekapitulasi extends CI_Controller 
{
        public function __construct()
    {
        parent::__construct();
        is_logged_in();
    }

    public function index()
    {
        $data['title'] = "Data Rekapitulasi";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();
               
        if ((isset($_GET['bulan']) && $_GET['bulan']!='') && (isset($_GET['tahun']) && $_GET['tahun']!='')) {
            $bulan = $_GET['bulan'];
            $tahun = $_GET['tahun'];
            $bulantahun = $bulan.$tahun;
        } else {
            $bulan = date('m');
            $tahun = date('Y');
            $bulantahun = $bulan.$tahun;
        }
        

        $data['opd'] = $this->RekapitulasiModel->get_data('tabel_opd')->result();
        $data['jeniskegiatan'] = $this->RekapitulasiModel->get_data('tabel_jenis_kegiatan')->result();

        $data['datarekapitulasi'] = $this->db->query("
            SELECT k.id_kegiatan, k.nama_kegiatan, k.tanggal_mulai, k.tanggal_selesai, 
                   k.lokasi, k.deskripsi, k.dokumentasi, u.nama_user, o.nama_opd, j.nama_jenis
            FROM tabel_kegiatan k
            INNER JOIN tabel_user u ON u.id_user = k.id_user
            INNER JOIN tabel_opd o ON o.id_opd = k.id_opd
            INNER JOIN tabel_jenis_kegiatan j ON j.id_jenis = k.id_jenis
            WHERE DATE_FORMAT(k.tanggal_mulai, '%m%Y') = '$bulantahun'
            ORDER BY u.nama_user ASC
        ")->result();

        $this->load->view('templates_admin/header', $data);
        $this->load->view('templates_admin/sidebar', $data);
        $this->load->view('admin/dataRekapitulasi', $data);
        $this->load->view('templates_admin/footer');
    }

    public function cetakLaporanRekapitulasi()
{
    $data['title'] = "Cetak Data Laporan Rekapitulasi";

    if ((isset($_GET['bulan']) && $_GET['bulan'] != '') && (isset($_GET['tahun']) && $_GET['tahun'] != '')) {
        $bulan = $_GET['bulan'];
        $tahun = $_GET['tahun'];
        $bulantahun = $bulan . $tahun;
    } else {
        $bulan = date('m');
        $tahun = date('Y');
        $bulantahun = $bulan . $tahun;
    }

    // Data tambahan
    $data['manajemenpengguna'] = $this->RekapitulasiModel->get_data('tabel_user')->result();
    $data['opd'] = $this->RekapitulasiModel->get_data('tabel_opd')->result();
    $data['jeniskegiatan'] = $this->RekapitulasiModel->get_data('tabel_jenis_kegiatan')->result();

    // Query utama untuk rekapitulasi
    $data['datarekapitulasi'] = $this->db->query("
        SELECT 
            k.id_kegiatan, 
            k.nama_kegiatan, 
            k.tanggal_mulai, 
            k.tanggal_selesai, 
            k.lokasi, 
            k.deskripsi, 
            k.dokumentasi, 
            u.nama_user, 
            o.nama_opd, 
            j.nama_jenis
        FROM tabel_kegiatan k
        INNER JOIN tabel_user u ON u.id_user = k.id_user
        INNER JOIN tabel_opd o ON o.id_opd = k.id_opd
        INNER JOIN tabel_jenis_kegiatan j ON j.id_jenis = k.id_jenis
        WHERE DATE_FORMAT(k.tanggal_mulai, '%m%Y') = '$bulantahun'
        ORDER BY u.nama_user ASC
    ")->result();

    // Load ke view cetak (tanpa sidebar/footer)
    $this->load->view('admin/cetakLaporanRekapitulasi', $data);
}


}


