<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_dept_list extends CI_Model
{
    protected $table = 'dept';

    public function get_data()
    {
        $this->db->select('tb.id, tb.nama_dept');
        $this->db->from("{$this->table} tb");
        $this->db->where('tb.del_date', null);
        $result = $this->db->get()->result_array();
        return $result;
    }
}
