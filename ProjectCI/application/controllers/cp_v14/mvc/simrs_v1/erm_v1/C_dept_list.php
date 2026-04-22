<?php
defined('BASEPATH') or exit('No direct script access allowed');

class C_dept_list extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->_class = $this->uri->segments[1];
        $this->_view  = 'web/cp_v14/contents/simrs_v1/erm_v1/dept_list';
        $this->load->model('cp_v14/simrs_v1/erm_v1/M_dept_list', 'm_dept_list');
        $this->navbar = [
            'nb3_aktif' => 'CP V14',
            'nb2_aktif' => 'SIMRS V1',
            'nb1_aktif' => 'ERM V1',
        ];
    }

    public function index()
    {
        $data['title'] = "Departement List";
        $data['url'] = base_url($this->_class);
        $data['url_dept'] = base_url("dept");
        $data['contents'] = $this->_view . '/index';
        $data['js'] = [
            $this->_assets . 'web/cp_v14/simrs_v1/erm_v1/dept_list/js/index.js'
        ];

        $dept = [];
        $result = $this->m_dept_list->get_data();
        $dept_links = [];

        foreach ($result as $index => $row) {
            $dept[$index] = $row['nama_dept']; 
        }

        foreach ($result as $key => $value) {
            $encrypted_value = $this->encryption->encrypt($value['id']);
            $dept_links[$key] = base_url("14_dept/index/" . urlencode($encrypted_value));
        }

        $data['dept'] = $dept;
        $data['dept_links'] = $dept_links;
        $this->load->view('web/cp_v14/layout/master', $data);
    }
}
