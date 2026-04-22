<?php
defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class C_jurnal extends ApiDevController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('cp_v24/keu_v1/jurnal_v1/M_jurnal', 'm_jurnal');
    }

    public function index_get()
    {
        $get = $this->get();
        $value = $this->m_jurnal->get_serverside($get);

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
        $res = $this->m_jurnal->add_process($request);
        $this->response($res, $res['status']);
    }

    public function detail_get($kode_transaksi_enc = null)
    {
        if (empty($kode_transaksi_enc)) {
            $res['status'] = 400;
            $res['message'] = 'Mohon lampirkan kode transaksi yang sudah diencrypt sebagai parameter.';
            $this->response($res, $res['status']);
        }

        $kode_transaksi_dec = $this->app_encryption->decrypt_id($kode_transaksi_enc);
        $kode_transaksi_dec = json_decode($kode_transaksi_dec);
        $kode_transaksi = $kode_transaksi_dec->kode_transaksi;
        $result_detail = $this->m_jurnal->get_serverside(['kode_transaksi' => $kode_transaksi])['result'];
        $tanggal_transaksi = !empty($result_detail) ? $result_detail[0]['tanggal_transaksi'] : date('Y-m-d');
        $keterangan = sizeof($result_detail) > 0 ? $result_detail[0]['ket'] : "";
        $debit_data = [];
        $kredit_data = [];

        foreach ($result_detail as $row) {
            if ($row['debit_kredit'] === 'DEBIT') {
                $debit_data[] = $row;
            } elseif ($row['debit_kredit'] === 'KREDIT') {
                $kredit_data[] = $row;
            }
        }

        $data_debit_kredit = [
            'data_debit' => $debit_data,
            'data_kredit' => $kredit_data
        ];

        $data['detail'] = $data_debit_kredit;
        $data['kode_transaksi'] = $kode_transaksi;
        $data['tanggal_transaksi'] = $tanggal_transaksi;
        $data['keterangan'] = $keterangan;
        $res['status'] = 200;
        $res['message'] = 'Berhasil mendapatkan data';
        $res['data'] = $data;
        $this->response($res, $res['status']);
    }

    public function index_put()
    {
        $put = $this->put();
        $this->form_validation->set_data($put);
        $this->form_validation->set_rules(
            'kode_transaksi',
            'Kode Transaksi',
            'required',
            array('required' => 'Mohon isi Kode Transaksi')
        );
        $this->form_validation->set_rules(
            'tanggal_transaksi',
            'Tanggal Transaksi',
            'required',
            array('required' => 'Mohon isi Tanggal Transaksi')
        );
        if ($this->form_validation->run() == FALSE) {
            $error_key = array_key_first($this->form_validation->error_array());
            $message = $this->form_validation->error_array()[$error_key];

            $output = [
                'status'  => 400,
                'message' => $message,
            ];

            $this->response($output, $output['status']);
        }
        $res = $this->m_jurnal->edit_process($put);
        $this->response($res, $res['status']);
    }

    public function index_delete()
    {
        $request = $this->delete();
        $res = $this->m_jurnal->delete_process($request);
        $this->response($res, $res['status']);
    }
}
