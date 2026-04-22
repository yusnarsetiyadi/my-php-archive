<?php defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;
use Firebase\JWT\JWT;
use GuzzleHttp\Client;

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');

/**
 * MY controller
 *
 * Seluruh controller bisa extends ke MY_Controller.
 * Opsi ini akan menghemat pengkodingan terkait dengan response untuk authentication
 *
 * @extends CI_Controller
 */

class MY_Controller extends CI_Controller
{
  /**
   * Data token
   *
   * @var array
   * @access protected
   */
  // protected $data_token = [];

  /**
   * Constructor
   *
   * @access public
   * @return void
   */

  var $session_id_church;
  public function __construct()
  {
    parent::__construct();
    ini_set('xdebug.var_display_max_children', -1);
    ini_set('xdebug.var_display_max_depth', -1);
    ini_set('xdebug.var_display_max_data', -1);

    $timezone = 'Asia/Jakarta';
    date_default_timezone_set($timezone);

    $this->uri_app = explode('/', str_replace(base_url(), '', current_url()));
    $this->class = str_replace(substr($this->router->fetch_class(), 0, 3), substr($this->router->fetch_class(), 2, 1), $this->router->fetch_class());
    $this->_assets = base_url('assets/template/metronic/');

    $this->db_ref = $this->load->database('db_ref', true);

    $this->month = [
      '01' => 'Januari',
      '02' => 'Februari',
      '03' => 'Maret',
      '04' => 'April',
      '05' => 'Mei',
      '06' => 'Juni',
      '07' => 'Juli',
      '08' => 'Agustus',
      '09' => 'September',
      '10' => 'Oktober',
      '11' => 'November',
      '12' => 'Desember',
    ];

    $this->data_session = [
      'nama' => 'Developer',
    ];

    $this->_HTTP_OK = 200;
    $this->_HTTP_CREATED = 201;
    $this->_HTTP_NOT_MODIFIED = 304;
    $this->_HTTP_BAD_REQUEST = 400;
    $this->_HTTP_UNAUTHORIZED = 401;
    $this->_HTTP_FORBIDDEN = 403;
    $this->_HTTP_NOT_FOUND = 404;
    $this->_HTTP_METHOD_NOT_ALLOWED = 405;
    $this->_HTTP_NOT_ACCEPTABLE = 406;
    $this->_HTTP_INTERNAL_ERROR = 500;
  }


  protected function _check_token(string $token)
  {
    if (empty($token)) {
      return false;
    }

    $token_data = $this->app_encryption->decrypt_id($token);
    if (empty($token_data)) {
      return false;
    }
    $token_data = json_decode($token_data, true);
    return $token_data;
  }
}

require_once('ApiController.php');
require_once('ApiDevController.php');
require_once('ErmController.php');
