<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_62_2401_event_data_peserta extends CI_Model
{
    // Begin Datatable
    protected $table = 'event_master_tipe';

    public function get_serverside($filter)
    {
        $this->db->select('
            a.id, 
            a.nama_event,
        ');
        $this->db->from("{$this->table} a");
        if (!empty($filter['id'])) {
            $this->db->where('id', $filter['id']);
        }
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
            $column_order_ui = $filter['order_column'];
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
            a.id,
        ');
        $this->db->from("{$this->table} a");
        if (!empty($filter['id'])) {
            $this->db->where('id', $filter['id']);
        }
        if (isset($filter['limit']) && $filter['limit'] > 0) {
            $this->db->limit($filter['limit'], $filter['offset']);
        }
        $this->_get_datatables_query($filter);
        return $this->db->get()->num_rows();
    }
    private function _getTotal($filter)
    {
        $this->db->select('
            a.id,
        ');
        $this->db->from("{$this->table} a");
        if (isset($filter['limit']) && $filter['limit'] > 0) {
            $this->db->limit($filter['limit'], $filter['offset']);
        }
        if (!empty($filter['id'])) {
            $this->db->where('id', $filter['id']);
        }
        return $this->db->get()->num_rows();
    }

    // End Datatable

    // Add Data Peserta
    public function insert_data_peserta($data)
    {
        $this->db->insert('event_data_peserta', $data);
        return $this->db->insert_id();
    }

    // Add Data Event Master
    public function insert_data_master_event($data)
    {
        $this->db->insert('event_master_tipe', $data);
        return $this->db->insert_id();
    }
}