<?php

defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class M_16_9857_stats_kunj_rad extends CI_Model
{
    /** Begin Datatable */
    protected $table = '9859_mgt_stats_kunj';
    protected $column_order = ['periode', 'kunj_rad_baru', 'kunj_rad_lama', 'kunj_rad_total', 'order_rad_usg', 'order_rad_usg_kebidanan', 'order_rad_ct_scan', 'order_rad_rontgen','order_rad_total'];
    protected $column_search = ['periode'];
    protected $order = ['periode' => 'ASC'];

    public function get_serverside($filter)
    {
        $this->db->select(
            'id id, periode periode, kunj_rad_baru kunj_rad_baru, kunj_rad_lama kunj_rad_lama, kunj_rad_total kunj_rad_total, order_rad_usg order_rad_usg, order_rad_usg_kebidanan order_rad_usg_kebidanan, order_rad_ct_scan order_rad_ct_scan, order_rad_rontgen order_rad_rontgen, order_rad_total order_rad_total'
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
    /** End Datatable */

    // Tambah data jurnl
    public function process_add($post)
    {
        $this->db->trans_start();
        try {
             $row_data = [
                'periode' => $post['periode'],
                'kunj_rad_baru' => $post['kunj_rad_baru'], 
                'kunj_rad_lama' => $post['kunj_rad_lama'], 
                'kunj_rad_total' => $post['kunj_rad_total'], 
                'order_rad_usg' => $post['order_rad_usg'], 
                'order_rad_usg_kebidanan' => $post['order_rad_usg_kebidanan'], 
                'order_rad_ct_scan' => $post['order_rad_ct_scan'], 
                'order_rad_rontgen' => $post['order_rad_rontgen'],
                'order_rad_total' => $post['order_rad_total']
             ];

            $inserted_id = $this->insert_stats_kunj_rad($row_data);
            $processedData[] = $row_data;

           
            

            $this->db->trans_complete(); // Akhiri transaksi

            if ($this->db->trans_status() === FALSE) {
                // Transaksi gagal, tangani kesalahan
                $response['status'] = 400;
                $response['message'] = 'Gagal tambah data';
            } else {
                // Transaksi berhasil, komit perubahan
                $response['status'] = 200;
                $response['message'] = 'Berhasil tambah data';
            }
            return $response;
        } catch (Exception $exception) {
            $this->db->trans_rollback();
            $response = [
                "status"        => 500,
                "message"       => $exception->getMessage(),
                "data"            => null
            ];
            return $response;
        }
    }

    public function process_edit($post)
    {
        $this->db->trans_start();

        try {
            $row_data = [
                'kunj_rad_baru' => $post['kunj_rad_baru'], 
                'kunj_rad_lama' => $post['kunj_rad_lama'], 
                'kunj_rad_total' => $post['kunj_rad_total'], 
                'order_rad_usg' => $post['order_rad_usg'], 
                'order_rad_usg_kebidanan' => $post['order_rad_usg_kebidanan'], 
                'order_rad_ct_scan' => $post['order_rad_ct_scan'], 
                'order_rad_rontgen' => $post['order_rad_rontgen'],
                'order_rad_total' => $post['order_rad_total']
             ];

            $this->update_stats_kunj_rad($post["id"], $row_data);
            $this->db->trans_complete(); // Akhiri transaksi

            if ($this->db->trans_status() === FALSE) {
                // Transaksi gagal, tangani kesalahan
                $response['status'] = 400;
                $response['message'] = 'Gagal edit data';
            } else {
                // Transaksi berhasil, komit perubahan
                $response['status'] = 200;
                $response['message'] = 'Berhasil edit data';
            }
            return $response;
        } catch (Exception $exception) {
            $this->db->trans_rollback();
            $response = [
                "status"        => 500,
                "message"       => $exception->getMessage(),
                "data"            => null
            ];
            return $response;
        }
    }

    public function process_delete($post)
    {
        try {
            $id = isset($post['id']) ? $post['id'] : '';

            if ($id == null || $id == "") {
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = "ID must be sent";
                return $response;
            }

            $jurnal_list = $this->get_stat_kunj_rad($id);
            if (!$jurnal_list) {
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = 'ID tidak ditemukan';
                return $response;
            }
            $this->update_stats_kunj_rad($id, [
                'kunj_rad_baru' => null, 
                'kunj_rad_lama' => null, 
                'kunj_rad_total' => null, 
                'order_rad_usg' => null, 
                'order_rad_usg_kebidanan' => null, 
                'order_rad_ct_scan' => null, 
                'order_rad_rontgen' => null,
                'order_rad_total' => null
            ]);
            $response['status'] = 200;
            $response["message"] = "Berhasil hapus data";
            return $response;
        } catch (Exception $exception) {
            $response = [
                "status"        => 500,
                "message"       => $exception->getMessage(),
                "data"            => null
            ];
            return $response;
        }
    }

    public function insert_stats_kunj_rad($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update_stats_kunj_rad($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }


    public function get_stat_kunj_rad($id){
        return $this->db->where('id', $id)->get($this->table)->row_array();
    }

    public function pdf($params)
    {
        $year = (int)($this->input->get('year') ?? date('Y'));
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

        $data['title'] = "Stats Order Radiologi";
        $data['total_kunjungans'] = $this->m_stats_kunj_rad->get_tables_data([
            'filter_year' => $year,
            'type' => 'total_kunj'
        ]);
        $data['total_kunjungan_lama_barus'] = $this->m_stats_kunj_rad->get_tables_data([
            'filter_year' => $year,
            'type' => 'lama_baru'
        ]);
        $data['total_orders'] = $this->m_stats_kunj_rad->get_tables_data([
            'filter_year' => $year,
            'type' => 'total_order'
        ]);
        $data['orders'] = $this->m_stats_kunj_rad->get_tables_data([
            'filter_year' => $year,
            'type' => 'order'
        ]);
        $html = $this->load->view($this->_view . '/pdf', $data, true);
        $name = 'Stats Order Radiologi.pdf';
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->WriteHTML($html);
        $mpdf->Output($name, 'I');
        $mpdf->Output(FCPATH . "application/logs/{$name}", 'F');
        $pdf_file = fopen(FCPATH . "application/logs/{$name}", 'r');
        $pdf = fread($pdf_file, filesize(FCPATH . 'application/logs/' . $name));
        $pdf = base64_encode($pdf);
        unlink(FCPATH . "application/logs/{$name}");
        return $pdf;
    }

    public function helper_tahun()
    {
        $this->db->select("distinct(DATE_FORMAT(periode,'%Y')) AS tahun");
        $this->db->from($this->table);
        $this->db->order_by("tahun ASC");
        $query = $this->db->get();
        return $query->result();
    }

    public function get_tables_data($params)
    {
        switch($params['type']){
            case 'total_kunj':
                return $this->_build_get_tables_data_total_kunj($params);
            case 'lama_baru': 
                return $this->_build_get_tables_data_total_lama_baru($params);
            case 'total_order':
                return $this->_build_get_tables_data_total_order($params);
            case 'order':
                return $this->_build_get_tables_data_order($params);
            default:
                return $this->_build_get_tables_data_total_kunj($params);
        }
        
    }

    public function get_charts_data($params)
    {
        switch($params['type']){
            case 'total_kunj':
                return $this->_build_get_tables_data_total_kunj($params);
            case 'lama_baru': 
                return $this->_build_get_tables_data_total_kunj($params);
            case 'total_order':
                return $this->_build_get_tables_data_total_order($params);
            case 'order':
                return $this->_build_get_tables_data_total_order($params);
            default:
                return $this->_build_get_tables_data_total_kunj($params);
        }
        
    }

    private function _build_get_tables_data_total_kunj($params)
    {
        $sql_text = "SELECT t.tahun, 
                COALESCE(sum(t.bln_jan),0) jan,
                COALESCE(sum(t.bln_feb),0) feb,
                COALESCE(sum(t.bln_mar),0) mar,
                COALESCE(sum(t.bln_apr),0) apr,
                COALESCE(sum(t.bln_may),0) may,
                COALESCE(sum(t.bln_jun),0) jun,
                COALESCE(sum(t.bln_jul),0) jul,
                COALESCE(sum(t.bln_ags),0) ags,
                COALESCE(sum(t.bln_sep),0) sep,
                COALESCE(sum(t.bln_oct),0) oct,
                COALESCE(sum(t.bln_nov),0) nov,
                COALESCE(sum(t.bln_dec),0) des,
                (COALESCE(sum(t.bln_jan),0) + COALESCE(sum(t.bln_feb),0) + COALESCE(sum(t.bln_mar),0) + COALESCE(sum(t.bln_apr),0) + COALESCE(sum(t.bln_may),0) + COALESCE(sum(t.bln_jun),0) + COALESCE(sum(t.bln_jul),0) + COALESCE(sum(t.bln_ags),0) + COALESCE(sum(t.bln_sep),0) + COALESCE(sum(t.bln_oct),0) + COALESCE(sum(t.bln_nov),0) + COALESCE(sum(t.bln_dec),0))  total_month
                FROM (
                SELECT DATE_FORMAT(x.periode,'%Y') AS tahun, 
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.kunj_rad_total end  bln_jan,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.kunj_rad_total end  bln_feb,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.kunj_rad_total end  bln_mar,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.kunj_rad_total end  bln_apr,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.kunj_rad_total end  bln_may,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.kunj_rad_total end  bln_jun,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.kunj_rad_total end  bln_jul,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.kunj_rad_total end  bln_ags,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.kunj_rad_total end  bln_sep,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.kunj_rad_total end  bln_oct,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.kunj_rad_total end  bln_nov,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.kunj_rad_total end  bln_dec
                FROM `$this->table` x
                WHERE x.periode is not NULL
                GROUP BY x.id
                ORDER BY tahun)  t 
                WHERE t.tahun <= " . $params['filter_year'] . " and t.tahun > " . ($params['filter_year'] - 5) . " GROUP BY t.tahun ORDER BY tahun";
        return $this->db->query($sql_text)->result_array();
    }

    private function _build_get_tables_data_total_lama_baru($params)
    {
        $sql_text = "SELECT t.tahun, 
                COALESCE(sum(t.bln_jan_lama),0)  jan_lama,
                COALESCE(sum(t.bln_jan_baru),0)  jan_baru,
                COALESCE(sum(t.bln_jan_baru),0) + COALESCE(sum(t.bln_jan_lama),0)  jan_total,
                COALESCE(sum(t.bln_feb_lama),0)  feb_lama,
                COALESCE(sum(t.bln_feb_baru),0)  feb_baru,
                COALESCE(sum(t.bln_feb_baru),0) + COALESCE(sum(t.bln_feb_lama),0)  feb_total,
                COALESCE(sum(t.bln_mar_lama),0)  mar_lama,
                COALESCE(sum(t.bln_mar_baru),0)  mar_baru,
                COALESCE(sum(t.bln_mar_baru),0) + COALESCE(sum(t.bln_mar_lama),0)  mar_total,
                COALESCE(sum(t.bln_apr_lama),0)  apr_lama,
                COALESCE(sum(t.bln_apr_baru),0)  apr_baru,
                COALESCE(sum(t.bln_apr_baru),0) + COALESCE(sum(t.bln_apr_lama),0)  apr_total,
                COALESCE(sum(t.bln_may_lama),0)  may_lama,
                COALESCE(sum(t.bln_may_baru),0)  may_baru,
                COALESCE(sum(t.bln_may_baru),0) + COALESCE(sum(t.bln_may_lama),0)  may_total,
                COALESCE(sum(t.bln_jun_lama),0)  jun_lama,
                COALESCE(sum(t.bln_jun_baru),0)  jun_baru,
                COALESCE(sum(t.bln_jun_baru),0) + COALESCE(sum(t.bln_jun_lama),0)  jun_total,
                COALESCE(sum(t.bln_jul_lama),0)  jul_lama,
                COALESCE(sum(t.bln_jul_baru),0)  jul_baru,
                COALESCE(sum(t.bln_jul_baru),0) + COALESCE(sum(t.bln_jul_lama),0)  jul_total,
                COALESCE(sum(t.bln_ags_lama),0)  ags_lama,
                COALESCE(sum(t.bln_ags_baru),0)  ags_baru,
                COALESCE(sum(t.bln_ags_baru),0) + COALESCE(sum(t.bln_ags_lama),0)  ags_total,
                COALESCE(sum(t.bln_sep_lama),0)  sep_lama,
                COALESCE(sum(t.bln_sep_baru),0)  sep_baru,
                COALESCE(sum(t.bln_sep_baru),0) + COALESCE(sum(t.bln_sep_lama),0)  sep_total,
                COALESCE(sum(t.bln_oct_lama),0)  oct_lama,
                COALESCE(sum(t.bln_oct_baru),0)  oct_baru,
                COALESCE(sum(t.bln_oct_baru),0) + COALESCE(sum(t.bln_oct_lama),0)  oct_total,
                COALESCE(sum(t.bln_nov_lama),0)  nov_lama,
                COALESCE(sum(t.bln_nov_baru),0)  nov_baru,
                COALESCE(sum(t.bln_nov_baru),0) + COALESCE(sum(t.bln_nov_lama),0)  nov_total,
                COALESCE(sum(t.bln_dec_lama),0)  des_lama,
                COALESCE(sum(t.bln_dec_baru),0)  des_baru,
                COALESCE(sum(t.bln_dec_baru),0) + COALESCE(sum(t.bln_dec_lama),0)  des_total
                FROM (
                SELECT DATE_FORMAT(x.periode,'%Y') AS tahun, 
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.kunj_rad_lama end  bln_jan_lama,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.kunj_rad_lama end  bln_feb_lama,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.kunj_rad_lama end  bln_mar_lama,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.kunj_rad_lama end  bln_apr_lama,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.kunj_rad_lama end  bln_may_lama,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.kunj_rad_lama end  bln_jun_lama,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.kunj_rad_lama end  bln_jul_lama,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.kunj_rad_lama end  bln_ags_lama,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.kunj_rad_lama end  bln_sep_lama,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.kunj_rad_lama end  bln_oct_lama,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.kunj_rad_lama end  bln_nov_lama,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.kunj_rad_lama end  bln_dec_lama,
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.kunj_rad_baru end  bln_jan_baru,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.kunj_rad_baru end  bln_feb_baru,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.kunj_rad_baru end  bln_mar_baru,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.kunj_rad_baru end  bln_apr_baru,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.kunj_rad_baru end  bln_may_baru,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.kunj_rad_baru end  bln_jun_baru,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.kunj_rad_baru end  bln_jul_baru,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.kunj_rad_baru end  bln_ags_baru,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.kunj_rad_baru end  bln_sep_baru,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.kunj_rad_baru end  bln_oct_baru,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.kunj_rad_baru end  bln_nov_baru,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.kunj_rad_baru end  bln_dec_baru
                FROM `$this->table` x
                WHERE x.periode is not NULL
                GROUP BY x.id
                ORDER BY tahun) as t 
                WHERE t.tahun <= " . $params['filter_year'] . " and t.tahun > " . ($params['filter_year'] - 5) . " GROUP BY t.tahun ORDER BY tahun";
        return $this->db->query($sql_text)->result_array();
    }

    private function _build_get_tables_data_total_order($params)
    {
        $sql_text = "SELECT t.tahun, 
                COALESCE(sum(t.bln_jan),0)  jan,
                COALESCE(sum(t.bln_feb),0)  feb,
                COALESCE(sum(t.bln_mar),0)  mar,
                COALESCE(sum(t.bln_apr),0)  apr,
                COALESCE(sum(t.bln_may),0)  may,
                COALESCE(sum(t.bln_jun),0)  jun,
                COALESCE(sum(t.bln_jul),0)  jul,
                COALESCE(sum(t.bln_ags),0)  ags,
                COALESCE(sum(t.bln_sep),0)  sep,
                COALESCE(sum(t.bln_oct),0)  oct,
                COALESCE(sum(t.bln_nov),0)  nov,
                COALESCE(sum(t.bln_dec),0)  des,
                (COALESCE(sum(t.bln_jan),0) + COALESCE(sum(t.bln_feb),0) + COALESCE(sum(t.bln_mar),0) + COALESCE(sum(t.bln_apr),0) + COALESCE(sum(t.bln_may),0) + COALESCE(sum(t.bln_jun),0) + COALESCE(sum(t.bln_jul),0) + COALESCE(sum(t.bln_ags),0) + COALESCE(sum(t.bln_sep),0) + COALESCE(sum(t.bln_oct),0) + COALESCE(sum(t.bln_nov),0) + COALESCE(sum(t.bln_dec),0))  total_month
                FROM (
                SELECT DATE_FORMAT(x.periode,'%Y') AS tahun, 
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.order_rad_total end bln_jan,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.order_rad_total end bln_feb,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.order_rad_total end bln_mar,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.order_rad_total end bln_apr,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.order_rad_total end bln_may,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.order_rad_total end bln_jun,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.order_rad_total end bln_jul,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.order_rad_total end bln_ags,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.order_rad_total end bln_sep,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.order_rad_total end bln_oct,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.order_rad_total end bln_nov,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.order_rad_total end bln_dec
                FROM `$this->table` x
                WHERE x.periode is not NULL
                GROUP BY x.id
                ORDER BY tahun)  t 
                WHERE t.tahun <= " . $params['filter_year'] . " and t.tahun > " . ($params['filter_year'] - 5) . " GROUP BY t.tahun ORDER BY tahun";
        return $this->db->query($sql_text)->result_array();
    }

    private function _build_get_tables_data_order($params)
    {
        $sql_text = "SELECT t.tahun, 
                COALESCE(sum(t.bln_jan_usg),0)  jan_usg,
                COALESCE(sum(t.bln_jan_usg_kebidanan),0)  jan_usg_kebidanan,
                COALESCE(sum(t.bln_jan_ct_scan),0)  jan_ct_scan,
                COALESCE(sum(t.bln_jan_rontgen),0)  jan_rontgen,
                COALESCE(sum(t.bln_jan_total),0)  jan_total,
                COALESCE(sum(t.bln_feb_usg),0)  feb_usg,
                COALESCE(sum(t.bln_feb_usg_kebidanan),0)  feb_usg_kebidanan,
                COALESCE(sum(t.bln_feb_ct_scan),0)  feb_ct_scan,
                COALESCE(sum(t.bln_feb_rontgen),0)  feb_rontgen,
                COALESCE(sum(t.bln_feb_total),0)  feb_total,
                COALESCE(sum(t.bln_mar_usg),0)  mar_usg,
                COALESCE(sum(t.bln_mar_usg_kebidanan),0)  mar_usg_kebidanan,
                COALESCE(sum(t.bln_mar_ct_scan),0)  mar_ct_scan,
                COALESCE(sum(t.bln_mar_rontgen),0)  mar_rontgen,
                COALESCE(sum(t.bln_mar_total),0)  mar_total,
                COALESCE(sum(t.bln_apr_usg),0)  apr_usg,
                COALESCE(sum(t.bln_apr_usg_kebidanan),0)  apr_usg_kebidanan,
                COALESCE(sum(t.bln_apr_ct_scan),0)  apr_ct_scan,
                COALESCE(sum(t.bln_apr_rontgen),0)  apr_rontgen,
                COALESCE(sum(t.bln_apr_total),0)  apr_total,
                COALESCE(sum(t.bln_may_usg),0)  may_usg,
                COALESCE(sum(t.bln_may_usg_kebidanan),0)  may_usg_kebidanan,
                COALESCE(sum(t.bln_may_ct_scan),0)  may_ct_scan,
                COALESCE(sum(t.bln_may_rontgen),0)  may_rontgen,
                COALESCE(sum(t.bln_may_total),0)  may_total,
                COALESCE(sum(t.bln_jun_usg),0)  jun_usg,
                COALESCE(sum(t.bln_jun_usg_kebidanan),0)  jun_usg_kebidanan,
                COALESCE(sum(t.bln_jun_ct_scan),0)  jun_ct_scan,
                COALESCE(sum(t.bln_jun_rontgen),0)  jun_rontgen,
                COALESCE(sum(t.bln_jun_total),0)  jun_total,
                COALESCE(sum(t.bln_jul_usg),0)  jul_usg,
                COALESCE(sum(t.bln_jul_usg_kebidanan),0)  jul_usg_kebidanan,
                COALESCE(sum(t.bln_jul_ct_scan),0)  jul_ct_scan,
                COALESCE(sum(t.bln_jul_rontgen),0)  jul_rontgen,
                COALESCE(sum(t.bln_jul_total),0)  jul_total,
                COALESCE(sum(t.bln_ags_usg),0)  ags_usg,
                COALESCE(sum(t.bln_ags_usg_kebidanan),0)  ags_usg_kebidanan,
                COALESCE(sum(t.bln_ags_ct_scan),0)  ags_ct_scan,
                COALESCE(sum(t.bln_ags_rontgen),0)  ags_rontgen,
                COALESCE(sum(t.bln_ags_total),0)  ags_total,
                COALESCE(sum(t.bln_sep_usg),0)  sep_usg,
                COALESCE(sum(t.bln_sep_usg_kebidanan),0)  sep_usg_kebidanan,
                COALESCE(sum(t.bln_sep_ct_scan),0)  sep_ct_scan,
                COALESCE(sum(t.bln_sep_rontgen),0)  sep_rontgen,
                COALESCE(sum(t.bln_sep_total),0)  sep_total,
                COALESCE(sum(t.bln_oct_usg),0)  oct_usg,
                COALESCE(sum(t.bln_oct_usg_kebidanan),0)  oct_usg_kebidanan,
                COALESCE(sum(t.bln_oct_ct_scan),0)  oct_ct_scan,
                COALESCE(sum(t.bln_oct_rontgen),0)  oct_rontgen,
                COALESCE(sum(t.bln_oct_total),0)  oct_total,
                COALESCE(sum(t.bln_nov_usg),0)  nov_usg,
                COALESCE(sum(t.bln_nov_usg_kebidanan),0)  nov_usg_kebidanan,
                COALESCE(sum(t.bln_nov_ct_scan),0)  nov_ct_scan,
                COALESCE(sum(t.bln_nov_rontgen),0)  nov_rontgen,
                COALESCE(sum(t.bln_nov_total),0)  nov_total,
                COALESCE(sum(t.bln_dec_usg),0)  des_usg,
                COALESCE(sum(t.bln_dec_usg_kebidanan),0)  des_usg_kebidanan,
                COALESCE(sum(t.bln_dec_ct_scan),0)  des_ct_scan,
                COALESCE(sum(t.bln_dec_rontgen),0)  des_rontgen,
                COALESCE(sum(t.bln_dec_total),0)  des_total
                FROM (
                SELECT DATE_FORMAT(x.periode,'%Y') tahun, 
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.order_rad_usg end  bln_jan_usg,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.order_rad_usg end  bln_feb_usg,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.order_rad_usg end  bln_mar_usg,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.order_rad_usg end  bln_apr_usg,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.order_rad_usg end  bln_may_usg,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.order_rad_usg end  bln_jun_usg,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.order_rad_usg end  bln_jul_usg,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.order_rad_usg end  bln_ags_usg,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.order_rad_usg end  bln_sep_usg,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.order_rad_usg end  bln_oct_usg,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.order_rad_usg end  bln_nov_usg,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.order_rad_usg end  bln_dec_usg,
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.order_rad_usg_kebidanan end  bln_jan_usg_kebidanan,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.order_rad_usg_kebidanan end  bln_feb_usg_kebidanan,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.order_rad_usg_kebidanan end  bln_mar_usg_kebidanan,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.order_rad_usg_kebidanan end  bln_apr_usg_kebidanan,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.order_rad_usg_kebidanan end  bln_may_usg_kebidanan,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.order_rad_usg_kebidanan end  bln_jun_usg_kebidanan,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.order_rad_usg_kebidanan end  bln_jul_usg_kebidanan,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.order_rad_usg_kebidanan end  bln_ags_usg_kebidanan,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.order_rad_usg_kebidanan end  bln_sep_usg_kebidanan,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.order_rad_usg_kebidanan end  bln_oct_usg_kebidanan,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.order_rad_usg_kebidanan end  bln_nov_usg_kebidanan,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.order_rad_usg_kebidanan end  bln_dec_usg_kebidanan,
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.order_rad_rontgen end  bln_jan_rontgen,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.order_rad_rontgen end  bln_feb_rontgen,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.order_rad_rontgen end  bln_mar_rontgen,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.order_rad_rontgen end  bln_apr_rontgen,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.order_rad_rontgen end  bln_may_rontgen,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.order_rad_rontgen end  bln_jun_rontgen,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.order_rad_rontgen end  bln_jul_rontgen,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.order_rad_rontgen end  bln_ags_rontgen,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.order_rad_rontgen end  bln_sep_rontgen,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.order_rad_rontgen end  bln_oct_rontgen,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.order_rad_rontgen end  bln_nov_rontgen,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.order_rad_rontgen end  bln_dec_rontgen,
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.order_rad_ct_scan end  bln_jan_ct_scan,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.order_rad_ct_scan end  bln_feb_ct_scan,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.order_rad_ct_scan end  bln_mar_ct_scan,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.order_rad_ct_scan end  bln_apr_ct_scan,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.order_rad_ct_scan end  bln_may_ct_scan,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.order_rad_ct_scan end  bln_jun_ct_scan,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.order_rad_ct_scan end  bln_jul_ct_scan,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.order_rad_ct_scan end  bln_ags_ct_scan,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.order_rad_ct_scan end  bln_sep_ct_scan,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.order_rad_ct_scan end  bln_oct_ct_scan,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.order_rad_ct_scan end  bln_nov_ct_scan,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.order_rad_ct_scan end  bln_dec_ct_scan,
                case when DATE_FORMAT(x.periode,'%c') = 1 then x.order_rad_total end  bln_jan_total,
                case when DATE_FORMAT(x.periode,'%c') = 2 then x.order_rad_total end  bln_feb_total,
                case when DATE_FORMAT(x.periode,'%c') = 3 then x.order_rad_total end  bln_mar_total,
                case when DATE_FORMAT(x.periode,'%c') = 4 then x.order_rad_total end  bln_apr_total,
                case when DATE_FORMAT(x.periode,'%c') = 5 then x.order_rad_total end  bln_may_total,
                case when DATE_FORMAT(x.periode,'%c') = 6 then x.order_rad_total end  bln_jun_total,
                case when DATE_FORMAT(x.periode,'%c') = 7 then x.order_rad_total end  bln_jul_total,
                case when DATE_FORMAT(x.periode,'%c') = 8 then x.order_rad_total end  bln_ags_total,
                case when DATE_FORMAT(x.periode,'%c') = 9 then x.order_rad_total end  bln_sep_total,
                case when DATE_FORMAT(x.periode,'%c') = 10 then x.order_rad_total end  bln_oct_total,
                case when DATE_FORMAT(x.periode,'%c') = 11 then x.order_rad_total end  bln_nov_total,
                case when DATE_FORMAT(x.periode,'%c') = 12 then x.order_rad_total end  bln_dec_total
                FROM `$this->table` x
                WHERE x.periode is not NULL
                GROUP BY x.id
                ORDER BY tahun)  t 
                WHERE t.tahun <= " . $params['filter_year'] . " and t.tahun > " . ($params['filter_year'] - 5) . " GROUP BY t.tahun ORDER BY tahun";
        return $this->db->query($sql_text)->result_array();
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
    
}
