<?php
defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class C_16_9857_stats_kunj_rad extends ApiDevController
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('cp_v16/arsiprs_v1/kunj_v1/M_16_9857_stats_kunj_rad', 'm_stats_kunj_rad');

       
    }

    public function index_get()
    {
        $get = $this->get();
       
        $value = $this->m_stats_kunj_rad->get_serverside($get);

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
        $data = $this->m_stats_kunj_rad->get_stat_kunj_rad($id);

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
                        //'valid_date' => 'Periode required and must valid value YYYY-MM-DD'
                    ],
                ],
                [
                    'field' => 'kunj_rad_baru',
                    'label' => 'Kunjungan Radiologi Baru',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan Radiologi Baru on submitted params',
                        'numberic' => 'Kunjungan Radiologi Baru must numeric format'
                    ],
                ],
                [
                    'field' => 'kunj_rad_lama',
                    'label' => 'Kunjungan Radiologi Lama',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan Radiologi Lama on submitted params',
                        'numberic' => 'Kunjungan Radiologi Lama must numeric format',
                    ],
                ],
                [
                    'field' => 'kunj_rad_total',
                    'label' => 'Kunjungan Radiologi Total',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan Radiologi Total on submitted params',
                        'numberic' => 'Kunjungan Radiologi Total must numeric format',
                    ],
                ],
                [
                    'field' => 'order_rad_usg',
                    'label' => 'Order Radiologi USG',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Order Radiologi USG on submitted params',
                        'numberic' => 'Order Radiologi must numeric format'
                    ],
                ],
                [
                    'field' => 'order_rad_usg_kebidanan',
                    'label' => 'Order Radiologi USG Kebidanan',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Order Radiologi USG Kebidanan on submitted params',
                        'numberic' => 'Order Radiologi USG Kebidanan must numeric format',
                    ],
                ],
                [
                    'field' => 'order_rad_ct_scan',
                    'label' => 'Order Radiologi CT Scan',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Order Radiologi CT Scan on submitted params',
                        'numberic' => 'Order Radiologi CT Scan must numeric format',
                    ],
                ],
                [
                    'field' => 'order_rad_rontgen',
                    'label' => 'Order Radiologi CT Rontgen',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Order Radiologi CT Rontgen on submitted params',
                        'numberic' => 'Order Radiologi CT Rontgen must numeric format',
                    ],
                ],
                [
                    'field' => 'order_rad_total',
                    'label' => 'Order Radiologi Total',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Order Radiologi Total on submitted params',
                        'numberic' => 'Order Radiologi Total must numeric format',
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
            $a = $this->post('kunj_rad_lama');
            $b = $this->post('kunj_rad_baru');
            $c = $this->post('kunj_rad_total');
            $d = $a + $b;
            if ($d != $c):
                $this->set_response([
                    "status" => 500,
                    "message" => 'Calculation total kunj_rad_total invalid'
                ], RestController::HTTP_INTERNAL_ERROR);
                return;
            endif;
            $a = $this->post('order_rad_usg');
            $b = $this->post('order_rad_usg_kebidanan');
            $c = $this->post('order_rad_rontgen');
            $d = $this->post('order_rad_ct_scan');
            $e = $this->post('order_rad_total');
            $f = $a + $b + $c + $d;
            if ($e != $f):
                $this->set_response([
                    "status" => 500,
                    "message" => 'Calculation total order_rad_total invalid'
                ], RestController::HTTP_INTERNAL_ERROR);
                return;
            endif;
            $data = [
                'periode' => $this->post('periode'),
                'kunj_rad_baru' => $this->post('kunj_rad_baru'),
                'kunj_rad_lama' => $this->post('kunj_rad_lama'),
                'kunj_rad_total' => $this->post('kunj_rad_total'),
                'order_rad_ct_scan' => $this->post('order_rad_ct_scan'),
                'order_rad_usg' => $this->post('order_rad_usg'),
                'order_rad_usg_kebidanan' => $this->post('order_rad_usg_kebidanan'),
                'order_rad_rontgen' => $this->post('order_rad_rontgen'),
                'order_rad_total' => $this->post('order_rad_total')
            ];
            $result = $this->m_stats_kunj_rad->process_add($data);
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

    public function index_put()
    {
        try {
            $config = [
                [
                    'field' => 'id',
                    'label' => 'ID',
                    'rules' => 'required|xss_clean',
                    'errors' => [
                        'required' => 'Missing ID on submitted params',
                        'valid_date' => 'ID required on submitted params'
                    ],
                ],
                [
                    'field' => 'kunj_rad_baru',
                    'label' => 'Kunjungan Radiologi Baru',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan Radiologi Baru on submitted params',
                        'numberic' => 'Kunjungan Radiologi Baru must numeric format'
                    ],
                ],
                [
                    'field' => 'kunj_rad_lama',
                    'label' => 'Kunjungan Radiologi Lama',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan Radiologi Lama on submitted params',
                        'numberic' => 'Kunjungan Radiologi Lama must numeric format',
                    ],
                ],
                [
                    'field' => 'kunj_rad_total',
                    'label' => 'Kunjungan Radiologi Total',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan Radiologi Total on submitted params',
                        'numberic' => 'Kunjungan Radiologi Total must numeric format',
                    ],
                ],
                [
                    'field' => 'order_rad_usg',
                    'label' => 'Order Radiologi USG',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Order Radiologi USG on submitted params',
                        'numberic' => 'Order Radiologi must numeric format'
                    ],
                ],
                [
                    'field' => 'order_rad_usg_kebidanan',
                    'label' => 'Order Radiologi USG Kebidanan',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Order Radiologi USG Kebidanan on submitted params',
                        'numberic' => 'Order Radiologi USG Kebidanan must numeric format',
                    ],
                ],
                [
                    'field' => 'order_rad_ct_scan',
                    'label' => 'Order Radiologi CT Scan',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Order Radiologi CT Scan on submitted params',
                        'numberic' => 'Order Radiologi CT Scan must numeric format',
                    ],
                ],
                [
                    'field' => 'order_rad_rontgen',
                    'label' => 'Order Radiologi CT Rontgen',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Order Radiologi CT Rontgen on submitted params',
                        'numberic' => 'Order Radiologi CT Rontgen must numeric format',
                    ],
                ],
                [
                    'field' => 'order_rad_total',
                    'label' => 'Order Radiologi Total',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Order Radiologi Total on submitted params',
                        'numberic' => 'Order Radiologi Total must numeric format',
                    ],
                ],
            ];
            $data = $this->put();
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
            $a = $this->put('kunj_rad_lama');
            $b = $this->put('kunj_rad_baru');
            $c = $this->put('kunj_rad_total');
            $d = $a + $b;
            if ($d != $c){
                $this->set_response([
                    "status" => 500,
                    "message" => 'Calculation total kunj_rad_total invalid'
                ], RestController::HTTP_INTERNAL_ERROR);
                return;
            }
            $a = $this->put('order_rad_usg');
            $b = $this->put('order_rad_usg_kebidanan');
            $c = $this->put('order_rad_rontgen');
            $d = $this->put('order_rad_ct_scan');
            $e = $this->put('order_rad_total');
            $f = $a + $b + $c + $d;
            if ($e != $f){
                $this->set_response([
                    "status" => 500,
                    "message" => 'Calculation total order_rad_total invalid'
                ], RestController::HTTP_INTERNAL_ERROR);
                return;
            }
            $data = [
                'kunj_rad_baru' => $this->put('kunj_rad_baru'),
                'kunj_rad_lama' => $this->put('kunj_rad_lama'),
                'kunj_rad_total' => $this->put('kunj_rad_total'),
                'order_rad_ct_scan' => $this->put('order_rad_ct_scan'),
                'order_rad_usg' => $this->put('order_rad_usg'),
                'order_rad_usg_kebidanan' => $this->put('order_rad_usg_kebidanan'),
                'order_rad_rontgen' => $this->put('order_rad_rontgen'),
                'order_rad_total' => $this->put('order_rad_total')
            ];
            $result = $this->m_stats_kunj_rad->update_stats_kunj_rad($this->put('id'),$data);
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
            array('required' => 'Mohon lampirkan id yang akan didelete')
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
        $data = [
            'kunj_rad_baru' => null,
            'kunj_rad_lama' => null,
            'kunj_rad_total' => null,
            'order_rad_ct_scan' => null,
            'order_rad_usg' => null,
            'order_rad_usg_kebidanan' => null,
            'order_rad_rontgen' => null,
            'order_rad_total' => null
        ];
        $res = $this->m_stats_kunj_rad->update_stats_kunj_rad($this->delete('id'),$data);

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
