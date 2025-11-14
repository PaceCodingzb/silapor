<?php 

function is_logged_in()
{
    $ci = get_instance();

    // Cek apakah user sudah login
    if (!$ci->session->userdata('email')) {
        $ci->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Silakan login terlebih dahulu!</div>');
        redirect('auth');
    } else {
        // Cek level user
        $level = $ci->session->userdata('level');

        // Cek segment pertama URL (biasanya nama controller utama)
        $role = $ci->uri->segment(1);

        // Cegah petugas masuk ke admin/*
        if ($role == 'admin' && $level != '1') {
            $ci->session->set_flashdata('message', '<div class="alert alert-warning" role="alert">Akses ditolak! Halaman ini hanya untuk Admin.</div>');
            redirect('petugas/dashboard');
        }

        // Cegah admin masuk ke petugas/*
        if ($role == 'petugas' && $level != '2') {
            $ci->session->set_flashdata('message', '<div class="alert alert-warning" role="alert">Akses ditolak! Halaman ini hanya untuk Petugas.</div>');
            redirect('admin/dashboard');
        }
    }
}

