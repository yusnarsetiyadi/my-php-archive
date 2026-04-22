<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;

class C_19_9854_stats_kunj_nicu extends MY_Controller
{
    
    protected $months = ['1' => 'jan', '2' => 'feb', '3' => 'mar', '4' => 'apr', '5' => 'may', '6' => 'jun', '7' => 'jul', '8' => 'aug', '9' => 'sep', '10' => 'oct', '11' => 'nov', '12' => 'des'];

    public function __construct()
    {
        parent::__construct();
        $this->_class = $this->uri->segments[1];
        $this->_view  = 'web/cp_v19/contents/arsiprs_v1/kunj_v1/19_9854_stats_kunj_nicu';
        $this->load->model('cp_v19/arsiprs_v1/kunj_v1/M_19_9854_stats_kunj_nicu', 'm_stats_kunj_nicu');
        $this->navbar = [
            'nb3_aktif' => 'CP V19',
            'nb2_aktif' => 'SIMRS V1',
            'nb1_aktif' => 'Stats Kunjungan NICU',
        ];
    }

    public function index() {
        $data['title'] =  "Stats Kunjungan NICU";
        $data['url']   =  base_url($this->_class);
        $data['contents'] =  $this->_view . '/index';
        $data['js'] = [
            $this->_assets . 'web/cp_v19/arsiprs_v1/kunj_v1/19_9854_stats_kunj_nicu/js/helper.js?v=' . time(),
            $this->_assets . 'web/cp_v19/arsiprs_v1/kunj_v1/19_9854_stats_kunj_nicu/js/index.js?v=' . time()
        ];
        $data['list_tahun'] = $this->m_stats_kunj_nicu->helper_tahun();
        $this->load->view('web/cp_v19/layout/master', $data);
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
            $row[] = $item['kunj_nicu_baru'];
            $row[] = $item['kunj_nicu_lama'];
            $row[] = $item['kunj_nicu_total'];
            $data[] = $row;
        }

        $json['data'] = $data;
        $json['csrf_token_hash'] = $this->security->get_csrf_hash();
        echo json_encode($json);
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
        $value = $this->m_stats_kunj_nicu->get_serverside($params);
        return $value;
    }

    public function get_data_stats_total()
    {
        $draw = $this->input->get('draw');
        $start = $this->input->get('start');
        $length = $this->input->get('length');
        $filter_year = (!empty($this->input->get('year'))) ? $this->input->get('year') : date('Y');

        $list = $this->m_stats_kunj_nicu->get_data_stats_total([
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

        $list = $this->m_stats_kunj_nicu->get_data_stats_total_per_year([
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

        $list = $this->m_stats_kunj_nicu->get_data_stats_total_all([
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

        $list = $this->m_stats_kunj_nicu->get_data_stats_total_all_per_year([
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

    public function add()
    {
        $data['title'] = 'Tambah Kunjungan NICU';
        $data['url'] = base_url($this->_class);
        $data['contents'] =  $this->_view . '/add';
        $data['js'] = [
            $this->_assets . 'web/cp_v19/arsiprs_v1/kunj_v1/19_9854_stats_kunj_nicu/js/helper.js',
            $this->_assets . 'web/cp_v19/arsiprs_v1/kunj_v1/19_9854_stats_kunj_nicu/js/add.js',
        ];

        $this->load->view('web/cp_v19/layout/master', $data);
    }

    public function store()
    {
        $periode = $this->input->post('periode');
        // trace($this->input->post());
        $kunj_nicu_lama = $this->input->post('kunj_nicu_lama');
        $kunj_nicu_baru = $this->input->post('kunj_nicu_baru');
        $kunj_nicu_total = $this->input->post('kunj_nicu_total');
        $formattedPeriode = date('Y-m-01', strtotime($periode));
        $data = [
            'periode' => $formattedPeriode,
            'kunj_nicu_lama' => $kunj_nicu_lama,
            'kunj_nicu_baru' => $kunj_nicu_baru,
            'kunj_nicu_total' => $kunj_nicu_total,
        ];
        $result = $this->m_stats_kunj_nicu->store_or_update($data);
        if ($result) {
            $response = ['status' => 200, 'message' => 'Berhasil menyimpan data'];
        } else {
            $response = ['status' => 400, 'message' => 'Gagal menyimpan data'];
        }
        response($response);
    }

    public function edit($encrypted_id)
    {
        $safe_id = str_replace('__slash__', '/', $encrypted_id);
        $id = $this->encryption->decrypt(urldecode($safe_id));
        $record = $this->m_stats_kunj_nicu->get_details($id);
        // trace($record);
        if ($record) {
            $data['record'] = $record;
            $data['title'] = 'Edit Kunjungan NICU';
            $data['url'] = base_url($this->_class);
            $data['contents'] =  $this->_view . '/edit';
            $data['js'] = [
                $this->_assets . 'web/cp_v19/arsiprs_v1/kunj_v1/19_9854_stats_kunj_nicu/js/helper.js',
                $this->_assets . 'web/cp_v19/arsiprs_v1/kunj_v1/19_9854_stats_kunj_nicu/js/edit.js',
            ];

            // trace($data);

            $this->load->view('web/cp_v19/layout/master', $data);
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
            'kunj_nicu_lama' => $this->input->post('kunj_nicu_lama'),
            'kunj_nicu_baru' => $this->input->post('kunj_nicu_baru'),
            'kunj_nicu_total' => $this->input->post('kunj_nicu_total'),
        ];
        $update_result = $this->m_stats_kunj_nicu->update_record($id, $data);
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
            'kunj_nicu_lama' => null,
            'kunj_nicu_baru' => null,
            'kunj_nicu_total' => null,
        ];
        $delete_result = $this->m_stats_kunj_nicu->delete_record($this->input->post());
        if ($delete_result) {
            $response = [
                'status' => 200,
                'message' => 'Berhasil menghapus data',
            ];
        } else {
            $response = [
                'status' => 500,
                'message' => 'Gagal menghapus data',
            ];
        }
        response($response);
    }

    public function detail($encrypted_id)
    {
        $safe_id = str_replace('__slash__', '/', $encrypted_id);
        $id = $this->encryption->decrypt(urldecode($safe_id));
        $record = $this->m_stats_kunj_nicu->get_details($id);
        if ($record) {
            $data['record'] = $record;
            $data['title'] = 'Detail Data Kunjungan periode ' . date('M Y', strtotime($record->periode));
            $data['url'] = base_url($this->_class);
            $data['contents'] =  $this->_view . '/detail';
            $this->load->view('web/cp_v19/layout/master', $data);
        } else {
            show_404();
        }
    }
    
    public function pdf($params = null)
    {
        header("Content-type:application/pdf");
        echo $this->m_stats_kunj_nicu->pdf($params);
        exit();
    }

    private function _get_name_from_number($num) {
        if ($num < 0) throw new TypeError('$num must be at least 0');
    
        $numeric = $num % 26;
        $letter = chr(65 + $numeric);
        $num2 = intval($num / 26);
    
        if ($num2 > 0) {
            return $this->_get_name_from_number($num2 - 1) . $letter;
        } else {
            return $letter;
        }
    }

    public function excel()
    {
        // trace($this->_get_name_from_number(1));
        $year = $this->input->get('year', true) ? (int)$this->input->get('year', true) : date('Y');
        $yearly_data = $this->m_stats_kunj_nicu->get_data_pdf('total', $year, 5);
        $selected_year = $this->m_stats_kunj_nicu->get_data_pdf('total', $year, 1)[$year];
        $detail_yearly_data = $this->m_stats_kunj_nicu->get_data_pdf('lengkap', $year, 5);
        $detail_selected_year = $this->m_stats_kunj_nicu->get_data_pdf('lengkap', $year, 1)[$year];
        // trace($detail_selected_year);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Kunjungan NICU Tahun ' . ($year - 5) . '-' . $year);
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->mergeCells('A1:N1');
        $headers = ['', 'JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DES', 'TOTAL'];
        $sheet->fromArray($headers, NULL, 'A2');
        $styleMediumArray = array(
            'borders' => array(
                'top' => array(
                    'borderStyle' => Border::BORDER_MEDIUM,
                    'color' => array('argb' => '0000000'),
                ),
                'bottom' => array(
                    'borderStyle' => Border::BORDER_MEDIUM,
                    'color' => array('argb' => '0000000'),
                ),
                'left' => array(
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => array('argb' => '0000000'),
                ),
                'right' => array(
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => array('argb' => '0000000'),
                ),
            ),
        );
        $styleMediumBottomArray = array(
            'borders' => array(
                'bottom' => array(
                    'borderStyle' => Border::BORDER_MEDIUM,
                    'color' => array('argb' => '0000000'),
                ),
            ),
        );
        $styleThinArray = array(
            'borders' => array(
                'top' => array(
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => array('argb' => '0000000'),
                ),
                'bottom' => array(
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => array('argb' => '0000000'),
                ),
            ),
        );
        $styleThinRightArray = array(
            'borders' => array(
                'top' => array(
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => array('argb' => '0000000'),
                ),
                'bottom' => array(
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => array('argb' => '0000000'),
                ),
                'right' => array(
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => array('argb' => '0000000'),
                ),
            ),
        );
        $styleThinLeftArray = array(
            'borders' => array(
                'top' => array(
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => array('argb' => '0000000'),
                ),
                'bottom' => array(
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => array('argb' => '0000000'),
                ),
                'left' => array(
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => array('argb' => '0000000'),
                ),
            ),
        );
        $sheet->getStyle('A2:N2')->applyFromArray($styleMediumArray);
        $sheet->getStyle('A2:N2')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A2:N2')->getFont()->setBold(true);

        $totalData = [];
        $row = 3;
        foreach ($yearly_data as $year => $months) {
            $sheet->setCellValue('A' . $row, $year);
            $sheet->getStyle('A' . $row)->applyFromArray($styleThinLeftArray);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('A' . $row)->getFont()->setBold(true);
            $col = 'B';
            $total_tahunan = 0;
            foreach ($months as $month => $total) {
                $totalData[$col] = isset($totalData[$col]) ? $totalData[$col] + (int)$total : (int)$total;
                $sheet->setCellValue($col . $row, $total);
                $sheet->getStyle($col . $row)->applyFromArray($styleThinArray);
                $total_tahunan += $total;
                $col++;
            }
            $totalData[$col] = isset($totalData[$col]) ? $totalData[$col] + (int)$total_tahunan : (int)$total_tahunan;
            $sheet->setCellValue($col . $row, $total_tahunan);
            $sheet->getStyle($col . $row)->applyFromArray($styleThinRightArray);
            $row++;
        }

        $sheet->setCellValue('A' . $row, 'TOTAL');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
        $lastCol = '';
        foreach($totalData as $col => $val) {
            $sheet->setCellValue($col . $row, $val);
            $sheet->getStyle($col . $row)->getFont()->setBold(true);
            $lastCol = $col;
        }
        $sheet->getStyle('A'.$row.':'. $lastCol . $row)->applyFromArray($styleMediumArray);
        $sheet->getStyle('A'.$row.':'. $lastCol . $row)->getFont()->setBold(true);

        // trace($totalData);

        // DRAW DATA SELECTED
        $row += 1;
        $sheet->mergeCells('A' . $row . ':N' . $row);
        $row++;
        $sheet->fromArray($headers, NULL, 'A' . $row);
        $sheet->getStyle('A' . $row .':N' . $row)->applyFromArray($styleMediumArray);
        $sheet->getStyle('A' . $row .':N' . $row)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A' . $row .':N' . $row)->getFont()->setBold(true);

        $row++;
        $sheet->setCellValue('A' . $row, 'TOTAL');
        $sheet->getStyle('A' . $row)->applyFromArray($styleThinLeftArray);
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A' . $row)->getFont()->setBold(true);

        $col = 'B';
        $total_selected_year = 0;
        foreach ($selected_year as $month => $total) {
            $sheet->setCellValue($col . $row, $total);
            $sheet->getStyle($col . $row)->applyFromArray($styleThinArray);
            $total_selected_year += $total;
            $col++;
        }
        $sheet->setCellValue($col . $row, $total_selected_year);
        $sheet->getStyle($col . $row)->applyFromArray($styleThinRightArray);

        // DRAW HEADER DATA DETAIL YEARLY
        $row += 2;
        $sheet->mergeCells('A' . $row . ':N' . $row);
        $sheet->setCellValue('A' . $row, 'Kunjungan NICU Lama & Baru Tahun ' . ($year - 5) . '-' . $year);
        $sheet->getStyle('A' . $row)->getFont()->setBold(true);
        $detailYearlyHeaders = [''=>[], 
        'JAN' => ["Baru","Lama","Total"], 'FEB' => ["Baru","Lama","Total"], 'MAR' => ["Baru","Lama","Total"], 'APR' => ["Baru","Lama","Total"], 
        'MAY' => ["Baru","Lama","Total"], 'JUN' => ["Baru","Lama","Total"], 'JUL' => ["Baru","Lama","Total"], 'AUG' => ["Baru","Lama","Total"], 
        'SEP' => ["Baru","Lama","Total"], 'OCT' => ["Baru","Lama","Total"], 'NOV' => ["Baru","Lama","Total"], 'DES' => ["Baru","Lama","Total"], 
        'TOTAL'=>[]];
        $row++;
        $col = 'A';
        $colIdx = 0;
        foreach($detailYearlyHeaders as $month => $values) {
            if ($month == '') {                
                $sheet->mergeCells($this->_get_name_from_number($colIdx) . $row . ':' . $this->_get_name_from_number($colIdx) . ($row + 1));
                $colIdx++;
            } 
            elseif ($month == 'TOTAL') {
                $colName = $this->_get_name_from_number($colIdx);
                $sheet->mergeCells($colName . $row . ':' . $colName . ($row + 1));
                $sheet->setCellValue($colName . $row, $month);
                $sheet->getStyle($colName . $row)->getAlignment()->setVertical('center');
            }            
            else {
                $colName = $this->_get_name_from_number($colIdx);
                $colNext = $this->_get_name_from_number($colIdx + 2);
                $sheet->mergeCells($colName . $row . ':' . $colNext . $row);
                $sheet->setCellValue($colName . $row, $month);
                $sheet->getStyle($colName . $row . ':' . $colNext . $row)->applyFromArray($styleMediumBottomArray);

                if (is_array($values)) {
                    $indUpper = $colIdx;
                    foreach($values as $subTitle) {     
                        $coordinate = $this->_get_name_from_number($indUpper) . ($row + 1);               
                        $sheet->setCellValue($coordinate, $subTitle);    
                        $indUpper++;
                    }
                }
                
                $colIdx = $colIdx + 3;
            }
        }
        
        $sheet->getStyle('A' . $row .':' .  $this->_get_name_from_number($colIdx) . ($row + 1))->applyFromArray($styleMediumArray);
        $sheet->getStyle('A' . $row .':' .  $this->_get_name_from_number($colIdx) . ($row + 1))->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A' . $row .':' .  $this->_get_name_from_number($colIdx) . ($row + 1))->getFont()->setBold(true);

        // DRAW BODY DATA DETAIL YEARLY
        $row += 2;
        $totalData = [];
        $grandTotal = 0;
        foreach ($detail_yearly_data as $year => $months) {
            $sheet->setCellValue('A' . $row, $year);
            $sheet->getStyle('A' . $row)->applyFromArray($styleThinLeftArray);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('A' . $row)->getFont()->setBold(true);
            $col = 'B';
            $total_tahunan = 0;
            $idxCol = 1;
            foreach($months as $month => $values) {
                foreach($values as $key => $value) {
                    $coordinate = $this->_get_name_from_number($idxCol) . $row;               
                    $sheet->setCellValue($coordinate, $value); 
                    $sheet->getStyle($coordinate)->applyFromArray($styleThinArray);
                    // $sheet->getStyle($coordinate . $row)->applyFromArray($styleThinArray);
                    if ($key == 'total') {
                        $total_tahunan = $total_tahunan + (int)$value;
                    }
                    $totalData[$idxCol] = isset($totalData[$idxCol]) ? $totalData[$idxCol] + (int)$value : (int)$value; 
                    $idxCol++;
                }
                $sheet->setCellValue($this->_get_name_from_number($idxCol) . $row, $total_tahunan);
            }        
            $sheet->getStyle($this->_get_name_from_number($idxCol) . $row)->applyFromArray($styleThinRightArray);    
            $grandTotal = $grandTotal + $total_tahunan;
            $row++;
        }

        $totalData[count($totalData) + 1] = $grandTotal;

        $sheet->setCellValue('A' . $row, 'TOTAL');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
        $lastCol = '';
        foreach($totalData as $col => $val) {
            $sheet->setCellValue($this->_get_name_from_number($col) . $row, $val);
            $sheet->getStyle($this->_get_name_from_number($col) . $row)->getFont()->setBold(true);
            $lastCol = $this->_get_name_from_number($col);
        }
        $sheet->getStyle('A'.$row.':'. $lastCol . $row)->applyFromArray($styleMediumArray);
        $sheet->getStyle('A'.$row.':'. $lastCol . $row)->getFont()->setBold(true);


        // DRAW HEADER DATA SELECTED DETAIL YEARLY
        $row += 2;
        $col = 'A';
        $colIdx = 0;
        foreach($detailYearlyHeaders as $month => $values) {
            if ($month == '') {                
                $sheet->mergeCells($this->_get_name_from_number($colIdx) . $row . ':' . $this->_get_name_from_number($colIdx) . ($row + 1));
                $colIdx++;
            } 
            elseif ($month == 'TOTAL') {
                $colName = $this->_get_name_from_number($colIdx);
                $sheet->mergeCells($colName . $row . ':' . $colName . ($row + 1));
                $sheet->setCellValue($colName . $row, $month);
                $sheet->getStyle($colName . $row)->getAlignment()->setVertical('center');
            }            
            else {
                $colName = $this->_get_name_from_number($colIdx);
                $colNext = $this->_get_name_from_number($colIdx + 2);
                $sheet->mergeCells($colName . $row . ':' . $colNext . $row);
                $sheet->setCellValue($colName . $row, $month . " - " . substr($year, -2));
                $sheet->getStyle($colName . $row . ':' . $colNext . $row)->applyFromArray($styleMediumBottomArray);

                if (is_array($values)) {
                    $indUpper = $colIdx;
                    foreach($values as $subTitle) {     
                        $coordinate = $this->_get_name_from_number($indUpper) . ($row + 1);               
                        $sheet->setCellValue($coordinate, $subTitle);    
                        $indUpper++;
                    }
                }
                
                $colIdx = $colIdx + 3;
            }
        }
        
        $sheet->getStyle('A' . $row .':' .  $this->_get_name_from_number($colIdx) . ($row + 1))->applyFromArray($styleMediumArray);
        $sheet->getStyle('A' . $row .':' .  $this->_get_name_from_number($colIdx) . ($row + 1))->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A' . $row .':' .  $this->_get_name_from_number($colIdx) . ($row + 1))->getFont()->setBold(true);

        // DRAW BODY DATA SELECTED DETAIL YEARLY

        $row += 2;
        
        $sheet->setCellValue('A' . $row, 'TOTAL');
        $sheet->getStyle('A' . $row)->applyFromArray($styleThinLeftArray);
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A' . $row)->getFont()->setBold(true);

        $totalData = [];
        $idxCol = 1;
        $total_tahunan = 0;
        foreach ($detail_selected_year as $month => $values) {
            foreach($values as $key => $value) {
                $coordinate = $this->_get_name_from_number($idxCol) . $row;               
                $sheet->setCellValue($coordinate, $value); 
                $sheet->getStyle($coordinate)->applyFromArray($styleThinArray);
                if ($key == 'total') {
                    $total_tahunan = $total_tahunan + (int)$value;
                }
                $totalData[$idxCol] = isset($totalData[$idxCol]) ? $totalData[$idxCol] + (int)$value : (int)$value; 
                $idxCol++;
            } 
        }
        $sheet->setCellValue($this->_get_name_from_number($idxCol) . $row, $total_tahunan);  
        $sheet->getStyle($this->_get_name_from_number($idxCol) . $row)->applyFromArray($styleThinRightArray); 


        $writer = new Xlsx($spreadsheet);
        $filename = 'kunj_nicu_' . $year . '_' . time() . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    public function get_charts_data()
    {
        $filter_year = (!empty($this->input->get('year'))) ? $this->input->get('year') : date('Y');
        $categories = [];
        $data = [];
        foreach ($this->months as $k => $val):
            $categories[] = strtoupper($val);
        endforeach;
        $list = $this->m_stats_kunj_nicu->get_data_stats_total_chart($filter_year);
        foreach ($list as $d):
            foreach ($categories as $m):
                $data[$m][] = [
                    'year' => $d['tahun'],
                    'value' => $d[strtolower($m)]
                ];
            endforeach;
        endforeach;
        
        $output = [
            "categories" => $categories,
            "data" => $data
        ];
        echo json_encode($output);
    }

    public function get_charts_data_per_year()
    {
        $filter_year = (!empty($this->input->get('year'))) ? $this->input->get('year') : date('Y');
        $categories = [];
        $data = [];
        foreach ($this->months as $k => $val):
            $categories[] = strtoupper($val);
        endforeach;
        $list = $this->m_stats_kunj_nicu->get_data_stats_total_chart_per_year($filter_year);
        foreach ($list as $d):
            foreach ($categories as $m):
                $data[$m][] = [
                    'year' => $d['tahun'],
                    'value' => $d[strtolower($m)]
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
            $categories[] = strtoupper($val);
        endforeach;
        $list = $this->m_stats_kunj_nicu->get_data_stats_total_chart($filter_year);
        foreach ($list as $d):
            foreach ($categories as $m):
                $data[$m][] = [
                    'year' => $d['tahun'],
                    'value' => $d[strtolower($m)]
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
            $categories[] = strtoupper($val);
        endforeach;
        $list = $this->m_stats_kunj_nicu->get_data_stats_total_chart_per_year($filter_year);
        foreach ($list as $d):
            foreach ($categories as $m):
                $data[$m][] = [
                    'year' => $d['tahun'],
                    'value' => $d[strtolower($m)]
                ];
            endforeach;
        endforeach;
        $output = [
            "categories" => $categories,
            "data" => $data
        ];
        echo json_encode($output);
    }
}