<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class C_62_2401_event_data_peserta extends CI_CONTROLLER
{
    public function __construct()
    {
        parent::__construct();
        $this->_class = $this->uri->segments[1];
        $this->_view  = 'web/cp_v62/contents/sim_v1/event_v1/62_2401_event_data_peserta';
        $this->_assets = base_url('assets/');
        $this->load->model('cp_v62/sim_v1/event_v1/M_62_2401_event_data_peserta', 'm_62_2401_event_data_peserta');

        $this->navbar = [
            'nb3_aktif' => 'CP V62',
            'nb2_aktif' => 'Client',
            'nb1_aktif' => 'Contracts',
        ];
    }
    public function index()
    {
        $data['title'] = "Data Peserta";
        $data['url'] = base_url($this->_class);
        $data['contents'] = $this->_view . '/index';

        $data['js'] = [
            $this->_assets . 'template/metronic/web/cp_v62/sim_v1/event_v1/62_2401_event_data_peserta/js/index.js'
        ];

        $this->load->view('web/cp_v62/layout/master', $data);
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
        $value = $this->m_62_2401_event_data_peserta->get_serverside($params);

        return $value;
    }

    public function json_data_peserta()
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

                $button = '<a href="' . base_url('C_62_2401_event_data_peserta/edit/' . $id_enc) . '" class="btn btn-sm btn-success" style="margin-left:5px">Edit</a>';
                $button .= '<button type="button" class="btn btn-sm btn-danger delete" data-id="' . $v['id'] . '" style="margin-left:5px">Hapus</button>';

                $row[] = $button;
                $row[] = $i;
                $row[] = $v['nama_event'];
                $row[] = $v['no_ktp'];
                $row[] = $v['nama_lengkap'];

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

    public function json_master_data()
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

                $button = '<a href="' . base_url('C_62_2401_event_data_peserta/edit/' . $id_enc) . '" class="btn btn-sm btn-success" style="margin-left:5px">Edit</a>';
                $button .= '<button type="button" class="btn btn-sm btn-danger delete" data-id="' . $v['id'] . '" style="margin-left:5px">Hapus</button>';

                $row[] = $button;
                $row[] = $i;
                $row[] = $v['nama_event'];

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

    // Add data master event
    public function addDataMasterEvent()
    {
        $data['title'] = "Add Data Master Event";
        $data['contents'] = $this->_view . '/addDataMasterEvent';
        $data['js'] = [
            $this->_assets . 'template/metronic/web/cp_v62/sim_v1/event_v1/62_2401_event_data_peserta/js/addDataMasterEvent.js'
        ];

        $this->load->view('web/cp_v62/layout/master', $data);
    }

    public function process_addDataMasterEvent()
    {
        $response = [
            "status" => 200,
            "message" => "Data berhasil ditambahkan",
            "data" => null
        ];
        trace($this->input->post());
        try {
            $nama_event = $this->input->post('nama_event');

            $data = [
                'nama_event' => $nama_event
            ];

            $this->m_62_2401_event_data_peserta->insert_data_master_event($data);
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
}