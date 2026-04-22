<?php
defined('BASEPATH') or exit('No direct script access allowed');

class C_dept extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->_class = $this->uri->segments[1];
        $this->_view  = 'web/cp_v14/contents/simrs_v1/erm_v1/dept';
        $this->navbar = [
            'nb3_aktif' => 'CP V14',
            'nb2_aktif' => 'SIMRS V1',
            'nb1_aktif' => 'ERM V1',
        ];
    }

    public function index($encrypted_id)
    {
        $id = $this->encryption->decrypt(urldecode($encrypted_id));
        $data['dept'] = $id;
        $data['title'] = 'Departement';
        $data['url']   =  base_url($this->_class);
        $data['contents'] =  $this->_view . '/index';
        $data['js'] = [
            $this->_assets . 'web/cp_v14/simrs_v1/erm_v1/dept/js/index.js'
        ];
        $this->load->view('web/cp_v14/layout/master', $data);
    }
}
