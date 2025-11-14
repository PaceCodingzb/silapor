<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DataManajemenpengguna extends CI_Controller 
{
        public function __construct()
    {
        parent::__construct();
        is_logged_in();
    }
    
    public function index()
    {
        $data['title'] = "Data Manajemen Pengguna";
       
        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();

        $data['manajemenpengguna'] = $this->ManajemenpenggunaModel->get_data('tabel_user')->result();

       
        $this->load->view('templates_admin/header', $data);
        $this->load->view('templates_admin/sidebar', $data);
        $this->load->view('admin/dataManajemenPengguna', $data);
        $this->load->view('templates_admin/footer');

    }

        public function tambahDatamp()
    {
        $data['title'] = "Tambah Data Manajemen Pengguna";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();

        $data['opd'] = $this->ManajemenpenggunaModel->get_data('tabel_opd')->result();
        $this->load->view('templates_admin/header', $data);
        $this->load->view('templates_admin/sidebar', $data);
        $this->load->view('admin/tambahDataManajemenPengguna', $data);
        $this->load->view('templates_admin/footer');
    }


        public function tambahDataAksimp()
    {
        $this->_rules();

        if ($this->form_validation->run() == false) {
            $this->tambahDatamp();
        } else {
            $foto = $_FILES['foto']['name'];
            if ($foto  = '') {
            } else {
                $config['upload_path']     = './assets/upload/';
                $config['allowed_types']   = 'jpg|jpeg|png|tiff';
                $this->load->library('upload', $config);

                if (!$this->upload->do_upload('foto')) {
                    echo "Gagal Upload";
                } else {
                    $foto  = $this->upload->data();
                    $foto  = $foto ['foto'];
                }
            }

            $nama_user = $this->input->post('nama_user', true);
            $email = $this->input->post('email', true);
            $password = MD5($this->input->post('password', true));
            $level = $this->input->post('level', true);
            $status = $this->input->post('status', true);   
            $opd = $this->input->post('opd', true);               
            $foto = $this->upload->data();
            $foto = $foto ['file_name'];

            $data = array(
                'nama_user' => $nama_user,
                'email' => $email,
                'password' => $password,
                'level' => $level,
                'status' => $status,
                'opd' => $opd,
                'foto' => $foto,
            );

            $this->ManajemenpenggunaModel->insert_data($data, 'tabel_user');

            $this->session->set_flashdata('pesan', '<div class="alert 
            alert-success alert-dismissible fade show" role="alert">
            <strong>Data Berhasil Ditambahkan!</strong>
            <button type="button" class="close" data-dismiss="alert" 
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button> 
            </div>');

            redirect('admin/DataManajemenpengguna');
    }
}

    public function updateDatamp($id)
    {

        $where = array('id_user' => $id);
        $data['title'] = "Update Data Manajemen Pengguna";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();

        $data['opd'] = $this->db->get('tabel_opd')->result();

        $data['manajemenpengguna'] = $this->ManajemenpenggunaModel->get_data('tabel_user')->result();
        $data['manajemenpengguna'] = $this->db->query("SELECT * FROM tabel_user where id_user='$id' ")->result();

        $this->load->view('templates_admin/header', $data);
        $this->load->view('templates_admin/sidebar', $data);
        $this->load->view('admin/updateDataManajemenPengguna', $data);
        $this->load->view('templates_admin/footer');
    }

public function updateDataAksimp()
{
    $id = $this->input->post('id_user');
    $where = ['id_user' => $id];

    $config['upload_path']   = 'assets/upload/';
    $config['allowed_types'] = 'jpg|jpeg|png|tiff|PNG';

    $this->load->library('upload', $config);

    $nama_user = $this->input->post('nama_user', true);
    $email = $this->input->post('email', true);
    $password = $this->input->post('password', true);
    $level = $this->input->post('level', true);
    $status = $this->input->post('status', true);
    $opd = $this->input->post('opd', true);  
    $tgl_dibuat = $this->input->post('tgl_dibuat', true);

    // Optionally hash password if provided
    if (!empty($password)) {
        $password = password_hash($password, PASSWORD_DEFAULT);
    } else {
        // Keep old password, fetch from DB if needed
        $user = $this->db->get_where('tabel_user', ['id_user' => $id])->row();
        $password = $user->password;
    }

    if (!$this->upload->do_upload('foto')) {
        // No new photo uploaded
        $data = [
            'nama_user' => $nama_user,
            'email' => $email,
            'password' => $password,
            'level' => $level,
            'status' => $status,
            'opd' => $opd,
            'tgl_dibuat' => $tgl_dibuat,
        ];
    } else {
        // Photo uploaded successfully
        $uploadData = $this->upload->data();
        $foto = $uploadData['file_name'];

        $data = [
            'nama_user' => $nama_user,
            'email' => $email,
            'password' => $password,
            'level' => $level,
            'status' => $status,
            'opd' => $opd,
            'tgl_dibuat' => $tgl_dibuat,
            'foto' => $foto,
        ];
    }

    $this->ManajemenpenggunaModel->update_data($data, 'tabel_user', $where);

    $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Data Berhasil Diupdate!</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>');

    redirect('admin/DataManajemenpengguna');
}


        public function deleteDatamp($id_user)
    {
        $where = array('id_user' => $id_user);
        $this->ManajemenpenggunaModel->delete_data($where, 'tabel_user');
        $this->session->set_flashdata('pesan', '<div class="alert 
            alert-danger alert-dismissible fade show" role="alert">
            <strong>Data Berhasil Dihapus!</strong>
            <button type="button" class="close" data-dismiss="alert" 
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button> 
            </div>');

        redirect('admin/DataManajemenpengguna');
    }


    public function _rules()
    {

        $this->form_validation->set_rules('nama_user', 'nama_user', 'required');
        $this->form_validation->set_rules('email', 'email', 'required');
        $this->form_validation->set_rules('password', 'password', 'required');
        $this->form_validation->set_rules('level', 'level', 'required');
        $this->form_validation->set_rules('status', 'status', 'required');
        $this->form_validation->set_rules('opd', 'opd', 'required');
        $this->form_validation->set_rules('tgl_dibuat', 'tgl_dibuat', 'required');

    }

}