
<?php
defined('BASEPATH') or exit('No direct script access allowed');

// require APPPATH . "libraries/Format.php";

use chriskacerguis\RestServer\RestController;

class C_62_9860_stats_pasien_meninggal extends ApiDevController
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('cp_v62/simrs_v1/erm_v1/M_62_9860_stats_pasien_meninggal', 'm_62_9860_stats_pasien_meninggal');
    }


    public function index_get()
    {
        $get = $this->get();
        $value = $this->m_62_9860_stats_pasien_meninggal->get_serverside($get);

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
    public function index_post()
    {
        $request = $this->post();
        $response = [
            "status"  => RestController::HTTP_OK,
            "message" => null,
            "data"    => null
        ];

        try {
            $required_fields = [
                'meninggal_tanggal',
                'no_rm',
                'pasien_nama',
                'pasien_klasifikasi',
                'pasien_umur',
                'pasien_gender',
                'meninggal_48jam',
                'unit',
                'diagnosa'
            ];

            foreach ($required_fields as $field) {
                if (empty($request[$field])) {
                    $response["status"] = RestController::HTTP_BAD_REQUEST;
                    $response["message"] = "Field '$field' is required.";
                    $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                    return;
                }
            }

            $data = [
                'meninggal_tanggal' => $request['meninggal_tanggal'],
                'no_rm'             => $request['no_rm'],
                'pasien_nama'       => $request['pasien_nama'],
                'pasien_klasifikasi' => $request['pasien_klasifikasi'],
                'pasien_umur'       => $request['pasien_umur'],
                'pasien_gender'     => $request['pasien_gender'],
                'meninggal_48jam'   => $request['meninggal_48jam'],
                'unit'              => $request['unit'],
                'diagnosa'          => $request['diagnosa']
            ];

            $insert_id = $this->m_62_9860_stats_pasien_meninggal->insert_pasien_meninggal($data);

            if ($insert_id) {
                $response["message"] = "Data successfully added";
                $response["data"] = ['id' => $insert_id];
            } else {
                $response["status"] = RestController::HTTP_INTERNAL_ERROR;
                $response["message"] = "Failed to add data";
            }

            $this->set_response($response, RestController::HTTP_OK);
        } catch (Exception $exception) {
            $response = [
                "status"  => RestController::HTTP_INTERNAL_ERROR,
                "message" => "An error occurred: " . $exception->getMessage(),
                "data"    => null7
            ];
            $this->set_response($response, RestController::HTTP_INTERNAL_ERROR);
        }
    }

    public function index_put()
    {
        $request = $this->put();
        $response = [
            "status"  => RestController::HTTP_OK,
            "message" => null,
            "data"    => null
        ];

        try {
            $id = $request['id'] ?? null;
            $meninggal_tanggal = $request['meninggal_tanggal'] ?? null;
            $no_rm = $request['no_rm'] ?? null;
            $pasien_nama = $request['pasien_nama'] ?? null;
            $pasien_klasifikasi = $request['pasien_klasifikasi'] ?? null;
            $pasien_umur = $request['pasien_umur'] ?? null;
            $pasien_gender = $request['pasien_gender'] ?? null;
            $meninggal_48jam = $request['meninggal_48jam'] ?? null;
            $unit = $request['unit'] ?? null;
            $diagnosa = $request['diagnosa'] ?? null;

            if (!$id || !$meninggal_tanggal || !$no_rm || !$pasien_nama || !$pasien_klasifikasi || !$pasien_umur || !$pasien_gender || !$meninggal_48jam || !$unit || !$diagnosa) {
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = "Please send all required fields";
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $existing_record = $this->m_62_9860_stats_pasien_meninggal->get_serverside(['id' => $id])['result'][0];
            if (!$existing_record) {
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = "Record not found";
                $this->set_response($response, RestController::HTTP_NOT_FOUND);
                return;
            }

            $data = [
                'meninggal_tanggal' => $meninggal_tanggal,
                'no_rm' => $no_rm,
                'pasien_nama' => $pasien_nama,
                'pasien_klasifikasi' => $pasien_klasifikasi,
                'pasien_umur' => $pasien_umur,
                'pasien_gender' => $pasien_gender,
                'meninggal_48jam' => $meninggal_48jam,
                'unit' => $unit,
                'diagnosa' => $diagnosa
            ];

            $this->m_62_9860_stats_pasien_meninggal->update_pasien_meninggal($id, $data);

            $response["message"] = "Data successfully updated";
            $response["data"] = $data;
            $this->set_response($response, RestController::HTTP_OK);
        } catch (Exception $exception) {
            $response = [
                "status"  => RestController::HTTP_INTERNAL_ERROR,
                "message" => $exception->getMessage(),
                "data"    => null
            ];
            $this->set_response($response, RestController::HTTP_INTERNAL_ERROR);
        }
    }

    public function index_delete()
    {
        $request = $this->delete();
        $response = [
            "status"  => RestController::HTTP_OK,
            "message" => null,
            "data"    => null
        ];

        try {
            $id = $request['id'] ?? null;

            if (!$id) {
                $response["status"] = RestController::HTTP_BAD_REQUEST;
                $response["message"] = "ID must be provided";
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $existing_record = $this->m_62_9860_stats_pasien_meninggal->get_serverside(['id' => $id])['result'];
            if (!$existing_record) {
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = "Record not found";
                $this->set_response($response, RestController::HTTP_NOT_FOUND);
                return;
            }

            $this->m_62_9860_stats_pasien_meninggal->delete_pasien_meninggal($id);
            $response["message"] = "Record successfully deleted";
            $this->set_response($response, RestController::HTTP_OK);
        } catch (Exception $exception) {
            $response = [
                "status"  => RestController::HTTP_INTERNAL_ERROR,
                "message" => $exception->getMessage(),
                "data"    => null
            ];
            $this->set_response($response, RestController::HTTP_INTERNAL_ERROR);
        }
    }
}

?>