<?php
defined('BASEPATH') or exit('No direct script access allowed');


class C_18_9858_stats_kunj_perina extends ApiDevController
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('cp_v18/arsiprs_v1/kunj_v1/M_18_9858_stats_kunj_perina', 'm_stats_kunj_perina');
    }

    public function index_get()
    {
        $get = $this->get();

        $data = $this->m_stats_kunj_perina->get_serverside($get);

        $res['status'] = 200;
        $res['message'] = 'ok';
        $res['data'] = $data;

        $this->response($res, $res['status']);
    }


}