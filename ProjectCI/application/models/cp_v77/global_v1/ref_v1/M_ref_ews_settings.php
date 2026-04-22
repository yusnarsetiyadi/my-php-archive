<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_ref_ews_settings extends CI_Model
{
    private $db_ref;

    public function __construct()
    {
        parent::__construct();
        $this->db_ref = $this->load->database('db_ref', TRUE);
    }
    /** Begin Datatable */

    public function get_datatables($filter)
    {
        $filter['column_order']   = array(null, 'rer.grup_umur', 'rer.data', 'rer.range_awal', 'rer.range_akhir', 'rer.poin', 'rer.ket');
        $filter['column_search']  = array('rer.grup_umur', 'rer.data', 'rer.range_awal', 'rer.range_akhir', 'rer.poin', 'rer.ket');
        $filter['order']          = array('rer.id' => 'DESC');

        $this->db_ref->select(" 
            rer.id, 
            rer.grup_umur,
            rer.data, 
            rer.range_awal, 
            rer.range_akhir, 
            rer.poin, 
            rer.ket");
        $this->db_ref->from("ref_ews_range rer");
        
        $this->_get_datatables_query($filter);
        if (!isset($filter['offset'])) {
            $filter['offset'] = '0';
        }

        if (isset($filter['limit']) && $filter['limit'] > 0) {
            $this->db_ref->limit($filter['limit'], $filter['offset']);
        }

        $result = $this->db_ref->get()->result_array();

        return [
            'result'            => $result,
            'recordsTotal'      => $this->_getTotal($filter),
            'recordsFiltered'   => $this->_getFiltered($filter)
        ];
    }

    private function _get_datatables_query($filter)
    {
        $i = 0;
        if (isset($filter['search']) && $filter['search'] != null) {
            $this->db_ref->group_start();
            foreach ($filter['column_search'] as $item) {
                if ($i == 0) {
                    $this->db_ref->like($item, $filter['search']);
                } else {
                    $this->db_ref->or_like($item, $filter['search']);
                }
                $i++;
            }
            $this->db_ref->group_end();
        }

        if (isset($filter['order_column'])) {
            $column_order_ui = $filter['order_column'];
        }

        if (isset($filter['order_column'])) {
            $this->db_ref->order_by($filter['column_order'][$column_order_ui], $filter['order_dir']);
        } else if (isset($filter['order'])) {
            foreach ($filter['order'] as $key => $value) {
                $this->db_ref->order_by($key, $value);
            }
        }
    }


    public function _getTotal($filter)
    {
        $this->db_ref->select(" 
            rer.id, 
        ");
        $this->db_ref->from("ref_ews_range rer");
        return $this->db_ref->get()->num_rows();
    }

    public function _getFiltered($filter)
    {
        $this->db_ref->select(" 
            rer.id, 
        ");
        $this->db_ref->from("ref_ews_range rer");
        $this->_get_datatables_query($filter);
        return $this->db_ref->get()->num_rows();
    }

    /** End Datatable */

    public function get_ref_ews_range_list(){
        $this->db_ref->select("rer.id, rer.grup_umur, rer.data, rer.range_awal, rer.range_akhir, rer.poin, rer.ket");
        $this->db_ref->from("ref_ews_range rer");
        return $this->db_ref->get()->result_array();
    }

    public function get_all_ref_ews_setting(){
        $this->db_ref->select("rer.id, rer.grup_umur, rer.data, rer.range_awal, rer.range_akhir, rer.poin, rer.ket");
        $this->db_ref->from("ref_ews_range rer");
        $this->db_ref->order_by('rer.id', 'DESC');
        return $this->db_ref->get()->result_array();
    }

    public function insert_ref_ews_setting($data){
        $this->db_ref->insert('ref_ews_range', $data);
        return $this->db_ref->insert_id();
    }

    public function get_ref_ews_setting($id){
        return $this->db_ref->where('id', $id)->get('ref_ews_range')->row_array();
    }

    public function delete_ref_ews_setting($id){
        $this->db_ref->where('id', $id)->delete('ref_ews_range');
    }

    public function update_ref_ews_setting($id, $data){
        $this->db_ref->where('id', $id)->update('ref_ews_range', $data);
    }
}