<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller 
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');

    }
    public function index(){

        $this->form_validation->set_rules('email', 'Email','trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password','trim|required');
      

        if ($this->form_validation->run() == false){
        $data['title'] = 'Halaman Login';
        $this->load->view('templates/auth_header', $data);
        $this->load->view('auth/login');
        $this->load->view('templates/auth_footer');
    } else{
        $this->_login();
    }
}


private function _login()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->db->get_where('tabel_user', ['email' => $email])->row_array();

        if ($user) {
            // ✅ cek status aktif
            if ($user['status'] == 1) {

                // ✅ cek password
                if (password_verify($password, $user['password'])) {

                    $data = [
                        'id_user' => $user['id_user'],
                        'email'   => $user['email'],
                        'nama_user' => $user['nama_user'],
                        'level'   => $user['level']
                    ];

                    $this->session->set_userdata($data);

                    // redirect sesuai level
                    if ($user['level'] == 1) {
                        redirect('admin/dashboard');
                    } elseif ($user['level'] == 2) {
                        redirect('petugas/dashboard');
                    } else {
                        $this->session->set_flashdata('message', '<div class="alert alert-danger">Level pengguna tidak dikenali</div>');
                        redirect('auth');
                    }

                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger">Password salah!</div>');
                    redirect('auth');
                }

            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-warning">Akun belum diaktifkan.</div>');
                redirect('auth');
            }

        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Email tidak terdaftar!</div>');
            redirect('auth');
        }
    }

    public function registration()
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[tabel_user.email]', [
            'is_unique' => 'Email sudah pernah terdaftar!'
        ]);
        $this->form_validation->set_rules('password1', 'Password', 'required|trim|min_length[3]|matches[password2]', [
            'matches' => 'Password tidak sama!',
            'min_length' => 'Password terlalu pendek!'
        ]);
        $this->form_validation->set_rules('password2', 'Password', 'required|trim|matches[password1]');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Registrasi Akun';
            $this->load->view('templates/auth_header', $data);
            $this->load->view('auth/registration');
            $this->load->view('templates/auth_footer');
        } else {
            $email = htmlspecialchars($this->input->post('email', true));
            $token = base64_encode(random_bytes(32));

            $data = [
                'nama_user' => htmlspecialchars($this->input->post('nama', true)),    
                'email' => $email,
                'foto' => 'default.jpg',
                'password' => password_hash($this->input->post('password1'), PASSWORD_DEFAULT),
                'level' => 2,
                'status' => 0, 
                'tgl_dibuat' => date('Y-m-d H:i:s')
            ];

            $user_token = [
                'email' => $email,
                'token' => $token,
                'tgl_dibuat' => time()
            ];

            $this->db->insert('tabel_user', $data);
            $this->db->insert('user_token', $user_token);

            $this->_sendEmail($token, 'verify');

            $this->session->set_flashdata('message', '<div class="alert alert-success">Akun berhasil dibuat! Silakan cek email untuk aktivasi.</div>');
            redirect('auth');
        }
    }

private function _sendEmail($token, $type)
    {
        $config = [
            'protocol'  => 'smtp',
            'smtp_host' => 'ssl://smtp.googlemail.com',
            'smtp_user' => 'deckyagapa@gmail.com',
            'smtp_pass' => 'ptog kaeh ygcj asup', 
            'smtp_port' => 465,
            'mailtype'  => 'html',
            'charset'   => 'utf-8',
            'newline'   => "\r\n",
            'wordwrap'  => TRUE
        ];

        $this->load->library('email', $config);
        $this->email->initialize($config);

        $this->email->from('deckyagapa@gmail.com', 'Verifikasi Silapor');
        $this->email->to($this->input->post('email'));

        if ($type == 'verify') {
            $this->email->subject('Verifikasi Akun Anda');
            $this->email->message('Klik link ini untuk verifikasi akun Anda: 
                <a href="' . base_url('auth/verify?email=' . urlencode($this->input->post('email')) . '&token=' . urlencode($token)) . '">Aktifkan Akun</a>');
        } else if ($type == 'forgot') {
            $this->email->subject('Atur Ulang Kata Sandi Anda');
            $this->email->message('Klik link ini untuk reset password Anda: 
                <a href="' . base_url('auth/resetpassword?email=' . urlencode($this->input->post('email')) . '&token=' . urlencode($token)) . '">Atur Ulang Kata Sandi</a>');
        }

        if (!$this->email->send()) {
            log_message('error', $this->email->print_debugger(['headers']));
        }
    }


public function verify()
    {
        $email = $this->input->get('email');
        $token = $this->input->get('token');

        $user = $this->db->get_where('tabel_user', ['email' => $email])->row_array();

        if ($user) {
            $user_token = $this->db->get_where('user_token', ['token' => $token])->row_array();

            if ($user_token) {
                if (time() - $user_token['tgl_dibuat'] < (60 * 60 * 24)) {
                    $this->db->set('status', 1);
                    $this->db->where('email', $email);
                    $this->db->update('tabel_user');
                    $this->db->delete('user_token', ['email' => $email]);

                    $this->session->set_flashdata('message', '<div class="alert alert-success">Akun kamu sudah aktif! Silakan login.</div>');
                    redirect('auth');
                } else {
                    $this->db->delete('tabel_user', ['email' => $email]);
                    $this->db->delete('user_token', ['email' => $email]);
                    $this->session->set_flashdata('message', '<div class="alert alert-danger">Token sudah kadaluarsa!</div>');
                    redirect('auth');
                }
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Token tidak valid!</div>');
                redirect('auth');
            }
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Verifikasi gagal! Email salah.</div>');
            redirect('auth');
        }
    }

    public function logout(){
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('level');

        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Anda Berhasil Keluar</div>');
        redirect('auth');
    }

    public function forgotPassword()
{
    $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
    if ($this->form_validation->run() == false) {
        $data['title'] = 'Lupa Password';
        $this->load->view('templates/auth_header', $data);
        $this->load->view('auth/forgot-password');
        $this->load->view('templates/auth_footer');
    } else {
        $email = $this->input->post('email');
        $user = $this->db->get_where('tabel_user', ['email' => $email, 'status' => 1])->row_array();

        if ($user) {
            $token = base64_encode(random_bytes(32));
            $user_token = [
                'email' => $email,
                'token' => $token,
                'tgl_dibuat' => time()
            ];
            $this->db->insert('user_token', $user_token);
            $this->_sendEmail($token, 'forgot');

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                Silakan cek email untuk reset password!
            </div>');
            redirect('auth/forgotpassword');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                Email belum terdaftar atau belum aktif.
            </div>');
            redirect('auth/forgotpassword');
        }
    }
}

    public function resetPassword()
    {
        $email = $this->input->get('email');
        $token = $this->input->get('token');

        $user = $this->db->get_where('tabel_user', ['email' => $email])->row_array();

        if ($user) {
            $user_token = $this->db->get_where('user_token', ['token' => $token])->row_array();

            if ($user_token) {
                $this->session->set_userdata('reset_email', $email);
                $this->changePassword();
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Reset kata sandi gagal! Token salah.</div>');
                redirect('auth');
            }
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Reset kata sandi gagal! Email salah.</div>');
            redirect('auth');
        }
    }

        public function changePassword()
    {
        if (!$this->session->userdata('reset_email')) {
            redirect('auth');
        }

        $this->form_validation->set_rules('password1', 'Password', 'trim|required|min_length[3]|matches[password2]');
        $this->form_validation->set_rules('password2', 'Repeat Password', 'trim|required|min_length[3]|matches[password1]');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Ubah Kata Sandi';
            $this->load->view('templates/auth_header', $data);
            $this->load->view('auth/change-password');
            $this->load->view('templates/auth_footer');
        } else {
            $password = password_hash($this->input->post('password1'), PASSWORD_DEFAULT);
            $email = $this->session->userdata('reset_email');

            $this->db->set('password', $password);
            $this->db->where('email', $email);
            $this->db->update('tabel_user');

            $this->session->unset_userdata('reset_email');

            $this->db->delete('user_token', ['email' => $email]);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Kata sandi telah diubah! Silakan masuk.</div>');
            redirect('auth');
        }
    }



}