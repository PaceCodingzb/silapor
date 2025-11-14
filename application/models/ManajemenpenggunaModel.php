<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ManajemenpenggunaModel extends CI_Model
{
    public function get_data($tabel)
    {
        return $this->db->get($tabel);
        
    }

        public function insert_data($data, $table)
    {
        $this->db->insert($table, $data);
    }

    public function update_data($data, $table, $where)
    {
        $this->db->where($where);
        $this->db->update($table, $data);
    }



    public function delete_data($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }

   

}

?>