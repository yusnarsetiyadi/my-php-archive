<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class C_jurnal extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->_class = $this->uri->segments[1];
        $this->_view  = 'web/cp_v24/contents/keu_v1/jurnal_v1';
        $this->load->model('cp_v24/keu_v1/jurnal_v1/M_jurnal', 'm_jurnal');

        $this->navbar = [
            'nb3_aktif' => 'CP V24',
            'nb2_aktif' => 'KEU',
            'nb1_aktif' => 'Jurnal',
        ];
    }

    public function index()
    {
        $data['title'] =  "Jurnal";
        $data['url']   =  base_url($this->_class);
        $data['contents'] =  $this->_view . '/index';

        $data['js'] = [
            $this->_assets . 'web/cp_v24/keu_v1/jurnal_v1/js/index.js'
        ];

        $this->load->view('web/cp_v24/layout/master', $data);
    }

    public function json()
    {
        $response = [
            "status"        => 200,
            "message"       => null,
            "data"            => null
        ];

        try {
            $value = $this->_postvalue();
            $json = [
                'draw' => $this->input->post('draw'),
                'recordsTotal' => $value['record_total'],
                'recordsFiltered' => $value['record_filter']
            ];
            $i = $_POST['start'];
            $draw = $_POST['draw'];
            $data = [];
            $rendered_kode_transaksi = [];

            foreach ($value['result'] as $item) {
                $i++;
                $row = [];

                if (in_array($item['kode_transaksi'], $rendered_kode_transaksi)) {
                    $action = '';
                } else {
                    $rendered_kode_transaksi[] = $item['kode_transaksi'];
                    $kode_transaksi_arr = [
                        "kode_transaksi" => $item['kode_transaksi']
                    ];
                    $kode_transaksi_enc = $this->app_encryption->encrypt_id(json_encode($kode_transaksi_arr));
                    $button = '<a href="' . base_url('/cpv24_jurnal/edit/' . $kode_transaksi_enc) . '" class="btn btn-sm btn-primary">Edit</a>';
                    $button .= '<button type="button" class="btn btn-sm btn-danger delete" data-kode-transaksi="' . $item['kode_transaksi'] . '" style="margin-left:5px">Hapus</button>';
                    $action = $button;
                }

                $row[] = $i;
                $row[] = $action;
                $row[] = $item['kode_transaksi'];
                $row[] = $item['tanggal_transaksi'];
                $row[] = $item['nama_jenis_jurnal'];
                $row[] = $item['debit_kredit'] == "DEBIT" ? $item['no_coa'] . ' - ' . $item['nama_akun_coa'] : null;
                $row[] = $item['debit_kredit'] == "KREDIT" ? $item['no_coa'] . ' - ' . $item['nama_akun_coa'] : null;
                $row[] = $item['debit_kredit'] == "DEBIT" ? $item['jumlah_transaksi'] : null;
                $row[] = $item['debit_kredit'] == "KREDIT" ? $item['jumlah_transaksi'] : null;
                $row[] = $item['ket'];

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
    function _postvalue($paging = TRUE)
    {
        $params = [
            'offset'                => $this->input->post('start'),
            'limit'                 => $this->input->post('length'),
        ];

        if ($_POST['search']['value']) {
            $params['search'] = $_POST['search']['value'] ? $_POST['search']['value'] : '';
        }

        if (!$paging) {
            unset($params['offset']);
            unset($params['limit']);
        }
        $value = $this->m_jurnal->get_serverside($params);

        return $value;
    }

    public function add()
    {
        $data['title'] = "Add Jurnal";
        $data['contents'] = $this->_view . '/add';
        $data['js'] = [
            $this->_assets . 'web/cp_v24/keu_v1/jurnal_v1/js/helper.js',
            $this->_assets . 'web/cp_v24/keu_v1/jurnal_v1/js/add.js'
        ];

        $this->load->view('web/cp_v24/layout/master', $data);
    }

    public function add_process()
    {
        $request = $this->input->post();
        $resp = $this->m_jurnal->add_process($request);
        response($resp);
    }

    public function edit($kode_transaksi_enc = null)
    {
        $kode_transaksi_dec = $this->app_encryption->decrypt_id($kode_transaksi_enc);
        $kode_transaksi_dec = json_decode($kode_transaksi_dec);
        $kode_transaksi = $kode_transaksi_dec->kode_transaksi;
        $result_detail = $this->m_jurnal->get_serverside(['kode_transaksi' => $kode_transaksi])['result'];
        $tanggal_transaksi = !empty($result_detail) ? $result_detail[0]['tanggal_transaksi'] : date('Y-m-d');
        $keterangan = sizeof($result_detail) > 0 ? $result_detail[0]['ket'] : "";
        $debit_data = [];
        $kredit_data = [];

        foreach ($result_detail as $row) {
            if ($row['debit_kredit'] === 'DEBIT') {
                $debit_data[] = $row;
            } elseif ($row['debit_kredit'] === 'KREDIT') {
                $kredit_data[] = $row;
            }
        }

        $data_debit_kredit = [
            'data_debit' => $debit_data,
            'data_kredit' => $kredit_data
        ];

        $data['title'] = "Edit Jurnal";
        $data['contents'] = $this->_view . '/edit';
        $data['detail'] = $data_debit_kredit;
        $data['kode_transaksi'] = $kode_transaksi;
        $data['tanggal_transaksi'] = $tanggal_transaksi;
        $data['keterangan'] = $keterangan;
        $data['js'] = [
            $this->_assets . 'web/cp_v24/keu_v1/jurnal_v1/js/helper.js',
            $this->_assets . 'web/cp_v24/keu_v1/jurnal_v1/js/edit.js',
        ];

        $this->load->view('web/cp_v24/layout/master', $data);
    }

    public function edit_process()
    {
        $request = $this->input->post();
        $resp = $this->m_jurnal->edit_process($request);
        response($resp);
    }

    public function delete_process()
    {
        $request = $this->input->post();
        $resp = $this->m_jurnal->delete_process($request);
        response($resp);
    }

    public function pdf($params = null)
    {
        $pdf = $this->m_jurnal->pdf($params);
        header("Content-type:application/pdf");
        echo $pdf;
        exit();
    }

    public function excel()
    {
        $data = $this->m_jurnal->get_all();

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
        $sheet->getStyle('A1')->applyFromArray($style_col);


        $sheet->setCellValue('B1', "Kode Transaksi");
        $sheet->setCellValue('C1', "Tanggal");
        $sheet->setCellValue('D1', "Jenis Jurnal");
        $sheet->setCellValue('E1', "Akun Debit");
        $sheet->setCellValue('F1', "Debit");
        $sheet->setCellValue('G1', "Akun Kredit");
        $sheet->setCellValue('H1', "Kredit");
        $sheet->setCellValue('I1', "Keterangan");
        $sheet->getStyle('B1')->applyFromArray($style_col);
        $sheet->getStyle('C1')->applyFromArray($style_col);
        $sheet->getStyle('D1')->applyFromArray($style_col);
        $sheet->getStyle('E1')->applyFromArray($style_col);
        $sheet->getStyle('F1')->applyFromArray($style_col);
        $sheet->getStyle('G1')->applyFromArray($style_col);
        $sheet->getStyle('H1')->applyFromArray($style_col);
        $sheet->getStyle('I1')->applyFromArray($style_col);


        $no = 1;
        $numrow = 2;
        foreach ($data as $key => $value) {
            $sheet->setCellValue('A' . $numrow, $no);
            $sheet->getStyle('A' . $numrow)->applyFromArray($style_row);

            $sheet->setCellValue('B' . $numrow, $value["kode_transaksi"]);
            $sheet->setCellValue('C' . $numrow, $value["tanggal_transaksi"]);
            $sheet->setCellValue('D' . $numrow, $value["nama_jenis_jurnal"]);
            $sheet->setCellValue('E' . $numrow, $value['debit_kredit'] == "DEBIT" ? $value['no_coa'] . ' - ' . $value['nama_akun_coa'] : '-');
            $sheet->setCellValue('F' . $numrow, $value['debit_kredit'] == "DEBIT" ? $value['jumlah_transaksi'] : "-");
            $sheet->setCellValue('G' . $numrow, $value['debit_kredit'] == "KREDIT" ? $value['no_coa'] . ' - ' . $value['nama_akun_coa'] : '-');
            $sheet->setCellValue('H' . $numrow, $value['debit_kredit'] == "KREDIT" ? $value['jumlah_transaksi'] : "-");
            $sheet->setCellValue('I' . $numrow, $value["ket"]);
            $sheet->getStyle('B' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('C' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('D' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('E' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('F' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('G' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('H' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('I' . $numrow)->applyFromArray($style_row);

            $no++;
            $numrow++;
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

    public function master_coa()
    {
        $request = $this->input->get();
        $response = [
            "status"        => 200,
            "message"       => "Successfully",
            "data"            => null
        ];

        try {
            $page = isset($request["page"]) ? $request["page"] : null;
            $search = isset($request["search"]) ? $request["search"] : null;

            $response["data"] = $this->m_jurnal->get_master_coa($search, $page);

            echo json_encode($response);
        } catch (Exception $exception) {
            $response = [
                "status"        => 500,
                "message"       => $exception->getMessage(),
                "data"            => null
            ];
            echo json_encode($response);
        }
    }
}
