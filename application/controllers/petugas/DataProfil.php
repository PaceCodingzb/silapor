<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DataProfil extends CI_Controller 
{
        public function __construct()
    {
        parent::__construct();
        is_logged_in();
    }
    
    public function index()
    {
        $id_user = $this->session->userdata('id_user'); 
        $data['title'] = "Data Profil Pengguna";

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();

        $email = $this->session->userdata('email');
        $data['profil'] = $this->db->get_where('tabel_user', ['email' => $email])->row();
        $this->load->view('templates_petugas/header', $data);
        $this->load->view('templates_petugas/sidebar', $data);
        $this->load->view('petugas/dataProfil', $data);
        $this->load->view('templates_petugas/footer');

    
    }

        public function update()
    {
        $id_user = $this->session->userdata('id_user');
        $nama = $this->input->post('nama_user');

        // upload foto (jika ada)
        $upload_foto = $_FILES['foto']['name'];
        if ($upload_foto) {
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['upload_path'] = './assets/upload/';
            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto')) {
                $foto_baru = $this->upload->data('file_name');
                $this->db->set('foto', $foto_baru);
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Upload foto gagal: ' . $this->upload->display_errors() . '</div>');
                redirect('petugas/dataProfil');
            }
        }

        // update nama
        $this->db->set('nama_user', $nama);
        $this->db->where('id_user', $id_user);
        $this->db->update('tabel_user');

        $this->session->set_flashdata('message', '<div class="alert alert-success">Profil berhasil diperbarui!</div>');
        redirect('petugas/dataProfil');
    }
} 