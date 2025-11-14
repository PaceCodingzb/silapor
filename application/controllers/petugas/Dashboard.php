<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller 
{


    public function __construct()
    {
        parent::__construct();
        is_logged_in();
    }



    public function index()
    {
        $data['title'] = "Dashboard";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();
        

        $kegiatan = $this->db->query("SELECT * FROM tabel_kegiatan");
        $opd = $this->db->query("SELECT * FROM tabel_opd");
        $jeniskegiatan = $this->db->query("SELECT * FROM tabel_jenis_kegiatan");
        $user = $this->db->query("SELECT * FROM tabel_user");

        $data['kegiatan'] = $kegiatan->num_rows();
        $data['opd'] = $opd->num_rows();
        $data['jeniskegiatan'] = $jeniskegiatan->num_rows();
        $data['user'] = $user->num_rows();

        $tahun_sekarang = date('Y');
        

        // ✅ Ambil data hanya untuk tahun sekarang
        $data_grafik = $this->db->select('MONTH(tanggal_mulai) as bulan, COUNT(*) as total')
                                ->from('tabel_kegiatan')
                                ->where('YEAR(tanggal_mulai)', $tahun_sekarang)
                                ->group_by('MONTH(tanggal_mulai)')
                                ->order_by('MONTH(tanggal_mulai)', 'ASC')
                                ->get()->result_array();

        // Daftar bulan (1–12)
        $nama_bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        // Inisialisasi semua bulan dengan 0
        $total_per_bulan = array_fill(0, 12, 0);
        
        // Isi jumlah kegiatan sesuai bulan
        foreach ($data_grafik as $row) {
            $total_per_bulan[$row['bulan'] - 1] = (int)$row['total'];
        }

        $data['tahun'] = $tahun_sekarang;
        $data['bulan'] = json_encode($nama_bulan);
        $data['total'] = json_encode($total_per_bulan);


        // 🔹 Ambil semua tahun unik dari tabel kegiatan
        $data['list_tahun'] = $this->db->select('DISTINCT(YEAR(tanggal_mulai)) as tahun')
                                    ->from('tabel_kegiatan')
                                    ->order_by('tahun', 'DESC')
                                    ->get()->result_array();
                                                   
        
        $this->load->view('templates_petugas/header', $data);
        $this->load->view('templates_petugas/sidebar', $data);
        $this->load->view('petugas/dashboard', $data);
        $this->load->view('templates_petugas/footer');
    }

public function getDataKegiatanByTahun()
{
    $tahun = $this->input->post('tahun');

    $data_grafik = $this->db->select('MONTH(tanggal_mulai) as bulan, COUNT(*) as total')
                            ->from('tabel_kegiatan')
                            ->where('YEAR(tanggal_mulai)', $tahun)
                            ->group_by('MONTH(tanggal_mulai)')
                            ->order_by('MONTH(tanggal_mulai)', 'ASC')
                            ->get()->result_array();

    $nama_bulan = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    $total_per_bulan = array_fill(0, 12, 0);
    foreach ($data_grafik as $row) {
        $total_per_bulan[$row['bulan'] - 1] = (int)$row['total'];
    }

    echo json_encode([
        'bulan' => $nama_bulan,
        'total' => $total_per_bulan
    ]);
}



}