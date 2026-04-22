<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class C_62_9860_stats_pasien_meninggal extends CI_CONTROLLER
{
    public function __construct()
    {
        parent::__construct();
        $this->_class = $this->uri->segments[1];
        $this->_view  = 'web/cp_v62/contents/simrs_v1/erm_v1/62_9860_stats_pasien_meninggal';
        $this->_assets = base_url('assets/');
        $this->load->model('cp_v62/simrs_v1/erm_v1/M_62_9860_stats_pasien_meninggal', 'm_62_9860_stats_pasien_meninggal');

        $this->navbar = [
            'nb3_aktif' => 'CP V62',
            'nb2_aktif' => 'Client',
            'nb1_aktif' => 'Contracts',
        ];
    }
    public function index()
    {
        $data['title'] = "Stats Pasien Meninggal";
        $data['url'] = base_url($this->_class);
        $data['contents'] = $this->_view . '/index';

        $data['js'] = [
            $this->_assets . 'template/metronic/web/cp_v62/simrs_v1/erm_v1/62_9860_stats_pasien_meninggal/js/index.js'
        ];

        $this->load->view('web/cp_v62/layout/master', $data);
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

            foreach ($value['result'] as $k => $v) {
                $i++;
                $row = [];
                $id_arr = [
                    "id" => $v['id']
                ];

                $id_enc = $this->app_encryption->encrypt_id(json_encode($id_arr));

                $button = '<a href="' . base_url('/62_9860_stats_pasien_meninggal/details/' . $id_enc) . '" class="btn btn-sm btn-primary">Details</a>';
                $button .= '<a href="' . base_url('62_9860_stats_pasien_meninggal/edit/' . $id_enc) . '" class="btn btn-sm btn-success" style="margin-left:5px">Edit</a>';
                $button .= '<button type="button" class="btn btn-sm btn-danger delete" data-id="' . $v['id'] . '" style="margin-left:5px">Hapus</button>';

                $row[] = $i;
                $row[] = $button;
                $row[] = $v['meninggal_tanggal'];
                $row[] = $v['no_rm'];
                $row[] = $v['pasien_nama'];
                $row[] = $v['pasien_klasifikasi'];
                $row[] = $v['pasien_umur'];
                $row[] = $v['pasien_gender'];
                $row[] = $v['meninggal_48jam'];
                $row[] = $v['unit'];
                $row[] = $v['diagnosa'];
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
        $value = $this->m_62_9860_stats_pasien_meninggal->get_serverside($params);

        return $value;
    }

    public function add()
    {
        $data['title'] = "Add Stats Pasien Meninggal";
        $data['contents'] = $this->_view . '/add';
        $data['js'] = [
            $this->_assets . 'template/metronic/web/cp_v62/simrs_v1/erm_v1/62_9860_stats_pasien_meninggal/js/add.js'
        ];

        $this->load->view('web/cp_v62/layout/master', $data);
    }

    public function process_add()
    {
        $response = [
            "status" => 200,
            "message" => "Data berhasil ditambahkan",
            "data" => null
        ];
        trace($this->input->post());
        try {
            $meninggal_tanggal = $this->input->post('meninggal_tanggal');
            $no_rm = $this->input->post('no_rm');
            $pasien_nama = $this->input->post('pasien_nama');
            $pasien_klasifikasi = $this->input->post('pasien_klasifikasi');
            $pasien_umur = $this->input->post('pasien_umur');
            $pasien_gender = $this->input->post('pasien_gender');
            $meninggal_48jam = $this->input->post('meninggal_48jam');
            $unit = $this->input->post('unit');
            $diagnosa = $this->input->post('diagnosa');

            $data = [
                'meninggal_tanggal' => $meninggal_tanggal,
                'no_rm' => $no_rm,
                'pasien_nama' => $pasien_nama,
                'pasien_klasifikasi' => $pasien_klasifikasi,
                'pasien_umur' => $pasien_umur,
                'pasien_gender' => $pasien_gender,
                'meninggal_48jam' => $meninggal_48jam,
                'unit' => $unit,
                'diagnosa' => $diagnosa
            ];

            $this->m_62_9860_stats_pasien_meninggal->insert_pasien_meninggal($data);
            response($response);
        } catch (Exception $e) {
            $response = [
                "status" => 500,
                "message" => $e->getMessage(),
                "data" => null,
                "csrf_token_hash" => $this->security->get_csrf_hash(),
            ];
            response($response);
        }
    }

    public function edit($id_enc = null)
    {
        $id_dec = $this->app_encryption->decrypt_id($id_enc);
        $id_dec = json_decode($id_dec);
        $id = $id_dec->id;

        $data['title'] = "Edit Stats Pasien Meninggal";
        $data['contents'] = $this->_view . '/edit';
        $data['pasien'] = $this->m_62_9860_stats_pasien_meninggal->get_serverside(['id' => $id])['result'][0];
        $data['js'] = [
            $this->_assets . 'template/metronic/web/cp_v62/simrs_v1/erm_v1/62_9860_stats_pasien_meninggal/js/edit.js'
        ];

        $this->load->view('web/cp_v62/layout/master', $data);
    }

    public function process_edit()
    {
        $response = [
            "status" => 200,
            "message" => "Data berhasil diperbarui",
            "data" => null
        ];

        try {
            $id = $this->input->post('id');
            $meninggal_tanggal = $this->input->post('meninggal_tanggal');
            $no_rm = $this->input->post('no_rm');
            $pasien_nama = $this->input->post('pasien_nama');
            $pasien_klasifikasi = $this->input->post('pasien_klasifikasi');
            $pasien_umur = $this->input->post('pasien_umur');
            $pasien_gender = $this->input->post('pasien_gender');
            $meninggal_48jam = $this->input->post('meninggal_48jam');
            $unit = $this->input->post('unit');
            $diagnosa = $this->input->post('diagnosa');

            $data = [
                'meninggal_tanggal' => $meninggal_tanggal,
                'no_rm' => $no_rm,
                'pasien_nama' => $pasien_nama,
                'pasien_klasifikasi' => $pasien_klasifikasi,
                'pasien_umur' => $pasien_umur,
                'pasien_gender' => $pasien_gender,
                'meninggal_48jam' => $meninggal_48jam,
                'unit' => $unit,
                'diagnosa' => $diagnosa
            ];

            if (empty($id)) {
                throw new Exception("ID tidak valid.");
            }

            $this->m_62_9860_stats_pasien_meninggal->update_pasien_meninggal($id, $data);

            echo json_encode($response);
        } catch (Exception $e) {
            $response = [
                "status" => 500,
                "message" => $e->getMessage(),
                "data" => null
            ];
            echo json_encode($response);
        }
    }

    public function process_delete()
    {
        $response = [
            "status"  => 200,
            "message" => "Data has been deleted successfully."
        ];

        try {
            $id = $this->input->post('id');

            if (empty($id)) {
                throw new Exception("ID is required for deletion.");
            }

            if ($this->m_62_9860_stats_pasien_meninggal->delete_pasien_meninggal($id)) {
                $response['message'] = "Data deleted successfully.";
            } else {
                throw new Exception("Failed to delete data.");
            }
        } catch (Exception $exception) {
            $response = [
                "status"  => 500,
                "message" => $exception->getMessage(),
                "csrf_token_hash" => $this->security->get_csrf_hash(),
            ];
        }
        response($response);
    }

    public function details($id_enc)
    {
        $id_dec = $this->app_encryption->decrypt_id($id_enc);
        $id_dec = json_decode($id_dec);
        $id = $id_dec->id;

        $data['title'] = "Detail Stats Pasien Meninggal";
        $data['contents'] = $this->_view . '/details';
        $data['pasien'] = $this->m_62_9860_stats_pasien_meninggal->get_serverside(['id' => $id])['result'][0];
        $data['js'] = [
            $this->_assets . 'template/metronic/web/cp_v62/simrs_v1/erm_v1/62_9860_stats_pasien_meninggal/js/edit.js'
        ];

        $this->load->view('web/cp_v62/layout/master', $data);
    }

    public function pdf($params = null)
    {
        $pdf = $this->m_62_9860_stats_pasien_meninggal->pdf($params);
        header("Content-type:application/pdf");
        echo $pdf;
        exit();
    }

    public function excel()
    {
        $data = $this->m_62_9860_stats_pasien_meninggal->get_all();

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


        $sheet->setCellValue('B1', "Tanggal Meninggal");
        $sheet->setCellValue('C1', "No. RM");
        $sheet->setCellValue('D1', "Nama Pasien");
        $sheet->setCellValue('E1', "Klasifikasi Pasien");
        $sheet->setCellValue('F1', "Umur Pasien");
        $sheet->setCellValue('G1', "Gender Pasien");
        $sheet->setCellValue('H1', "Meninggal dalam 48 Jam");
        $sheet->setCellValue('I1', "Unit");
        $sheet->setCellValue('J1', "Diagnosis");
        $sheet->getStyle('B1')->applyFromArray($style_col);
        $sheet->getStyle('C1')->applyFromArray($style_col);
        $sheet->getStyle('D1')->applyFromArray($style_col);
        $sheet->getStyle('E1')->applyFromArray($style_col);
        $sheet->getStyle('F1')->applyFromArray($style_col);
        $sheet->getStyle('G1')->applyFromArray($style_col);
        $sheet->getStyle('H1')->applyFromArray($style_col);
        $sheet->getStyle('I1')->applyFromArray($style_col);
        $sheet->getStyle('J1')->applyFromArray($style_col);


        $no = 1;
        $numrow = 2;
        foreach ($data as $key => $value) {
            $sheet->setCellValue('A' . $numrow, $no);
            $sheet->getStyle('A' . $numrow)->applyFromArray($style_row);

            $sheet->setCellValue('B' . $numrow, $value->meninggal_tanggal);
            $sheet->setCellValue('C' . $numrow, $value->no_rm);
            $sheet->setCellValue('D' . $numrow, $value->pasien_nama);
            $sheet->setCellValue('E' . $numrow, $value->pasien_klasifikasi);
            $sheet->setCellValue('F' . $numrow, $value->pasien_umur);
            $sheet->setCellValue('G' . $numrow, $value->pasien_gender);
            $sheet->setCellValue('H' . $numrow, $value->meninggal_48jam);
            $sheet->setCellValue('I' . $numrow, $value->unit);
            $sheet->setCellValue('J' . $numrow, $value->diagnosa);
            $sheet->getStyle('B' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('C' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('D' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('E' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('F' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('G' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('H' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('I' . $numrow)->applyFromArray($style_row);
            $sheet->getStyle('J' . $numrow)->applyFromArray($style_row);

            $no++;
            $numrow++;
        }

        $sheet->getDefaultRowDimension()->setRowHeight(-1);
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->setTitle('Stats_Pasien_Meninggal');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Stats_Pasien_Meninggal.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }
}
