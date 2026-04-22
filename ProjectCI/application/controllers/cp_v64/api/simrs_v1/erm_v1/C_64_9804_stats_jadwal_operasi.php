<?php
defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class C_64_9804_stats_jadwal_operasi extends ApiDevController
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('cp_v64/simrs_v1/erm_v1/M_64_9804_stats_jadwal_operasi', 'm_stat_jadwal_operasi');
    }

    public function index_get()
    {
        $get = $this->get();
        $value = $this->m_stat_jadwal_operasi->get_serverside($get);

        $data = [
            'recordsTotal' => $value['record_total'],
            'recordsFiltered' => $value['record_filter'],
            'data' => $value['result'],
        ];
        $res['status'] = 200;
        $res['message'] = 'Berhasil mendapatkan data';
        $res['data'] = $data;
        $this->response($res, $res['status']);
    }

    public function detail_get($id)
    {
        $data = $this->m_stat_jadwal_operasi->get_details($id);

        if ($data) {
            $this->set_response([
                "status" => 200,
                "data" => $data
            ], RestController::HTTP_OK);
        } else {
            $this->set_response([
                "status" => 404,
                "message" => "Data not found"
            ], RestController::HTTP_NOT_FOUND);
        }
    }

    public function index_post()
    {
        try {
            $config = [
                [
                    'field' => 'periode',
                    'label' => 'Periode',
                    'rules' => 'required|callback_valid_date|xss_clean',
                    'errors' => [
                        'required' => 'Missing Periode on submitted params',
                        'valid_date' => 'Periode required and must valid value YYYY-MM-DD'
                    ],
                ],
                [
                    'field' => 'jadwal_operasi_baru',
                    'label' => 'Jadwal Operasi Baru',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Jadwal Operasi Baru on submitted params',
                        'numberic' => 'Periode must date format'
                    ],
                ],
                [
                    'field' => 'jadwal_operasi_lama',
                    'label' => 'Jadwal Operasi Lama',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Jadwal Operasi Lama on submitted params',
                        'numberic' => 'Periode must date format',
                    ],
                ],
                [
                    'field' => 'jadwal_operasi_total',
                    'label' => 'Jadwal Operasi Total',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Jadwal Operasi Total on submitted params',
                        'numberic' => 'Periode must date format',
                    ],
                ],
            ];
            $data = $this->post();
            $this->form_validation->set_data($data);
            $this->form_validation->set_rules($config);
            if ($this->form_validation->run() == FALSE):
                $errors = $this->form_validation->error_array();
                foreach ($errors as $error) :
                    $this->set_response([
                        "status" => 500,
                        "message" => $error
                    ], RestController::HTTP_INTERNAL_ERROR);
                    return;
                endforeach;
            endif;
            $a = $this->post('jadwal_operasi_baru');
            $b = $this->post('jadwal_operasi_lama');
            $c = $this->post('jadwal_operasi_total');
            $d = $a + $b;
            if ($d != $c):
                $this->set_response([
                    "status" => 500,
                    "message" => 'Calculation total jadwal_operasi_total invalid'
                ], RestController::HTTP_INTERNAL_ERROR);
                return;
            endif;
            $data = [
                'periode' => $this->post('periode'),
                'jadwal_operasi_baru' => $this->post('jadwal_operasi_baru'),
                'jadwal_operasi_lama' => $this->post('jadwal_operasi_lama'),
                'jadwal_operasi_total' => $this->post('jadwal_operasi_total')
            ];
            $result = $this->m_stat_jadwal_operasi->store_or_update($data);
            if ($result) {
                $this->set_response([
                    "status" => 200,
                    "message" => "Data saved successfully"
                ], RestController::HTTP_OK);
            } else {
                $this->set_response([
                    "status" => 500,
                    "message" => "Failed to save data"
                ], RestController::HTTP_INTERNAL_ERROR);
            }
        } catch (Exception $e) {
            $this->set_response([
                "status" => 500,
                "message" => $e->getMessage()
            ], RestController::HTTP_INTERNAL_ERROR);
        }
    }

    public function index_delete()
    {
        $delete =  $this->delete();
        $this->form_validation->set_data($delete);
        $this->form_validation->set_rules(
            'id',
            'ID',
            'required',
            array('required' => 'Mohon lampirkan ID yang akan didelete')
        );
        if ($this->form_validation->run() == FALSE) {
            $error_key = array_key_first($this->form_validation->error_array());
            $message = $this->form_validation->error_array()[$error_key];

            $output = [
                'status'  => 400,
                'message' => $message,
            ];

            $this->response($output, $output['status']);
        }
        $res = $this->m_stat_jadwal_operasi->delete_record($delete);

        if ($res) {
            $this->response([
                "status" => 200,
                "message" => "Data deleted successfully"
            ], RestController::HTTP_OK);
        } else {
            $this->response([
                "status" => 500,
                "message" => "Failed to delete data"
            ], RestController::HTTP_INTERNAL_ERROR);
        }
    }
}
