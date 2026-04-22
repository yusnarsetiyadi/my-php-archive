<?php

defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

class C_444_erm_dnr_v1 extends ApiController
{

  function __construct()
  {
    parent::__construct();
    $this->_class = '444_erm_dnr';
    $this->_id_ref_global_tipe_42 = 444;

    $this->load->model('cp_v77/simrs_v1/rm_v1/M_pasien_reg', 'reg');
    $this->load->model('cp_v77/simrs_v1/rm_v1/M_notes', 'notes');
    $this->load->model('cp_v77/simrs_v1/rm_v1/M_resume_medis', 'resume');
    $this->load->model('cp_v77/global_v1/M_clinic_profile', 'cp');
    $this->load->model('cp_v77/global_v1/M_hrd', 'hrd');

    $this->data_session = ['nama' => 'SIMRS'];
  }

  public function index_get()
  {
    $get = $this->get();

    $this->form_validation->set_data($get);
    $this->form_validation->set_rules(
      'id_reg',
      'ID. Registrasi',
      'required',
      array('required' => 'Mohon isi ID. Registrasi')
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


    $resume = $this->resume->get(['id_reg' => $get['id_reg']]);
    $reg = $this->reg->get(['id_reg' => $get['id_reg']]);
    $notes = $this->notes->get(['id_reg'  => $get['id_reg'], 'id_ref_global_tipe_42' => $this->_id_ref_global_tipe_42]);

    if (empty($reg)) {
      $output = [
        'status'  => 400,
        'message' => 'Registrasi tidak ditemukan',
      ];

      $this->response($output, $output['status']);
    }

    if (empty($notes)) {
      $output = [
        'status'  => 400,
        'message' => 'Data tidak ditemukan',
      ];

      $this->response($output, $output['status']);
    }

    $notes_444 = $notes[0]['json_data']['notes'];

    $output = [
      'status'  => 200,
      'message' => 'Berhasil mendapatkan data',
      'data'    => [
        'status_pemberi_pernyataan' => $notes_444['status_pemberi_pernyataan'],
        'nama_pemberi_pernyataan' => $notes_444['nama_pemberi_pernyataan'],
        'telpon_pemberi_pernyataan' => $notes_444['telpon_pemberi_pernyataan'],
        'umur_pemberi_pernyataan' => $notes_444['umur_pemberi_pernyataan'],
        'alamat_pemberi_pernyataan' => $notes_444['alamat_pemberi_pernyataan'],
        'nama_pasien' => $reg[0]['nama_pasien'],
        'umur_pasien' => $reg[0]['umur'],
        'diagnosa_awal' => $resume['diagnosa_awal'],
        'diagnosa_akhir' => $resume['diagnosa_akhir'],
        'diagnosa_banding' => $resume['diagnosa_banding'],
        'terapi_obat' => $resume['terapi_obat'],
        'ttd_pasien' => $notes_444['ttd_pasien'],
      ]
    ];
    $this->response($output, $output['status']);
  }

  public function index_post()
  {
    $post = $this->post();

    $this->form_validation->set_data($post);
    $this->form_validation->set_rules(
      'id_reg',
      'ID. Registrasi',
      'required',
      array('required' => 'Mohon isi ID. Registrasi')
    );

    $this->form_validation->set_rules(
      'status_pemberi_pernyataan',
      'status_pemberi_pernyataan',
      'required|in_list[Pasien,Orang Tua,Suami,Istri,Anak,Wali]',
      [
        'required' => 'Mohon pilih status pemberi pernyataan',
        'in_list' => 'Status pemberi pernyataan tidak sesuai',
      ]
    );

    if ($post['status_pemberi_pernyataan'] != 'Pasien') {
      $this->form_validation->set_rules(
        'nama_pemberi_pernyataan',
        'nama_pemberi_pernyataan',
        'required',
        array('required' => 'Mohon isi nama pemberi pernyataan')
      );

      $this->form_validation->set_rules(
        'telpon_pemberi_pernyataan',
        'telpon_pemberi_pernyataan',
        'required',
        array('required' => 'Mohon isi no. telp pemberi pernyataan')
      );

      $this->form_validation->set_rules(
        'umur_pemberi_pernyataan',
        'umur_pemberi_pernyataan',
        'required',
        array('required' => 'Mohon isi umur pemberi pernyataan')
      );

      $this->form_validation->set_rules(
        'alamat_pemberi_pernyataan',
        'alamat_pemberi_pernyataan',
        'required',
        array('required' => 'Mohon isi alamat pemberi pernyataan')
      );
    } else {
      $reg = $this->reg->get(['id_reg' => $post['id_reg']])[0];

      $post['nama_pemberi_pernyataan'] = $reg['nama_pasien'];
      $post['telpon_pemberi_pernyataan'] = $reg['mobile_phone'];
      $post['umur_pemberi_pernyataan'] = $reg['umur'];
      $post['alamat_pemberi_pernyataan'] = $reg['alamat'];
    }

    $this->form_validation->set_rules(
      'diagnosa_awal',
      'diagnosa_awal',
      'required',
      array('required' => 'Mohon isi diagnosa awal')
    );

    $this->form_validation->set_rules(
      'diagnosa_akhir',
      'diagnosa_akhir',
      'required',
      array('required' => 'Mohon isi diagnosa akhir')
    );

    $this->form_validation->set_rules(
      'diagnosa_banding',
      'diagnosa_banding',
      'required',
      array('required' => 'Mohon isi diagnosa banding')
    );

    $this->form_validation->set_rules(
      'terapi_obat',
      'terapi_obat',
      'required',
      array('required' => 'Mohon isi terapi obat')
    );

    $this->form_validation->set_rules(
      'ttd_pasien',
      'ttd_pasien',
      'required|valid_base64|callback_validation_ttd_pasien',
      [
        'required' => 'Mohon isi tanda tangan pasien',
        'valid_base64'  => 'Tanda tangan pasien harus dengan format base64'
      ]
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

    $reg = $this->reg->get(['id_reg' => $post['id_reg']]);
    if (empty($reg)) {
      $output = [
        'status'  => 400,
        'message' => 'ID. Reg tidak ditemukan',
      ];

      $this->response($output, $output['status']);
    }


    $params_notes_details = [
      'status_pemberi_pernyataan' => $post['status_pemberi_pernyataan'],
      'nama_pemberi_pernyataan' => $post['nama_pemberi_pernyataan'],
      'telpon_pemberi_pernyataan' => $post['telpon_pemberi_pernyataan'],
      'umur_pemberi_pernyataan' => $post['umur_pemberi_pernyataan'],
      'alamat_pemberi_pernyataan' => $post['alamat_pemberi_pernyataan'],
      'nama_pasien' => $reg[0]['nama_pasien'],
      'umur_pasien' => $reg[0]['umur'],
      'ttd_pasien' => !empty($post['ttd_pasien']) ? 'data:image/png;base64,' . $post['ttd_pasien'] : null,
    ];

    $params_notes = [
      'no_rm'                 => $reg[0]['no_rm'],
      'id_pasien_registrasi'  => $post['id_reg'],
      'created_date'          => date('Y-m-d H:i:s'),
      'id_ref_global_tipe_42' => $this->_id_ref_global_tipe_42,
      'notes'                 => $params_notes_details,
    ];

    $notes = $this->notes->get(['id_reg'  => $post['id_reg'], 'id_ref_global_tipe_42' => $this->_id_ref_global_tipe_42]);

    if (!empty($notes)) {
      $params_notes['id_notes'] = $notes[0]['id'];
      $result = $this->notes->edit_notes($params_notes);
    } else {
      $result = $this->notes->tambah_notes($params_notes);
    }



    $this->resume->add([
      'id_reg'  => $post['id_reg'],
      'diagnosa_awal' => !empty($post['diagnosa_awal']) ? $post['diagnosa_awal'] : null,
      'diagnosa_akhir' => !empty($post['diagnosa_akhir']) ? $post['diagnosa_akhir'] : null,
      'diagnosa_banding' => !empty($post['diagnosa_banding']) ? $post['diagnosa_banding'] : null,
      'terapi_obat' => !empty($post['terapi_obat']) ? $post['terapi_obat'] : null,
    ]);

    $output = [
      'status'  => 200,
      'message' => $result['message'],
    ];
    $this->response($output, $output['status']);
  }

  public function index_delete()
  {
    $delete = $this->delete();

    $this->form_validation->set_data($delete);
    $this->form_validation->set_rules(
      'id_reg',
      'ID. Registrasi',
      'required',
      array('required' => 'Mohon isi ID. Registrasi')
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

    $reg = $this->reg->get(['id_reg' => $delete['id_reg']]);
    if (empty($reg)) {
      $output = [
        'status'  => 400,
        'message' => 'Registrasi tidak ditemukan',
      ];

      $this->response($output, $output['status']);
    }


    $notes = $this->notes->get(['id_reg'  => $delete['id_reg'], 'id_ref_global_tipe_42' => $this->_id_ref_global_tipe_42]);

    if (empty($notes)) {
      $output = [
        'status'  => 400,
        'message' => 'Data tidak ditemukan',
      ];

      $this->response($output, $output['status']);
    }

    $output = $this->notes->hapus_notes(['id_notes' => $notes[0]['id']]);

    $output = [
      'status'  => $output['status'] == '200' ? 200 : 400,
      'message' => $output['message']
    ];
    $this->response($output, $output['status']);
  }

  public function validation_ttd_pasien($params)
  {
    $decodedImage = base64_decode($params);
    $mime = finfo_buffer(finfo_open(), $decodedImage, FILEINFO_MIME_TYPE);
    $ext =  (explode('/', $mime)[1]);

    if ($ext != 'png') {
      $this->form_validation->set_message('validation_ttd_pasien', 'Tanda tangan pasien harus berformat PNG');
      return false;
    }

    $size = (strlen($params) * 3 / 4) - substr_count(substr($params, -2), '=');
    if ($size > 1000000) {
      $this->form_validation->set_message('validation_ttd_pasien', 'Ukuran tanda tangan tidak boleh lebih dari 1MB');
      return false;
    }

    return true;
  }
}

/* End of file C_444_erm_dnr_v1.php */
