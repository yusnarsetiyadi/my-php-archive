<?php
defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class C_pasien_visit extends ApiController {
    public function __construct() {
        parent::__construct();
        
        $this->load->model('cp_v77/simrs_v1/erm_v1/M_pasien_visit', 'm_pasien_visit');
        $this->session->set_userdata('id_pasien_registrasi', 989);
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

            $output = $this->m_pasien_visit->get_datatables($params);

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
                $row['id_dept'] = $item['id_dept'];
                $row['nama_dept'] = $item['nama_dept'];
                $row['no_visit'] = $item['no_visit'];
                $row['id_pasien_registrasi'] = $item['id_pasien_registrasi'];
                $row['del_date'] = $item['del_date'];
                $row['del_by'] = $item['del_by'];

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
            $id_dept = isset($request["id_dept"]) ? $request["id_dept"] : "";
            $nama_dept = isset($request["nama_dept"]) ? $request["nama_dept"] : "";
            $no_visit = isset($request["no_visit"]) ? $request["no_visit"] : "";
            $id_pasien_registrasi = isset($request["id_pasien_registrasi"]) ? $request["id_pasien_registrasi"] : "";
           
            if($id_dept == "" || $nama_dept == "" || $no_visit == "" || $id_pasien_registrasi == ""){
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = "Mohon kirimkan semua field yang diperlukan";
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $data = [
                "id_dept" => $id_dept,
                "nama_dept" => $nama_dept,
                "no_visit" => $no_visit,
                "id_pasien_registrasi" => $id_pasien_registrasi
            ];

            $this->m_pasien_visit->insert_pasien_visit($data);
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
            $id_dept = isset($request["id_dept"]) ? $request["id_dept"] : "";
            $nama_dept = isset($request["nama_dept"]) ? $request["nama_dept"] : "";
            $no_visit = isset($request["no_visit"]) ? $request["no_visit"] : "";
            $id_pasien_registrasi = isset($request["id_pasien_registrasi"]) ? $request["id_pasien_registrasi"] : "";
           
            if($id == "" || $id_dept == "" || $nama_dept == "" || $no_visit == "" || $id_pasien_registrasi == ""){
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = "Mohon kirimkan semua field yang diperlukan";
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $exist_data = $this->m_pasien_visit->get_pasien_visit($id);
            if(!isset($exist_data)){
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = 'Data tidak ditemukan';
                $this->set_response($response, RestController::HTTP_NOT_FOUND);
                return;
            }

            $data = [
                "id" => $id,
                "id_dept" => $id_dept,
                "nama_dept" => $nama_dept,
                "no_visit" => $no_visit,
                "id_pasien_registrasi" => $id_pasien_registrasi
            ];

            $this->m_pasien_visit->update_pasien_visit($id, $data);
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

            $pasien_visit = $this->m_pasien_visit->get_pasien_visit($id);
            if(!isset($pasien_visit)){
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = 'Data tidak ditemukan';
                $this->set_response($response, RestController::HTTP_NOT_FOUND);
                return;
            }

            $data = [
                'del_date' => date('Y-m-d H:i:s'),
                'del_by' => 1
            ];

            $this->m_pasien_visit->update_pasien_visit($id, $data);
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
