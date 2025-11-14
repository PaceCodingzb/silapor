<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DataUbahPassword extends CI_Controller 
{
        public function __construct()
    {
        parent::__construct();
        is_logged_in();
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');
        $data['title'] = 'Ubah Kata Sandi';

        $data['pengguna'] = $this->db->get_where('tabel_user', ['email' => 
        $this->session->userdata('email')])->row_array();

        $this->load->model('User_model');
       

        $this->form_validation->set_rules('password_lama', 'Password Lama', 'required|trim');
        $this->form_validation->set_rules('password_baru1', 'Password Baru', 'required|trim|min_length[5]|matches[password_baru2]');
        $this->form_validation->set_rules('password_baru2', 'Ulangi Password Baru', 'required|trim|matches[password_baru1]');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates_petugas/header', $data);
            $this->load->view('templates_petugas/sidebar', $data);
            $this->load->view('petugas/dataUbahPassword', $data);
            $this->load->view('templates_petugas/footer');
        } else {
            $password_lama = $this->input->post('password_lama');
            $password_baru = $this->input->post('password_baru1');

            if (!password_verify($password_lama, $data['pengguna']['password'])) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Password lama salah!</div>');
                redirect('petugas/dataUbahPassword');
            } else {
                if ($password_lama == $password_baru) {
                    $this->session->set_flashdata('message', '<div class="alert alert-warning">Password baru tidak boleh sama dengan password lama!</div>');
                    redirect('petugas/dataUbahPassword');
                } else {
                    // update password
                    $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
                    $this->User_model->updatePassword($data['pengguna']['id_user'], $password_hash);
                    $this->session->set_flashdata('message', '<div class="alert alert-success">Password berhasil diubah!</div>');
                    redirect('petugas/dataUbahPassword');

                    
                }
            }
        }

    }
    


    
}