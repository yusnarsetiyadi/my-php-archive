<?php

defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class M_13_9857_stats_visit_igd extends CI_Model
{
    /** Begin Datatable */
    protected $table = '9859_mgt_stats_kunj';
    protected $column_order = ['id', 'periode', 'igd_trauma_baru', 'igd_trauma_lama', 'igd_trauma_total', 'igd_nontrauma_baru', 'igd_nontrauma_lama', 'igd_nontrauma_total', 'igd_baru', 'igd_lama', 'igd_total'];
    protected $column_search = ['periode'];
    protected $order = ['periode' => 'ASC'];
    protected $months = ['1' => 'jan', '2' => 'feb', '3' => 'mar', '4' => 'apr', '5' => 'may', '6' => 'jun', '7' => 'jul', '8' => 'aug', '9' => 'sep', '10' => 'oct', '11' => 'nov', '12' => 'des'];

    public function get_serverside($filter)
    {
        $this->db->select('
            a.id, 
            a.periode, 
            a.igd_trauma_baru, 
            a.igd_trauma_lama, 
            a.igd_trauma_total, 
            a.igd_nontrauma_baru, 
            a.igd_nontrauma_lama, 
            a.igd_nontrauma_total, 
            a.igd_baru, 
            a.igd_lama, 
            a.igd_total
        ');
        $this->db->from('9859_mgt_stats_kunj a');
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
            a.id,
        ');
        $this->db->from('9859_mgt_stats_kunj a');

        $this->_get_datatables_query($filter);
        return $this->db->get()->num_rows();
    }
    private function _getTotal($filter)
    {
        $this->db->select('
            a.id,
        ');
        $this->db->from('9859_mgt_stats_kunj a');
        
        return $this->db->get()->num_rows();
    }
    /** End Datatable */

    private function _build_query($search, $order_column, $order_dir)
    {
        $this->db->select('tb.id, tb.periode, tb.jadwal_operasi_baru, tb.jadwal_operasi_lama, tb.jadwal_operasi_total');
        $this->db->from("{$this->table} tb");

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('tb.periode', $search);
            $this->db->or_like('tb.jadwal_operasi_baru', $search);
            $this->db->or_like('tb.jadwal_operasi_lama', $search);
            $this->db->or_like('tb.jadwal_operasi_total', $search);
            $this->db->group_end();
        }
        $this->db->where('tb.periode !=', null);
        if ($order_column !== null) {
            $this->db->order_by($this->column_order[$order_column], $order_dir);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by("tb." . key($order), $order[key($order)]);
        }
    }

    private function _build_query_stats_total($params)
    {
        $sql_text = "SELECT t.tahun, 
                COALESCE(sum(t.bln_jan),0) as jan,
                COALESCE(sum(t.bln_feb),0) as feb,
                COALESCE(sum(t.bln_mar),0) as mar,
                COALESCE(sum(t.bln_apr),0) as apr,
                COALESCE(sum(t.bln_may),0) as may,
                COALESCE(sum(t.bln_jun),0) as jun,
                COALESCE(sum(t.bln_jul),0) as jul,
                COALESCE(sum(t.bln_aug),0) as aug,
                COALESCE(sum(t.bln_sep),0) as sep,
                COALESCE(sum(t.bln_oct),0) as oct,
                COALESCE(sum(t.bln_nov),0) as nov,
                COALESCE(sum(t.bln_dec),0) as des,
                (COALESCE(sum(t.bln_jan),0) + COALESCE(sum(t.bln_feb),0) + COALESCE(sum(t.bln_mar),0) + COALESCE(sum(t.bln_apr),0) + COALESCE(sum(t.bln_may),0) + COALESCE(sum(t.bln_jun),0) + COALESCE(sum(t.bln_jul),0) + COALESCE(sum(t.bln_aug),0) + COALESCE(sum(t.bln_sep),0) + COALESCE(sum(t.bln_oct),0) + COALESCE(sum(t.bln_nov),0) + COALESCE(sum(t.bln_dec),0)) as total_month
                FROM (
                SELECT DATE_FORMAT(x.periode,'%Y') AS tahun, 
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.jadwal_operasi_total end as bln_jan,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.jadwal_operasi_total end as bln_feb,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.jadwal_operasi_total end as bln_mar,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.jadwal_operasi_total end as bln_apr,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.jadwal_operasi_total end as bln_may,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.jadwal_operasi_total end as bln_jun,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.jadwal_operasi_total end as bln_jul,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.jadwal_operasi_total end as bln_aug,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.jadwal_operasi_total end as bln_sep,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.jadwal_operasi_total end as bln_oct,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.jadwal_operasi_total end as bln_nov,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.jadwal_operasi_total end as bln_dec
                FROM `9859_mgt_stats_kunj` x
                WHERE x.periode is not NULL
                GROUP BY x.id
                ORDER BY tahun) as t 
                WHERE t.tahun <= " . $params['filter_year'] . " and t.tahun > " . ($params['filter_year'] - 5) . " GROUP BY t.tahun ORDER BY tahun";
        return $this->db->query($sql_text)->result_array();
    }

    private function _build_query_stats_total_per_year($params)
    {
        $sql_text = "SELECT t.tahun, 
                COALESCE(sum(t.bln_jan),0) as jan,
                COALESCE(sum(t.bln_feb),0) as feb,
                COALESCE(sum(t.bln_mar),0) as mar,
                COALESCE(sum(t.bln_apr),0) as apr,
                COALESCE(sum(t.bln_may),0) as may,
                COALESCE(sum(t.bln_jun),0) as jun,
                COALESCE(sum(t.bln_jul),0) as jul,
                COALESCE(sum(t.bln_aug),0) as aug,
                COALESCE(sum(t.bln_sep),0) as sep,
                COALESCE(sum(t.bln_oct),0) as oct,
                COALESCE(sum(t.bln_nov),0) as nov,
                COALESCE(sum(t.bln_dec),0) as des,
                (COALESCE(sum(t.bln_jan),0) + COALESCE(sum(t.bln_feb),0) + COALESCE(sum(t.bln_mar),0) + COALESCE(sum(t.bln_apr),0) + COALESCE(sum(t.bln_may),0) + COALESCE(sum(t.bln_jun),0) + COALESCE(sum(t.bln_jul),0) + COALESCE(sum(t.bln_aug),0) + COALESCE(sum(t.bln_sep),0) + COALESCE(sum(t.bln_oct),0) + COALESCE(sum(t.bln_nov),0) + COALESCE(sum(t.bln_dec),0)) as total_month
                FROM (
                SELECT DATE_FORMAT(x.periode,'%Y') AS tahun, 
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.jadwal_operasi_total end as bln_jan,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.jadwal_operasi_total end as bln_feb,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.jadwal_operasi_total end as bln_mar,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.jadwal_operasi_total end as bln_apr,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.jadwal_operasi_total end as bln_may,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.jadwal_operasi_total end as bln_jun,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.jadwal_operasi_total end as bln_jul,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.jadwal_operasi_total end as bln_aug,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.jadwal_operasi_total end as bln_sep,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.jadwal_operasi_total end as bln_oct,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.jadwal_operasi_total end as bln_nov,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.jadwal_operasi_total end as bln_dec
                FROM `9859_mgt_stats_kunj` x
                WHERE x.periode is not NULL
                GROUP BY x.id
                ORDER BY tahun) as t 
                WHERE t.tahun = " . $params['filter_year'] . " GROUP BY t.tahun ORDER BY tahun";
        return $this->db->query($sql_text)->result_array();
    }

    private function _build_query_stats_total_all($params)
    {
        $sql_text_total = "SELECT t.tahun, 
                COALESCE(sum(t.bln_jan),0) as jan_total,
                COALESCE(sum(t.bln_feb),0) as feb_total,
                COALESCE(sum(t.bln_mar),0) as mar_total,
                COALESCE(sum(t.bln_apr),0) as apr_total,
                COALESCE(sum(t.bln_may),0) as may_total,
                COALESCE(sum(t.bln_jun),0) as jun_total,
                COALESCE(sum(t.bln_jul),0) as jul_total,
                COALESCE(sum(t.bln_aug),0) as aug_total,
                COALESCE(sum(t.bln_sep),0) as sep_total,
                COALESCE(sum(t.bln_oct),0) as oct_total,
                COALESCE(sum(t.bln_nov),0) as nov_total,
                COALESCE(sum(t.bln_dec),0) as dec_total,
                (COALESCE(sum(t.bln_jan),0) + COALESCE(sum(t.bln_feb),0) + COALESCE(sum(t.bln_mar),0) + COALESCE(sum(t.bln_apr),0) + COALESCE(sum(t.bln_may),0) + COALESCE(sum(t.bln_jun),0) + COALESCE(sum(t.bln_jul),0) + COALESCE(sum(t.bln_aug),0) + COALESCE(sum(t.bln_sep),0) + COALESCE(sum(t.bln_oct),0) + COALESCE(sum(t.bln_nov),0) + COALESCE(sum(t.bln_dec),0)) as total_month                
                FROM (
                SELECT DATE_FORMAT(x.periode,'%Y') AS tahun, 
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.jadwal_operasi_total end as bln_jan,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.jadwal_operasi_total end as bln_feb,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.jadwal_operasi_total end as bln_mar,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.jadwal_operasi_total end as bln_apr,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.jadwal_operasi_total end as bln_may,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.jadwal_operasi_total end as bln_jun,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.jadwal_operasi_total end as bln_jul,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.jadwal_operasi_total end as bln_aug,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.jadwal_operasi_total end as bln_sep,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.jadwal_operasi_total end as bln_oct,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.jadwal_operasi_total end as bln_nov,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.jadwal_operasi_total end as bln_dec
                FROM `9859_mgt_stats_kunj` x
                WHERE x.periode is not NULL
                GROUP BY x.id
                ORDER BY tahun) as t 
                WHERE t.tahun <= " . $params['filter_year'] . " and t.tahun > " . ($params['filter_year'] - 5) . " GROUP BY t.tahun ORDER BY tahun";
        $total = $this->db->query($sql_text_total)->result_array();
        $sql_text_baru = "SELECT t.tahun, 
                COALESCE(sum(t.bln_jan),0) as jan_baru,
                COALESCE(sum(t.bln_feb),0) as feb_baru,
                COALESCE(sum(t.bln_mar),0) as mar_baru,
                COALESCE(sum(t.bln_apr),0) as apr_baru,
                COALESCE(sum(t.bln_may),0) as may_baru,
                COALESCE(sum(t.bln_jun),0) as jun_baru,
                COALESCE(sum(t.bln_jul),0) as jul_baru,
                COALESCE(sum(t.bln_aug),0) as aug_baru,
                COALESCE(sum(t.bln_sep),0) as sep_baru,
                COALESCE(sum(t.bln_oct),0) as oct_baru,
                COALESCE(sum(t.bln_nov),0) as nov_baru,
                COALESCE(sum(t.bln_dec),0) as dec_baru,
                (COALESCE(sum(t.bln_jan),0) + COALESCE(sum(t.bln_feb),0) + COALESCE(sum(t.bln_mar),0) + COALESCE(sum(t.bln_apr),0) + COALESCE(sum(t.bln_may),0) + COALESCE(sum(t.bln_jun),0) + COALESCE(sum(t.bln_jul),0) + COALESCE(sum(t.bln_aug),0) + COALESCE(sum(t.bln_sep),0) + COALESCE(sum(t.bln_oct),0) + COALESCE(sum(t.bln_nov),0) + COALESCE(sum(t.bln_dec),0)) as baru_month
                FROM (
                SELECT DATE_FORMAT(x.periode,'%Y') AS tahun, 
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.jadwal_operasi_baru end as bln_jan,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.jadwal_operasi_baru end as bln_feb,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.jadwal_operasi_baru end as bln_mar,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.jadwal_operasi_baru end as bln_apr,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.jadwal_operasi_baru end as bln_may,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.jadwal_operasi_baru end as bln_jun,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.jadwal_operasi_baru end as bln_jul,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.jadwal_operasi_baru end as bln_aug,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.jadwal_operasi_baru end as bln_sep,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.jadwal_operasi_baru end as bln_oct,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.jadwal_operasi_baru end as bln_nov,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.jadwal_operasi_baru end as bln_dec
                FROM `9859_mgt_stats_kunj` x
                WHERE x.periode is not NULL
                GROUP BY x.id
                ORDER BY tahun) as t 
                WHERE t.tahun <= " . $params['filter_year'] . " and t.tahun > " . ($params['filter_year'] - 5) . " GROUP BY t.tahun ORDER BY tahun";
        $baru = $this->db->query($sql_text_baru)->result_array();
        $sql_text_lama = "SELECT t.tahun, 
                COALESCE(sum(t.bln_jan),0) as jan_lama,
                COALESCE(sum(t.bln_feb),0) as feb_lama,
                COALESCE(sum(t.bln_mar),0) as mar_lama,
                COALESCE(sum(t.bln_apr),0) as apr_lama,
                COALESCE(sum(t.bln_may),0) as may_lama,
                COALESCE(sum(t.bln_jun),0) as jun_lama,
                COALESCE(sum(t.bln_jul),0) as jul_lama,
                COALESCE(sum(t.bln_aug),0) as aug_lama,
                COALESCE(sum(t.bln_sep),0) as sep_lama,
                COALESCE(sum(t.bln_oct),0) as oct_lama,
                COALESCE(sum(t.bln_nov),0) as nov_lama,
                COALESCE(sum(t.bln_dec),0) as dec_lama,
                (COALESCE(sum(t.bln_jan),0) + COALESCE(sum(t.bln_feb),0) + COALESCE(sum(t.bln_mar),0) + COALESCE(sum(t.bln_apr),0) + COALESCE(sum(t.bln_may),0) + COALESCE(sum(t.bln_jun),0) + COALESCE(sum(t.bln_jul),0) + COALESCE(sum(t.bln_aug),0) + COALESCE(sum(t.bln_sep),0) + COALESCE(sum(t.bln_oct),0) + COALESCE(sum(t.bln_nov),0) + COALESCE(sum(t.bln_dec),0)) as lama_month
                FROM (
                SELECT DATE_FORMAT(x.periode,'%Y') AS tahun, 
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.jadwal_operasi_lama end as bln_jan,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.jadwal_operasi_lama end as bln_feb,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.jadwal_operasi_lama end as bln_mar,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.jadwal_operasi_lama end as bln_apr,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.jadwal_operasi_lama end as bln_may,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.jadwal_operasi_lama end as bln_jun,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.jadwal_operasi_lama end as bln_jul,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.jadwal_operasi_lama end as bln_aug,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.jadwal_operasi_lama end as bln_sep,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.jadwal_operasi_lama end as bln_oct,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.jadwal_operasi_lama end as bln_nov,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.jadwal_operasi_lama end as bln_dec
                FROM `9859_mgt_stats_kunj` x
                WHERE x.periode is not NULL
                GROUP BY x.id
                ORDER BY tahun) as t 
                WHERE t.tahun <= " . $params['filter_year'] . " and t.tahun > " . ($params['filter_year'] - 5) . " GROUP BY t.tahun ORDER BY tahun";
        $lama = $this->db->query($sql_text_lama)->result_array();
        $final_data = [];
        $fdata = [];
        foreach ($total as $row):
            $fdata[$row['tahun']] = $row;
        endforeach;
        foreach ($lama as $row):
            $fdata[$row['tahun']] = array_merge($fdata[$row['tahun']], $row);
        endforeach;
        foreach ($baru as $row):
            $fdata[$row['tahun']] = array_merge($fdata[$row['tahun']], $row);
        endforeach;
        foreach ($fdata as $tahun => $row):
            if ($params['filter_year'] >= $tahun && ($params['filter_year'] - 5) < $tahun):
                $final_data[] = $row;
            endif;
        endforeach;

        return $final_data;
    }

    private function _build_query_stats_total_all_per_year($params)
    {
        $sql_text_total = "SELECT t.tahun, 
                COALESCE(sum(t.bln_jan),0) as jan_total,
                COALESCE(sum(t.bln_feb),0) as feb_total,
                COALESCE(sum(t.bln_mar),0) as mar_total,
                COALESCE(sum(t.bln_apr),0) as apr_total,
                COALESCE(sum(t.bln_may),0) as may_total,
                COALESCE(sum(t.bln_jun),0) as jun_total,
                COALESCE(sum(t.bln_jul),0) as jul_total,
                COALESCE(sum(t.bln_aug),0) as aug_total,
                COALESCE(sum(t.bln_sep),0) as sep_total,
                COALESCE(sum(t.bln_oct),0) as oct_total,
                COALESCE(sum(t.bln_nov),0) as nov_total,
                COALESCE(sum(t.bln_dec),0) as dec_total,
                (COALESCE(sum(t.bln_jan),0) + COALESCE(sum(t.bln_feb),0) + COALESCE(sum(t.bln_mar),0) + COALESCE(sum(t.bln_apr),0) + COALESCE(sum(t.bln_may),0) + COALESCE(sum(t.bln_jun),0) + COALESCE(sum(t.bln_jul),0) + COALESCE(sum(t.bln_aug),0) + COALESCE(sum(t.bln_sep),0) + COALESCE(sum(t.bln_oct),0) + COALESCE(sum(t.bln_nov),0) + COALESCE(sum(t.bln_dec),0)) as total_month
                FROM (
                SELECT DATE_FORMAT(x.periode,'%Y') AS tahun, 
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.jadwal_operasi_total end as bln_jan,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.jadwal_operasi_total end as bln_feb,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.jadwal_operasi_total end as bln_mar,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.jadwal_operasi_total end as bln_apr,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.jadwal_operasi_total end as bln_may,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.jadwal_operasi_total end as bln_jun,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.jadwal_operasi_total end as bln_jul,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.jadwal_operasi_total end as bln_aug,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.jadwal_operasi_total end as bln_sep,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.jadwal_operasi_total end as bln_oct,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.jadwal_operasi_total end as bln_nov,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.jadwal_operasi_total end as bln_dec
                FROM `9859_mgt_stats_kunj` x
                WHERE x.periode is not NULL
                GROUP BY x.id
                ORDER BY tahun) as t 
                WHERE t.tahun = " . $params['filter_year'] . " GROUP BY t.tahun ORDER BY tahun";
        $total = $this->db->query($sql_text_total)->result_array();
        $sql_text_baru = "SELECT t.tahun, 
                COALESCE(sum(t.bln_jan),0) as jan_baru,
                COALESCE(sum(t.bln_feb),0) as feb_baru,
                COALESCE(sum(t.bln_mar),0) as mar_baru,
                COALESCE(sum(t.bln_apr),0) as apr_baru,
                COALESCE(sum(t.bln_may),0) as may_baru,
                COALESCE(sum(t.bln_jun),0) as jun_baru,
                COALESCE(sum(t.bln_jul),0) as jul_baru,
                COALESCE(sum(t.bln_aug),0) as aug_baru,
                COALESCE(sum(t.bln_sep),0) as sep_baru,
                COALESCE(sum(t.bln_oct),0) as oct_baru,
                COALESCE(sum(t.bln_nov),0) as nov_baru,
                COALESCE(sum(t.bln_dec),0) as dec_baru,
                (COALESCE(sum(t.bln_jan),0) + COALESCE(sum(t.bln_feb),0) + COALESCE(sum(t.bln_mar),0) + COALESCE(sum(t.bln_apr),0) + COALESCE(sum(t.bln_may),0) + COALESCE(sum(t.bln_jun),0) + COALESCE(sum(t.bln_jul),0) + COALESCE(sum(t.bln_aug),0) + COALESCE(sum(t.bln_sep),0) + COALESCE(sum(t.bln_oct),0) + COALESCE(sum(t.bln_nov),0) + COALESCE(sum(t.bln_dec),0)) as baru_month
                FROM (
                SELECT DATE_FORMAT(x.periode,'%Y') AS tahun, 
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.jadwal_operasi_baru end as bln_jan,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.jadwal_operasi_baru end as bln_feb,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.jadwal_operasi_baru end as bln_mar,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.jadwal_operasi_baru end as bln_apr,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.jadwal_operasi_baru end as bln_may,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.jadwal_operasi_baru end as bln_jun,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.jadwal_operasi_baru end as bln_jul,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.jadwal_operasi_baru end as bln_aug,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.jadwal_operasi_baru end as bln_sep,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.jadwal_operasi_baru end as bln_oct,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.jadwal_operasi_baru end as bln_nov,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.jadwal_operasi_baru end as bln_dec
                FROM `9859_mgt_stats_kunj` x
                WHERE x.periode is not NULL
                GROUP BY x.id
                ORDER BY tahun) as t 
                WHERE t.tahun = " . $params['filter_year'] . " GROUP BY t.tahun ORDER BY tahun";
        $baru = $this->db->query($sql_text_baru)->result_array();
        $sql_text_lama = "SELECT t.tahun, 
                COALESCE(sum(t.bln_jan),0) as jan_lama,
                COALESCE(sum(t.bln_feb),0) as feb_lama,
                COALESCE(sum(t.bln_mar),0) as mar_lama,
                COALESCE(sum(t.bln_apr),0) as apr_lama,
                COALESCE(sum(t.bln_may),0) as may_lama,
                COALESCE(sum(t.bln_jun),0) as jun_lama,
                COALESCE(sum(t.bln_jul),0) as jul_lama,
                COALESCE(sum(t.bln_aug),0) as aug_lama,
                COALESCE(sum(t.bln_sep),0) as sep_lama,
                COALESCE(sum(t.bln_oct),0) as oct_lama,
                COALESCE(sum(t.bln_nov),0) as nov_lama,
                COALESCE(sum(t.bln_dec),0) as dec_lama,
                (COALESCE(sum(t.bln_jan),0) + COALESCE(sum(t.bln_feb),0) + COALESCE(sum(t.bln_mar),0) + COALESCE(sum(t.bln_apr),0) + COALESCE(sum(t.bln_may),0) + COALESCE(sum(t.bln_jun),0) + COALESCE(sum(t.bln_jul),0) + COALESCE(sum(t.bln_aug),0) + COALESCE(sum(t.bln_sep),0) + COALESCE(sum(t.bln_oct),0) + COALESCE(sum(t.bln_nov),0) + COALESCE(sum(t.bln_dec),0)) as lama_month
                FROM (
                SELECT DATE_FORMAT(x.periode,'%Y') AS tahun, 
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.jadwal_operasi_lama end as bln_jan,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.jadwal_operasi_lama end as bln_feb,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.jadwal_operasi_lama end as bln_mar,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.jadwal_operasi_lama end as bln_apr,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.jadwal_operasi_lama end as bln_may,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.jadwal_operasi_lama end as bln_jun,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.jadwal_operasi_lama end as bln_jul,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.jadwal_operasi_lama end as bln_aug,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.jadwal_operasi_lama end as bln_sep,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.jadwal_operasi_lama end as bln_oct,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.jadwal_operasi_lama end as bln_nov,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.jadwal_operasi_lama end as bln_dec
                FROM `9859_mgt_stats_kunj` x
                WHERE x.periode is not NULL
                GROUP BY x.id
                ORDER BY tahun) as t 
                WHERE t.tahun = " . $params['filter_year'] . " GROUP BY t.tahun ORDER BY tahun";
        $lama = $this->db->query($sql_text_lama)->result_array();
        $final_data = [];
        $fdata = [];
        foreach ($total as $row):
            $fdata[$row['tahun']] = $row;
        endforeach;
        foreach ($lama as $row):
            $fdata[$row['tahun']] = array_merge($fdata[$row['tahun']], $row);
        endforeach;
        foreach ($baru as $row):
            $fdata[$row['tahun']] = array_merge($fdata[$row['tahun']], $row);
        endforeach;
        foreach ($fdata as $tahun => $row):
            if ($params['filter_year'] = $tahun):
                $final_data[] = $row;
            endif;
        endforeach;
        return $final_data;
    }

    public function get_data($start, $length, $search, $order_column, $order_dir)
    {
        $this->_build_query($search, $order_column, $order_dir);
        if ($length != -1) {
            $this->db->limit($length, $start);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function get_data_stats_total($params)
    {
        return $this->_build_query_stats_total($params);
    }

    public function get_data_stats_total_per_year($params)
    {
        return $this->_build_query_stats_total_per_year($params);
    }

    public function get_data_stats_total_all($params)
    {
        return $this->_build_query_stats_total_all($params);
    }

    public function get_data_stats_total_all_per_year($params)
    {
        return $this->_build_query_stats_total_all_per_year($params);
    }

    public function helper_tahun()
    {
        $this->db->select("distinct(DATE_FORMAT(periode,'%Y')) AS tahun");
        $this->db->from("{$this->table} tb");
        $this->db->order_by("tahun ASC");
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered($search)
    {
        $this->_build_query($search, null, null);
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from("{$this->table} tb");
        $this->db->where('tb.periode !=', null);
        return $this->db->count_all_results();
    }

    public function store_or_update($data)
    {
        $this->db->where('periode', $data['periode']);
        $query = $this->db->get($this->table);

        if ($query->num_rows() > 0) {
            $this->db->where('periode', $data['periode']);
            return $this->db->update($this->table, $data);
        } else {
            return $this->db->insert($this->table, $data);
        }
    }

    public function get_data_stats_total_chart($filter_year)
    {
        $sql_text = "SELECT t.tahun, 
        COALESCE(sum(t.bln_jan),0) as jan,
        COALESCE(sum(t.bln_feb),0) as feb,
        COALESCE(sum(t.bln_mar),0) as mar,
        COALESCE(sum(t.bln_apr),0) as apr,
        COALESCE(sum(t.bln_may),0) as may,
        COALESCE(sum(t.bln_jun),0) as jun,
        COALESCE(sum(t.bln_jul),0) as jul,
        COALESCE(sum(t.bln_aug),0) as aug,
        COALESCE(sum(t.bln_sep),0) as sep,
        COALESCE(sum(t.bln_oct),0) as oct,
        COALESCE(sum(t.bln_nov),0) as nov,
        COALESCE(sum(t.bln_dec),0) as des
        FROM (
        SELECT DATE_FORMAT(x.periode,'%Y') AS tahun, 
        case when DATE_FORMAT(x.periode,'%c') = 1 then x.jadwal_operasi_total end as bln_jan,
        case when DATE_FORMAT(x.periode,'%c') = 2 then x.jadwal_operasi_total end as bln_feb,
        case when DATE_FORMAT(x.periode,'%c') = 3 then x.jadwal_operasi_total end as bln_mar,
        case when DATE_FORMAT(x.periode,'%c') = 4 then x.jadwal_operasi_total end as bln_apr,
        case when DATE_FORMAT(x.periode,'%c') = 5 then x.jadwal_operasi_total end as bln_may,
        case when DATE_FORMAT(x.periode,'%c') = 6 then x.jadwal_operasi_total end as bln_jun,
        case when DATE_FORMAT(x.periode,'%c') = 7 then x.jadwal_operasi_total end as bln_jul,
        case when DATE_FORMAT(x.periode,'%c') = 8 then x.jadwal_operasi_total end as bln_aug,
        case when DATE_FORMAT(x.periode,'%c') = 9 then x.jadwal_operasi_total end as bln_sep,
        case when DATE_FORMAT(x.periode,'%c') = 10 then x.jadwal_operasi_total end as bln_oct,
        case when DATE_FORMAT(x.periode,'%c') = 11 then x.jadwal_operasi_total end as bln_nov,
        case when DATE_FORMAT(x.periode,'%c') = 12 then x.jadwal_operasi_total end as bln_dec
        FROM `9859_mgt_stats_kunj` x
        WHERE x.periode is not NULL
        GROUP BY x.id
        ORDER BY tahun) as t 
        WHERE t.tahun <= " . $filter_year . " and t.tahun > " . ($filter_year - 5) . " GROUP BY t.tahun ORDER BY tahun";
        return $this->db->query($sql_text)->result_array();
    }

    public function get_data_stats_total_chart_per_year($filter_year)
    {
        $sql_text = "SELECT t.tahun, 
        COALESCE(sum(t.bln_jan),0) as jan,
        COALESCE(sum(t.bln_feb),0) as feb,
        COALESCE(sum(t.bln_mar),0) as mar,
        COALESCE(sum(t.bln_apr),0) as apr,
        COALESCE(sum(t.bln_may),0) as may,
        COALESCE(sum(t.bln_jun),0) as jun,
        COALESCE(sum(t.bln_jul),0) as jul,
        COALESCE(sum(t.bln_aug),0) as aug,
        COALESCE(sum(t.bln_sep),0) as sep,
        COALESCE(sum(t.bln_oct),0) as oct,
        COALESCE(sum(t.bln_nov),0) as nov,
        COALESCE(sum(t.bln_dec),0) as des
        FROM (
        SELECT DATE_FORMAT(x.periode,'%Y') AS tahun, 
        case when DATE_FORMAT(x.periode,'%c') = 1 then x.jadwal_operasi_total end as bln_jan,
        case when DATE_FORMAT(x.periode,'%c') = 2 then x.jadwal_operasi_total end as bln_feb,
        case when DATE_FORMAT(x.periode,'%c') = 3 then x.jadwal_operasi_total end as bln_mar,
        case when DATE_FORMAT(x.periode,'%c') = 4 then x.jadwal_operasi_total end as bln_apr,
        case when DATE_FORMAT(x.periode,'%c') = 5 then x.jadwal_operasi_total end as bln_may,
        case when DATE_FORMAT(x.periode,'%c') = 6 then x.jadwal_operasi_total end as bln_jun,
        case when DATE_FORMAT(x.periode,'%c') = 7 then x.jadwal_operasi_total end as bln_jul,
        case when DATE_FORMAT(x.periode,'%c') = 8 then x.jadwal_operasi_total end as bln_aug,
        case when DATE_FORMAT(x.periode,'%c') = 9 then x.jadwal_operasi_total end as bln_sep,
        case when DATE_FORMAT(x.periode,'%c') = 10 then x.jadwal_operasi_total end as bln_oct,
        case when DATE_FORMAT(x.periode,'%c') = 11 then x.jadwal_operasi_total end as bln_nov,
        case when DATE_FORMAT(x.periode,'%c') = 12 then x.jadwal_operasi_total end as bln_dec
        FROM `9859_mgt_stats_kunj` x
        WHERE x.periode is not NULL
        GROUP BY x.id
        ORDER BY tahun) as t 
        WHERE t.tahun = " . $filter_year . " GROUP BY t.tahun ORDER BY tahun";
        return $this->db->query($sql_text)->result_array();
    }

    public function get_details($id)
    {
        if (!$id) {
            return false;
        }

        $this->db->select('tb.id, tb.periode, tb.jadwal_operasi_baru, tb.jadwal_operasi_lama, tb.jadwal_operasi_total');
        $this->db->from("{$this->table} tb");
        $this->db->where('tb.id', $id);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return false;
        }
    }

    public function update_record($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete_record($params)
    {
        if (empty($params['id'])) {
            return false;
        }
        $this->db->where('id', $params['id']);
        return $this->db->delete($this->table);
    }

    public function get_data_pdf($type, $year, $total_year = 5)
    {
        $this->db->select('tb.periode, tb.jadwal_operasi_baru, tb.jadwal_operasi_lama, tb.jadwal_operasi_total');
        $this->db->from($this->table . ' tb');
        $this->db->where('tb.periode !=', null);
        $this->db->where('tb.jadwal_operasi_baru !=', null);
        $this->db->where('tb.jadwal_operasi_lama !=', null);
        $this->db->where('tb.jadwal_operasi_total !=', null);
        $start_year = $year - ($total_year - 1);
        $end_year = $year;
        if ($start_year == $end_year) {
            $this->db->where("YEAR(tb.periode)", $year);
        } else {
            $this->db->where("YEAR(tb.periode) >=", $start_year);
            $this->db->where("YEAR(tb.periode) <=", $end_year);
            $this->db->order_by("YEAR(tb.periode)", "ASC");
        }
        $this->db->order_by("MONTH(tb.periode)", "ASC");
        $query = $this->db->get();
        $results = $query->result();
        $data = [];
        for ($y = $start_year; $y <= $end_year; $y++) {
            for ($m = 1; $m <= 12; $m++) {
                $month = strtolower(date('M', mktime(0, 0, 0, $m, 1, $y)));
                if ($type === 'total' || $type === '') {
                    $data[$y][$month] = 0;
                } elseif ($type === 'lengkap') {
                    $data[$y][$month] = [
                        'lama' => 0,
                        'baru' => 0,
                        'total' => 0,
                    ];
                }
            }
        }
        foreach ($results as $row) {
            $year = date('Y', strtotime($row->periode));
            $month = strtolower(date('M', strtotime($row->periode)));
            if ($type === 'total' || $type === '') {
                $data[$year][$month] = $row->jadwal_operasi_total;
            } elseif ($type === 'lengkap') {
                $data[$year][$month] = [
                    'lama' => $row->jadwal_operasi_lama,
                    'baru' => $row->jadwal_operasi_baru,
                    'total' => $row->jadwal_operasi_total,
                ];
            }
        }
        return $data;
    }

    public function pdf($params)
    {
        $year = $this->input->get('year', true) ? (int)$this->input->get('year', true) : date('Y');
        $data['start_year'] = $year - 4;
        $data['end_year'] = $year;
        $mpdf = new \Mpdf\Mpdf([
            'format'           => 'A4',
            'mode'             => 'utf-8',
            'default_font'     => 'arial',
            'orientation'      => 'P',
            'setAutoTopMargin' => 'stretch',
            'default_font_size'   => 8,
            'defaultheaderline'   => 0,
            'defaultfooterline'   => 0,
            'margin_left'         => 10,
            'margin_right'        => 10,
            'margin_top'          => 10,
            'margin_bottom'       => 15,
        ]);
        $data['title'] = "Statistik Jadwal Operasi";
        $data['yearly_data'] = $this->get_data_pdf('total', $year, 5);
        $data['selected_year'] = $this->get_data_pdf('total', $year, 1)[$year];
        $data['detail_yearly_data'] = $this->get_data_pdf('lengkap', $year, 5);
        $data['detail_selected_year'] = $this->get_data_pdf('lengkap', $year, 1)[$year];
        $html = $this->load->view($this->_view . '/pdf', $data, true);
        $name = '64_9804_stats_jadwal_operasi_revisi.pdf';
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->WriteHTML($html);
        $mpdf->Output($name, 'I');
        $pdf_file = fopen(FCPATH . "application/logs/{$name}", 'r');
        $pdf = fread($pdf_file, filesize(FCPATH . 'application/logs/' . $name));
        $pdf = base64_encode($pdf);
        unlink(FCPATH . "application/logs/{$name}");
        return $pdf;
    }
}
