<?php defined('BASEPATH') or exit('No direct script access allowed');

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use GuzzleHttp\Client;

class ErmController extends My_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->data_enc = null;

    // $this->db_ref = $this->load->database('db_ref', true);

    $this->data_session = [
      'nama'      =>  'Freelancer 001',
      'rm_number' => '123782'
    ];
    

    $token_data = [
      'no_rm'  => '123775',
      'id_reg'  => '989',
    ];
    $this->_token_default = $this->app_encryption->encrypt_id(json_encode($token_data));


    $this->navbar = [
      'nb3_aktif' => 'CP V77',
      'nb2_aktif' => 'SIM',
      'nb1_aktif' => 'ERM Reg',   
  ];
  }
}
