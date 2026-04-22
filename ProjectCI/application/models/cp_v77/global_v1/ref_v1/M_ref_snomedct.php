<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_ref_snomedct extends CI_Model
{
    public $db_ref;

    public function __construct()
    {
        parent::__construct();
        $this->db_ref = $this->load->database('db_ref', TRUE);
    }
    /** Begin Datatable */

    public function get_datatables($filter)
    {
        $filter['column_order']   = array(null, 'code', 'tipe_snomedct', 'concept_name', 'fully_specified_name_eng', 'desc_eng', 'synonyms_eng', 'relationships_eng', 'usage_eng', 'desc_indo', 'fully_specified_name_indo', 'synonyms_indo', 'relationships_indo', 'usage_indo');
        $filter['column_search']  = array('code', 'tipe_snomedct', 'concept_name', 'fully_specified_name_eng', 'desc_eng', 'synonyms_eng', 'relationships_eng', 'usage_eng', 'desc_indo', 'fully_specified_name_indo', 'synonyms_indo', 'relationships_indo', 'usage_indo');
        $filter['order']          = array('code' => 'DESC');

        $this->db_ref->select(" 
            rs.code, 
            rs.tipe_snomedct,
            rs.concept_name, 
            rs.fully_specified_name_eng, 
            rs.desc_eng, 
            rs.synonyms_eng, 
            rs.relationships_eng, 
            rs.usage_eng, 
            rs.desc_indo, 
            rs.fully_specified_name_indo, 
            rs.synonyms_indo, 
            rs.relationships_indo, 
            rs.usage_indo");
        $this->db_ref->from("ref_snomedct rs");
        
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
            rs.code, 
        ");
        $this->db_ref->from("ref_snomedct rs");
        return $this->db_ref->get()->num_rows();
    }

    public function _getFiltered($filter)
    {
        $this->db_ref->select(" 
            rs.code, 
        ");
        $this->db_ref->from("ref_snomedct rs");
        $this->_get_datatables_query($filter);
        return $this->db_ref->get()->num_rows();
    }

    /** End Datatable */

    public function get_ref_snomedct_list(){
        $this->db_ref->select("rs.code, rs.tipe_snomedct, rs.concept_name, rs.fully_specified_name_eng, rs.desc_eng, rs.synonyms_eng, rs.relationships_eng, rs.usage_eng, rs.desc_indo, rs.fully_specified_name_indo, rs.synonyms_indo, rs.relationships_indo, rs.usage_indo");
        $this->db_ref->from("ref_snomedct rs");
        return $this->db_ref->get()->result_array();
    }

    public function get_all_ref_snomedct(){
        $this->db_ref->select("rs.code, rs.tipe_snomedct, rs.concept_name, rs.fully_specified_name_eng, rs.desc_eng, rs.synonyms_eng, rs.relationships_eng, rs.usage_eng, rs.desc_indo, rs.fully_specified_name_indo, rs.synonyms_indo, rs.relationships_indo, rs.usage_indo");
        $this->db_ref->from("ref_snomedct rs");
        $this->db_ref->order_by('rs.code', 'DESC');
        return $this->db_ref->get()->result_array();
    }

    public function insert_ref_snomedct($data){
        $this->db_ref->insert('ref_snomedct', $data);
        return $this->db_ref->insert_id();
    }

    public function get_ref_snomedct($id){
        return $this->db_ref->where('rs.code', $id)->get('ref_snomedct rs')->row_array();
    }

    public function delete_ref_snomedct($id){
        $this->db_ref->where('rs.code', $id)->delete('ref_snomedct rs');
    }

    public function update_ref_snomedct($id, $data){
        $this->db_ref->where('rs.code', $id)->update('ref_snomedct rs', $data);
    }
}