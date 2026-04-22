<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_18_9858_stats_kunj_perina extends CI_MODEL
{   
    protected $table = '9859_mgt_stats_kunj';
    protected $column_order = ['periode, kunj_perina_sakit, kunj_perina_sehat, kunj_perina_baru, kunj_perina_lama, kunj_perina_total'];
    protected $column_search = ['periode'];
    protected $order = ['periode' => 'ASC'];


    public function get_serverside($filter){
        $this->db->select(
            'id, periode, kunj_perina_sakit, kunj_perina_sehat, kunj_perina_baru, kunj_perina_lama, kunj_perina_total'
        );
        $this->db->from($this->table);

        if (!isset($filter['offset'])) {
            $filter['offset'] = '0';
        }

        if (isset($filter['limit']) && $filter['limit'] > 0) {
            $this->db->limit($filter['limit'], $filter['offset']);
        }

        $this->_get_datatables_query($filter);
        $result = $this->db->get()->result_array();

        return [
            'result'        => $result,
            'record_total'  => $this->_getTotal($filter),
            'record_filter' => $this->_getFiltered($filter),
        ];
    }


    private function _get_datatables_query($filter)
    {
        $i = 0;
        if (isset($filter['search']) && $filter['search'] != null) {
            $this->db->group_start();
            foreach ($this->column_search as $item) {
                if ($i == 0) {
                    $this->db->like($item, $filter['search']);
                } else {
                    $this->db->or_like($item, $filter['search']);
                }
                $i++;
            }
            $this->db->group_end();
        }
        if (isset($filter['order_column'])) {

            $column_order_ui = $filter['order_column'] - 1;
        }

        if (isset($filter['order_column'])) {
            $this->db->order_by($this->column_order[$column_order_ui], $filter['order_dir']);
        }
        if (isset($filter['order'])) {
            $this->db->order_by(key($filter['order']), $filter['order'][key($filter['order'])]);
        }
    }
    private function _getFiltered($filter)
    {
        $this->db->select('
            id,
        ');
        $this->db->from($this->table);
        if (!isset($filter['offset'])) {
            $filter['offset'] = '0';
        }
       
        $this->_get_datatables_query($filter);
        return $this->db->get()->num_rows();
    }
    
    private function _getTotal($filter)
    {
        $this->db->select('
            id
        ');
        $this->db->from($this->table);
        if (!isset($filter['offset'])) {
            $filter['offset'] = '0';
        }
        return $this->db->get()->num_rows();
    }

}