<?php
defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class C_14_login extends ApiDevController
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('cp_v14/auth_v1/login_v1/M_14_login', 'm_login');
    }

    public function index_post()
    {
        try {
            $config = [
                [
                    'field' => 'username',
                    'label' => 'Username',
                    'rules' => 'required|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Username on submitted request',
                    ],
                ],
                [
                    'field' => 'password',
                    'label' => 'Password',
                    'rules' => 'required|xss_clean|trim',
                    'errors' => [
                        'required' => 'Missing Password on submitted request',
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
            $data = [];
            $data = [
                'username' => $this->post('username'),
                'pin' => $this->post('password')
            ];
            $result = $this->m_login->validate_user($data);
            
            if ($result) {
                $this->set_response([
                    "status" => 200,
                    "message" => "Berhasil masuk",
                    "data" => $result
                ], RestController::HTTP_OK);
            } else {
                $this->set_response([
                    "status" => 400,
                    "message" => "Username atau password salah"
                ], RestController::HTTP_BAD_REQUEST);
            }
        } catch (Exception $e) {
            $this->set_response([
                "status" => 500,
                "message" => $e->getMessage()
            ], RestController::HTTP_INTERNAL_ERROR);
        }
    }
}
