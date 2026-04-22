<?php defined('BASEPATH') or exit('No direct script access allowed');

use \Firebase\JWT\JWT;
use Firebase\JWT\Key;
use chriskacerguis\RestServer\RestController;

class ApiController extends RestController
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('cp_v99/global_v1/login_v1/M_login', 'login');

    ini_set('xdebug.var_display_max_children', -1);
    ini_set('xdebug.var_display_max_depth', -1);
    ini_set('xdebug.var_display_max_data', -1);

    $token = $this->input->get_request_header('x-token');

    if (empty($token)) {
      $res = [
        'status'        => RestController::HTTP_BAD_REQUEST,
        'message'        => 'Error Missing Token.'
      ];
      $this->response($res, $res['status']);
    }

    try {
      JWT::$leeway = 0;
      $decode = JWT::decode($token, new Key($this->config->item('encryption_key_jwt'), 'HS256'));
      $res = array(
        'status'  => RestController::HTTP_OK,
        'message' => 'Token masih berlaku',
        'data'    => (array) $decode
      );
    } catch (\Exception  $e) {
      $res = [
        'status'        => RestController::HTTP_BAD_REQUEST,
        'message'        => 'Token already expired.'
      ];
      $this->response($res, $res['status']);
    }

    $check_token = $this->login->check_token($token);

    if ($check_token['status'] == RestController::HTTP_BAD_REQUEST) {
      $res = [
        'status' => RestController::HTTP_BAD_REQUEST,
        'message' => $check_token['message'],
        'data' => []
      ];
      return $res;
    } else {
      $this->_data_token = $res['data'];
      $timezone = !empty($this->_data_token['timezone']) ? $this->_data_token['timezone'] : 'Asia/Jakarta';
      date_default_timezone_set($timezone);
    }
    $this->_data_token = $res['data'];
    $this->data_session = $res['data'];
  }
}
