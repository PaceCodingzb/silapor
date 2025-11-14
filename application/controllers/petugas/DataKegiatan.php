<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class dataKegiatan extends CI_Controller 
{
        public function __construct()
    {
        parent::__construct();
        is_logged_in();
    }
    
    public function index()
    {
        $data['title'] = "Data Kegiatan";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();
        
        $data['datakegiatan'] = $this->SilaporModel->get_data('tabel_kegiatan')->Result();
        $data['datakegiatan'] = $this->db->select('
                tabel_kegiatan.*, 
                tabel_user.nama_user, 
                tabel_opd.nama_opd, 
                tabel_opd.singkatan, 
                tabel_jenis_kegiatan.nama_jenis
            ')
            ->from('tabel_kegiatan')
            ->join('tabel_user', 'tabel_user.id_user = tabel_kegiatan.id_user', 'left')
            ->join('tabel_opd', 'tabel_opd.id_opd = tabel_kegiatan.id_opd', 'left')
            ->join('tabel_jenis_kegiatan', 'tabel_jenis_kegiatan.id_jenis = tabel_kegiatan.id_jenis', 'left')
            ->get()
            ->result();

        $this->load->view('templates_petugas/header', $data);
        $this->load->view('templates_petugas/sidebar', $data);
        $this->load->view('petugas/dataKegiatan', $data);
        $this->load->view('templates_petugas/footer');


    }

            public function tambahDatadk()
    {
        $data['title'] = "Tambah Data Manajemen Pengguna";
        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();
        $data['opd'] = $this->SilaporModel->get_data('tabel_opd')->result();
        $data['manajemenpengguna'] = $this->SilaporModel->get_data('tabel_user')->result();
        $data['jeniskegiatan'] = $this->SilaporModel->get_data('tabel_jenis_kegiatan')->result();
        
        $this->load->view('templates_petugas/header', $data);
        $this->load->view('templates_petugas/sidebar' , $data);
        $this->load->view('petugas/tambahDataKegiatan', $data);
        $this->load->view('templates_petugas/footer');
    }


        public function tambahDataAksidk()
    {
        $this->_rules();

        if ($this->form_validation->run() == false) {
            $this->tambahDatadk();
        } else {
            $dokumentasi = $_FILES['dokumentasi']['name'];
            if ($dokumentasi  = '') {
            } else {
                $config['upload_path']     = './assets/upload/';
                $config['allowed_types']   = 'jpg|jpeg|png|tiff';
                $this->load->library('upload', $config);

                if (!$this->upload->do_upload('dokumentasi')) {
                    echo "Gagal Upload";
                } else {
                    $dokumentasi  = $this->upload->data();
                    $dokumentasi  = $dokumentasi ['dokumentasi'];
                }
            }

            $nama_kegiatan = $this->input->post('nama_kegiatan', true);
            $id_user = $this->input->post('id_user', true); 
            $id_opd = $this->input->post('id_opd', true); 
            $id_jenis = $this->input->post('id_jenis', true); 
            $tanggal_mulai = $this->input->post('tanggal_mulai', true);
            $tanggal_selesai = $this->input->post('tanggal_selesai', true);
            $lokasi = $this->input->post('lokasi', true);
            $deskripsi = $this->input->post('deskripsi', true); 
            $tgl_dibuat = $this->input->post('tgl_dibuat', true); 
            $tgl_update = $this->input->post('tgl_update', true);                
            $dokumentasi = $this->upload->data();
            $dokumentasi = $dokumentasi ['file_name'];

            $data = array(
                'nama_kegiatan' => $nama_kegiatan,
                'id_user' => $id_user,
                'id_opd' => $id_opd,
                'id_jenis' => $id_jenis,
                'tanggal_mulai' => $tanggal_mulai,
                'tanggal_selesai' => $tanggal_selesai,
                'lokasi' => $lokasi,
                'deskripsi' => $deskripsi,
                'tgl_dibuat' => $tgl_dibuat,
                'tgl_update' => $tgl_update,
                'dokumentasi' => $dokumentasi,
            );

            $this->SilaporModel->insert_data($data, 'tabel_kegiatan');

            $this->session->set_flashdata('pesan', '<div class="alert 
            alert-success alert-dismissible fade show" role="alert">
            <strong>Data Berhasil Ditambahkan!</strong>
            <button type="button" class="close" data-dismiss="alert" 
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button> 
            </div>');

            redirect('petugas/DataKegiatan');
    }
}

    public function updateDatadk($id)
    {

        $where = array('id_kegiatan' => $id);
        $data['title'] = "Update Data Kegiatan";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();
        $data['opd'] = $this->db->get('tabel_opd')->result();
        $data['manajemenpengguna'] = $this->SilaporModel->get_data('tabel_user')->result();
        $data['jeniskegiatan'] = $this->db->get('tabel_jenis_kegiatan')->result();

        $data['datakegiatan'] = $this->SilaporModel->get_data('tabel_kegiatan')->result();
        $data['datakegiatan'] = $this->db->query("SELECT * FROM tabel_kegiatan where id_kegiatan='$id' ")->result();

        $this->load->view('templates_petugas/header', $data);
        $this->load->view('templates_petugas/sidebar', $data);
        $this->load->view('petugas/updateDataKegiatan', $data);
        $this->load->view('templates_petugas/footer');
    }

public function updateDataAksidk()
{
    $id = $this->input->post('id_kegiatan');
    $where = ['id_kegiatan' => $id];

    $config['upload_path']   = 'assets/upload/';
    $config['allowed_types'] = 'jpg|jpeg|png|tiff|PNG';

    $this->load->library('upload', $config);

    $nama_kegiatan = $this->input->post('nama_kegiatan', true);
    $id_user = $this->input->post('id_user', true); 
    $id_opd = $this->input->post('id_opd', true); 
    $id_jenis = $this->input->post('id_jenis', true); 
    $tanggal_mulai = $this->input->post('tanggal_mulai', true);
    $tanggal_selesai = $this->input->post('tanggal_selesai', true);
    $lokasi = $this->input->post('lokasi', true);
    $deskripsi = $this->input->post('deskripsi', true); 
    $tgl_dibuat = $this->input->post('tgl_dibuat', true); 
    $tgl_update = $this->input->post('tgl_update', true);                


    if (!$this->upload->do_upload('dokumentasi')) {
        // No new photo uploaded
        $data = [
            'nama_kegiatan' => $nama_kegiatan,
            'id_user' => $id_user,
            'id_opd' => $id_opd,
            'id_jenis' => $id_jenis,
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_selesai' => $tanggal_selesai,
            'lokasi' => $lokasi,
            'deskripsi' => $deskripsi,
            'tgl_dibuat' => $tgl_dibuat,
            'tgl_update' => $tgl_update,
        ];
    } else {
        // Photo uploaded successfully
        $uploadData = $this->upload->data();
        $dokumentasi = $uploadData['file_name'];

        $data = [
            'nama_kegiatan' => $nama_kegiatan,
            'id_user' => $id_user,
            'id_opd' => $id_opd,
            'id_jenis' => $id_jenis,
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_selesai' => $tanggal_selesai,
            'lokasi' => $lokasi,
            'deskripsi' => $deskripsi,
            'tgl_dibuat' => $tgl_dibuat,
            'tgl_update' => $tgl_update,
            'dokumentasi' => $dokumentasi,
        ];
    }

    $this->SilaporModel->update_data('tabel_kegiatan', $data, $where);


    $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Data Berhasil Diupdate!</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>');

    redirect('petugas/DataKegiatan');
}

        public function deleteDatadk($id_kegiatan)
    {
        $where = array('id_kegiatan' => $id_kegiatan);
        $this->SilaporModel->delete_data($where, 'tabel_kegiatan');
        $this->session->set_flashdata('pesan', '<div class="alert 
            alert-danger alert-dismissible fade show" role="alert">
            <strong>Data Berhasil Dihapus!</strong>
            <button type="button" class="close" data-dismiss="alert" 
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button> 
            </div>');

        redirect('petugas/DataKegiatan');
    }


    public function _rules()
    {

        $this->form_validation->set_rules('nama_kegiatan', 'nama_kegiatan', 'required');
        $this->form_validation->set_rules('tanggal_mulai', 'tanggal_mulai', 'required');
        $this->form_validation->set_rules('tanggal_selesai', 'tanggal_selesai', 'required');
        $this->form_validation->set_rules('lokasi', 'lokasi', 'required');
        $this->form_validation->set_rules('deskripsi', 'deskripsi', 'required');
        $this->form_validation->set_rules('tgl_dibuat', 'tgl_dibuat', 'required');
        $this->form_validation->set_rules('tgl_update', 'tgl_update', 'required');

    }

}