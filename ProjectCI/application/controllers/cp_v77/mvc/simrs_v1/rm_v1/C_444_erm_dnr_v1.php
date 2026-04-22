<?php

defined('BASEPATH') or exit('No direct script access allowed');

class C_444_erm_dnr_v1 extends ErmController
{

  function __construct()
  {
    parent::__construct();
    $this->_class = $this->uri->segments[1];
    $this->_id_ref_global_tipe_42 = 444;

    $this->load->model('cp_v77/simrs_v1/rm_v1/M_pasien_reg', 'reg');
    $this->load->model('cp_v77/simrs_v1/rm_v1/M_notes', 'notes');
    $this->load->model('cp_v77/simrs_v1/rm_v1/M_resume_medis', 'resume');
    $this->load->model('cp_v77/global_v1/M_clinic_profile', 'cp');
    $this->load->model('cp_v77/global_v1/M_hrd', 'hrd');
    $this->load->model('cp_v77/global_v1/ref_v1/M_ref', 'ref');

    $this->_view = 'web/cp_v77/contents/simrs_v1/rm_v1/444_erm_dnr_v1/';
    $this->_master = 'web/cp_v77/layout/';
    $this->_app_js = $this->_assets . 'web/cp_v77/simrs_v1/rm_v1/444_erm_dnr_v1/';
  }

  public function index($params = null)
  {
    if (empty($params)) {
      redirect(base_url($this->_class . '/' . $this->_token_default));
    }

    $token_data = $this->_check_token($params);
    $data['token'] = $params;
    $data['token_data'] = $token_data;

    $data['url'] = base_url($this->_class);
    $data['title'] = '444 ERM DNR';
    $data['contents'] = "{$this->_view}index";

    $data['css'] = [];
    $data['js'] = [
      $this->_assets . 'js/signature_pad.min.js',
      $this->_app_js . 'index.js',
    ];

    $data['reg'] = $this->reg->get(['id_reg' => $token_data['id_reg']])[0];
    $data['resume'] = $this->resume->get(['id_reg' => $token_data['id_reg']]);
    $data['notes'] = $this->notes->get(['id_reg'  => $token_data['id_reg'], 'id_ref_global_tipe_42' => $this->_id_ref_global_tipe_42]);

    if (!empty($token_data['is_tab'])) {
      $data['is_tab'] = $token_data['is_tab'];
      $this->load->view($data['contents'], $data);
    } else {
      $this->load->view($this->_master . "master", $data);
    }
  }

  public function form_process($params = null)
  {
    $token_data = $this->_check_token($params);

    $post = $this->input->post();

    $this->form_validation->set_rules(
      'notes_444_status_pemberi_pernyataan',
      'status_pemberi_pernyataan',
      'required',
      array('required' => 'Mohon pilih status pemberi pernyataan')
    );

    if ($post['notes_444_status_pemberi_pernyataan'] != 'Pasien') {
      $this->form_validation->set_rules(
        'notes_444_nama_pemberi_pernyataan',
        'nama_pemberi_pernyataan',
        'required',
        array('required' => 'Mohon isi nama pemberi pernyataan')
      );

      $this->form_validation->set_rules(
        'notes_444_telpon_pemberi_pernyataan',
        'telpon_pemberi_pernyataan',
        'required',
        array('required' => 'Mohon isi no. telp pemberi pernyataan')
      );

      $this->form_validation->set_rules(
        'notes_444_umur_pemberi_pernyataan',
        'umur_pemberi_pernyataan',
        'required',
        array('required' => 'Mohon isi umur pemberi pernyataan')
      );

      $this->form_validation->set_rules(
        'notes_444_alamat_pemberi_pernyataan',
        'alamat_pemberi_pernyataan',
        'required',
        array('required' => 'Mohon isi alamat pemberi pernyataan')
      );
    } else {
      $reg = $this->reg->get(['id_reg' => $token_data['id_reg']])[0];

      $post['notes_444_nama_pemberi_pernyataan'] = $reg['nama_pasien'];
      $post['notes_444_telpon_pemberi_pernyataan'] = $reg['mobile_phone'];
      $post['notes_444_umur_pemberi_pernyataan'] = $reg['umur'];
      $post['notes_444_alamat_pemberi_pernyataan'] = $reg['alamat'];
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
      'notes_444_ttd_pasien',
      'ttd_pasien',
      'required',
      array('required' => 'Mohon isi tanda tangan pasien')
    );

    if ($this->form_validation->run() == FALSE) {
      $error_key = array_key_first($this->form_validation->error_array());
      $message = $this->form_validation->error_array()[$error_key];

      $output = [
        'status'  => 400,
        'message' => $message,
        'csrf_token_hash' => $this->security->get_csrf_hash()
      ];
    } else {

      $notes = [];
      foreach ($post as $k0 => $v0) {
        if (str_contains($k0, '_' . $this->_id_ref_global_tipe_42 . '_')) {
          $notes_key = str_replace('notes_' . $this->_id_ref_global_tipe_42 . '_', '', $k0);
          $notes[$notes_key] = $v0;
        }
      }

      $params = [
        'no_rm'                 => $token_data['no_rm'],
        'id_pasien_registrasi'  => $token_data['id_reg'],
        'created_date'          => date('Y-m-d H:i:s'),
        'id_ref_global_tipe_42' => $this->_id_ref_global_tipe_42,
        'notes'                 => $notes,
      ];

      if (!empty($token_data['id_notes'])) {
        $params['id_notes'] = $token_data['id_notes'];
        $result = $this->notes->edit_notes($params);
      } else {
        $result = $this->notes->tambah_notes($params);
      }


      $this->resume->add([
        'id_reg'  => $token_data['id_reg'],
        'diagnosa_awal' => !empty($post['diagnosa_awal']) ? $post['diagnosa_awal'] : null,
        'diagnosa_akhir' => !empty($post['diagnosa_akhir']) ? $post['diagnosa_akhir'] : null,
        'diagnosa_banding' => !empty($post['diagnosa_banding']) ? $post['diagnosa_banding'] : null,
        'terapi_obat' => !empty($post['terapi_obat']) ? $post['terapi_obat'] : null,
      ]);

      $output = [
        'status'  => 200,
        'message' => 'Success',
      ];
    }
    response($output);
  }

  public function delete_process($params = null)
  {
    $token_data = $this->_check_token($params);

    $output = $this->notes->hapus_notes(['id_notes' => $token_data['id_notes']]);

    $output = [
      'status'  => $output['status'] == '200' ? 200 : 400,
      'message' => $output['message'],
    ];

    response($output);
  }


  public function pdf($params)
  {
    $token_data = $this->_check_token($params);
    $this->notes->print_notes(['id_reg' => $token_data['id_reg'], 'id_ref_global_tipe_42' => $this->_id_ref_global_tipe_42]);
  }
}

/* End of file C_444_erm_dnr_v1.php */
