<?php
defined('BASEPATH') or exit('No direct access');

$route['cpv24_jurnal'] = 'cp_v24/mvc/keu_v1/jurnal_v1/C_jurnal';
$route['cpv24_jurnal/(:any)'] = 'cp_v24/mvc/keu_v1/jurnal_v1/C_jurnal/$1';
$route['cpv24_jurnal/(:any)/(:any)'] = 'cp_v24/mvc/keu_v1/jurnal_v1/C_jurnal/$1/$2';
