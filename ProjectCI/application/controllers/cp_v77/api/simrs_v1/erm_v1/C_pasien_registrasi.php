<?php
defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class C_pasien_registrasi extends ApiController {
    public function __construct() {
        parent::__construct();
        
        $this->load->model('cp_v77/simrs_v1/erm_v1/M_pasien_registrasi', 'm_pasien_registrasi');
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

            $output = $this->m_pasien_registrasi->get_datatables($params);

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
                $row['id'] = $item['id'];
                $row['no_rm'] = $item['no_rm'];
                $row['no_reg'] = $item['no_reg'];
                $row['del_date'] = $item['del_date'];
                $row['del_by'] = $item['del_by'];
                $row['umur'] = $item['umur'];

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
            $no_rm = isset($request["no_rm"]) ? $request["no_rm"] : "";
            $no_reg = isset($request["no_reg"]) ? $request["no_reg"] : "";
            $umur = isset($request["umur"]) ? $request["umur"] : "";
           
            if($no_rm == "" || $no_reg == ""){
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = "Mohon kirimkan semua field yang diperlukan";
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $data = [
                "no_rm" => $no_rm,
                "no_reg" => $no_reg,
                "umur" => $umur
            ];

            $this->m_pasien_registrasi->insert_pasien($data);
            $response["message"] = "Data berhasil ditambahkan";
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
            $no_rm = isset($request["no_rm"]) ? $request["no_rm"] : "";
            $no_reg = isset($request["no_reg"]) ? $request["no_reg"] : "";
            $umur = isset($request["umur"]) ? $request["umur"] : "";
           
            if($id == "" || $no_rm == "" || $no_reg == ""){
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = "Mohon kirimkan semua field yang diperlukan";
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $exist_data = $this->m_pasien_registrasi->get_pasien($id);
            if(!isset($exist_data)){
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = 'Data tidak ditemukan';
                $this->set_response($response, RestController::HTTP_NOT_FOUND);
                return;
            }

            $data = [
                "id" => $id,
                "no_rm" => $no_rm,
                "no_reg" => $no_reg,
                "umur" => $umur
            ];

            $this->m_pasien_registrasi->update_pasien($id, $data);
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
                $response["message"] = "ID harus dikirim";
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $pasien_registrasi = $this->m_pasien_registrasi->get_pasien($id);
            if(!isset($pasien_registrasi)){
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = 'Data tidak ditemukan';
                $this->set_response($response, RestController::HTTP_NOT_FOUND);
                return;
            }

            $data = [
                'del_date' => date('Y-m-d H:i:s'),
                'del_by' => 1
            ];

            $this->m_pasien_registrasi->update_pasien($id, $data);
            $response["message"] = "Berhasil menghapus data";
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
}

?>
