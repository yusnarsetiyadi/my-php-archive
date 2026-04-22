<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_setting_navbar extends CI_Model
{
    /** Begin Datatable */

    public function get_datatables($filter)
    {
        $filter['column_order']   = array(null, 'nl3.id', 'nl3.level', 'nl3.menu', 'nl3.routes');
        $filter['column_search']  = array('nl3.id', 'nl3.level', 'nl3.menu', 'nl3.routes');
        $filter['order']          = array('nl3.id' => 'DESC');

        $this->db->select(" 
            nl3.id, 
            nl3.level,
            nl3.menu,
            nl3.routes, 
            nls.menu parent");
        $this->db->from("navbar_level3 nl3");
        $this->db->join("navbar_level3 nls", "nls.id = nl3.parent", "left");

        $this->_get_datatables_query($filter);
        if (!isset($filter['offset'])) {
            $filter['offset'] = '0';
        }

        if (isset($filter['limit']) && $filter['limit'] > 0) {
            $this->db->limit($filter['limit'], $filter['offset']);
        }

        $result = $this->db->get()->result_array();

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
            $this->db->group_start();
            foreach ($filter['column_search'] as $item) {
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
            $this->db->order_by($filter['column_order'][$column_order_ui], $filter['order_dir']);
        } else if (isset($filter['order'])) {
            foreach ($filter['order'] as $key => $value) {
                $this->db->order_by($key, $value);
            }
        }
    }


    public function _getTotal($filter)
    {
        $this->db->select(" 
            nl3.id, 
        ");
        $this->db->from("navbar_level3 nl3");
        return $this->db->get()->num_rows();
    }

    public function _getFiltered($filter)
    {
        $this->db->select(" 
            nl3.id, nl3.menu, nl3.routes, nl3.parent
        ");
        $this->db->from("navbar_level3 nl3");
        $this->_get_datatables_query($filter);
        return $this->db->get()->num_rows();
    }

    /** End Datatable */

    public function get_parents()
    {
        $this->db->select("nl3.id, nl3.level, nl3.menu");
        $this->db->from("navbar_level3 nl3");
        $this->db->where('nl3.routes', '#');
        return $this->db->get()->result_array();
    }

    public function get_menus() {
        $this->db->select("
        nl3.id,
        nl3.level,
        nl3.menu,
        nl3.routes,
        nls.menu parent_name");
        $this->db->from("navbar_level3 nl3");
        $this->db->join("navbar_level3 nls", "nls.id = nl3.parent", "left");
        $this->db->order_by('level', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_setting_navbar_list(){
        $this->db->select("nl3.id, nl3.level, nl3.menu, nl3.routes, nl3.parent");
        $this->db->from("navbar_level3 nl3");
        return $this->db->get()->result_array();
    }

    public function get_all_setting_navbar(){
        $this->db->select("nl3.id, nl3.level, nl3.menu, nl3.routes, nl3.parent");
        $this->db->from("navbar_level3 nl3");
        $this->db->order_by('nl3.id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function insert_setting_navbar($data){
        $this->db->insert('navbar_level3', $data);
        return $this->db->insert_id();
    }

    public function get_setting_navbar($id){
        $this->db->select("nl3.id, nl3.level, nl3.menu, nl3.routes, nl3.parent, nls.menu parent_name");
        $this->db->from("navbar_level3 nl3");
        $this->db->join("navbar_level3 nls", "nls.id = nl3.parent", "left");
        return $this->db->where('nl3.id', $id)->get()->row_array();
    }

    public function delete_setting_navbar($id){
        $this->db->where('nl3.id', $id)->delete('navbar_level3 nl3');
    }

    public function update_setting_navbar($id, $data){
        $this->db->where('nl3.id', $id)->update('navbar_level3 nl3', $data);
    }
}