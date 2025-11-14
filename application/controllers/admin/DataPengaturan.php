<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class dataPengaturan extends CI_Controller 
{
        public function __construct()
    {
        parent::__construct();
        is_logged_in();
    }
    
    public function index()
    {
        $data['title'] = "Data Pengaturan Sistem";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();

        $data['pengaturan'] = $this->PengaturanModel->get_data('tabel_pengaturan')->result();
        $this->load->view('templates_admin/header', $data);
        $this->load->view('templates_admin/sidebar', $data);
        $this->load->view('admin/dataPengaturan', $data);
        $this->load->view('templates_admin/footer');

    }

        public function tambahDatap()
    {
        $data['title'] = "Tambah Data Pengaturan Sistem";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();

        $this->load->view('templates_admin/header', $data);
        $this->load->view('templates_admin/sidebar', $data);
        $this->load->view('admin/tambahDataPengaturan', $data);
        $this->load->view('templates_admin/footer');
    }


public function tambahDataAksip()
{
    $this->_rules();

    if ($this->form_validation->run() == false) {
        $this->tambahDatap();
    } else {
        $logo = $_FILES['logo']['name'];

        if ($logo != '') {
            $config['upload_path']   = './assets/upload/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|tiff';
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('logo')) {
                echo "Gagal upload: ".$this->upload->display_errors();
                return;
            } else {
                $upload_data = $this->upload->data();
                $logo = $upload_data['file_name'];
            }
        }

        $data = [
            'nama_aplikasi' => $this->input->post('nama_aplikasi', true),
            'nama_instansi' => $this->input->post('nama_instansi', true),
            'tgl_dibuat'    => $this->input->post('tgl_dibuat', true),
            'logo'          => $logo
        ];

        $this->PengaturanModel->insert_data($data, 'tabel_pengaturan');
        $this->session->set_flashdata('pesan', '<div class="alert 
            alert-success alert-dismissible fade show" role="alert">
            <strong>Data Berhasil Ditambahkan!</strong>
            <button type="button" class="close" data-dismiss="alert" 
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button> 
            </div>');
        redirect('admin/DataPengaturan');
    }
}


    public function updateDatap($id)
    {

        $where = array('id_pengaturan' => $id);
        $data['title'] = "Update Data Pengaturan Sistem";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();
     
        $data['pengaturan'] = $this->PengaturanModel->get_data('tabel_pengaturan')->result();
        $data['pengaturan'] = $this->db->query("SELECT * FROM tabel_pengaturan where id_pengaturan='$id' ")->result();
       
        $this->load->view('templates_admin/header', $data);
        $this->load->view('templates_admin/sidebar', $data);
        $this->load->view('admin/updateDataPengaturan', $data);
        $this->load->view('templates_admin/footer');
    }

public function updateDataAksip()
{
    $id = $this->input->post('id_pengaturan');
    $where = ['id_pengaturan' => $id];

    $config['upload_path']   = 'assets/upload/';
    $config['allowed_types'] = 'jpg|jpeg|png|tiff|PNG';

    $this->load->library('upload', $config);

    $nama_aplikasi = $this->input->post('nama_aplikasi', true);
    $nama_instansi = $this->input->post('nama_instansi', true);
    $tgl_dibuat = $this->input->post('tgl_dibuat', true);

    if (!$this->upload->do_upload('logo')) {
        // No new photo uploaded
        $data = [
            'nama_aplikasi' => $nama_aplikasi,
            'nama_instansi' => $nama_instansi,
            'tgl_dibuat' => $tgl_dibuat,
        ];
    } else {
        // Photo uploaded successfully
        $uploadData = $this->upload->data();
        $logo = $uploadData['file_name'];

        $data = [
            'nama_aplikasi' => $nama_aplikasi,
            'nama_instansi' => $nama_instansi,
            'tgl_dibuat' => $tgl_dibuat,
            'logo' => $logo,
        ];
    }

    $this->PengaturanModel->update_data($where, $data, 'tabel_pengaturan');


    $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Data Berhasil Diupdate!</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>');

    redirect('admin/DataPengaturan');
}


        public function deleteDatap($id_pengaturan)
    {
        $where = array('id_pengaturan' => $id_pengaturan);
        $this->PengaturanModel->delete_data($where, 'tabel_pengaturan');
        $this->session->set_flashdata('pesan', '<div class="alert 
            alert-danger alert-dismissible fade show" role="alert">
            <strong>Data Berhasil Dihapus!</strong>
            <button type="button" class="close" data-dismiss="alert" 
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button> 
            </div>');

        redirect('admin/DataPengaturan');
    }


    public function _rules()
    {

        $this->form_validation->set_rules('nama_aplikasi', 'nama_aplikasi', 'required');
        $this->form_validation->set_rules('nama_instansi', 'nama_instansi', 'required');
        $this->form_validation->set_rules('tgl_dibuat', 'tgl_dibuat', 'required');

    }

}