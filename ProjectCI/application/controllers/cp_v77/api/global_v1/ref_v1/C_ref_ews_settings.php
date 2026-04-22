<?php
defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . "libraries/Format.php";
require APPPATH . "libraries/RestController.php";

use chriskacerguis\RestServer\RestController;

class C_ref_ews_settings extends RestController{
    public function __construct(){
        parent::__construct();
        
        $this->load->model('cp_v77/global_v1/ref_v1/M_ref_ews_settings','m_ref_ews_settings');
    }


    public function get_data_post()
    {
        $request = $this->post();
        $method = $this->_detect_method();
        $response = [
            "status"        => 200,
            "message"       => null,
            "data"          => null
        ];

        try {
            $params = [
                'offset' => $request['start'],
                'limit' => $request['draw'],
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

                $button = '<a href="' . base_url('/cpv94_hrd/edit/'.$id_enc).'" class="btn btn-sm btn-primary">Edit</a>';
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

            $output["draw"] = $draw;
            $output["data"] = $data;

            $this->set_response($output, RestController::HTTP_OK);
        } catch (Exception $exception) {
            $response = [
                "status"        => 500,
                "message"       => $exception->getMessage(),
                "data"          => null
            ];
            $this->set_response($response, RestController::HTTP_INTERNAL_ERROR);
        }
    }

    public function add_post()
    {
        $request = $this->post();
        $method = $this->_detect_method();
        $response = [
            "status"        => RestController::HTTP_OK,
            "message"       => null,
            "data"          => null
        ];

        try {

            $grup_umur = isset($request["grup_umur"]) ? $request["grup_umur"] : "";
            $data = isset($request["data"]) ? $request["data"] : "";
            $range_awal = isset($request["range_awal"]) ? $request["range_awal"] : "";
            $range_akhir = isset($request["range_akhir"]) ? $request["range_akhir"] : "";
            $poin = isset($request["poin"]) ? $request["poin"] : "";
            $ket = isset($request["ket"]) ? $request["ket"] : "";
           
            if($grup_umur == "" || $data == "" || $range_awal == "" || $range_akhir == "" || $poin == "" || $ket == ""){
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = "Please sent all required field";
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $ews_settings = [
                "grup_umur" => $grup_umur,
                "data" => $data,
                "range_awal" => $range_awal,
                "range_akhir" => $range_akhir,
                "poin" => $poin,
                "ket" => $ket
            ];

            $this->m_ref_ews_settings->insert_ref_ews_setting($ews_settings);
            $response["message"] = "Data berhasil ditambah";
            $this->set_response($response, RestController::HTTP_OK);
        } catch (Exception $exception) {
            $response = [
                "status"        => RestController::HTTP_INTERNAL_ERROR,
                "message"       => $exception->getMessage(),
                "data"          => null
            ];
            $this->set_response($response, RestController::HTTP_INTERNAL_ERROR);
        }
    }

    public function edit_post()
    {
        $request = $this->post();
        $method = $this->_detect_method();
        $response = [
            "status"        => RestController::HTTP_OK,
            "message"       => null,
            "data"          => null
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
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = "Please sent all required field";
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $exist_data = $this->m_ref_ews_settings->get_ref_ews_setting($id);
            if(!isset($exist_data)){
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = 'Data tidak ditemukan';
                $this->set_response($response, RestController::HTTP_NOT_FOUND);
                return;
            }

            $ews_settings = [
                "grup_umur" => $grup_umur,
                "data" => $data,
                "range_awal" => $range_awal,
                "range_akhir" => $range_akhir,
                "poin" => $poin,
                "ket" => $ket
            ];

            $this->m_ref_ews_settings->update_ref_ews_setting($id, $ews_settings);
            $response["message"] = "Data berhasil diupdate";
            $this->set_response($response, RestController::HTTP_OK);
        } catch (Exception $exception) {
            $response = [
                "status"        => RestController::HTTP_INTERNAL_ERROR,
                "message"       => $exception->getMessage(),
                "data"          => null
            ];
            $this->set_response($response, RestController::HTTP_INTERNAL_ERROR);
        }
    }

    public function delete_post()
    {
        $request = $this->post();
        $method = $this->_detect_method();
        $response = [
            "status"        => RestController::HTTP_OK,
            "message"       => null,
            "data"          => null
        ];

        try {
            $id = isset($request['id']) ? $request['id'] : '';

            if ($id == null || $id == "") {
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = "Id must be sent";
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $ews_settings = $this->m_ref_ews_settings->get_ref_ews_setting($id);
            if(!isset($ews_settings)){
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = 'Data tidak ditemukan';
                $this->set_response($response, RestController::HTTP_NOT_FOUND);
                return;
            }

            $this->m_ref_ews_settings->delete_ref_ews_setting($id);
            $response["message"] = "Berhasil hapus data";
            $this->set_response($response, RestController::HTTP_OK);
        } catch (Exception $exception) {
            $response = [
                "status"        => 500,
                "message"       => $exception->getMessage(),
                "data"          => null
            ];
            $this->set_response($response, RestController::HTTP_INTERNAL_ERROR);
        }
    }
}

?>
