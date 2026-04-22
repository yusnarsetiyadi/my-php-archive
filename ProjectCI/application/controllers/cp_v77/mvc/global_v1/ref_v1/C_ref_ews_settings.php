<?php
defined('BASEPATH') or exit('No direct script access allowed');


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class C_ref_ews_settings extends MY_Controller {
    public function __construct(){
        parent::__construct();

        $this->_class = $this->uri->segments[1];
        $this->_view  = 'web/cp_v99/contents/global_v1/ref_v1/ref_ews_settings';
        $this->load->model('cp_v99/global_v1/ref_v1/M_ref_ews_settings','m_ref_ews_settings');
    
        $this->navbar = [
            'nb3_aktif' => 'CP V94',
            'nb2_aktif' => 'Global',
            'nb1_aktif' => 'Ref',
        ];
    }

    public function index(){
      $data['title'] =  "EWS Settings";
      $data['url']   =  base_url($this->_class);
      $data['contents'] =  $this->_view.'/index';
      
      $data['js'] = [
          $this->_assets.'web/cp_v99/global_v1/ref_v1/ref_ews_settings/js/index.js'
      ];

      $this->load->view('web/cp_v99/layout/master',$data);
    }

    public function add()
    {
        $data['title'] = "Add EWS Settings";
        $data['contents'] = $this->_view . '/add';
        $data['js'] = [
            $this->_assets . 'web/cp_v99/global_v1/ref_v1/ref_ews_settings/js/add.js'
        ];

        $this->load->view('web/cp_v99/layout/master', $data);
    }
    
    public function edit($id_enc = null)
    {
        $id_dec = $this->app_encryption->decrypt_id($id_enc);
        $id_dec = json_decode($id_dec, true);
        $id = $id_dec['id'];

        $data['title'] = "Edit EWS Settings";
        $data['contents'] = $this->_view . '/edit';
        $data['ews_settings_data'] = $this->m_ref_ews_settings->get_ref_ews_setting($id);
        $data['js'] = [
            $this->_assets . 'web/cp_v99/global_v1/ref_v1/ref_ews_settings/js/edit.js',
        ];

        $this->load->view('web/cp_v99/layout/master', $data);
    }

    public function details($id_enc = null)
    {
        $id_dec = $this->app_encryption->decrypt_id($id_enc);
        $id_dec = json_decode($id_dec, true);
        $id = $id_dec['id'];

        $data['contents'] = $this->_view . '/details';
        $data['ews_settings_data'] = $this->m_ref_ews_settings->get_ews_settings($id);
        $data['js'] = [
            $this->_assets . 'web/cp_v99/global_v1/ref_v1/ref_ews_settings/js/details.js',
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

            $output = $this->m_ref_ews_settings->get_datatables($params);

            $start = $request['start'];
            $draw = $request['draw'];
            $no = $start;
            $data = [];

            foreach ($output["result"] as $item) {
                $no++;
                $row = [];

                $id_arr = [
                    "id" => $item['id']
                ];
                
                $id_enc = $this->app_encryption->encrypt_id(json_encode($id_arr));

                $button = '<a href="' . base_url('/ref_ews_settings/details/'.$id_enc).'" class="btn btn-sm btn-primary">Details</a>';
                $button .= '<a href="' . base_url('/ref_ews_settings/edit/'.$id_enc).'" class="btn btn-sm btn-success" style="margin-left:5px">Edit</a>';
                $button .= '<button type="button" class="btn btn-sm btn-danger delete" data-id="' . $item['id'] . '" style="margin-left:5px">Hapus</button>';
                $row['action'] = $button;
                $row['no'] = $no;
                $row['grup_umur'] = $item['grup_umur'];
                $row['data'] = $item['data'];
                $row['range_awal'] = $item['range_awal'];
                $row['range_akhir'] = $item['range_akhir'];
                $row['poin'] = $item['poin'];
                $row['ket'] = $item['ket'];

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

            $grup_umur = isset($request["grup_umur"]) ? $request["grup_umur"] : "";
            $data = isset($request["data"]) ? $request["data"] : "";
            $range_awal = isset($request["range_awal"]) ? $request["range_awal"] : "";
            $range_akhir = isset($request["range_akhir"]) ? $request["range_akhir"] : "";
            $poin = isset($request["poin"]) ? $request["poin"] : "";
            $ket = isset($request["ket"]) ? $request["ket"] : "";
           
            if($grup_umur == "" || $data == "" || $range_awal == "" || $range_akhir == "" || $poin == "" || $ket == ""){
                $response["status"] = 400;
                $response["message"] = "Please sent all required field";
                $this->set_response($response, 400);
                return;
            }

            $ref_ews_range = [
                "grup_umur" => $grup_umur,
                "data" => $data,
                "range_awal" => $range_awal,
                "range_akhir" => $range_akhir,
                "poin" => $poin,
                "ket" => $ket
            ];

            $this->m_ref_ews_settings->insert_ref_ews_setting($ref_ews_range);
            $response["message"] = "Data berhasil ditambah";
            echo json_encode($response);
        } catch (Exception $exception) {
            $response = [
                "status"		=> 500,
                "message"   	=> $this->m_ref_ews_settings->db->last_query(),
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

            $id = isset($request["id"]) ? $request["id"] : "";
            $grup_umur = isset($request["grup_umur"]) ? $request["grup_umur"] : "";
            $data = isset($request["data"]) ? $request["data"] : "";
            $range_awal = isset($request["range_awal"]) ? $request["range_awal"] : "";
            $range_akhir = isset($request["range_akhir"]) ? $request["range_akhir"] : "";
            $poin = isset($request["poin"]) ? $request["poin"] : "";
            $ket = isset($request["ket"]) ? $request["ket"] : "";
           
            if($id == "" || $grup_umur == "" || $data == "" || $range_awal == "" || $range_akhir == "" || $poin == "" || $ket == ""){
                $response["status"] = 400;
                $response["message"] = "Please sent all required field";
                echo json_encode($response);
                return;
            }

            $exist_data = $this->m_ref_ews_settings->get_ref_ews_setting($id);
            if(!isset($exist_data)){
                $response["status"] = 404;
                $response["message"] = 'Data tidak ditemukan';
                echo json_encode($response);
                return;
            }

            $ref_ews_range = [
                "grup_umur" => $grup_umur,
                "data" => $data,
                "range_awal" => $range_awal,
                "range_akhir" => $range_akhir,
                "poin" => $poin,
                "ket" => $ket
            ];

            $this->m_ref_ews_settings->update_ref_ews_setting($id, $ref_ews_range);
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
                $response["message"] = "Id harus dikirim";
                $this->set_response($response, 400);
                return;
            }

            $ref_ews_range = $this->m_ref_ews_settings->get_ref_ews_setting($id);
            if(!isset($ref_ews_range)){
                $response["status"] = 404;
                $response["message"] = 'Data tidak ditemukan';
                $this->set_response($response, 404);
                return;
            }

            $this->m_ref_ews_settings->delete_ref_ews_setting($id);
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

      $data['title'] = "Ref EWS Settings";
      $data['data'] = $this->m_ref_ews_settings->get_all_ref_ews_setting();
      $html = $this->load->view($this->_view .'/pdf', $data, true);

      $mpdf->SetDisplayMode('fullpage');
      $mpdf->WriteHTML($html);
      $mpdf->Output($name, 'I');
    }

    public function excel()
    {
        $data = $this->m_ref_ews_settings->get_all_ref_ews_setting();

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
        $sheet->setCellValue('B1', "Grup Umur");
        $sheet->setCellValue('C1', "Data");
        $sheet->setCellValue('D1', "Range Awal");
        $sheet->setCellValue('E1', "Range Akhir");
        $sheet->setCellValue('F1', "Poin");
        $sheet->setCellValue('G1', "Keterangan");
        $sheet->getStyle('A1:G1')->applyFromArray($style_col);


        $no = 1;
        $numrow = 2;
        foreach ($data as $key => $value) {
            $sheet->setCellValue('A' . $numrow, $no);
            $sheet->setCellValue('B' . $numrow, $value['grup_umur']);
            $sheet->setCellValue('C' . $numrow, $value['data']);
            $sheet->setCellValue('D' . $numrow, $value['range_awal']);
            $sheet->setCellValue('E' . $numrow, $value['range_akhir']);
            $sheet->setCellValue('F' . $numrow, $value['poin']);
            $sheet->setCellValue('G' . $numrow, $value['ket']);
            $sheet->getStyle('A' . $numrow . ':G' . $numrow)->applyFromArray($style_row);

            $no++;
            $numrow++;
        }

        $sheet->getDefaultRowDimension()->setRowHeight(-1);
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->setTitle('Ref EWS Settings');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Ref_EWS_Settings.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }

}