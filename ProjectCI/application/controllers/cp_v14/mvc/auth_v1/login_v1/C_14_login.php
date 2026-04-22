<?php
defined('BASEPATH') or exit('No direct script access allowed');

class C_14_login extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->_class = $this->uri->segments[1];
        $this->_view  = 'web/cp_v14/contents/auth_v1/login_v1/14_login';
        $this->load->model('cp_v14/auth_v1/login_v1/M_14_login', 'm_login');
        $this->navbar = [
            'nb3_aktif' => 'CP V14',
            'nb2_aktif' => 'AUTH V1',
            'nb1_aktif' => 'LOGIN V1',
        ];
    }

    public function index()
    {
        $data['title'] =  "Log In";
        $data['url']   =  base_url($this->_class);
        $data['url_dept_list'] = base_url("dept_list");
        $data['contents'] =  $this->_view . '/index';
        $data['js'] = [
            $this->_assets . 'web/cp_v14/auth_v1/login_v1/14_login/js/index.js'
        ];
        $this->load->view('web/cp_v14/layout/second', $data);
    }

    public function login()
    {
        $username = $this->input->post('username');
        $pin = $this->input->post('password');
        $data = [
            'username' => $username,
            'pin' => $pin,
        ];
        $result = $this->m_login->validate_user($data);
        if ($result) {
            $response = [
                'status' => 200, 
                'message' => 'Berhasil masuk',
                'data' => $result
            ];
        } else {
            $response = [
                'status' => 400, 
                'message' => 'Username atau password salah',
                'data yg masuk' => $data,
                'dari model' => $result
            ];
        }
        response($response);
    }
}
