<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class C_16_9857_stats_kunj_rad extends MY_Controller
{
    protected $months = ['1' => 'JAN', '2' => 'FEB', '3' => 'MAR', '4' => 'APR', '5' => 'MAY', '6' => 'JUN', '7' => 'JUL', '8' => 'AGS', '9' => 'SEP', '10' => 'OCT', '11' => 'NOV', '12' => 'DES'];
    public function __construct()
    {
        parent::__construct();

        $this->_class = $this->uri->segments[1];
        $this->_view  = 'web/cp_v16/contents/arsiprs_v1/kunj_v1/16_9857_stats_kunj_rad';
        $this->load->model('cp_v16/arsiprs_v1/kunj_v1/M_16_9857_stats_kunj_rad', 'm_stats_kunj_rad');

        $this->navbar = [
            'nb3_aktif' => 'CP V16',
            'nb2_aktif' => 'ARSIP RS',
            'nb1_aktif' => 'Kunjungan',
        ];
    }

    public function index()
    {
        $data['title'] =  "Stats Kunjungan Radiologi";
        $data['url']   =  base_url($this->_class);
        $data['contents'] =  $this->_view . '/index';

        $data['js'] = [
            $this->_assets . 'web/cp_v16/contents/arsiprs_v1/kunj_v1/16_9857_stats_kunj_rad/js/index.js',
            $this->_assets . 'web/cp_v16/contents/arsiprs_v1/kunj_v1/16_9857_stats_kunj_rad/js/helper.js'
        ];
        $data['list_tahun'] = $this->m_stats_kunj_rad->helper_tahun();
        $this->load->view('web/cp_v16/layout/master', $data);
    }

    public function detail($id_enc = null)
    {
        $id_dec = $this->app_encryption->decrypt_id($id_enc);
        $id_dec = json_decode($id_dec);
        $id = $id_dec->id;
        $stat_kunj_rad = $this->m_stats_kunj_rad->get_stat_kunj_rad($id);

        $data['title'] = "Detail Data Order";
        $data['contents'] = $this->_view . '/detail';
        $data['stat_kunj_rad'] = $stat_kunj_rad;
      
        

        $this->load->view('web/cp_v16/layout/master', $data);
    }

    public function json()
    {
        $response = [
            "status"        => 200,
            "message"       => null,
            "data"            => null
        ];

        try {
            $value = $this->_getvalue();
            $json = [
                'draw' => $this->input->get('draw'),
                'recordsTotal' => $value['record_total'],
                'recordsFiltered' => $value['record_filter']
            ];
            $i = $_GET['start'];
            $draw = $_GET['draw'];
            $data = [];

            foreach ($value['result'] as $item) {
                $i++;
                $row = [];
                $id_arr = [
                    "id" => $item['id']
                ];
                $id_enc = $this->app_encryption->encrypt_id(json_encode($id_arr));
                $button = '<a href="' . base_url('/16_9857_stats_kunj_rad/detail/' . $id_enc) . '" class="btn btn-sm btn-primary">Details</a> ';
                $button .= '<a href="' . base_url('/16_9857_stats_kunj_rad/edit/' . $id_enc) . '" class="btn btn-sm btn-success">Edit</a>';
                $button .= '<button type="button" class="btn btn-sm btn-danger delete" data-id="' . $item['id'] . '" style="margin-left:5px">Hapus</button>';
                $action = $button;
               
                

                $row[] = $i;
                $row[] = $action;
                $row[] = date('M Y',strtotime($item['periode']));
                $row[] = $item['kunj_rad_baru'] === null ? '-' : $item['kunj_rad_baru'];
                $row[] = $item['kunj_rad_lama'] === null ? '-' : $item['kunj_rad_lama'];
                $row[] = $item['kunj_rad_total'] === null ? '-' : $item['kunj_rad_total'];
                $row[] = $item['order_rad_usg'] === null ? '-' : $item['order_rad_usg'];
                $row[] = $item['order_rad_usg_kebidanan'] === null ? '-' : $item['order_rad_usg_kebidanan'];
                $row[] = $item['order_rad_ct_scan'] === null ? '-' : $item['order_rad_ct_scan'];
                $row[] = $item['order_rad_rontgen'] === null ? '-' : $item['order_rad_rontgen'];
                $row[] = $item['order_rad_total'] === null ? '-' : $item['order_rad_total'];

                $data[] = $row;
            }
            $json['data'] = $data;
            $json['csrf_token_hash'] = $this->security->get_csrf_hash();
            echo json_encode($json);
        } catch (Exception $exception) {
            $response = [
                "status"        => 500,
                "message"       => $exception->getMessage(),
                "data"            => null
            ];
            echo json_encode($response);
        }
    }
    function _getvalue($paging = TRUE)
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
        $value = $this->m_stats_kunj_rad->get_serverside($params);

        return $value;
    }

    public function add()
    {
        $data['title'] = "Tambah Statistik Kunjungan Radiologi";
        $data['contents'] = $this->_view . '/add';
        $data['js'] = [
            $this->_assets . 'web/cp_v16/contents/arsiprs_v1/kunj_v1/16_9857_stats_kunj_rad/js/add.js'
        ];

        $this->load->view('web/cp_v16/layout/master', $data);
    }

    public function process_add()
    {
        $request = $this->input->post();
        $resp = $this->m_stats_kunj_rad->process_add($request);
        response($resp);
    }

    public function edit($id_enc = null)
    {
        $id_dec = $this->app_encryption->decrypt_id($id_enc);
        $id_dec = json_decode($id_dec);
        $id = $id_dec->id;
        $stat_kunj_rad = $this->m_stats_kunj_rad->get_stat_kunj_rad($id);

        $data['title'] = "Edit Statistik Kunjungan Radiologi";
        $data['contents'] = $this->_view . '/edit';
        $data['stat_kunj_rad'] = $stat_kunj_rad;
      
        $data['js'] = [
            $this->_assets . 'web/cp_v16/contents/arsiprs_v1/kunj_v1/16_9857_stats_kunj_rad/js/edit.js'
        ];

        $this->load->view('web/cp_v16/layout/master', $data);
    }

    public function process_edit()
    {
        $request = $this->input->post();
        $resp = $this->m_stats_kunj_rad->process_edit($request);
        response($resp);
    }

    public function process_delete()
    {
        $request = $this->input->post();
        $resp = $this->m_stats_kunj_rad->process_delete($request);
        response($resp);
    }

    public function pdf($params = null)
    {
        $pdf = $this->m_stats_kunj_rad->pdf($params);
        header("Content-type:application/pdf");
        echo $pdf;
        exit();
    }

    public function excel()
    {
        
        $year = $this->input->get('year', true) ? (int)$this->input->get('year', true) : date('Y');
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $style_col = [
            'font' => ['bold' => true],
            'alignment' => [
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'top' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                'right' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                'bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                'left' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]
            ]
        ];

        $style_row = [
            'alignment' => [
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'top' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                'right' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                'bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                'left' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]
            ]
        ];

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
        $data['start_year'] = $year - 4;
        $data['end_year'] = $year;
        
        $sheet->setCellValue('A1', "Kunjungan Radiologi Tahun ".$data['start_year']." - " .$data['end_year']);
        //$sheet->getStyle('A1')->applyFromArray($style_col);


        $sheet->setCellValue('A2', "");
        $sheet->setCellValue('B2', "JAN");
        $sheet->setCellValue('C2', "FEB");
        $sheet->setCellValue('D2', "MAR");
        $sheet->setCellValue('E2', "APR");
        $sheet->setCellValue('F2', "MEI");
        $sheet->setCellValue('G2', "JUN");
        $sheet->setCellValue('H2', "JUL");
        $sheet->setCellValue('I2', "AGS");
        $sheet->setCellValue('J2', "SEP");
        $sheet->setCellValue('K2', "OCT");
        $sheet->setCellValue('L2', "NOV");
        $sheet->setCellValue('M2', "DES");
        $sheet->setCellValue('N2', "TOTAL");
       


        $no = 1;
        $numrow = 3;
        $jan = $feb = $mar = $apr = $may = $jun = $jul = $ags = $sep = $oct = $nov = $des = $total =  0;
        
        foreach ($data['total_kunjungans'] as $key => $value) {
            $sheet->setCellValue('A' . $numrow, $value['tahun']);
            $sheet->setCellValue('B' . $numrow, $value['jan']);
            $sheet->setCellValue('C' . $numrow, $value['feb']);
            $sheet->setCellValue('D' . $numrow, $value['mar']);
            $sheet->setCellValue('E' . $numrow, $value['apr']);
            $sheet->setCellValue('F' . $numrow, $value['may']);
            $sheet->setCellValue('G' . $numrow, $value['jun']);
            $sheet->setCellValue('H' . $numrow, $value['jul']);
            $sheet->setCellValue('I' . $numrow, $value['ags']);
            $sheet->setCellValue('J' . $numrow, $value['sep']);
            $sheet->setCellValue('K' . $numrow, $value['oct']);
            $sheet->setCellValue('L' . $numrow, $value['nov']);
            $sheet->setCellValue('M' . $numrow, $value['des']);
            $sheet->setCellValue('N' . $numrow, $value['total_month']);
            $numrow++;
            $jan += $value['jan']; $feb += $value['feb']; $mar += $value['mar']; $apr += $value['apr']; $may += $value['may']; $jun += $value['jun']; $jul += $value['jul']; $ags += $value['ags']; $sep += $value['sep']; $oct += $value['oct']; $nov += $value['nov']; $des += $value['des']; $total += $value['total_month'];
        }

        if (!empty($data['total_kunjungans'])){
            if ($data['total_kunjungans'][count($data['total_kunjungans']) - 1]['tahun'] == $data['end_year']) {
                $numrow++;
                $value = $data['total_kunjungans'][count($data['total_kunjungans']) - 1];
                $sheet->setCellValue("A$numrow", "");
                $sheet->setCellValue("B$numrow", "JAN");
                $sheet->setCellValue("C$numrow", "FEB");
                $sheet->setCellValue("D$numrow", "MAR");
                $sheet->setCellValue("E$numrow", "APR");
                $sheet->setCellValue("F$numrow", "MEI");
                $sheet->setCellValue("G$numrow", "JUN");
                $sheet->setCellValue("H$numrow", "JUL");
                $sheet->setCellValue("I$numrow", "AGS");
                $sheet->setCellValue("J$numrow", "SEP");
                $sheet->setCellValue("K$numrow", "OCT");
                $sheet->setCellValue("L$numrow", "NOV");
                $sheet->setCellValue("M$numrow", "DES");
                $sheet->setCellValue("N$numrow", "TOTAL");
                $numrow++;
                $sheet->setCellValue('A' . $numrow, "TOTAL");
                $sheet->setCellValue('B' . $numrow, $value['jan']);
                $sheet->setCellValue('C' . $numrow, $value['feb']);
                $sheet->setCellValue('D' . $numrow, $value['mar']);
                $sheet->setCellValue('E' . $numrow, $value['apr']);
                $sheet->setCellValue('F' . $numrow, $value['may']);
                $sheet->setCellValue('G' . $numrow, $value['jun']);
                $sheet->setCellValue('H' . $numrow, $value['jul']);
                $sheet->setCellValue('I' . $numrow, $value['ags']);
                $sheet->setCellValue('J' . $numrow, $value['sep']);
                $sheet->setCellValue('K' . $numrow, $value['oct']);
                $sheet->setCellValue('L' . $numrow, $value['nov']);
                $sheet->setCellValue('M' . $numrow, $value['des']);
                $sheet->setCellValue('N' . $numrow, $value['total_month']);
                $numrow++;
            }
            
        }
        $numrow++;
        $sheet->setCellValue("A$numrow", "Kunjungan Radiologi Lama & Baru Tahun ".$data['start_year']." - " .$data['end_year']);
        $numrow++;

        $sheet->getStyle("B$numrow:D$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("B$numrow:D$numrow");
        $sheet->setCellValue("B$numrow", "JAN-".substr($data['end_year'],2,2));

        $sheet->getStyle("E$numrow:G$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("E$numrow:G$numrow");
        $sheet->setCellValue("E$numrow", "FEB-".substr($data['end_year'],2,2));

        $sheet->getStyle("H$numrow:J$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("H$numrow:J$numrow");
        $sheet->setCellValue("H$numrow", "MAR-".substr($data['end_year'],2,2));

        $sheet->getStyle("K$numrow:M$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("K$numrow:M$numrow");
        $sheet->setCellValue("K$numrow", "APR-".substr($data['end_year'],2,2));

        $sheet->getStyle("N$numrow:P$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("N$numrow:P$numrow");
        $sheet->setCellValue("N$numrow", "MAY-".substr($data['end_year'],2,2));

        $sheet->getStyle("Q$numrow:S$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("Q$numrow:S$numrow");
        $sheet->setCellValue("Q$numrow", "JUN-".substr($data['end_year'],2,2));

        $sheet->getStyle("T$numrow:V$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("T$numrow:V$numrow");
        $sheet->setCellValue("T$numrow", "JUL-".substr($data['end_year'],2,2));

        $sheet->getStyle("W$numrow:Y$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("W$numrow:Y$numrow");
        $sheet->setCellValue("W$numrow", "AGS-".substr($data['end_year'],2,2));

        $sheet->getStyle("Z$numrow:AB$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("Z$numrow:AB$numrow");
        $sheet->setCellValue("Z$numrow", "SEP-".substr($data['end_year'],2,2));

        $sheet->getStyle("AC$numrow:AE$numrow");
        $sheet->mergeCells("AC$numrow:AE$numrow");
        $sheet->setCellValue("AC$numrow", "OKT-".substr($data['end_year'],2,2));

        $sheet->getStyle("AF$numrow:AH$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("AF$numrow:AH$numrow");
        $sheet->setCellValue("AF$numrow", "NOV-".substr($data['end_year'],2,2));

        $sheet->getStyle("AI$numrow:AK$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("AI$numrow:AK$numrow");
        $sheet->setCellValue("AI$numrow", "DES-".substr($data['end_year'],2,2));

        $sheet->getStyle("AL$numrow:AL".$numrow+1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("AL$numrow:AL".$numrow+1);
        $sheet->setCellValue("AL$numrow", "TOTAL");

        $numrow++;

        $sheet->setCellValue('B' . $numrow, 'BARU' );
        $sheet->setCellValue('C' . $numrow, 'LAMA' );
        $sheet->setCellValue('D' . $numrow, 'TOTAL' );
        $sheet->setCellValue('E' . $numrow, 'BARU' );
        $sheet->setCellValue('F' . $numrow, 'LAMA' );
        $sheet->setCellValue('G' . $numrow, 'TOTAL' );
        $sheet->setCellValue('H' . $numrow, 'BARU' );
        $sheet->setCellValue('I' . $numrow, 'LAMA' );
        $sheet->setCellValue('J' . $numrow, 'TOTAL' );
        $sheet->setCellValue('K' . $numrow, 'BARU' );
        $sheet->setCellValue('L' . $numrow, 'LAMA' );
        $sheet->setCellValue('M' . $numrow, 'TOTAL' );
        $sheet->setCellValue('N' . $numrow, 'BARU' );
        $sheet->setCellValue('O' . $numrow, 'LAMA' );
        $sheet->setCellValue('P' . $numrow, 'TOTAL' );
        $sheet->setCellValue('Q' . $numrow, 'BARU' );
        $sheet->setCellValue('R' . $numrow, 'LAMA' );
        $sheet->setCellValue('S' . $numrow, 'TOTAL' );
        $sheet->setCellValue('T' . $numrow, 'BARU' );
        $sheet->setCellValue('U' . $numrow, 'LAMA' );
        $sheet->setCellValue('V' . $numrow, 'TOTAL' );
        $sheet->setCellValue('W' . $numrow, 'BARU' );
        $sheet->setCellValue('X' . $numrow, 'LAMA' );
        $sheet->setCellValue('Y' . $numrow, 'TOTAL' );
        $sheet->setCellValue('Z' . $numrow, 'BARU' );
        $sheet->setCellValue('AA' . $numrow, 'LAMA' );
        $sheet->setCellValue('AB' . $numrow, 'TOTAL' );
        $sheet->setCellValue('AC' . $numrow, 'BARU' );
        $sheet->setCellValue('AD' . $numrow, 'LAMA' );
        $sheet->setCellValue('AE' . $numrow, 'TOTAL' );
        $sheet->setCellValue('AF' . $numrow, 'BARU' );
        $sheet->setCellValue('AG' . $numrow, 'LAMA' );
        $sheet->setCellValue('AH' . $numrow, 'TOTAL' );
        $sheet->setCellValue('AI' . $numrow, 'BARU' );
        $sheet->setCellValue('AJ' . $numrow, 'LAMA' );
        $sheet->setCellValue('AK' . $numrow, 'TOTAL' );

        $numrow++;

        $jan_lama = $feb_lama = $mar_lama = $apr_lama = $may_lama = $jun_lama = $jul_lama = $ags_lama = $sep_lama = $oct_lama = $nov_lama = $des_lama = $total_lama =  0;
        $jan_baru = $feb_baru = $mar_baru = $apr_baru = $may_baru = $jun_baru = $jul_baru = $ags_baru = $sep_baru = $oct_baru = $nov_baru = $des_baru = $total_baru =  0;
        $jan_total = $feb_total = $mar_total = $apr_total = $may_total = $jun_total = $jul_total = $ags_total = $sep_total = $oct_total = $nov_total = $des_total = $total =  0;

        foreach ($data['total_kunjungan_lama_barus'] as $key => $value) {
            $sheet->setCellValue('A' . $numrow, $value['tahun']);
            $sheet->setCellValue('B' . $numrow, $value['jan_baru'] );
            $sheet->setCellValue('C' . $numrow, $value['jan_lama'] );
            $sheet->setCellValue('D' . $numrow, $value['jan_total'] );
            $sheet->setCellValue('E' . $numrow, $value['feb_baru'] );
            $sheet->setCellValue('F' . $numrow, $value['feb_lama'] );
            $sheet->setCellValue('G' . $numrow, $value['feb_total'] );
            $sheet->setCellValue('H' . $numrow, $value['mar_baru'] );
            $sheet->setCellValue('I' . $numrow, $value['mar_lama'] );
            $sheet->setCellValue('J' . $numrow, $value['mar_total'] );
            $sheet->setCellValue('K' . $numrow, $value['apr_baru'] );
            $sheet->setCellValue('L' . $numrow, $value['apr_lama'] );
            $sheet->setCellValue('M' . $numrow, $value['apr_total'] );
            $sheet->setCellValue('N' . $numrow, $value['may_baru'] );
            $sheet->setCellValue('O' . $numrow, $value['may_lama'] );
            $sheet->setCellValue('P' . $numrow, $value['may_total'] );
            $sheet->setCellValue('Q' . $numrow, $value['jun_baru'] );
            $sheet->setCellValue('R' . $numrow, $value['jun_lama'] );
            $sheet->setCellValue('S' . $numrow, $value['jun_total'] );
            $sheet->setCellValue('T' . $numrow, $value['jul_baru'] );
            $sheet->setCellValue('U' . $numrow, $value['jul_lama'] );
            $sheet->setCellValue('V' . $numrow, $value['jul_total'] );
            $sheet->setCellValue('W' . $numrow, $value['ags_baru'] );
            $sheet->setCellValue('X' . $numrow, $value['ags_lama'] );
            $sheet->setCellValue('Y' . $numrow, $value['ags_total'] );
            $sheet->setCellValue('Z' . $numrow, $value['sep_baru'] );
            $sheet->setCellValue('AA' . $numrow, $value['sep_lama'] );
            $sheet->setCellValue('AB' . $numrow, $value['sep_total'] );
            $sheet->setCellValue('AC' . $numrow, $value['oct_baru'] );
            $sheet->setCellValue('AD' . $numrow, $value['oct_lama'] );
            $sheet->setCellValue('AE' . $numrow, $value['oct_total'] );
            $sheet->setCellValue('AF' . $numrow, $value['nov_baru'] );
            $sheet->setCellValue('AG' . $numrow, $value['nov_lama'] );
            $sheet->setCellValue('AH' . $numrow, $value['nov_total'] );
            $sheet->setCellValue('AI' . $numrow, $value['des_baru'] );
            $sheet->setCellValue('AJ' . $numrow, $value['des_lama'] );
            $sheet->setCellValue('AK' . $numrow, $value['des_total'] );
            $sheet->setCellValue('AL' . $numrow,  ($value['jan_total'] + $value['feb_total'] + $value['mar_total'] + $value['apr_total'] + $value['may_total']
            + $value['jun_total'] + $value['jul_total'] + $value['ags_total'] + $value['sep_total'] + $value['oct_total']
            + $value['nov_total'] + $value['des_total']) );
            $numrow++;
            $jan_lama += $value['jan_lama']; $feb_lama += $value['feb_lama']; $mar_lama += $value['mar_lama']; $apr_lama += $value['apr_lama']; $may_lama += $value['may_lama']; $jun_lama += $value['jun_lama']; $jul_lama += $value['jul_lama']; $ags_lama += $value['ags_lama']; $sep_lama += $value['sep_lama']; $oct_lama += $value['oct_lama']; $nov_lama += $value['nov_lama']; $des_lama += $value['des_lama']; ; 
            $jan_baru += $value['jan_baru']; $feb_baru += $value['feb_baru']; $mar_baru += $value['mar_baru']; $apr_baru += $value['apr_baru']; $may_baru += $value['may_baru']; $jun_baru += $value['jun_baru']; $jul_baru += $value['jul_baru']; $ags_baru += $value['ags_baru']; $sep_baru += $value['sep_baru']; $oct_baru += $value['oct_baru']; $nov_baru += $value['nov_baru']; $des_baru += $value['des_baru']; ; 
            $jan_total += $value['jan_total']; $feb_total += $value['feb_total']; $mar_total += $value['mar_total']; $apr_total += $value['apr_total']; $may_total += $value['may_total']; $jun_total += $value['jun_total']; $jul_total += $value['jul_total']; $ags_total += $value['ags_total']; $sep_total += $value['sep_total']; $oct_total += $value['oct_total']; $nov_total += $value['nov_total']; $des_total += $value['des_total']; ; 
        }

        $sheet->setCellValue('A' . $numrow, 'TOTAL');
        $sheet->setCellValue('B' . $numrow, $jan_baru );
        $sheet->setCellValue('C' . $numrow, $jan_lama );
        $sheet->setCellValue('D' . $numrow, $jan_total );
        $sheet->setCellValue('E' . $numrow, $feb_baru );
        $sheet->setCellValue('F' . $numrow, $feb_lama );
        $sheet->setCellValue('G' . $numrow, $feb_total );
        $sheet->setCellValue('H' . $numrow, $mar_baru );
        $sheet->setCellValue('I' . $numrow, $mar_lama );
        $sheet->setCellValue('J' . $numrow, $mar_total );
        $sheet->setCellValue('K' . $numrow, $apr_baru );
        $sheet->setCellValue('L' . $numrow, $apr_lama );
        $sheet->setCellValue('M' . $numrow, $apr_total );
        $sheet->setCellValue('N' . $numrow, $may_baru );
        $sheet->setCellValue('O' . $numrow, $may_lama );
        $sheet->setCellValue('P' . $numrow, $may_total );
        $sheet->setCellValue('Q' . $numrow, $jun_baru );
        $sheet->setCellValue('R' . $numrow, $jun_lama );
        $sheet->setCellValue('S' . $numrow, $jun_total );
        $sheet->setCellValue('T' . $numrow, $jul_baru );
        $sheet->setCellValue('U' . $numrow, $jul_lama );
        $sheet->setCellValue('V' . $numrow, $jul_total );
        $sheet->setCellValue('W' . $numrow, $ags_baru );
        $sheet->setCellValue('X' . $numrow, $ags_lama );
        $sheet->setCellValue('Y' . $numrow, $ags_total );
        $sheet->setCellValue('Z' . $numrow, $sep_baru );
        $sheet->setCellValue('AA' . $numrow, $sep_lama );
        $sheet->setCellValue('AB' . $numrow, $sep_total );
        $sheet->setCellValue('AC' . $numrow, $oct_baru );
        $sheet->setCellValue('AD' . $numrow, $oct_lama );
        $sheet->setCellValue('AE' . $numrow, $oct_total );
        $sheet->setCellValue('AF' . $numrow, $nov_baru );
        $sheet->setCellValue('AG' . $numrow, $nov_lama );
        $sheet->setCellValue('AH' . $numrow, $nov_total );
        $sheet->setCellValue('AI' . $numrow, $des_baru );
        $sheet->setCellValue('AJ' . $numrow, $des_lama );
        $sheet->setCellValue('AK' . $numrow, $des_total );
        $sheet->setCellValue('AL' . $numrow,  ($jan_total + $feb_total + $mar_total + $apr_total + $may_total
        + $jun_total + $jul_total + $ags_total + $sep_total + $oct_total
        + $nov_total + $des_total) );
        $numrow++;

        if (!empty($data['total_kunjungan_lama_barus'])){
            if ($data['total_kunjungan_lama_barus'][count($data['total_kunjungan_lama_barus']) - 1]['tahun'] == $data['end_year']) {
                $numrow++;
                $sheet->getStyle("B$numrow:D$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("B$numrow:D$numrow");
                $sheet->setCellValue("B$numrow", "JAN-".substr($data['end_year'],2,2));

                $sheet->getStyle("E$numrow:G$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("E$numrow:G$numrow");
                $sheet->setCellValue("E$numrow", "FEB-".substr($data['end_year'],2,2));

                $sheet->getStyle("H$numrow:J$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("H$numrow:J$numrow");
                $sheet->setCellValue("H$numrow", "MAR-".substr($data['end_year'],2,2));

                $sheet->getStyle("K$numrow:M$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("K$numrow:M$numrow");
                $sheet->setCellValue("K$numrow", "APR-".substr($data['end_year'],2,2));

                $sheet->getStyle("N$numrow:P$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("N$numrow:P$numrow");
                $sheet->setCellValue("N$numrow", "MAY-".substr($data['end_year'],2,2));

                $sheet->getStyle("Q$numrow:S$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("Q$numrow:S$numrow");
                $sheet->setCellValue("Q$numrow", "JUN-".substr($data['end_year'],2,2));

                $sheet->getStyle("T$numrow:V$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("T$numrow:V$numrow");
                $sheet->setCellValue("T$numrow", "JUL-".substr($data['end_year'],2,2));

                $sheet->getStyle("W$numrow:Y$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("W$numrow:Y$numrow");
                $sheet->setCellValue("W$numrow", "AGS-".substr($data['end_year'],2,2));

                $sheet->getStyle("Z$numrow:AB$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("Z$numrow:AB$numrow");
                $sheet->setCellValue("Z$numrow", "SEP-".substr($data['end_year'],2,2));

                $sheet->getStyle("AC$numrow:AE$numrow");
                $sheet->mergeCells("AC$numrow:AE$numrow");
                $sheet->setCellValue("AC$numrow", "OKT-".substr($data['end_year'],2,2));

                $sheet->getStyle("AF$numrow:AH$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("AF$numrow:AH$numrow");
                $sheet->setCellValue("AF$numrow", "NOV-".substr($data['end_year'],2,2));

                $sheet->getStyle("AI$numrow:AK$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("AI$numrow:AK$numrow");
                $sheet->setCellValue("AI$numrow", "DES-".substr($data['end_year'],2,2));

                $sheet->getStyle("AL$numrow:AL".$numrow+1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("AL$numrow:AL".$numrow+1);
                $sheet->setCellValue("AL$numrow", "TOTAL");

                $numrow++;

                $sheet->setCellValue('B' . $numrow, 'BARU' );
                $sheet->setCellValue('C' . $numrow, 'LAMA' );
                $sheet->setCellValue('D' . $numrow, 'TOTAL' );
                $sheet->setCellValue('E' . $numrow, 'BARU' );
                $sheet->setCellValue('F' . $numrow, 'LAMA' );
                $sheet->setCellValue('G' . $numrow, 'TOTAL' );
                $sheet->setCellValue('H' . $numrow, 'BARU' );
                $sheet->setCellValue('I' . $numrow, 'LAMA' );
                $sheet->setCellValue('J' . $numrow, 'TOTAL' );
                $sheet->setCellValue('K' . $numrow, 'BARU' );
                $sheet->setCellValue('L' . $numrow, 'LAMA' );
                $sheet->setCellValue('M' . $numrow, 'TOTAL' );
                $sheet->setCellValue('N' . $numrow, 'BARU' );
                $sheet->setCellValue('O' . $numrow, 'LAMA' );
                $sheet->setCellValue('P' . $numrow, 'TOTAL' );
                $sheet->setCellValue('Q' . $numrow, 'BARU' );
                $sheet->setCellValue('R' . $numrow, 'LAMA' );
                $sheet->setCellValue('S' . $numrow, 'TOTAL' );
                $sheet->setCellValue('T' . $numrow, 'BARU' );
                $sheet->setCellValue('U' . $numrow, 'LAMA' );
                $sheet->setCellValue('V' . $numrow, 'TOTAL' );
                $sheet->setCellValue('W' . $numrow, 'BARU' );
                $sheet->setCellValue('X' . $numrow, 'LAMA' );
                $sheet->setCellValue('Y' . $numrow, 'TOTAL' );
                $sheet->setCellValue('Z' . $numrow, 'BARU' );
                $sheet->setCellValue('AA' . $numrow, 'LAMA' );
                $sheet->setCellValue('AB' . $numrow, 'TOTAL' );
                $sheet->setCellValue('AC' . $numrow, 'BARU' );
                $sheet->setCellValue('AD' . $numrow, 'LAMA' );
                $sheet->setCellValue('AE' . $numrow, 'TOTAL' );
                $sheet->setCellValue('AF' . $numrow, 'BARU' );
                $sheet->setCellValue('AG' . $numrow, 'LAMA' );
                $sheet->setCellValue('AH' . $numrow, 'TOTAL' );
                $sheet->setCellValue('AI' . $numrow, 'BARU' );
                $sheet->setCellValue('AJ' . $numrow, 'LAMA' );
                $sheet->setCellValue('AK' . $numrow, 'TOTAL' );

                $numrow++;

                $sheet->setCellValue('A' . $numrow, 'TOTAL');
                $sheet->setCellValue('B' . $numrow, $value['jan_baru'] );
                $sheet->setCellValue('C' . $numrow, $value['jan_lama'] );
                $sheet->setCellValue('D' . $numrow, $value['jan_total'] );
                $sheet->setCellValue('E' . $numrow, $value['feb_baru'] );
                $sheet->setCellValue('F' . $numrow, $value['feb_lama'] );
                $sheet->setCellValue('G' . $numrow, $value['feb_total'] );
                $sheet->setCellValue('H' . $numrow, $value['mar_baru'] );
                $sheet->setCellValue('I' . $numrow, $value['mar_lama'] );
                $sheet->setCellValue('J' . $numrow, $value['mar_total'] );
                $sheet->setCellValue('K' . $numrow, $value['apr_baru'] );
                $sheet->setCellValue('L' . $numrow, $value['apr_lama'] );
                $sheet->setCellValue('M' . $numrow, $value['apr_total'] );
                $sheet->setCellValue('N' . $numrow, $value['may_baru'] );
                $sheet->setCellValue('O' . $numrow, $value['may_lama'] );
                $sheet->setCellValue('P' . $numrow, $value['may_total'] );
                $sheet->setCellValue('Q' . $numrow, $value['jun_baru'] );
                $sheet->setCellValue('R' . $numrow, $value['jun_lama'] );
                $sheet->setCellValue('S' . $numrow, $value['jun_total'] );
                $sheet->setCellValue('T' . $numrow, $value['jul_baru'] );
                $sheet->setCellValue('U' . $numrow, $value['jul_lama'] );
                $sheet->setCellValue('V' . $numrow, $value['jul_total'] );
                $sheet->setCellValue('W' . $numrow, $value['ags_baru'] );
                $sheet->setCellValue('X' . $numrow, $value['ags_lama'] );
                $sheet->setCellValue('Y' . $numrow, $value['ags_total'] );
                $sheet->setCellValue('Z' . $numrow, $value['sep_baru'] );
                $sheet->setCellValue('AA' . $numrow, $value['sep_lama'] );
                $sheet->setCellValue('AB' . $numrow, $value['sep_total'] );
                $sheet->setCellValue('AC' . $numrow, $value['oct_baru'] );
                $sheet->setCellValue('AD' . $numrow, $value['oct_lama'] );
                $sheet->setCellValue('AE' . $numrow, $value['oct_total'] );
                $sheet->setCellValue('AF' . $numrow, $value['nov_baru'] );
                $sheet->setCellValue('AG' . $numrow, $value['nov_lama'] );
                $sheet->setCellValue('AH' . $numrow, $value['nov_total'] );
                $sheet->setCellValue('AI' . $numrow, $value['des_baru'] );
                $sheet->setCellValue('AJ' . $numrow, $value['des_lama'] );
                $sheet->setCellValue('AK' . $numrow, $value['des_total'] );
                $sheet->setCellValue('AL' . $numrow,  ($value['jan_total'] + $value['feb_total'] + $value['mar_total'] + $value['apr_total'] + $value['may_total']
                + $value['jun_total'] + $value['jul_total'] + $value['ags_total'] + $value['sep_total'] + $value['oct_total']
                + $value['nov_total'] + $value['des_total']) );
                $numrow++;
            }
        }
        $numrow++;
        $sheet->setCellValue("A$numrow", "Order Radiologi Tahun ".$data['start_year']." - " .$data['end_year']);
        $numrow++;


        $sheet->setCellValue("A$numrow", "");
        $sheet->setCellValue("B$numrow", "JAN");
        $sheet->setCellValue("C$numrow", "FEB");
        $sheet->setCellValue("D$numrow", "MAR");
        $sheet->setCellValue("E$numrow", "APR");
        $sheet->setCellValue("F$numrow", "MEI");
        $sheet->setCellValue("G$numrow", "JUN");
        $sheet->setCellValue("H$numrow", "JUL");
        $sheet->setCellValue("I$numrow", "AGS");
        $sheet->setCellValue("J$numrow", "SEP");
        $sheet->setCellValue("K$numrow", "OCT");
        $sheet->setCellValue("L$numrow", "NOV");
        $sheet->setCellValue("M$numrow", "DES");
        $sheet->setCellValue("N$numrow", "TOTAL");
       
        $jan = $feb = $mar = $apr = $may = $jun = $jul = $ags = $sep = $oct = $nov = $des = $total =  0;
        
        foreach ($data['total_orders'] as $key => $value) {
            $sheet->setCellValue('A' . $numrow, $value['tahun']);
            $sheet->setCellValue('B' . $numrow, $value['jan']);
            $sheet->setCellValue('C' . $numrow, $value['feb']);
            $sheet->setCellValue('D' . $numrow, $value['mar']);
            $sheet->setCellValue('E' . $numrow, $value['apr']);
            $sheet->setCellValue('F' . $numrow, $value['may']);
            $sheet->setCellValue('G' . $numrow, $value['jun']);
            $sheet->setCellValue('H' . $numrow, $value['jul']);
            $sheet->setCellValue('I' . $numrow, $value['ags']);
            $sheet->setCellValue('J' . $numrow, $value['sep']);
            $sheet->setCellValue('K' . $numrow, $value['oct']);
            $sheet->setCellValue('L' . $numrow, $value['nov']);
            $sheet->setCellValue('M' . $numrow, $value['des']);
            $sheet->setCellValue('N' . $numrow, $value['total_month']);
            $numrow++;
            $jan += $value['jan']; $feb += $value['feb']; $mar += $value['mar']; $apr += $value['apr']; $may += $value['may']; $jun += $value['jun']; $jul += $value['jul']; $ags += $value['ags']; $sep += $value['sep']; $oct += $value['oct']; $nov += $value['nov']; $des += $value['des']; $total += $value['total_month'];
        }

        if (!empty($data['total_orders'])){
            if ($data['total_orders'][count($data['total_orders']) - 1]['tahun'] == $data['end_year']) {
                $numrow++;
                $value = $data['total_orders'][count($data['total_orders']) - 1];
                $sheet->setCellValue("A$numrow", "");
                $sheet->setCellValue("B$numrow", "JAN");
                $sheet->setCellValue("C$numrow", "FEB");
                $sheet->setCellValue("D$numrow", "MAR");
                $sheet->setCellValue("E$numrow", "APR");
                $sheet->setCellValue("F$numrow", "MEI");
                $sheet->setCellValue("G$numrow", "JUN");
                $sheet->setCellValue("H$numrow", "JUL");
                $sheet->setCellValue("I$numrow", "AGS");
                $sheet->setCellValue("J$numrow", "SEP");
                $sheet->setCellValue("K$numrow", "OCT");
                $sheet->setCellValue("L$numrow", "NOV");
                $sheet->setCellValue("M$numrow", "DES");
                $sheet->setCellValue("N$numrow", "TOTAL");
                $numrow++;
                $sheet->setCellValue('A' . $numrow, "TOTAL");
                $sheet->setCellValue('B' . $numrow, $value['jan']);
                $sheet->setCellValue('C' . $numrow, $value['feb']);
                $sheet->setCellValue('D' . $numrow, $value['mar']);
                $sheet->setCellValue('E' . $numrow, $value['apr']);
                $sheet->setCellValue('F' . $numrow, $value['may']);
                $sheet->setCellValue('G' . $numrow, $value['jun']);
                $sheet->setCellValue('H' . $numrow, $value['jul']);
                $sheet->setCellValue('I' . $numrow, $value['ags']);
                $sheet->setCellValue('J' . $numrow, $value['sep']);
                $sheet->setCellValue('K' . $numrow, $value['oct']);
                $sheet->setCellValue('L' . $numrow, $value['nov']);
                $sheet->setCellValue('M' . $numrow, $value['des']);
                $sheet->setCellValue('N' . $numrow, $value['total_month']);
                $numrow++;
            }
            
        }


        $sheet->getStyle("B$numrow:F$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("B$numrow:F$numrow");
        $sheet->setCellValue("B$numrow", "JAN-".substr($data['end_year'],2,2));

        $sheet->getStyle("G$numrow:K$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("G$numrow:K$numrow");
        $sheet->setCellValue("G$numrow", "FEB-".substr($data['end_year'],2,2));

        $sheet->getStyle("L$numrow:P$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("L$numrow:P$numrow");
        $sheet->setCellValue("L$numrow", "MAR-".substr($data['end_year'],2,2));

        $sheet->getStyle("Q$numrow:U$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("Q$numrow:U$numrow");
        $sheet->setCellValue("Q$numrow", "APR-".substr($data['end_year'],2,2));

        $sheet->getStyle("V$numrow:Z$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("V$numrow:Z$numrow");
        $sheet->setCellValue("V$numrow", "MAY-".substr($data['end_year'],2,2));

        $sheet->getStyle("AA$numrow:AE$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("AA$numrow:AE$numrow");
        $sheet->setCellValue("AA$numrow", "JUN-".substr($data['end_year'],2,2));

        $sheet->getStyle("AF$numrow:AJ$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("AF$numrow:AJ$numrow");
        $sheet->setCellValue("AF$numrow", "JUL-".substr($data['end_year'],2,2));

        $sheet->getStyle("AK$numrow:AO$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("AK$numrow:AO$numrow");
        $sheet->setCellValue("AK$numrow", "AGS-".substr($data['end_year'],2,2));

        $sheet->getStyle("AP$numrow:AT$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("AP$numrow:AT$numrow");
        $sheet->setCellValue("AP$numrow", "SEP-".substr($data['end_year'],2,2));

        $sheet->getStyle("AU$numrow:AY$numrow");
        $sheet->mergeCells("AU$numrow:AY$numrow");
        $sheet->setCellValue("AU$numrow", "OKT-".substr($data['end_year'],2,2));

        $sheet->getStyle("AZ$numrow:BD$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("AZ$numrow:BD$numrow");
        $sheet->setCellValue("AZ$numrow", "NOV-".substr($data['end_year'],2,2));

        $sheet->getStyle("BE$numrow:BI$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("BE$numrow:BI$numrow");
        $sheet->setCellValue("BE$numrow", "DES-".substr($data['end_year'],2,2));

        $sheet->getStyle("BJ$numrow:BJ".$numrow+1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->mergeCells("BJ$numrow:BJ".$numrow+1);
        $sheet->setCellValue("BJ$numrow", "TOTAL");

        $numrow++;

        $sheet->setCellValue('B' . $numrow, 'USG' );
        $sheet->setCellValue('C' . $numrow, 'USG Kebidanan' );
        $sheet->setCellValue('D' . $numrow, 'CT Scan' );
        $sheet->setCellValue('E' . $numrow, 'Rontgen' );
        $sheet->setCellValue('F' . $numrow, 'Total' );
        $sheet->setCellValue('G' . $numrow, 'USG' );
        $sheet->setCellValue('H' . $numrow, 'USG Kebidanan' );
        $sheet->setCellValue('I' . $numrow, 'CT Scan' );
        $sheet->setCellValue('J' . $numrow, 'Rontgen' );
        $sheet->setCellValue('K' . $numrow, 'Total' );
        $sheet->setCellValue('L' . $numrow, 'USG' );
        $sheet->setCellValue('M' . $numrow, 'USG Kebidanan' );
        $sheet->setCellValue('N' . $numrow, 'CT Scan' );
        $sheet->setCellValue('O' . $numrow, 'Rontgen' );
        $sheet->setCellValue('P' . $numrow, 'Total' );
        $sheet->setCellValue('Q' . $numrow, 'USG' );
        $sheet->setCellValue('R' . $numrow, 'USG Kebidanan' );
        $sheet->setCellValue('S' . $numrow, 'CT Scan' );
        $sheet->setCellValue('T' . $numrow, 'Rontgen' );
        $sheet->setCellValue('U' . $numrow, 'Total' );
        $sheet->setCellValue('V' . $numrow, 'USG' );
        $sheet->setCellValue('W' . $numrow, 'USG Kebidanan' );
        $sheet->setCellValue('X' . $numrow, 'CT Scan' );
        $sheet->setCellValue('Y' . $numrow, 'Rontgen' );
        $sheet->setCellValue('Z' . $numrow, 'Total' );
        $sheet->setCellValue('AA' . $numrow, 'USG' );
        $sheet->setCellValue('AB' . $numrow, 'USG Kebidanan' );
        $sheet->setCellValue('AC' . $numrow, 'CT Scan' );
        $sheet->setCellValue('AD' . $numrow, 'Rontgen' );
        $sheet->setCellValue('AE' . $numrow, 'Total' );
        $sheet->setCellValue('AF' . $numrow, 'USG' );
        $sheet->setCellValue('AG' . $numrow, 'USG Kebidanan' );
        $sheet->setCellValue('AH' . $numrow, 'CT Scan' );
        $sheet->setCellValue('AI' . $numrow, 'Rontgen' );
        $sheet->setCellValue('AJ' . $numrow, 'Total' );
        $sheet->setCellValue('AK' . $numrow, 'USG' );
        $sheet->setCellValue('AL' . $numrow, 'USG Kebidanan' );
        $sheet->setCellValue('AM' . $numrow, 'CT Scan' );
        $sheet->setCellValue('AN' . $numrow, 'Rontgen' );
        $sheet->setCellValue('AO' . $numrow, 'Total' );
        $sheet->setCellValue('AP' . $numrow, 'USG' );
        $sheet->setCellValue('AQ' . $numrow, 'USG Kebidanan' );
        $sheet->setCellValue('AR' . $numrow, 'CT Scan' );
        $sheet->setCellValue('AS' . $numrow, 'Rontgen' );
        $sheet->setCellValue('AT' . $numrow, 'Total' );
        $sheet->setCellValue('AU' . $numrow, 'USG' );
        $sheet->setCellValue('AV' . $numrow, 'USG Kebidanan' );
        $sheet->setCellValue('AW' . $numrow, 'CT Scan' );
        $sheet->setCellValue('AX' . $numrow, 'Rontgen' );
        $sheet->setCellValue('AY' . $numrow, 'Total' );
        $sheet->setCellValue('AZ' . $numrow, 'USG' );
        $sheet->setCellValue('BA' . $numrow, 'USG Kebidanan' );
        $sheet->setCellValue('BB' . $numrow, 'CT Scan' );
        $sheet->setCellValue('BC' . $numrow, 'Rontgen' );
        $sheet->setCellValue('BD' . $numrow, 'Total' );
        $sheet->setCellValue('BE' . $numrow, 'USG' );
        $sheet->setCellValue('BF' . $numrow, 'USG Kebidanan' );
        $sheet->setCellValue('BG' . $numrow, 'CT Scan' );
        $sheet->setCellValue('BH' . $numrow, 'Rontgen' );
        $sheet->setCellValue('BI' . $numrow, 'Total' );
        
        

        $numrow++;

        $jan_usg = $feb_usg = $mar_usg = $apr_usg = $may_usg = $jun_usg = $jul_usg = $ags_usg = $sep_usg = $oct_usg = $nov_usg = $des_usg = $total_usg =  0;
        $jan_usg_kebidanan = $feb_usg_kebidanan = $mar_usg_kebidanan = $apr_usg_kebidanan = $may_usg_kebidanan = $jun_usg_kebidanan = $jul_usg_kebidanan = $ags_usg_kebidanan = $sep_usg_kebidanan = $oct_usg_kebidanan = $nov_usg_kebidanan = $des_usg_kebidanan = $total_baru =  0;
        $jan_ct_scan = $feb_ct_scan = $mar_ct_scan = $apr_ct_scan = $may_ct_scan = $jun_ct_scan = $jul_ct_scan = $ags_ct_scan = $sep_ct_scan = $oct_ct_scan = $nov_ct_scan = $des_ct_scan = $total_ct_scan =  0;
        $jan_rontgen = $feb_rontgen = $mar_rontgen = $apr_rontgen = $may_rontgen = $jun_rontgen = $jul_rontgen = $ags_rontgen = $sep_rontgen = $oct_rontgen = $nov_rontgen = $des_rontgen = $total_rontgen =  0;
        $jan_total = $feb_total = $mar_total = $apr_total = $may_total = $jun_total = $jul_total = $ags_total = $sep_total = $oct_total = $nov_total = $des_total = $total =  0;

        foreach ($data['orders'] as $key => $value) {
            $sheet->setCellValue('A' . $numrow, $value['tahun'] );
            $sheet->setCellValue('B' . $numrow, $value['jan_usg'] );
            $sheet->setCellValue('C' . $numrow, $value['jan_usg_kebidanan'] );
            $sheet->setCellValue('D' . $numrow, $value['jan_ct_scan'] );
            $sheet->setCellValue('E' . $numrow, $value['jan_rontgen'] );
            $sheet->setCellValue('F' . $numrow, $value['jan_total'] );
            $sheet->setCellValue('G' . $numrow, $value['feb_usg'] );
            $sheet->setCellValue('H' . $numrow, $value['feb_usg_kebidanan'] );
            $sheet->setCellValue('I' . $numrow, $value['feb_ct_scan'] );
            $sheet->setCellValue('J' . $numrow, $value['feb_rontgen'] );
            $sheet->setCellValue('K' . $numrow, $value['feb_total'] );
            $sheet->setCellValue('L' . $numrow, $value['mar_usg'] );
            $sheet->setCellValue('M' . $numrow, $value['mar_usg_kebidanan'] );
            $sheet->setCellValue('N' . $numrow, $value['mar_ct_scan'] );
            $sheet->setCellValue('O' . $numrow, $value['mar_rontgen'] );
            $sheet->setCellValue('P' . $numrow, $value['mar_total'] );
            $sheet->setCellValue('Q' . $numrow, $value['apr_usg'] );
            $sheet->setCellValue('R' . $numrow, $value['apr_usg_kebidanan'] );
            $sheet->setCellValue('S' . $numrow, $value['apr_ct_scan'] );
            $sheet->setCellValue('T' . $numrow, $value['apr_rontgen'] );
            $sheet->setCellValue('U' . $numrow, $value['apr_total'] );
            $sheet->setCellValue('V' . $numrow, $value['may_usg'] );
            $sheet->setCellValue('W' . $numrow, $value['may_usg_kebidanan'] );
            $sheet->setCellValue('X' . $numrow, $value['may_ct_scan'] );
            $sheet->setCellValue('Y' . $numrow, $value['may_rontgen'] );
            $sheet->setCellValue('Z' . $numrow, $value['may_total'] );
            $sheet->setCellValue('AA' . $numrow, $value['jun_usg'] );
            $sheet->setCellValue('AB' . $numrow, $value['jun_usg_kebidanan'] );
            $sheet->setCellValue('AC' . $numrow, $value['jun_ct_scan'] );
            $sheet->setCellValue('AD' . $numrow, $value['jun_rontgen'] );
            $sheet->setCellValue('AE' . $numrow, $value['jun_total'] );
            $sheet->setCellValue('AF' . $numrow, $value['jul_usg'] );
            $sheet->setCellValue('AG' . $numrow, $value['jul_usg_kebidanan'] );
            $sheet->setCellValue('AH' . $numrow, $value['jul_ct_scan'] );
            $sheet->setCellValue('AI' . $numrow, $value['jul_rontgen'] );
            $sheet->setCellValue('AJ' . $numrow, $value['jul_total'] );
            $sheet->setCellValue('AK' . $numrow, $value['ags_usg'] );
            $sheet->setCellValue('AL' . $numrow, $value['ags_usg_kebidanan'] );
            $sheet->setCellValue('AM' . $numrow, $value['ags_ct_scan'] );
            $sheet->setCellValue('AN' . $numrow, $value['ags_rontgen'] );
            $sheet->setCellValue('AO' . $numrow, $value['ags_total'] );
            $sheet->setCellValue('AP' . $numrow, $value['sep_usg'] );
            $sheet->setCellValue('AQ' . $numrow, $value['sep_usg_kebidanan'] );
            $sheet->setCellValue('AR' . $numrow, $value['sep_ct_scan'] );
            $sheet->setCellValue('AS' . $numrow, $value['sep_rontgen'] );
            $sheet->setCellValue('AT' . $numrow, $value['sep_total'] );
            $sheet->setCellValue('AU' . $numrow, $value['oct_usg'] );
            $sheet->setCellValue('AV' . $numrow, $value['oct_usg_kebidanan'] );
            $sheet->setCellValue('AW' . $numrow, $value['oct_ct_scan'] );
            $sheet->setCellValue('AX' . $numrow, $value['oct_rontgen'] );
            $sheet->setCellValue('AY' . $numrow, $value['oct_total'] );
            $sheet->setCellValue('AZ' . $numrow, $value['nov_usg'] );
            $sheet->setCellValue('BA' . $numrow, $value['nov_usg_kebidanan'] );
            $sheet->setCellValue('BB' . $numrow, $value['nov_ct_scan'] );
            $sheet->setCellValue('BC' . $numrow, $value['nov_rontgen'] );
            $sheet->setCellValue('BD' . $numrow, $value['nov_total'] );
            $sheet->setCellValue('BE' . $numrow, $value['des_usg'] );
            $sheet->setCellValue('BF' . $numrow, $value['des_usg_kebidanan'] );
            $sheet->setCellValue('BG' . $numrow, $value['des_ct_scan'] );
            $sheet->setCellValue('BH' . $numrow, $value['des_rontgen'] );
            $sheet->setCellValue('BI' . $numrow, $value['des_total'] );
            $sheet->setCellValue('BJ' . $numrow,  ($value['jan_total'] + $value['feb_total'] + $value['mar_total'] + $value['apr_total'] + $value['may_total']
            + $value['jun_total'] + $value['jul_total'] + $value['ags_total'] + $value['sep_total'] + $value['oct_total']
            + $value['nov_total'] + $value['des_total']) );
            $numrow++;
            $jan_usg += $value['jan_usg']; $feb_usg += $value['feb_usg']; $mar_usg += $value['mar_usg']; $apr_usg += $value['apr_usg']; $may_usg += $value['may_usg']; $jun_usg += $value['jun_usg']; $jul_usg += $value['jul_usg']; $ags_usg += $value['ags_usg']; $sep_usg += $value['sep_usg']; $oct_usg += $value['oct_usg']; $nov_usg += $value['nov_usg']; $des_usg += $value['des_usg'];  
                  $jan_usg_kebidanan += $value['jan_usg_kebidanan']; $feb_usg_kebidanan += $value['feb_usg_kebidanan']; $mar_usg_kebidanan += $value['mar_usg_kebidanan']; $apr_usg_kebidanan += $value['apr_usg_kebidanan']; $may_usg_kebidanan += $value['may_usg_kebidanan']; $jun_usg_kebidanan += $value['jun_usg_kebidanan']; $jul_usg_kebidanan += $value['jul_usg_kebidanan']; $ags_usg_kebidanan += $value['ags_usg_kebidanan']; $sep_usg_kebidanan += $value['sep_usg_kebidanan']; $oct_usg_kebidanan += $value['oct_usg_kebidanan']; $nov_usg_kebidanan += $value['nov_usg_kebidanan']; $des_usg_kebidanan += $value['des_usg_kebidanan']; 
                  $jan_ct_scan += $value['jan_ct_scan']; $feb_ct_scan += $value['feb_ct_scan']; $mar_ct_scan += $value['mar_ct_scan']; $apr_ct_scan += $value['apr_ct_scan']; $may_ct_scan += $value['may_ct_scan']; $jun_ct_scan += $value['jun_ct_scan']; $jul_ct_scan += $value['jul_ct_scan']; $ags_ct_scan += $value['ags_ct_scan']; $sep_ct_scan += $value['sep_ct_scan']; $oct_ct_scan += $value['oct_ct_scan']; $nov_ct_scan += $value['nov_ct_scan']; $des_ct_scan += $value['des_ct_scan']; ; 
                  $jan_rontgen += $value['jan_rontgen']; $feb_rontgen += $value['feb_rontgen']; $mar_rontgen += $value['mar_rontgen']; $apr_rontgen += $value['apr_rontgen']; $may_rontgen += $value['may_rontgen']; $jun_rontgen += $value['jun_rontgen']; $jul_rontgen += $value['jul_rontgen']; $ags_rontgen += $value['ags_rontgen']; $sep_rontgen += $value['sep_rontgen']; $oct_rontgen += $value['oct_rontgen']; $nov_rontgen += $value['nov_rontgen']; $des_rontgen += $value['des_rontgen']; ;  
                  $jan_total += $value['jan_total']; $feb_total += $value['feb_total']; $mar_total += $value['mar_total']; $apr_total += $value['apr_total']; $may_total += $value['may_total']; $jun_total += $value['jun_total']; $jul_total += $value['jul_total']; $ags_total += $value['ags_total']; $sep_total += $value['sep_total']; $oct_total += $value['oct_total']; $nov_total += $value['nov_total']; $des_total += $value['des_total']; ; 
        }

        $sheet->setCellValue('A' . $numrow, 'TOTAL');
        $sheet->setCellValue('C' . $numrow, $jan_usg_kebidanan );
        $sheet->setCellValue('D' . $numrow, $jan_ct_scan );
        $sheet->setCellValue('E' . $numrow, $jan_rontgen );
        $sheet->setCellValue('F' . $numrow, $jan_total );
        $sheet->setCellValue('G' . $numrow, $feb_usg );
        $sheet->setCellValue('H' . $numrow, $feb_usg_kebidanan );
        $sheet->setCellValue('I' . $numrow, $feb_ct_scan );
        $sheet->setCellValue('J' . $numrow, $feb_rontgen );
        $sheet->setCellValue('K' . $numrow, $feb_total );
        $sheet->setCellValue('L' . $numrow, $mar_usg );
        $sheet->setCellValue('M' . $numrow, $mar_usg_kebidanan );
        $sheet->setCellValue('N' . $numrow, $mar_ct_scan );
        $sheet->setCellValue('O' . $numrow, $mar_rontgen );
        $sheet->setCellValue('P' . $numrow, $mar_total );
        $sheet->setCellValue('Q' . $numrow, $apr_usg );
        $sheet->setCellValue('R' . $numrow, $apr_usg_kebidanan );
        $sheet->setCellValue('S' . $numrow, $apr_ct_scan );
        $sheet->setCellValue('T' . $numrow, $apr_rontgen );
        $sheet->setCellValue('U' . $numrow, $apr_total );
        $sheet->setCellValue('V' . $numrow, $may_usg );
        $sheet->setCellValue('W' . $numrow, $may_usg_kebidanan );
        $sheet->setCellValue('X' . $numrow, $may_ct_scan );
        $sheet->setCellValue('Y' . $numrow, $may_rontgen );
        $sheet->setCellValue('Z' . $numrow, $may_total );
        $sheet->setCellValue('AA' . $numrow, $jun_usg );
        $sheet->setCellValue('AB' . $numrow, $jun_usg_kebidanan );
        $sheet->setCellValue('AC' . $numrow, $jun_ct_scan );
        $sheet->setCellValue('AD' . $numrow, $jun_rontgen );
        $sheet->setCellValue('AE' . $numrow, $jun_total );
        $sheet->setCellValue('AF' . $numrow, $jul_usg );
        $sheet->setCellValue('AG' . $numrow, $jul_usg_kebidanan );
        $sheet->setCellValue('AH' . $numrow, $jul_ct_scan );
        $sheet->setCellValue('AI' . $numrow, $jul_rontgen );
        $sheet->setCellValue('AJ' . $numrow, $jul_total );
        $sheet->setCellValue('AK' . $numrow, $ags_usg );
        $sheet->setCellValue('AL' . $numrow, $ags_usg_kebidanan );
        $sheet->setCellValue('AM' . $numrow, $ags_ct_scan );
        $sheet->setCellValue('AN' . $numrow, $ags_rontgen );
        $sheet->setCellValue('AO' . $numrow, $ags_total );
        $sheet->setCellValue('AP' . $numrow, $sep_usg );
        $sheet->setCellValue('AQ' . $numrow, $sep_usg_kebidanan );
        $sheet->setCellValue('AR' . $numrow, $sep_ct_scan );
        $sheet->setCellValue('AS' . $numrow, $sep_rontgen );
        $sheet->setCellValue('AT' . $numrow, $sep_total );
        $sheet->setCellValue('AU' . $numrow, $oct_usg );
        $sheet->setCellValue('AV' . $numrow, $oct_usg_kebidanan );
        $sheet->setCellValue('AW' . $numrow, $oct_ct_scan );
        $sheet->setCellValue('AX' . $numrow, $oct_rontgen );
        $sheet->setCellValue('AY' . $numrow, $oct_total );
        $sheet->setCellValue('AZ' . $numrow, $nov_usg );
        $sheet->setCellValue('BA' . $numrow, $nov_usg_kebidanan );
        $sheet->setCellValue('BB' . $numrow, $nov_ct_scan );
        $sheet->setCellValue('BC' . $numrow, $nov_rontgen );
        $sheet->setCellValue('BD' . $numrow, $nov_total );
        $sheet->setCellValue('BE' . $numrow, $des_usg );
        $sheet->setCellValue('BF' . $numrow, $des_usg_kebidanan );
        $sheet->setCellValue('BG' . $numrow, $des_ct_scan );
        $sheet->setCellValue('BH' . $numrow, $des_rontgen );
        $sheet->setCellValue('BI' . $numrow, $des_total );
        $sheet->setCellValue('BJ' . $numrow,  ($jan_total + $feb_total + $mar_total + $apr_total + $may_total
        + $jun_total + $jul_total + $ags_total + $sep_total + $oct_total
        + $nov_total + $des_total) );
        $numrow++;

        if (!empty($data['orders'])){
            if ($data['orders'][count($data['orders']) - 1]['tahun'] == $data['end_year']) {
                $numrow++;
                $sheet->getStyle("B$numrow:F$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("B$numrow:F$numrow");
                $sheet->setCellValue("B$numrow", "JAN-".substr($data['end_year'],2,2));
        
                $sheet->getStyle("G$numrow:K$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("G$numrow:K$numrow");
                $sheet->setCellValue("G$numrow", "FEB-".substr($data['end_year'],2,2));
        
                $sheet->getStyle("L$numrow:P$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("L$numrow:P$numrow");
                $sheet->setCellValue("L$numrow", "MAR-".substr($data['end_year'],2,2));
        
                $sheet->getStyle("Q$numrow:U$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("Q$numrow:U$numrow");
                $sheet->setCellValue("Q$numrow", "APR-".substr($data['end_year'],2,2));
        
                $sheet->getStyle("V$numrow:Z$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("V$numrow:Z$numrow");
                $sheet->setCellValue("V$numrow", "MAY-".substr($data['end_year'],2,2));
        
                $sheet->getStyle("AA$numrow:AE$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("AA$numrow:AE$numrow");
                $sheet->setCellValue("AA$numrow", "JUN-".substr($data['end_year'],2,2));
        
                $sheet->getStyle("AF$numrow:AJ$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("AF$numrow:AJ$numrow");
                $sheet->setCellValue("AF$numrow", "JUL-".substr($data['end_year'],2,2));
        
                $sheet->getStyle("AK$numrow:AO$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("AK$numrow:AO$numrow");
                $sheet->setCellValue("AK$numrow", "AGS-".substr($data['end_year'],2,2));
        
                $sheet->getStyle("AP$numrow:AT$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("AP$numrow:AT$numrow");
                $sheet->setCellValue("AP$numrow", "SEP-".substr($data['end_year'],2,2));
        
                $sheet->getStyle("AU$numrow:AY$numrow");
                $sheet->mergeCells("AU$numrow:AY$numrow");
                $sheet->setCellValue("AU$numrow", "OKT-".substr($data['end_year'],2,2));
        
                $sheet->getStyle("AZ$numrow:BD$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("AZ$numrow:BD$numrow");
                $sheet->setCellValue("AZ$numrow", "NOV-".substr($data['end_year'],2,2));
        
                $sheet->getStyle("BE$numrow:BI$numrow")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("BE$numrow:BI$numrow");
                $sheet->setCellValue("BE$numrow", "DES-".substr($data['end_year'],2,2));
        
                $sheet->getStyle("BJ$numrow:BJ".$numrow+1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->mergeCells("BJ$numrow:BJ".$numrow+1);
                $sheet->setCellValue("BJ$numrow", "TOTAL");

                $numrow++;

                $sheet->setCellValue('B' . $numrow, 'USG' );
                $sheet->setCellValue('C' . $numrow, 'USG Kebidanan' );
                $sheet->setCellValue('D' . $numrow, 'CT Scan' );
                $sheet->setCellValue('E' . $numrow, 'Rontgen' );
                $sheet->setCellValue('F' . $numrow, 'Total' );
                $sheet->setCellValue('G' . $numrow, 'USG' );
                $sheet->setCellValue('H' . $numrow, 'USG Kebidanan' );
                $sheet->setCellValue('I' . $numrow, 'CT Scan' );
                $sheet->setCellValue('J' . $numrow, 'Rontgen' );
                $sheet->setCellValue('K' . $numrow, 'Total' );
                $sheet->setCellValue('L' . $numrow, 'USG' );
                $sheet->setCellValue('M' . $numrow, 'USG Kebidanan' );
                $sheet->setCellValue('N' . $numrow, 'CT Scan' );
                $sheet->setCellValue('O' . $numrow, 'Rontgen' );
                $sheet->setCellValue('P' . $numrow, 'Total' );
                $sheet->setCellValue('Q' . $numrow, 'USG' );
                $sheet->setCellValue('R' . $numrow, 'USG Kebidanan' );
                $sheet->setCellValue('S' . $numrow, 'CT Scan' );
                $sheet->setCellValue('T' . $numrow, 'Rontgen' );
                $sheet->setCellValue('U' . $numrow, 'Total' );
                $sheet->setCellValue('V' . $numrow, 'USG' );
                $sheet->setCellValue('W' . $numrow, 'USG Kebidanan' );
                $sheet->setCellValue('X' . $numrow, 'CT Scan' );
                $sheet->setCellValue('Y' . $numrow, 'Rontgen' );
                $sheet->setCellValue('Z' . $numrow, 'Total' );
                $sheet->setCellValue('AA' . $numrow, 'USG' );
                $sheet->setCellValue('AB' . $numrow, 'USG Kebidanan' );
                $sheet->setCellValue('AC' . $numrow, 'CT Scan' );
                $sheet->setCellValue('AD' . $numrow, 'Rontgen' );
                $sheet->setCellValue('AE' . $numrow, 'Total' );
                $sheet->setCellValue('AF' . $numrow, 'USG' );
                $sheet->setCellValue('AG' . $numrow, 'USG Kebidanan' );
                $sheet->setCellValue('AH' . $numrow, 'CT Scan' );
                $sheet->setCellValue('AI' . $numrow, 'Rontgen' );
                $sheet->setCellValue('AJ' . $numrow, 'Total' );
                $sheet->setCellValue('AK' . $numrow, 'USG' );
                $sheet->setCellValue('AL' . $numrow, 'USG Kebidanan' );
                $sheet->setCellValue('AM' . $numrow, 'CT Scan' );
                $sheet->setCellValue('AN' . $numrow, 'Rontgen' );
                $sheet->setCellValue('AO' . $numrow, 'Total' );
                $sheet->setCellValue('AP' . $numrow, 'USG' );
                $sheet->setCellValue('AQ' . $numrow, 'USG Kebidanan' );
                $sheet->setCellValue('AR' . $numrow, 'CT Scan' );
                $sheet->setCellValue('AS' . $numrow, 'Rontgen' );
                $sheet->setCellValue('AT' . $numrow, 'Total' );
                $sheet->setCellValue('AU' . $numrow, 'USG' );
                $sheet->setCellValue('AV' . $numrow, 'USG Kebidanan' );
                $sheet->setCellValue('AW' . $numrow, 'CT Scan' );
                $sheet->setCellValue('AX' . $numrow, 'Rontgen' );
                $sheet->setCellValue('AY' . $numrow, 'Total' );
                $sheet->setCellValue('AZ' . $numrow, 'USG' );
                $sheet->setCellValue('BA' . $numrow, 'USG Kebidanan' );
                $sheet->setCellValue('BB' . $numrow, 'CT Scan' );
                $sheet->setCellValue('BC' . $numrow, 'Rontgen' );
                $sheet->setCellValue('BD' . $numrow, 'Total' );
                $sheet->setCellValue('BE' . $numrow, 'USG' );
                $sheet->setCellValue('BF' . $numrow, 'USG Kebidanan' );
                $sheet->setCellValue('BG' . $numrow, 'CT Scan' );
                $sheet->setCellValue('BH' . $numrow, 'Rontgen' );
                $sheet->setCellValue('BI' . $numrow, 'Total' );

                $numrow++;

                $sheet->setCellValue('A' . $numrow, 'TOTAL' );
                $sheet->setCellValue('B' . $numrow, $value['jan_usg'] );
                $sheet->setCellValue('C' . $numrow, $value['jan_usg_kebidanan'] );
                $sheet->setCellValue('D' . $numrow, $value['jan_ct_scan'] );
                $sheet->setCellValue('E' . $numrow, $value['jan_rontgen'] );
                $sheet->setCellValue('F' . $numrow, $value['jan_total'] );
                $sheet->setCellValue('G' . $numrow, $value['feb_usg'] );
                $sheet->setCellValue('H' . $numrow, $value['feb_usg_kebidanan'] );
                $sheet->setCellValue('I' . $numrow, $value['feb_ct_scan'] );
                $sheet->setCellValue('J' . $numrow, $value['feb_rontgen'] );
                $sheet->setCellValue('K' . $numrow, $value['feb_total'] );
                $sheet->setCellValue('L' . $numrow, $value['mar_usg'] );
                $sheet->setCellValue('M' . $numrow, $value['mar_usg_kebidanan'] );
                $sheet->setCellValue('N' . $numrow, $value['mar_ct_scan'] );
                $sheet->setCellValue('O' . $numrow, $value['mar_rontgen'] );
                $sheet->setCellValue('P' . $numrow, $value['mar_total'] );
                $sheet->setCellValue('Q' . $numrow, $value['apr_usg'] );
                $sheet->setCellValue('R' . $numrow, $value['apr_usg_kebidanan'] );
                $sheet->setCellValue('S' . $numrow, $value['apr_ct_scan'] );
                $sheet->setCellValue('T' . $numrow, $value['apr_rontgen'] );
                $sheet->setCellValue('U' . $numrow, $value['apr_total'] );
                $sheet->setCellValue('V' . $numrow, $value['may_usg'] );
                $sheet->setCellValue('W' . $numrow, $value['may_usg_kebidanan'] );
                $sheet->setCellValue('X' . $numrow, $value['may_ct_scan'] );
                $sheet->setCellValue('Y' . $numrow, $value['may_rontgen'] );
                $sheet->setCellValue('Z' . $numrow, $value['may_total'] );
                $sheet->setCellValue('AA' . $numrow, $value['jun_usg'] );
                $sheet->setCellValue('AB' . $numrow, $value['jun_usg_kebidanan'] );
                $sheet->setCellValue('AC' . $numrow, $value['jun_ct_scan'] );
                $sheet->setCellValue('AD' . $numrow, $value['jun_rontgen'] );
                $sheet->setCellValue('AE' . $numrow, $value['jun_total'] );
                $sheet->setCellValue('AF' . $numrow, $value['jul_usg'] );
                $sheet->setCellValue('AG' . $numrow, $value['jul_usg_kebidanan'] );
                $sheet->setCellValue('AH' . $numrow, $value['jul_ct_scan'] );
                $sheet->setCellValue('AI' . $numrow, $value['jul_rontgen'] );
                $sheet->setCellValue('AJ' . $numrow, $value['jul_total'] );
                $sheet->setCellValue('AK' . $numrow, $value['ags_usg'] );
                $sheet->setCellValue('AL' . $numrow, $value['ags_usg_kebidanan'] );
                $sheet->setCellValue('AM' . $numrow, $value['ags_ct_scan'] );
                $sheet->setCellValue('AN' . $numrow, $value['ags_rontgen'] );
                $sheet->setCellValue('AO' . $numrow, $value['ags_total'] );
                $sheet->setCellValue('AP' . $numrow, $value['sep_usg'] );
                $sheet->setCellValue('AQ' . $numrow, $value['sep_usg_kebidanan'] );
                $sheet->setCellValue('AR' . $numrow, $value['sep_ct_scan'] );
                $sheet->setCellValue('AS' . $numrow, $value['sep_rontgen'] );
                $sheet->setCellValue('AT' . $numrow, $value['sep_total'] );
                $sheet->setCellValue('AU' . $numrow, $value['oct_usg'] );
                $sheet->setCellValue('AV' . $numrow, $value['oct_usg_kebidanan'] );
                $sheet->setCellValue('AW' . $numrow, $value['oct_ct_scan'] );
                $sheet->setCellValue('AX' . $numrow, $value['oct_rontgen'] );
                $sheet->setCellValue('AY' . $numrow, $value['oct_total'] );
                $sheet->setCellValue('AZ' . $numrow, $value['nov_usg'] );
                $sheet->setCellValue('BA' . $numrow, $value['nov_usg_kebidanan'] );
                $sheet->setCellValue('BB' . $numrow, $value['nov_ct_scan'] );
                $sheet->setCellValue('BC' . $numrow, $value['nov_rontgen'] );
                $sheet->setCellValue('BD' . $numrow, $value['nov_total'] );
                $sheet->setCellValue('BE' . $numrow, $value['des_usg'] );
                $sheet->setCellValue('BF' . $numrow, $value['des_usg_kebidanan'] );
                $sheet->setCellValue('BG' . $numrow, $value['des_ct_scan'] );
                $sheet->setCellValue('BH' . $numrow, $value['des_rontgen'] );
                $sheet->setCellValue('BI' . $numrow, $value['des_total'] );
                $sheet->setCellValue('BJ' . $numrow,  ($value['jan_total'] + $value['feb_total'] + $value['mar_total'] + $value['apr_total'] + $value['may_total']
                + $value['jun_total'] + $value['jul_total'] + $value['ags_total'] + $value['sep_total'] + $value['oct_total']
                + $value['nov_total'] + $value['des_total']) );
                $numrow++;
            }
        }

        $sheet->getDefaultRowDimension()->setRowHeight(-1);
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->setTitle('Jurnal');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Jurnal.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }

    public function get_tables_data()
    {
        $filter_year = (!empty($this->input->get('year'))) ? $this->input->get('year') : date('Y');
        $type = (!empty($this->input->get('type'))) ? $this->input->get('type') : 'total_kunj';

        $list = $this->m_stats_kunj_rad->get_tables_data([
            'filter_year' => $filter_year,
            'type' => $type
        ]);
        
       response([
        "data" => $list,
        "status" => 200,
        "message" => null
       ]);
    }

    public function get_charts_data()
    {
        $filter_year = (!empty($this->input->get('year'))) ? $this->input->get('year') : date('Y');
        $type = (!empty($this->input->get('type'))) ? $this->input->get('type') : 'total_kunj';
        $categories = [];
        $data = [];
        foreach ($this->months as $k => $val):
            $categories[] = strtoupper($val);
        endforeach;
        $list = $this->m_stats_kunj_rad->get_charts_data([
            'filter_year' => $filter_year,
            'type' => $type
        ]);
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
        response([
            "categories" => $categories,
            "data" => $data,
            "status" => 200,
            "message" => null
        ]);
    }

}
