<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class C_ref_snomedct extends MY_Controller {
    public function __construct(){
        parent::__construct();

        $this->_class = $this->uri->segments[1];
        $this->_view  = 'web/cp_v99/contents/global_v1/ref_v1/ref_snomedct';
        $this->load->model('cp_v99/global_v1/ref_v1/M_ref_snomedct','m_ref_snomedct');
    
        $this->navbar = [
            'nb3_aktif' => 'CP V94',
            'nb2_aktif' => 'Global',
            'nb1_aktif' => 'Ref',
        ];
    }

    public function index(){
      $data['title'] =  "SNOMED CT Settings";
      $data['url']   =  base_url($this->_class);
      $data['contents'] =  $this->_view.'/index';
      
      $data['js'] = [
          $this->_assets.'web/cp_v99/global_v1/ref_v1/ref_snomedct/js/index.js'
      ];

      $this->load->view('web/cp_v99/layout/master',$data);
    }

    public function add()
    {
        $data['title'] = "Add SNOMED CT Settings";
        $data['contents'] = $this->_view . '/add';
        $data['js'] = [
            $this->_assets . 'web/cp_v99/global_v1/ref_v1/ref_snomedct/js/add.js'
        ];

        $this->load->view('web/cp_v99/layout/master', $data);
    }
    
    public function edit($id_enc = null)
    {
        $id_dec = $this->app_encryption->decrypt_id($id_enc);
        $id_dec = json_decode($id_dec, true);
        $id = $id_dec['id'];

        $data['title'] = "Edit SNOMED CT Settings";
        $data['contents'] = $this->_view . '/edit';
        $data['snomedct_data'] = $this->m_ref_snomedct->get_ref_snomedct($id);
        $data['js'] = [
            $this->_assets . 'web/cp_v99/global_v1/ref_v1/ref_snomedct/js/edit.js',
        ];

        $this->load->view('web/cp_v99/layout/master', $data);
    }

    public function details($id_enc = null)
    {
        $id_dec = $this->app_encryption->decrypt_id($id_enc);
        $id_dec = json_decode($id_dec, true);
        $id = $id_dec['id'];

        $data['contents'] = $this->_view . '/details';
        $data['snomedct_data'] = $this->m_ref_snomedct->get_ref_snomedct($id);
        $data['js'] = [
            $this->_assets . 'web/cp_v99/global_v1/ref_v1/ref_snomedct/js/details.js',
        ];

        $this->load->view('web/cp_v99/layout/master', $data);
    }

    public function get_data()
    {
        $request = $this->input->get();
        $response = [
            "status"		=> 200,
            "message"   	=> null,
            "data"			=> null,
        ];

        try {
            $params = [
                'offset' => $request['start'],
                'limit' => $request['length'],
            ];

            if (isset($request['search']['value'])) {
                $params['search'] = $request['search']['value'] ? $request['search']['value'] : '';
            }

            if (isset($request['order']['0']['column'])) {
                $params['order_column'] = $request['order']['0']['column'] ? $request['order']['0']['column'] : '2';
            }

            if (isset($request['order']['0']['dir'])) {
                $params['order_dir'] = $request['order']['0']['dir'] ? $request['order']['0']['dir'] : 'asc';
            }

            $output = $this->m_ref_snomedct->get_datatables($params);

            $start = $request['start'];
            $draw = $request['draw'];
            $no = $start;
            $data = [];

            foreach ($output["result"] as $item) {
                $no++;
                $row = [];

                $id_arr = [
                    "id" => $item['code']
                ];
                
                $id_enc = $this->app_encryption->encrypt_id(json_encode($id_arr));

                $button = '<a href="' . base_url('/ref_snomedct/details/'.$id_enc).'" class="btn btn-sm btn-primary">Details</a>';
                $button .= '<a href="' . base_url('/ref_snomedct/edit/'.$id_enc).'" class="btn btn-sm btn-success" style="margin-left:5px">Edit</a>';
                $button .= '<button type="button" class="btn btn-sm btn-danger delete" data-id="' . $item['code'] . '" style="margin-left:5px">Hapus</button>';
                $row['action'] = $button;
                $row['no'] = $no;
                $row['code'] = $item['code'];
                $row['tipe_snomedct'] = $item['tipe_snomedct'];
                $row['concept_name'] = $item['concept_name'];
                $row['fully_specified_name_eng'] = $item['fully_specified_name_eng'];
                $row['desc_eng'] = $item['desc_eng'];
                $row['synonyms_eng'] = $item['synonyms_eng'];
                $row['relationships_eng'] = $item['relationships_eng'];
                $row['usage_eng'] = $item['usage_eng'];
                $row['desc_indo'] = $item['desc_indo'];
                $row['fully_specified_name_indo'] = $item['fully_specified_name_indo'];
                $row['synonyms_indo'] = $item['synonyms_indo'];
                $row['relationships_indo'] = $item['relationships_indo'];
                $row['usage_indo'] = $item['usage_indo'];

                $data[] = $row;
            }
            
            $output = [
                "draw" => $draw,
                "recordsTotal" => $output["recordsTotal"],
                "recordsFiltered" => $output["recordsFiltered"],
                "data" => $data,
                "csrf_token_hash" => $this->security->get_csrf_hash()
            ];

            echo json_encode($output);
        } catch (Exception $exception) {
            $response = [
                "status"		=> 500,
                "message"   	=> $exception->getMessage(),
                "data"			=> null,
                "csrf_token_hash" => $this->security->get_csrf_hash()
            ];
            echo json_encode($response);
        }
    }

    public function process_add()
    {
        $request = $this->input->post();
        $response = [
            "status"		=> 200,
            "message"   	=> null,
            "data"			=> null,
            "csrf_token_hash" => $this->security->get_csrf_hash()
        ];

        try {

            $code = isset($request["code"]) ? $request["code"] : "";
            $tipe_snomedct = isset($request["tipe_snomedct"]) ? $request["tipe_snomedct"] : "";
            $concept_name = isset($request["concept_name"]) ? $request["concept_name"] : "";
            $fully_specified_name_eng = isset($request["fully_specified_name_eng"]) ? $request["fully_specified_name_eng"] : "";
            $desc_eng = isset($request["desc_eng"]) ? $request["desc_eng"] : "";
            $synonyms_eng = isset($request["synonyms_eng"]) ? $request["synonyms_eng"] : "";
            $relationships_eng = isset($request["relationships_eng"]) ? $request["relationships_eng"] : "";
            $usage_eng = isset($request["usage_eng"]) ? $request["usage_eng"] : "";
            $desc_indo = isset($request["desc_indo"]) ? $request["desc_indo"] : "";
            $fully_specified_name_indo = isset($request["fully_specified_name_indo"]) ? $request["fully_specified_name_indo"] : "";
            $synonyms_indo = isset($request["synonyms_indo"]) ? $request["synonyms_indo"] : "";
            $relationships_indo = isset($request["relationships_indo"]) ? $request["relationships_indo"] : "";
            $usage_indo = isset($request["usage_indo"]) ? $request["usage_indo"] : "";
           
            if($code == "" || $tipe_snomedct == "" || $concept_name == "" || $fully_specified_name_eng == "" || $desc_eng == "" || $synonyms_eng == "" || $relationships_eng == "" || $usage_eng == "" || $desc_indo == "" || $fully_specified_name_indo == "" || $synonyms_indo == "" || $relationships_indo == "" || $usage_indo == ""){
                $response["status"] = 400;
                $response["message"] = "Please sent all required field";
                $this->set_response($response, 400);
                return;
            }

            $ref_snomedct_data = [
                "code" => $code,
                "tipe_snomedct" => $tipe_snomedct,
                "concept_name" => $concept_name,
                "fully_specified_name_eng" => $fully_specified_name_eng,
                "desc_eng" => $desc_eng,
                "synonyms_eng" => $synonyms_eng,
                "relationships_eng" => $relationships_eng,
                "usage_eng" => $usage_eng,
                "desc_indo" => $desc_indo,
                "fully_specified_name_indo" => $fully_specified_name_indo,
                "synonyms_indo" => $synonyms_indo,
                "relationships_indo" => $relationships_indo,
                "usage_indo" => $usage_indo
            ];

            $this->m_ref_snomedct->insert_ref_snomedct($ref_snomedct_data);
            $response["message"] = "Data berhasil ditambah";
            echo json_encode($response);
        } catch (Exception $exception) {
            $response = [
                "status"		=> 500,
                "message"   	=> $exception->getMessage(),
                "data"			=> null,
                "csrf_token_hash" => $this->security->get_csrf_hash()
            ];
            echo json_encode($response);
        }
    }

    public function process_edit()
    {
        $request = $this->input->post();
        $response = [
            "status"		=> 200,
            "message"   	=> null,
            "data"			=> null,
            "csrf_token_hash" => $this->security->get_csrf_hash()
        ];

        try {

            $ocode = isset($request["ocode"]) ? $request["ocode"] : "";
            $code = isset($request["code"]) ? $request["code"] : "";
            $tipe_snomedct = isset($request["tipe_snomedct"]) ? $request["tipe_snomedct"] : "";
            $concept_name = isset($request["concept_name"]) ? $request["concept_name"] : "";
            $fully_specified_name_eng = isset($request["fully_specified_name_eng"]) ? $request["fully_specified_name_eng"] : "";
            $desc_eng = isset($request["desc_eng"]) ? $request["desc_eng"] : "";
            $synonyms_eng = isset($request["synonyms_eng"]) ? $request["synonyms_eng"] : "";
            $relationships_eng = isset($request["relationships_eng"]) ? $request["relationships_eng"] : "";
            $usage_eng = isset($request["usage_eng"]) ? $request["usage_eng"] : "";
            $desc_indo = isset($request["desc_indo"]) ? $request["desc_indo"] : "";
            $fully_specified_name_indo = isset($request["fully_specified_name_indo"]) ? $request["fully_specified_name_indo"] : "";
            $synonyms_indo = isset($request["synonyms_indo"]) ? $request["synonyms_indo"] : "";
            $relationships_indo = isset($request["relationships_indo"]) ? $request["relationships_indo"] : "";
            $usage_indo = isset($request["usage_indo"]) ? $request["usage_indo"] : "";
           
            if($code == "" || $tipe_snomedct == "" || $concept_name == "" || $fully_specified_name_eng == "" || $desc_eng == "" || $synonyms_eng == "" || $relationships_eng == "" || $usage_eng == "" || $desc_indo == "" || $fully_specified_name_indo == "" || $synonyms_indo == "" || $relationships_indo == "" || $usage_indo == ""){
                $response["status"] = 400;
                $response["message"] = "Please sent all required field";
                echo json_encode($response);
                return;
            }

            $exist_data = $this->m_ref_snomedct->get_ref_snomedct($ocode);
            if(!isset($exist_data)){
                $response["status"] = 404;
                $response["message"] = 'Data tidak ditemukan';
                echo json_encode($response);
                return;
            }

            $ref_snomedct_data = [
                "code" => $code,
                "tipe_snomedct" => $tipe_snomedct,
                "concept_name" => $concept_name,
                "fully_specified_name_eng" => $fully_specified_name_eng,
                "desc_eng" => $desc_eng,
                "synonyms_eng" => $synonyms_eng,
                "relationships_eng" => $relationships_eng,
                "usage_eng" => $usage_eng,
                "desc_indo" => $desc_indo,
                "fully_specified_name_indo" => $fully_specified_name_indo,
                "synonyms_indo" => $synonyms_indo,
                "relationships_indo" => $relationships_indo,
                "usage_indo" => $usage_indo
            ];

            $this->m_ref_snomedct->update_ref_snomedct($ocode, $ref_snomedct_data);
            $response["message"] = "Data berhasil diupdate";
            echo json_encode($response);
        } catch (Exception $exception) {
            $response = [
                "status"		=> 500,
                "message"   	=> $exception->getMessage(),
                "data"			=> null,
                "csrf_token_hash" => $this->security->get_csrf_hash()
            ];
            echo json_encode($response);
        }
    }

    public function process_delete()
    {
        $request = $this->input->post();
        $response = [
            "status"		=> 200,
            "message"   	=> null,
            "data"			=> null,
            "csrf_token_hash" => $this->security->get_csrf_hash()
        ];

        try {
            $id = isset($request['id']) ? $request['id'] : '';

            if ($id == null || $id == "") {
                $response["status"] = 400;
                $response["message"] = "Kode harus dikirim";
                $this->set_response($response, 400);
                return;
            }

            $exist_data = $this->m_ref_snomedct->get_ref_snomedct($id);
            if(!isset($exist_data)){
                $response["status"] = 404;
                $response["message"] = 'Data tidak ditemukan';
                $this->set_response($response, 404);
                return;
            }

            $this->m_ref_snomedct->delete_ref_snomedct($id);
            $response["message"] = "Berhasil hapus data";
            echo json_encode($response);
        } catch (Exception $exception) {
            $response = [
                "status"		=> 500,
                "message"   	=> $exception->getMessage(),
                "data"			=> null,
                "csrf_token_hash" => $this->security->get_csrf_hash()
            ];
            echo json_encode($response);
        }
    }

    public function pdf($params = null)
    {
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

      $data['title'] = "Ref SNOMED CT";
      $data['data'] = $this->m_ref_snomedct->get_all_ref_snomedct();
      $html = $this->load->view($this->_view .'/pdf', $data, true);

      $mpdf->SetDisplayMode('fullpage');
      $mpdf->WriteHTML($html);
      $mpdf->Output($name, 'I');
    }

    public function excel()
    {
        $data = $this->m_ref_snomedct->get_all_ref_snomedct();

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

        $sheet->setCellValue('A1', "No");
        $sheet->setCellValue('B1', "Kode");
        $sheet->setCellValue('C1', "Tipe SNOMED CT");
        $sheet->setCellValue('D1', "Nama Konsep");
        $sheet->setCellValue('E1', "Nama Lengkap (Inggris)");
        $sheet->setCellValue('F1', "Deskripsi (Inggris)");
        $sheet->setCellValue('G1', "Sinonim (Inggris)");
        $sheet->setCellValue('H1', "Relasi (Inggris)");
        $sheet->setCellValue('I1', "Penggunaan (Inggris)");
        $sheet->setCellValue('J1', "Deskripsi (Indonesia)");
        $sheet->setCellValue('K1', "Nama Lengkap (Indonesia)");
        $sheet->setCellValue('L1', "Sinonim (Indonesia)");
        $sheet->setCellValue('M1', "Relasi (Indonesia)");
        $sheet->setCellValue('N1', "Penggunaan (Indonesia)");
        $sheet->getStyle('A1:N1')->applyFromArray($style_col);


        $no = 1;
        $numrow = 2;
        foreach ($data as $key => $value) {
            $sheet->setCellValue('A' . $numrow, $no);
            $sheet->setCellValue('B' . $numrow, $value['code']);
            $sheet->setCellValue('C' . $numrow, $value['tipe_snomedct']);
            $sheet->setCellValue('D' . $numrow, $value['concept_name']);
            $sheet->setCellValue('E' . $numrow, $value['fully_specified_name_eng']);
            $sheet->setCellValue('F' . $numrow, $value['desc_eng']);
            $sheet->setCellValue('G' . $numrow, $value['synonyms_eng']);
            $sheet->setCellValue('H' . $numrow, $value['relationships_eng']);
            $sheet->setCellValue('I' . $numrow, $value['usage_eng']);
            $sheet->setCellValue('J' . $numrow, $value['desc_indo']);
            $sheet->setCellValue('K' . $numrow, $value['fully_specified_name_indo']);
            $sheet->setCellValue('L' . $numrow, $value['synonyms_indo']);
            $sheet->setCellValue('M' . $numrow, $value['relationships_indo']);
            $sheet->setCellValue('N' . $numrow, $value['usage_indo']);
            $sheet->getStyle('A' . $numrow . ':N' . $numrow)->applyFromArray($style_row);

            $no++;
            $numrow++;
        }

        $sheet->getDefaultRowDimension()->setRowHeight(-1);
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->setTitle('Ref SNOMED CT');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Ref_SNOMED_CT.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }

}