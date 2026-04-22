<?php defined('BASEPATH') or exit('No direct script access allowed');

use \Firebase\JWT\JWT;
use Firebase\JWT\Key;
use chriskacerguis\RestServer\RestController;

class ApiDevController extends RestController
{
  public function __construct()
  {
    parent::__construct();

    ini_set('xdebug.var_display_max_children', -1);
    ini_set('xdebug.var_display_max_depth', -1);
    ini_set('xdebug.var_display_max_data', -1);
  }
}
