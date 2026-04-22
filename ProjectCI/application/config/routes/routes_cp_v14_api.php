<?php
defined('BASEPATH') or exit('No direct access');

$route['api/14_9851_stats_kunj_fisio'] = 'cp_v14/api/arsiprs_v1/kunj_v1/C_14_9851_stats_kunj_fisio';
$route['api/14_9851_stats_kunj_fisio/(.*)'] = 'cp_v14/api/arsiprs_v1/kunj_v1/C_14_9851_stats_kunj_fisio/$1';

$route['api/14_login'] = 'cp_v14/api/auth_v1/login_v1/C_14_login';
$route['api/14_login/(.*)'] = 'cp_v14/api/auth_v1/login_v1/C_14_login/$1';

$route['api/dept_list'] = 'cp_v14/api/simrs_v1/erm_v1/C_dept_list';
$route['api/dept_list/(.*)'] = 'cp_v14/api/simrs_v1/erm_v1/C_dept_list/$1';

$route['api/dept'] = 'cp_v14/api/simrs_v1/erm_v1/C_dept';
$route['api/dept/(.*)'] = 'cp_v14/api/simrs_v1/erm_v1/C_dept/$1';