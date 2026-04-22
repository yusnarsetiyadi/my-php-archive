<?php
defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class C_12_9855_stats_kunj_icu extends ApiDevController
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('cp_v12/arsiprs_v1/kunj_v1/M_12_9855_stats_kunj_icu', 'm_stat_kunjungan_icu');
    }

    public function index_get()
    {
        $get = $this->get();
        $value = $this->m_stat_kunjungan_icu->get_serverside($get);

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
        $data = $this->m_stat_kunjungan_icu->get_details($id);      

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

    public function valid_date($date)
    {
        $format = 'Y-m-d';
        $d = DateTime::createFromFormat($format, $date);
        return $d && strtolower($d->format($format)) === strtolower($date);
    }

    public function add_post()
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
                    'field' => 'kunj_icu_baru',
                    'label' => 'Kunjungan ICU Baru',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan ICU Baru on submitted params',
                        'numberic' => 'Kujungan Baru must Number'
                    ],
                ],
                [
                    'field' => 'kunj_icu_lama',
                    'label' => 'Kunjungan ICU Lama',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan ICU Lama on submitted params',
                        'numberic' => 'Kujungan Lama must Number',
                    ],
                ],
                [
                    'field' => 'kunj_icu_total',
                    'label' => 'Kunjungan ICU Total',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan ICU Total on submitted params',
                        'numberic' => 'Total  must Number',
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
            $a = $this->post('kunj_icu_baru');
            $b = $this->post('kunj_icu_lama');
            $c = $this->post('kunj_icu_total');
            $d = $a + $b;
            if ($d != $c):
                $this->set_response([
                    "status" => 500,
                    "message" => 'Calculation total kunj_icu_total invalid'
                ], RestController::HTTP_INTERNAL_ERROR);
                return;
            endif;
            $data = [
                'periode' => $this->post('periode'),
                'kunj_icu_baru' => $this->post('kunj_icu_baru'),
                'kunj_icu_lama' => $this->post('kunj_icu_lama'),
                'kunj_icu_total' => $this->post('kunj_icu_total')
            ];
            $result = $this->m_stat_kunjungan_icu->store_or_update($data);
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

    public function update_put($id)
    {
        try {
            $exist = $this->m_stat_kunjungan_icu->get_details($id);
            if (!$exist) {
                $this->set_response([
                    "status" => 500,
                    "message" => "Data not found"
                ], RestController::HTTP_INTERNAL_ERROR);
                return;
            }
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
                    'field' => 'kunj_icu_baru',
                    'label' => 'Kunjungan ICU Baru',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan ICU Baru on submitted params',
                        'numberic' => 'Kujungan Baru must Number'
                    ],
                ],
                [
                    'field' => 'kunj_icu_lama',
                    'label' => 'Kunjungan ICU Lama',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan ICU Lama on submitted params',
                        'numberic' => 'Kujungan Lama must Number',
                    ],
                ],
                [
                    'field' => 'kunj_icu_total',
                    'label' => 'Kunjungan ICU Total',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Kunjungan ICU Total on submitted params',
                        'numberic' => 'Total  must Number',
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
            $a = $this->put('kunj_icu_baru');
            $b = $this->put('kunj_icu_lama');
            $c = $this->put('kunj_icu_total');
            $d = $a + $b;
            if ($d != $c):
                $this->set_response([
                    "status" => 500,
                    "message" => 'Calculation total kunj_icu_total invalid'
                ], RestController::HTTP_INTERNAL_ERROR);
                return;
            endif;
            $data = [
                'periode' => $this->put('periode'),
                'kunj_icu_baru' => $this->put('kunj_icu_baru'),
                'kunj_icu_lama' => $this->put('kunj_icu_lama'),
                'kunj_icu_total' => $this->put('kunj_icu_total')
            ];
            $result = $this->m_stat_kunjungan_icu->update_record($id, $data);
            if ($result) {
                $this->set_response([
                    "status" => 200,
                    "message" => "Data updated successfully"
                ], RestController::HTTP_OK);
            } else {
                $this->set_response([
                    "status" => 500,
                    "message" => "Failed to update data"
                ], RestController::HTTP_INTERNAL_ERROR);
            }
        } catch (Exception $e) {
            $this->set_response([
                "status" => 500,
                "message" => $e->getMessage()
            ], RestController::HTTP_INTERNAL_ERROR);
        }
    }

    public function delete_delete($id)
    {
      
        $res = $this->m_stat_kunjungan_icu->delete($id);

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
