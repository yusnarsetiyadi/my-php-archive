<?php
defined('BASEPATH') or exit('No direct access');
$route['cpv77_api/login'] = 'cp_v77/api/simrs_v1/login_v1/C_login';
$route['cpv77_api/login/(.*)'] = 'cp_v77/api/simrs_v1/login_v1/C_login/$1';

$route['cpv77_api/444_erm_dnr'] = 'cp_v77/api/simrs_v1/rm_v1/C_444_erm_dnr_v1';
$route['cpv77_api/444_erm_dnr/(:any)'] = 'cp_v77/api/simrs_v1/rm_v1/C_444_erm_dnr_v1/$1';

$route['cpv77_api/resume'] = 'cp_v77/api/simrs_v1/rm_v1/C_resume_v1';
$route['cpv77_api/resume/(:any)'] = 'cp_v77/api/simrs_v1/rm_v1/C_resume_v1/$1';

$route['cpv77_api/pasien_registrasi'] = 'cp_v77/api/global_v1/C_pasien_reg_v1';
$route['cpv77_api/pasien_registrasi/(:any)'] = 'cp_v77/api/global_v1/C_pasien_reg_v1/$1';

$route['cpv77_api/hr'] = 'cp_v77/api/global_v1/C_hr_v1';
$route['cpv77_api/hr/(:any)'] = 'cp_v77/api/global_v1/C_hr_v1/$1';