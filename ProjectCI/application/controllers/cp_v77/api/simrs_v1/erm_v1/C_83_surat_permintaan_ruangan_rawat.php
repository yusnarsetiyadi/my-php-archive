<?php
defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class C_83_surat_permintaan_ruangan_rawat extends ApiController{
    public function __construct(){
        parent::__construct();
        
        $this->load->model('cp_v77/simrs_v1/erm_v1/M_77erm_reg', 'm_77erm_reg');

        $this->m_77erm_reg->id_ref_global = 83;

        $this->session->set_userdata('id_pasien_registrasi', 989);
        $this->session->set_userdata('id_pasien_visit', 4);
    }


    public function get_data_get()
    {
        $request = $this->post();
        $method = $this->_detect_method();
        $response = [
            "status"        => 200,
            "message"       => null,
            "data"          => null
        ];

        try {

            $id_pasien_registrasi = $this->session->userdata('id_pasien_registrasi');
            $id_pasien_visit = $this->session->userdata('id_pasien_visit');

            $data = [];
            $notes = $this->m_77erm_reg->get_notes(['id_pasien_registrasi' => $id_pasien_registrasi, 'id_pasien_visit' => $id_pasien_visit]);
            if($notes){
                $data = array_merge(['id' => $notes['id']], json_decode($notes['json_data'], true));
            }
            
            $output["result"] = $data;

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

            $id_pasien_registrasi = $this->session->userdata('id_pasien_registrasi');
            $id_pasien_visit = $this->session->userdata('id_pasien_visit');

            $pasien_registrasi = $this->m_77erm_reg->get_pasien_registrasi($id_pasien_registrasi);
            $pasien_visit = $this->m_77erm_reg->get_pasien_visit($id_pasien_visit);

            if(empty($pasien_registrasi) || empty($pasien_visit)){
                $response = [
                    'status' => RestController::HTTP_BAD_REQUEST,
                    'message' => 'Data pasien tidak ditemukan',
                ];
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $hr = $this->m_77erm_reg->get_hr(['hr.no_rm' => $pasien_registrasi['no_rm']]);
            $notes = $this->m_77erm_reg->get_notes(['id_pasien_registrasi' => $id_pasien_registrasi, 'id_pasien_visit' => $id_pasien_visit]);
            $notes_resume = $this->m_77erm_reg->get_notes_resume(['id_reg' => $id_pasien_registrasi]);
            
            $request['paraf'] = isset($hr['ttd']) ? $hr['ttd'] : null;

            $data = [
                'no_rm' => $pasien_registrasi['no_rm'],
                'id_pasien_registrasi' => $id_pasien_registrasi,
                'id_pasien_visit' => $id_pasien_visit,
                'json_data' => json_encode($request),
                'created_date' => date('Y-m-d H:i:s'),
                'created_by' => isset($hr['full_name']) ? $hr['full_name'] : null,
                'id_ref_global_tipe_42' => $this->m_77erm_reg->id_ref_global,
            ];
            
            $this->m_77erm_reg->save_notes($notes, $data);

            $data = [
                'id_reg' => $id_pasien_registrasi,
                'diagnosa_akhir' => $request['diagnosa_akhir'],
                'diagnosa_awal' => $request['diagnosa_awal'],
                'diagnosa_banding' => $request['diagnosa_banding'],
                'terapi_obat' => $request['terapi_obat'],
            ];

            $this->m_77erm_reg->save_notes_resume($notes_resume, $data);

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

    public function edit_put()
    {
        $request = $this->put();
        $method = $this->_detect_method();
        $response = [
            "status"        => RestController::HTTP_OK,
            "message"       => null,
            "data"          => null
        ];

        try {

            $id_pasien_registrasi = $this->session->userdata('id_pasien_registrasi');
            $id_pasien_visit = $this->session->userdata('id_pasien_visit');

            $pasien_registrasi = $this->m_77erm_reg->get_pasien_registrasi($id_pasien_registrasi);
            $pasien_visit = $this->m_77erm_reg->get_pasien_visit($id_pasien_visit);

            if(empty($pasien_registrasi) || empty($pasien_visit)){
                $response = [
                    'status' => RestController::HTTP_BAD_REQUEST,
                    'message' => 'Data pasien tidak ditemukan',
                ];
                $this->set_response($response, RestController::HTTP_BAD_REQUEST);
                return;
            }

            $hr = $this->m_77erm_reg->get_hr(['hr.no_rm' => $pasien_registrasi['no_rm']]);
            $notes = $this->m_77erm_reg->get_notes(['id' => $request['id'], 'id_pasien_registrasi' => $id_pasien_registrasi, 'id_pasien_visit' => $id_pasien_visit]);
            $notes_resume = $this->m_77erm_reg->get_notes_resume(['id_reg' => $id_pasien_registrasi]);
            
            $request['paraf'] = isset($hr['ttd']) ? $hr['ttd'] : null;

            $data = [
                'no_rm' => $pasien_registrasi['no_rm'],
                'id_pasien_registrasi' => $id_pasien_registrasi,
                'id_pasien_visit' => $id_pasien_visit,
                'json_data' => json_encode($request),
                'created_date' => date('Y-m-d H:i:s'),
                'created_by' => isset($hr['full_name']) ? $hr['full_name'] : null,
                'id_ref_global_tipe_42' => $this->m_77erm_reg->id_ref_global,
            ];
            
            $this->m_77erm_reg->save_notes($notes, $data);

            $data = [
                'id_reg' => $id_pasien_registrasi,
                'diagnosa_akhir' => $request['diagnosa_akhir'],
                'diagnosa_awal' => $request['diagnosa_awal'],
                'diagnosa_banding' => $request['diagnosa_banding'],
                'terapi_obat' => $request['terapi_obat'],
            ];

            $this->m_77erm_reg->save_notes_resume($notes_resume, $data);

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

    public function delete_delete()
    {
        $request = $this->delete();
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

            $notes = $this->m_77erm_reg->get_notes(['id' => $id]);
            if(!isset($notes)){
                $response["status"] = RestController::HTTP_NOT_FOUND;
                $response["message"] = 'Data tidak ditemukan';
                $this->set_response($response, RestController::HTTP_NOT_FOUND);
                return;
            }

            $hr = $this->m_77erm_reg->get_hr(['hr.no_rm' => $notes['no_rm']]);

            $data = [
                'del_date' => date('Y-m-d H:i:s'),
                'del_by' => isset($hr['full_name']) ? $hr['full_name'] : $notes['created_by'],
            ];
            
            $this->m_77erm_reg->update_notes($id, $data);
            $this->m_77erm_reg->update_notes_log($notes['id'], $data);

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
