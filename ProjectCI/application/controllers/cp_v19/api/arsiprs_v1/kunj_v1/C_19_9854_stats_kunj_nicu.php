<?php
defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class C_19_9854_stats_kunj_nicu extends RestController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('cp_v19/arsiprs_v1/kunj_v1/M_19_9854_stats_kunj_nicu', 'm_stats_kunj_nicu');
    }

    public function index_get()
    {
        $get = $this->get();
        $value = $this->m_stats_kunj_nicu->get_serverside($get);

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
        $data = $this->m_stats_kunj_nicu->get_details($id);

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
                    'rules' => 'required|xss_clean',
                    'errors' => [
                        'required' => 'Missing Periode on submitted params',
                        'valid_date' => 'Periode required and must valid value YYYY-MM-DD'
                    ],
                ],
                [
                    'field' => 'kunj_nicu_baru',
                    'label' => 'Kunjungan NICU Baru',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan NICU Baru on submitted params',
                        'numberic' => 'Periode must date format'
                    ],
                ],
                [
                    'field' => 'kunj_nicu_lama',
                    'label' => 'Kunjungan NICU Lama',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan NICU Lama on submitted params',
                        'numberic' => 'Periode must date format',
                    ],
                ],
                [
                    'field' => 'kunj_nicu_total',
                    'label' => 'Kunjungan NICU Total',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan NICU Total on submitted params',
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
            $a = $this->post('kunj_nicu_baru');
            $b = $this->post('kunj_nicu_lama');
            $c = $this->post('kunj_nicu_total');
            $d = $a + $b;
            if ($d != $c):
                $this->set_response([
                    "status" => 500,
                    "message" => 'Calculation total kunj_nicu_total invalid'
                ], RestController::HTTP_INTERNAL_ERROR);
                return;
            endif;
            $data = [];
            $data = [
                'periode' => $this->post('periode'),
                'kunj_nicu_baru' => $this->post('kunj_nicu_baru'),
                'kunj_nicu_lama' => $this->post('kunj_nicu_lama'),
                'kunj_nicu_total' => $this->post('kunj_nicu_total')
            ];

            if ($this->post("id") != null) {
                $id = $this->post('id');
                unset($data['periode']);
                $result = $this->m_stats_kunj_nicu->update_record($id, $data);
            } else {
                $result = $this->m_stats_kunj_nicu->store_or_update($data);
            }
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
        $res = $this->m_stats_kunj_nicu->delete_record($delete);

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