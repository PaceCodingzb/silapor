<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class dataOpd extends CI_Controller 
{
        public function __construct()
    {
        parent::__construct();
        is_logged_in();
    }
    
    public function index()
    {
        $data['title'] = "Data Perbidang";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();

        $data['opd'] = $this->OpdModel->get_data('tabel_opd')->result();
        $this->load->view('templates_admin/header', $data);
        $this->load->view('templates_admin/sidebar', $data);
        $this->load->view('admin/dataOpd', $data);
        $this->load->view('templates_admin/footer');

    }

        public function tambahDatao()
    {
        $data['title'] = "Tambah Data Perbidang";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();

        $this->load->view('templates_admin/header', $data);
        $this->load->view('templates_admin/sidebar', $data);
        $this->load->view('admin/tambahDataOpd', $data);
        $this->load->view('templates_admin/footer');
    }


        public function tambahDataAksio()
    {
        $this->_rules();

        if ($this->form_validation->run() == false) {
            $this->tambahDatao();
    }else{
            $nama_opd = $this->input->post('nama_opd', true);
            $singkatan = $this->input->post('singkatan', true);

            $data = array(
                'nama_opd' => $nama_opd,
                'singkatan' => $singkatan,
            );

            $this->OpdModel->insert_data($data, 'tabel_opd');

            $this->session->set_flashdata('pesan', '<div class="alert 
            alert-success alert-dismissible fade show" role="alert">
            <strong>Data Berhasil Ditambahkan!</strong>
            <button type="button" class="close" data-dismiss="alert" 
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button> 
            </div>');

            redirect('admin/DataOpd');
    }
}

    public function updateDatao($id)
    {

        $where = array('id_opd' => $id);
        $data['title'] = "Update Data Perbidang";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();

        $data['opd'] = $this->db->query("SELECT * FROM tabel_opd where id_opd='$id' ")->result();

        $this->load->view('templates_admin/header', $data);
        $this->load->view('templates_admin/sidebar', $data);
        $this->load->view('admin/updateDataOpd', $data);
        $this->load->view('templates_admin/footer');
    }

          public function updateDataAksio()
    {
        $this->_rules();

        if ($this->form_validation->run() == false) {
            $this->updateDatao($this->input->post('id_opd'));
    }else{
            $id_opd = $this->input->post('id_opd', true);
            $nama_opd = $this->input->post('nama_opd', true);
            $singkatan = $this->input->post('singkatan', true);

            $data = array(
                'nama_opd' => $nama_opd,
                'singkatan' => $singkatan,
            );
            
            $where = array('id_opd' => $id_opd);

            $this->OpdModel->update_data('tabel_opd', $data, $where);

            $this->session->set_flashdata('pesan', '<div class="alert 
            alert-success alert-dismissible fade show" role="alert">
            <strong>Data Berhasil Diupdate!</strong>
            <button type="button" class="close" data-dismiss="alert" 
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button> 
            </div>');

            redirect('admin/DataOpd');
    }

    }

        public function deleteDatao($id_opd)
    {
        $where = array('id_opd' => $id_opd);
        $this->OpdModel->delete_data($where, 'tabel_opd');
        $this->session->set_flashdata('pesan', '<div class="alert 
            alert-danger alert-dismissible fade show" role="alert">
            <strong>Data Berhasil Dihapus!</strong>
            <button type="button" class="close" data-dismiss="alert" 
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button> 
            </div>');

        redirect('admin/DataOpd');
    }


    public function _rules()
    {

        $this->form_validation->set_rules('nama_opd', 'nama opd', 'required');
        $this->form_validation->set_rules('singkatan', 'singkatan', 'required');
    }

}