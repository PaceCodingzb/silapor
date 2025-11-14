<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class RekapitulasiModel extends CI_Model
{
    public function get_data($tabel)
    {
        return $this->db->get($tabel);

    }

      public function insert_data($data, $table)
    {
        $this->db->insert($table, $data);
    }

    public function update_data($table, $data, $where)
{
    $this->db->where($where);
    $this->db->update($table, $data);
}

    public function delete_data($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }

        public function tampilJoinUser()
{
    $this->db->select('tabel_kegiatan.*, tabel_user.nama_user');
    $this->db->from('tabel_kegiatan');
    $this->db->join('tabel_user', 'tabel_kegiatan.id_user = tabel_user.id_user', 'left');
    $query = $this->db->get();
    return $query->result(); 
}

    public function tampilJoinOpd()
{
    $this->db->select('tabel_kegiatan.*, tabel_opd.nama_opd, tabel_opd.singkatan');
    $this->db->from('tabel_kegiatan');
    $this->db->join('tabel_opd', 'tabel_kegiatan.id_opd = tabel_opd.id_opd', 'left');
    $query = $this->db->get();
    return $query->result(); 
}

    public function tampilJoinJenis()
{
    $this->db->select('tabel_kegiatan.*, tabel_jenis_kegiatan.nama_jenis');
    $this->db->from('tabel_kegiatan');
    $this->db->join('tabel_jenis_kegiatan', 'tabel_kegiatan.id_jenis = tabel_jenis_kegiatan.id_jenis', 'left');
    $query = $this->db->get();
    return $query->result(); 
}

}

?>