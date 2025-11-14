<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    public function updatePassword($id_user, $password_hash)
    {
        $this->db->set('password', $password_hash);
        $this->db->where('id_user', $id_user);
        $this->db->update('tabel_user');
    }
}
