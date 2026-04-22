<?php
defined('BASEPATH') or exit('No direct script access allowed');

class C_18_9858_stats_kunj_perina extends MY_Controller 
{
    public function __construct()
    {
        parent::__construct();
        $this->_class = $this->uri->segments[1];
        $this->_view  = 'web/cp_v18/contents/arsiprs_v1/kunj_v1/18_9858_stats_kunj_perina'; 
        $this->load->model('cp_v18/arsiprs_v1/kunj_v1/M_18_9858_stats_kunj_perina', 'm_stats_kunj_perina');

        $this->navbar = [
            'nb3_aktif' => 'CP V18',
            'nb2_aktif' => 'KEU',
            'nb1_aktif' => 'Jurnal',
        ];
        
    }

    public function index(){
        $data['title'] =  "Stats Kunjungan Perina";
        $data['url']   =  base_url($this->_class);
        $data['contents'] =  $this->_view . '/index';
        
        $data['js'] = [
            $this->_assets . 'web/cp_v18/arsiprs_v1/kunj_v1/18_9858_stats_kunj_perina/js/index.js'
        ];

        $this->load->view('web/cp_v18/layout/master', $data);
        
    }


    public function json()
    {
        $response = [
            "status"        => 200,
            "message"       => null,
            "data"            => null
        ];

        try {
            $value = $this->_getvalue();
            $json = [
                'draw' => $this->input->get('draw'),
                'recordsTotal' => $value['record_total'],
                'recordsFiltered' => $value['record_filter']
            ];
            $i = $_GET['start'];
            $data = [];

            foreach ($value['result'] as $item) {
                $i++;
                $row = [];
                $id_arr = [
                    "id" => $item['id']
                ];
                $id_enc = $this->app_encryption->encrypt_id(json_encode($id_arr));
                $button = '<a href="' . base_url('/16_9857_stats_kunj_rad/detail/' . $id_enc) . '" class="btn btn-sm btn-primary">Details</a> ';
                $button .= '<a href="' . base_url('/16_9857_stats_kunj_rad/edit/' . $id_enc) . '" class="btn btn-sm btn-success">Edit</a>';
                $button .= '<button type="button" class="btn btn-sm btn-danger delete" data-id="' . $item['id'] . '" style="margin-left:5px">Hapus</button>';
                $action = $button;
               
                

                $row[] = $i;
                $row[] = $action;
                $row[] = date('M Y',strtotime($item['periode']));
                $row[] = $item['kunj_rad_baru'] === null ? '-' : $item['kunj_rad_baru'];
                $row[] = $item['kunj_rad_lama'] === null ? '-' : $item['kunj_rad_lama'];
                $row[] = $item['kunj_rad_total'] === null ? '-' : $item['kunj_rad_total'];
                $row[] = $item['order_rad_usg'] === null ? '-' : $item['order_rad_usg'];
                $row[] = $item['order_rad_usg_kebidanan'] === null ? '-' : $item['order_rad_usg_kebidanan'];
                $row[] = $item['order_rad_ct_scan'] === null ? '-' : $item['order_rad_ct_scan'];
                $row[] = $item['order_rad_rontgen'] === null ? '-' : $item['order_rad_rontgen'];
                $row[] = $item['order_rad_total'] === null ? '-' : $item['order_rad_total'];

                $data[] = $row;
            }
            $json['data'] = $data;
            $json['csrf_token_hash'] = $this->security->get_csrf_hash();
            echo json_encode($json);
        } catch (Exception $exception) {
            $response = [
                "status"        => 500,
                "message"       => $exception->getMessage(),
                "data"            => null
            ];
            echo json_encode($response);
        }
    }


    function _getvalue($paging = TRUE)
    {
        $params = [
            'offset' => $this->input->get('start'),
            'limit'  => $this->input->get('length'),
        ];

        if ($_GET['search']['value']) {
            $params['search'] = $_GET['search']['value'] ? $_GET['search']['value'] : '';
        }

        if (!$paging) {
            unset($params['offset']);
            unset($params['limit']);
        }
        $value = $this->m_stats_kunj_perina->get_serverside($params);

        return $value;
    }

}