<?php
defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class C_14_9851_stats_kunj_fisio extends ApiDevController
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('cp_v14/arsiprs_v1/kunj_v1/M_14_9851_stats_kunj_fisio', 'm_stats_kunj_fisio');
    }

    public function index_get()
    {
        $get = $this->get();
        $value = $this->m_stats_kunj_fisio->get_serverside($get);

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
        $data = $this->m_stats_kunj_fisio->get_details($id);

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
                    'field' => 'order_fisio_baru',
                    'label' => 'Order Fisio Baru',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Order Fisio Baru on submitted params',
                        'numberic' => 'Periode must date format'
                    ],
                ],
                [
                    'field' => 'order_fisio_lama',
                    'label' => 'Order Fisio Lama',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Order Fisio Lama on submitted params',
                        'numberic' => 'Periode must date format',
                    ],
                ],
                [
                    'field' => 'order_fisio_total',
                    'label' => 'Order Fisio Total',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Order Fisio Total on submitted params',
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
            $a = $this->post('order_fisio_baru');
            $b = $this->post('order_fisio_lama');
            $c = $this->post('order_fisio_total');
            $d = $a + $b;
            if ($d != $c):
                $this->set_response([
                    "status" => 500,
                    "message" => 'Calculation total order_fisio_total invalid'
                ], RestController::HTTP_INTERNAL_ERROR);
                return;
            endif;
            $data = [];
            $data = [
                'periode' => $this->post('periode'),
                'order_fisio_baru' => $this->post('order_fisio_baru'),
                'order_fisio_lama' => $this->post('order_fisio_lama'),
                'order_fisio_total' => $this->post('order_fisio_total')
            ];
            if ($this->post("id") != null) {
                $id = $this->post('id');
                unset($data['periode']);
                $result = $this->m_stats_kunj_fisio->update_record($id, $data);
            } else {
                $result = $this->m_stats_kunj_fisio->store_or_update($data);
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
        $res = $this->m_stats_kunj_fisio->delete_record($delete);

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
