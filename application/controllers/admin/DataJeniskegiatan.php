<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DataJeniskegiatan extends CI_Controller 
{
        public function __construct()
    {
        parent::__construct();
        is_logged_in();
    }
    
    public function index()
    {
        $data['title'] = "Data Jenis Kegiatan";
        
        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();

        $data['jeniskegiatan'] = $this->JeniskegiatanModel->get_data('tabel_jenis_kegiatan')->result();
        $this->load->view('templates_admin/header', $data);
        $this->load->view('templates_admin/sidebar', $data);
        $this->load->view('admin/dataJeniskegiatan', $data);
        $this->load->view('templates_admin/footer');

    }

        public function tambahDatajk()
    {
        $data['title'] = "Tambah Data Jenis Kegiatan";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();

        $this->load->view('templates_admin/header', $data);
        $this->load->view('templates_admin/sidebar', $data);
        $this->load->view('admin/tambahDataJeniskegiatan', $data);
        $this->load->view('templates_admin/footer');
    }


        public function tambahDataAksijk()
    {
        $this->_rules();

        if ($this->form_validation->run() == false) {
            $this->tambahDatajk();
    }else{
            $nama_jenis = $this->input->post('nama_jenis', true);
            $keterangan = $this->input->post('keterangan', true);

            $data = array(
                'nama_jenis' => $nama_jenis,
                'keterangan' => $keterangan,
            );

            $this->JeniskegiatanModel->insert_data($data, 'tabel_jenis_kegiatan');

            $this->session->set_flashdata('pesan', '<div class="alert 
            alert-success alert-dismissible fade show" role="alert">
            <strong>Data Berhasil Ditambahkan!</strong>
            <button type="button" class="close" data-dismiss="alert" 
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button> 
            </div>');

            redirect('admin/DataJeniskegiatan');
    }
}

    public function updateDatajk($id)
    {

        $where = array('id_jenis' => $id);
        $data['title'] = "Update Data Jenis Kegiatan";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();

        $data['jeniskegiatan'] = $this->db->query("SELECT * FROM tabel_jenis_kegiatan where id_jenis='$id' ")->result();

        $this->load->view('templates_admin/header', $data);
        $this->load->view('templates_admin/sidebar', $data);
        $this->load->view('admin/updateDataJeniskegiatan', $data);
        $this->load->view('templates_admin/footer');
    }

          public function updateDataAksijk()
    {
        $this->_rules();

        if ($this->form_validation->run() == false) {
            $this->updateDatajk($this->input->post('id_jenis'));
    }else{
            $id_jenis = $this->input->post('id_jenis', true);
            $nama_jenis = $this->input->post('nama_jenis', true);
            $keterangan = $this->input->post('keterangan', true);

            $data = array(
                'nama_jenis' => $nama_jenis,
                'keterangan' => $keterangan,
            );
            
            $where = array('id_jenis' => $id_jenis);

            $this->JeniskegiatanModel->update_data('tabel_jenis_kegiatan', $data, $where);

            $this->session->set_flashdata('pesan', '<div class="alert 
            alert-success alert-dismissible fade show" role="alert">
            <strong>Data Berhasil Diupdate!</strong>
            <button type="button" class="close" data-dismiss="alert" 
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button> 
            </div>');

            redirect('admin/DataJeniskegiatan');
    }

    }

        public function deleteDatajk($id_jenis)
    {
        $where = array('id_jenis' => $id_jenis);
        $this->JeniskegiatanModel->delete_data($where, 'tabel_jenis_kegiatan');
        $this->session->set_flashdata('pesan', '<div class="alert 
            alert-danger alert-dismissible fade show" role="alert">
            <strong>Data Berhasil Dihapus!</strong>
            <button type="button" class="close" data-dismiss="alert" 
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button> 
            </div>');

        redirect('admin/DataJeniskegiatan');
    }


    public function _rules()
    {

        $this->form_validation->set_rules('nama_jenis', 'nama jenis', 'required');
        $this->form_validation->set_rules('keterangan', 'keterangan', 'required');

    }

}