<?php
defined('BASEPATH') or exit('No direct script access allowed');

$route['cpv77_444_erm_dnr'] = 'cp_v77/mvc/simrs_v1/rm_v1/C_444_erm_dnr_v1';
$route['cpv77_444_erm_dnr/([0-9A-Fa-f]{108,})'] = 'cp_v77/mvc/simrs_v1/rm_v1/C_444_erm_dnr_v1/index/$1';
$route['cpv77_444_erm_dnr/(.*)/([0-9A-Fa-f]{108,})'] = 'cp_v77/mvc/simrs_v1/rm_v1/C_444_erm_dnr_v1/$1/$2';
