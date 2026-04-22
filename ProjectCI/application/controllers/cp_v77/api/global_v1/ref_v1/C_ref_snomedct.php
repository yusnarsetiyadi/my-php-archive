<?php
defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . "libraries/Format.php";
require APPPATH . "libraries/RestController.php";

use chriskacerguis\RestServer\RestController;

class C_ref_snomedct extends RestController{
    public function __construct(){
        parent::__construct();
        
        $this->load->model('cp_v77/global_v1/ref_v1/M_ref_snomedct','m_ref_snomedct');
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

            $output = $this->m_ref_snomedct->get_datatables($params);

            $start = $request['start'];
            $draw = $request['draw'];
            $no = $start;
            $data = [];

            foreach ($output["result"] as $item) {
                $no++;
                $row = [];

                $id_arr = [
                    "code" => $item['code']
                ];
                
                $id_enc = $this->app_encryption->encrypt_id(json_encode($id_arr));

                $button = '<a href="' . base_url('/cpv94_hrd/edit/'.$id_enc).'" class="btn btn-sm btn-primary">Edit</a>';
                $button .= '<button type="button" class="btn btn-sm btn-danger delete" data-id="' . $item['code'] . '" style="margin-left:5px">Hapus</button>';
                $row['action'] = $button;
                $row['no'] = $no;
                $row['code'] = $item['code'];
                $row['tipe_snomedct'] = $item['tipe_snomedct'];
                $row['concept_name'] = $item['concept_name'];
                $row['fully_specified_name_eng'] = $item['fully_specified_name_eng'];
                $row['desc_eng'] = $item['desc_eng'];
                $row['synonyms_eng'] = $item['synonyms_eng'];
                $row['relationships_eng'] = $item['relationships_eng'];
                $row['usage_eng'] = $item['usage_eng'];
                $row['desc_indo'] = $item['desc_indo'];
                $row['fully_specified_name_indo'] = $item['fully_specified_name_indo'];
                $row['synonyms_indo'] = $item['synonyms_indo'];
                $row['relationships_indo'] = $item['relationships_indo'];
                $row['usage_indo'] = $item['usage_indo'];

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

            $code = isset($request["code"]) ? $request["code"] : "";
            $tipe_snomedct = isset($request["tipe_snomedct"]) ? $request["tipe_snomedct"] : "";
            $concept_name = isset($request["concept_name"]) ? $request["concept_name"] : "";
            $fully_specified_name_eng = isset($request["fully_specified_name_eng"]) ? $request["fully_specified_name_eng"] : "";
            $desc_eng = isset($request["desc_eng"]) ? $request["desc_eng"] : "";
            $synonyms_eng = isset($request["synonyms_eng"]) ? $request["synonyms_eng"] : "";
            $relationships_eng = isset($request["relationships_eng"]) ? $request["relationships_eng"] : "";
            $usage_eng = isset($request["usage_eng"]) ? $request["usage_eng"] : "";
            $desc_indo = isset($request["desc_indo"]) ? $request["desc_indo"] : "";
            $fully_specified_name_indo = isset($request["fully_specified_name_indo"]) ? $request["fully_specified_name_indo"] : "";
            $synonyms_indo = isset($request["synonyms_indo"]) ? $request["synonyms_indo"] : "";
            $relationships_indo = isset($request["relationships_indo"]) ? $request["relationships_indo"] : "";
            $usage_indo = isset($request["usage_indo"]) ? $request["usage_indo"] : "";
           
            if($code == "" || $tipe_snomedct == "" || $concept_name == "" || $fully_specified_name_eng == "" || $desc_eng == "" || $synonyms_eng == "" || $relationships_eng == "" || $usage_eng == "" || $desc_indo == "" || $fully_specified_name_indo == "" || $synonyms_indo == "" || $relationships_indo == "" || $usage_indo == ""){
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = "Please sent all required field";
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $snomedct = [
                "code" => $code,
                "tipe_snomedct" => $tipe_snomedct,
                "concept_name" => $concept_name,
                "fully_specified_name_eng" => $fully_specified_name_eng,
                "desc_eng" => $desc_eng,
                "synonyms_eng" => $synonyms_eng,
                "relationships_eng" => $relationships_eng,
                "usage_eng" => $usage_eng,
                "desc_indo" => $desc_indo,
                "fully_specified_name_indo" => $fully_specified_name_indo,
                "synonyms_indo" => $synonyms_indo,
                "relationships_indo" => $relationships_indo,
                "usage_indo" => $usage_indo
            ];

            $this->m_ref_snomedct->insert_ref_snomedct($snomedct);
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

            $ocode = isset($request["ocode"]) ? $request["ocode"] : "";
            $code = isset($request["code"]) ? $request["code"] : "";
            $tipe_snomedct = isset($request["tipe_snomedct"]) ? $request["tipe_snomedct"] : "";
            $concept_name = isset($request["concept_name"]) ? $request["concept_name"] : "";
            $fully_specified_name_eng = isset($request["fully_specified_name_eng"]) ? $request["fully_specified_name_eng"] : "";
            $desc_eng = isset($request["desc_eng"]) ? $request["desc_eng"] : "";
            $synonyms_eng = isset($request["synonyms_eng"]) ? $request["synonyms_eng"] : "";
            $relationships_eng = isset($request["relationships_eng"]) ? $request["relationships_eng"] : "";
            $usage_eng = isset($request["usage_eng"]) ? $request["usage_eng"] : "";
            $desc_indo = isset($request["desc_indo"]) ? $request["desc_indo"] : "";
            $fully_specified_name_indo = isset($request["fully_specified_name_indo"]) ? $request["fully_specified_name_indo"] : "";
            $synonyms_indo = isset($request["synonyms_indo"]) ? $request["synonyms_indo"] : "";
            $relationships_indo = isset($request["relationships_indo"]) ? $request["relationships_indo"] : "";
            $usage_indo = isset($request["usage_indo"]) ? $request["usage_indo"] : "";
           
            if($code == "" || $tipe_snomedct == "" || $concept_name == "" || $fully_specified_name_eng == "" || $desc_eng == "" || $synonyms_eng == "" || $relationships_eng == "" || $usage_eng == "" || $desc_indo == "" || $fully_specified_name_indo == "" || $synonyms_indo == "" || $relationships_indo == "" || $usage_indo == ""){
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = "Please sent all required field";
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $exist_data = $this->m_ref_snomedct->get_ref_snomedct($ocode);
            if(!isset($exist_data)){
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = 'Data tidak ditemukan';
                $this->set_response($response, RestController::HTTP_NOT_FOUND);
                return;
            }

            $snomedct = [
                "code" => $code,
                "tipe_snomedct" => $tipe_snomedct,
                "concept_name" => $concept_name,
                "fully_specified_name_eng" => $fully_specified_name_eng,
                "desc_eng" => $desc_eng,
                "synonyms_eng" => $synonyms_eng,
                "relationships_eng" => $relationships_eng,
                "usage_eng" => $usage_eng,
                "desc_indo" => $desc_indo,
                "fully_specified_name_indo" => $fully_specified_name_indo,
                "synonyms_indo" => $synonyms_indo,
                "relationships_indo" => $relationships_indo,
                "usage_indo" => $usage_indo
            ];

            $this->m_ref_snomedct->update_ref_snomedct($ocode, $snomedct);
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
                $response["message"] = "Kode harus dikirim";
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $snomedct = $this->m_ref_snomedct->get_ref_snomedct($id);
            if(!isset($snomedct)){
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = 'Data tidak ditemukan';
                $this->set_response($response, RestController::HTTP_NOT_FOUND);
                return;
            }

            $this->m_ref_snomedct->delete_ref_snomedct($id);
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
