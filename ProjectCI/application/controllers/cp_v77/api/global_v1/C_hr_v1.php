<?php 

defined('BASEPATH') OR exit('No direct script access allowed');
use chriskacerguis\RestServer\RestController;

class C_hr_v1 extends ApiController {

  function __construct()
  {
    parent::__construct();
    $this->_class = 'hr';

    $this->load->model('cp_v77/global_v1/M_hrd', 'hrd');
    $this->load->model('cp_v77/global_v1/M_clinic_profile', 'cp');

    $this->data_session = ['nama' => 'SIMRS'];
  }

  public function index_get()
  {
    $get = $this->get();  

    $this->form_validation->set_data($get);
    $this->form_validation->set_rules('no_rm', 'No. RM', 'required',
      array('required' => 'Mohon isi No. RM')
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


    $hr = $this->hrd->get(['no_rm' => $get['no_rm']]);
    if (empty($hr)) {
      $output = [
        'status'  => 400,
        'message' => 'No. RM petugas tidak ditemukan',
      ];

      $this->response($output, $output['status']);
    }

    $output = [
      'status'  => 200,
      'message' => 'Berhasil mendapatkan data',
      'data'    => $hr[0]
    ];
    $this->response($output, $output['status']);
  }

}

/* End of file C_resume_v1.php */

?>