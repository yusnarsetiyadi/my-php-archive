<?php
defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . "libraries/Format.php";
require APPPATH . "libraries/RestController.php";

use chriskacerguis\RestServer\RestController;

class C_64_9804_stats_jadwal_operasi extends RestController
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('cp_v64/simrs_v1/erm_v1/M_64_9804_stats_jadwal_operasi', 'm_stat_jadwal_operasi');
    }

    public function index_get()
    {
        $request = $this->get();
        $start = isset($request['start']) ? $request['start'] : 0;
        $length = isset($request['length']) ? $request['length'] : 10;
        $search = isset($request['search']) ? $request['search'] : null;
        $orderColumn = isset($request['order']) ? $request['order'][0]['column'] : null;
        $orderDir = isset($request['order']) ? $request['order'][0]['dir'] : null;
        $draw = isset($request['draw']) ? $request['draw'] : 1;

        $list = $this->m_stat_jadwal_operasi->get_data($start, $length, $search, $orderColumn, $orderDir);
        $data = [];

        foreach ($list as $item) {
            $row = [];
            $row['periode'] = $item->periode;
            $row['jadwal_operasi_baru'] = $item->jadwal_operasi_baru;
            $row['jadwal_operasi_lama'] = $item->jadwal_operasi_lama;
            $row['jadwal_operasi_total'] = $item->jadwal_operasi_total;
            $data[] = $row;
        }

        $output = [
            "draw" => $draw,
            "recordsTotal" => $this->m_stat_jadwal_operasi->count_all(),
            "recordsFiltered" => $this->m_stat_jadwal_operasi->count_filtered($search),
            "data" => $data,
        ];

        $this->set_response($output, RestController::HTTP_OK);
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

    public function update_put($id)
    {
        try {
            $exist = $this->m_stat_jadwal_operasi->get_details($id);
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
                    'field' => 'jadwal_operasi_baru',
                    'label' => 'Jadwal Operasi Baru',
                    'rules' => 'required|numeric|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Jadwal Operasi Baru on submitted params',
                        'numberic' => 'Periode must date format',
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
            $a = $this->put('jadwal_operasi_baru');
            $b = $this->put('jadwal_operasi_lama');
            $c = $this->put('jadwal_operasi_total');
            $d = $a + $b;
            if ($d != $c):
                $this->set_response([
                    "status" => 500,
                    "message" => 'Calculation total jadwal_operasi_total invalid'
                ], RestController::HTTP_INTERNAL_ERROR);
                return;
            endif;
            $data = [
                'periode' => $this->put('periode'),
                'jadwal_operasi_baru' => $this->put('jadwal_operasi_baru'),
                'jadwal_operasi_lama' => $this->put('jadwal_operasi_lama'),
                'jadwal_operasi_total' => $this->put('jadwal_operasi_total')
            ];
            $result = $this->m_stat_jadwal_operasi->update_record($id, $data);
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
        $result = $this->m_stat_jadwal_operasi->delete_record($id);

        if ($result) {
            $this->set_response([
                "status" => 200,
                "message" => "Data deleted successfully"
            ], RestController::HTTP_OK);
        } else {
            $this->set_response([
                "status" => 500,
                "message" => "Failed to delete data"
            ], RestController::HTTP_INTERNAL_ERROR);
        }
    }
}
