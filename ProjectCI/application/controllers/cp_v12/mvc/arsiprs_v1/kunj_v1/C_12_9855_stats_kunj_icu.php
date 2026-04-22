<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


class C_12_9855_stats_kunj_icu extends MY_Controller

{

    protected $months = ['1' => 'jan', '2' => 'feb', '3' => 'mar', '4' => 'apr', '5' => 'may', '6' => 'jun', '7' => 'jul', '8' => 'aug', '9' => 'sep', '10' => 'oct', '11' => 'nov', '12' => 'des'];
    public function __construct()
    {
        parent::__construct();
        $this->_class = $this->uri->segments[1];
        $this->_view  = 'web/cp_v12/contents/arsiprs_v1/kunj_v1/12_9855_stats_kunj_icu';
        $this->load->model('cp_v12/arsiprs_v1/kunj_v1/M_12_9855_stats_kunj_icu', 'm_stat_kunjungan_icu');
        $this->navbar = [
            'nb3_aktif' => 'CP V12',
            'nb2_aktif' => 'SIMRS V1',
            'nb1_aktif' => 'ARSPIP V1',
        ];
    }

    public function index()
    {
     
        $data['title'] =  "Status Kunjungan ICU";
        $data['url']   =  base_url($this->_class);
        $data['contents'] =  $this->_view . '/index';
        $data['js'] = [
            $this->_assets . 'web/cp_v12/arsiprs_v1/kunj_v1/12_9855_stats_kunj_icu/js/index.js' , 
            $this->_assets . 'web/cp_v12/arsiprs_v1/kunj_v1/12_9855_stats_kunj_icu/js/helper.js' , 
        ];
         $data['list_tahun'] = $this->m_stat_kunjungan_icu->helper_tahun();
        $this->load->view('web/cp_v12/layout/master', $data);
    }

    public function add()
    {
        $data['title'] = 'Tambah Statistik Kunjungan ICU';
        $data['url'] = base_url($this->_class);
        $data['contents'] =  $this->_view . '/add';
        $data['js'] = [            
            $this->_assets . 'web/cp_v12/arsiprs_v1/kunj_v1/12_9855_stats_kunj_icu/js/helper.js' , 
            $this->_assets . 'web/cp_v12/arsiprs_v1/kunj_v1/12_9855_stats_kunj_icu/js/add.js' , 
        ];

        $this->load->view('web/cp_v12/layout/master', $data);
    }

    public function edit($encrypted_id)
    {
        $safe_id = str_replace('__slash__', '/', $encrypted_id);
        $id = $this->encryption->decrypt(urldecode($safe_id));
        $record = $this->m_stat_kunjungan_icu->get_details($id);
        if ($record) {
            $data['record'] = $record;
            $data['title'] = 'Edit Statistik Kunjungan ICU';
            $data['url'] = base_url($this->_class);
            $data['contents'] =  $this->_view . '/edit';
            $data['js'] = [            
                $this->_assets . 'web/cp_v12/arsiprs_v1/kunj_v1/12_9855_stats_kunj_icu/js/helper.js' , 
                $this->_assets . 'web/cp_v12/arsiprs_v1/kunj_v1/12_9855_stats_kunj_icu/js/edit.js' , 
            ];

            $this->load->view('web/cp_v12/layout/master', $data);
        } else {
            show_404();
        }
    }

    public function update()
    {
        $id = $this->input->post('id');
        if (empty($id)) {
            $response = [
                'status' => 500,
                'message' => 'ID tidak valid',
            ];
            response($response);
        }
        $data = [
            'periode' => date('Y-m-01', strtotime($this->input->post('periode'))), // Format as Y-m-01
            'kunj_icu_baru' => $this->input->post('kunjungan_icu_baru'),
            'kunj_icu_lama' => $this->input->post('kunjungan_icu_lama'),
            'kunj_icu_total' => $this->input->post('kunjungan_icu_total'),
        ];
        $update_result = $this->m_stat_kunjungan_icu->update_record($id, $data);
        if ($update_result) {
            $response = [
                'status' => 200,
                'message' => 'Berhasil mengedit data',
            ];
        } else {
            $response = [
                'status' => 500,
                'message' => 'Gagal mengedit data',
            ];
        }
        response($response);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        if (empty($id)) {
            $response = [
                'status' => 500,
                'message' => 'ID tidak valid',
            ];
            response($response);
        }
        $data = [
            'kunj_icu_baru' => null,
            'kunj_icu_lama' => null,
            'kunj_icu_total' => null,
        ];
        $delete_result = $this->m_stat_kunjungan_icu->delete_record($this->input->post());
        if ($delete_result) {
            $response = [
                'status' => 200,
                'message' => 'Delete successfully',
            ];
        } else {
            $response = [
                'status' => 500,
                'message' => 'Failed to update record',
            ];
        }
        response($response);
    }
   

    public function store()
    {
        $periode = $this->input->post('periode');
        //trace($this->input->post());
        
        $kunjungan_icu_lama = $this->input->post('kunjungan_icu_lama');
        $kunjungan_icu_baru = $this->input->post('kunjungan_icu_baru');
        $kunjungan_icu_total = $this->input->post('kunjungan_icu_total');
        $formattedPeriode = date('Y-m-01', strtotime($periode));
        $data = [
            'periode' => $formattedPeriode,
            'kunj_icu_lama' => $kunjungan_icu_lama,
            'kunj_icu_baru' => $kunjungan_icu_baru,
            'kunj_icu_total' => $kunjungan_icu_total,
        ];
        $result = $this->m_stat_kunjungan_icu->store_or_update($data);
        if ($result) {
            $response = ['status' => 200, 'message' => 'Berhasil menyimpan data'];
        } else {
            $response = ['status' => 400, 'message' => 'Gagal menyimpan data'];
        }
        response($response);
    }

    public function get_data()
    {
        $value = $this->_getValue();
        $json = [
            'draw' => $this->input->get('draw'),
            'recordsTotal' => $value['record_total'],
            'recordsFiltered' => $value['record_filter']
        ];
        $draw = $this->input->get('draw');
        $start = $this->input->get('start');

        $data = [];
        $i = $start;
        foreach ($value['result'] as $item) {
            $i++;
            $row = [];
            $encrypted_id = $this->encryption->encrypt($item['id']);
            $safe_id = str_replace('/', '__slash__', $encrypted_id);
            $detailsUrl = base_url("{$this->_class}/detail/" . urlencode($safe_id));
            $editUrl = base_url("{$this->_class}/edit/" . urlencode($safe_id));
            $action = '<a href="' . $detailsUrl . '" class="btn btn-sm btn-primary">Detail</a>';
            $action .= '<a href="' . $editUrl . '" class="btn btn-sm btn-success" style="margin-left:5px">Edit</a>';
            $action .= '<button type="button" class="btn btn-sm btn-danger delete" data-id="' . $item['id'] . '" style="margin-left:5px">Hapus</button>';
            $row[] = $i;
            $row[] = $action;
            $row[] = $item['periode'] ? date('M Y', strtotime($item['periode'])) : '-';
            $row[] = $item['kunjungan_icu_baru'];
            $row[] = $item['kunjungan_icu_lama'];
            $row[] = $item['kujungan_icu_total'];
            $data[] = $row;
        }

        $json['data'] = $data;
        $json['csrf_token_hash'] = $this->security->get_csrf_hash();
        echo json_encode($json);
    }

   

    public function excel()
    {
        $year = $this->input->get('year', true) ? (int)$this->input->get('year', true) : date('Y');
        $yearly_data = $this->m_stat_kunjungan_icu->get_data_pdf('total', $year, 5);
        $selected_year = $this->m_stat_kunjungan_icu->get_data_pdf('total', $year, 1)[$year];
        //$detail_yearly_data = $this->m_stat_jadwal_operasi->get_data_pdf('lengkap', $year, 5);
        //$detail_selected_year = $this->m_stat_jadwal_operasi->get_data_pdf('lengkap', $year, 1)[$year];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Kunjungan ICU Tahun ' . $year);
        $sheet->mergeCells('A1:N1');
        $headers = ['Tahun', 'JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DES', 'TOTAL'];
        $sheet->fromArray($headers, NULL, 'A2');

        $row = 3;
        foreach ($yearly_data as $year => $months) {
            $sheet->setCellValue('A' . $row, $year);
            $col = 'B';
            $total_tahunan = 0;
            foreach ($months as $month => $total) {
                $sheet->setCellValue($col . $row, $total);
                $total_tahunan += $total;
                $col++;
            }
            $sheet->setCellValue($col . $row, $total_tahunan);
            $row++;
        }
        $row += 2;
        $sheet->setCellValue('A' . $row, 'Kunjungan ICU Tahun ' . $year);
        $sheet->mergeCells('A' . $row . ':N' . $row);
        $row++;
        $sheet->fromArray($headers, NULL, 'A' . $row);

        $row++;
        $sheet->setCellValue('A' . $row, 'TOTAL');
        $col = 'B';
        $total_selected_year = 0;
        foreach ($selected_year as $month => $total) {
            $sheet->setCellValue($col . $row, $total);
            $total_selected_year += $total;
            $col++;
        }
        $sheet->setCellValue($col . $row, $total_selected_year);
        $writer = new Xlsx($spreadsheet);
        $filename = 'kunjungan_icu_' . $year . '_' . time() . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    public function pdf($params = null)
    {
        $pdf = $this->m_stat_kunjungan_icu->pdf($params);
        header("Content-type:application/pdf");
        echo $pdf;
        exit();
    }

    function _getValue($paging = TRUE)
    {
        $params = [
            'offset'                => $this->input->get('start'),
            'limit'                 => $this->input->get('length'),
        ];
        if ($_GET['search']['value']) {
            $params['search'] = $_GET['search']['value'] ? $_GET['search']['value'] : '';
        }

        if (!$paging) {
            unset($params['offset']);
            unset($params['limit']);
        }
        $value = $this->m_stat_kunjungan_icu->get_serverside($params);
        return $value;
    }

    public function get_data_stats_total()
    {
        $draw = $this->input->get('draw');
        $start = $this->input->get('start');
        $length = $this->input->get('length');
        $filter_year = (!empty($this->input->get('year'))) ? $this->input->get('year') : date('Y');

        $list = $this->m_stat_kunjungan_icu->get_data_stats_total([
            'offset' => $start,
            'limit' => $length,
            'filter_year' => $filter_year
        ]);
        $output = [
            "draw" => $draw,
            "recordsTotal" => count($list),
            "recordsFiltered" => count($list),
            "data" => $list,
            "csrf_token_hash" => $this->security->get_csrf_hash(),
        ];
        echo json_encode($output);
    }

    public function get_data_stats_total_per_year()
    {
        $draw = $this->input->get('draw');
        $start = $this->input->get('start');
        $length = $this->input->get('length');
        $filter_year = (!empty($this->input->get('year'))) ? $this->input->get('year') : date('Y');

        $list = $this->m_stat_kunjungan_icu->get_data_stats_total_per_year([
            'offset' => $start,
            'limit' => $length,
            'filter_year' => $filter_year
        ]);
        $output = [
            "draw" => $draw,
            "recordsTotal" => count($list),
            "recordsFiltered" => count($list),
            "data" => $list,
            "csrf_token_hash" => $this->security->get_csrf_hash(),
        ];
        echo json_encode($output);
    }

    public function get_data_stats_total_all()
    {
        $draw = $this->input->post('draw');
        $start = $this->input->post('start');
        $length = $this->input->post('length');
        $filter_year = (!empty($this->input->post('year'))) ? $this->input->post('year') : date('Y');

        $list = $this->m_stat_kunjungan_icu->get_data_stats_total_all([
            'offset' => $start,
            'limit' => $length,
            'filter_year' => $filter_year
        ]);
        $output = [
            "draw" => $draw,
            "recordsTotal" => count($list),
            "recordsFiltered" => count($list),
            "data" => $list,
            "csrf_token_hash" => $this->security->get_csrf_hash(),
        ];
        echo json_encode($output);
    }

    public function get_data_stats_total_all_per_year()
    {
        $draw = $this->input->post('draw');
        $start = $this->input->post('start');
        $length = $this->input->post('length');
        $filter_year = (!empty($this->input->post('year'))) ? $this->input->post('year') : date('Y');

        $list = $this->m_stat_kunjungan_icu->get_data_stats_total_all_per_year([
            'offset' => $start,
            'limit' => $length,
            'filter_year' => $filter_year
        ]);
        $output = [
            "draw" => $draw,
            "recordsTotal" => count($list),
            "recordsFiltered" => count($list),
            "data" => $list,
            "csrf_token_hash" => $this->security->get_csrf_hash(),
        ];
        echo json_encode($output);
    }

    public function get_charts_data_per_year()
    {
        $filter_year = (!empty($this->input->get('year'))) ? $this->input->get('year') : date('Y');
        $categories = [];
        $data = [];
        foreach ($this->months as $k => $val):
            $categories[] = strtolower($val);
        endforeach;
        $list = $this->m_stat_kunjungan_icu->get_data_stats_total_chart_per_year($filter_year);
        foreach ($list as $d):
            foreach ($categories as $m):
                $data[$m][] = [
                    'year' => $d['tahun'],
                    'value' => $d[$m]
                ];
            endforeach;
        endforeach;
        $output = [
            "categories" => $categories,
            "data" => $data
        ];
        echo json_encode($output);
    }


    public function get_charts_data()
    {
        $filter_year = (!empty($this->input->get('year'))) ? $this->input->get('year') : date('Y');
        $categories = [];
        $data = [];
        foreach ($this->months as $k => $val):
            $categories[] = strtolower($val);
        endforeach;
        $list = $this->m_stat_kunjungan_icu->get_data_stats_total_chart($filter_year);
        foreach ($list as $d):
            foreach ($categories as $m):
                $data[$m][] = [
                    'year' => $d['tahun'],
                    'value' => $d[$m]
                ];
            endforeach;
        endforeach;
        $output = [
            "categories" => $categories,
            "data" => $data
        ];
        echo json_encode($output);
    }

    public function get_charts_data_all()
    {
        $filter_year = (!empty($this->input->get('year'))) ? $this->input->get('year') : date('Y');
        $categories = [];
        $data = [];
        foreach ($this->months as $k => $val):
            $categories[] = strtolower($val);
        endforeach;
        $list = $this->m_stat_kunjungan_icu->get_data_stats_total_chart($filter_year);
        foreach ($list as $d):
            foreach ($categories as $m):
                $data[$m][] = [
                    'year' => $d['tahun'],
                    'value' => $d[$m]
                ];
            endforeach;
        endforeach;
        $output = [
            "categories" => $categories,
            "data" => $data
        ];
        echo json_encode($output);
    }

    public function get_charts_data_all_per_year()
    {
        $filter_year = (!empty($this->input->get('year'))) ? $this->input->get('year') : date('Y');
        $categories = [];
        $data = [];
        foreach ($this->months as $k => $val):
            $categories[] = strtolower($val);
        endforeach;
        $list = $this->m_stat_kunjungan_icu->get_data_stats_total_chart_per_year($filter_year);
        foreach ($list as $d):
            foreach ($categories as $m):
                $data[$m][] = [
                    'year' => $d['tahun'],
                    'value' => $d[$m]
                ];
            endforeach;
        endforeach;
        $output = [
            "categories" => $categories,
            "data" => $data
        ];
        echo json_encode($output);
    }

    public function detail($encrypted_id)
    {
        $safe_id = str_replace('__slash__', '/', $encrypted_id);
        $id = $this->encryption->decrypt(urldecode($safe_id));
        
        $record = $this->m_stat_kunjungan_icu->get_details($id);      
    
        if ($record) {
            $data['record'] = $record;
            $data['title'] = 'Detail Data Kunjungan ICU periode ' . date('M Y', strtotime($record->periode));
            $data['url'] = base_url($this->_class);
            $data['contents'] =  $this->_view . '/detail';
            $this->load->view('web/cp_v12/layout/master', $data);
        } else {
            show_404();
        }
    }

   

    

    
}