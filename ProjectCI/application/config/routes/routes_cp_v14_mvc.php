<?php
defined('BASEPATH') or exit('No direct access');

$route['14_9851_stats_kunj_fisio'] = 'cp_v14/mvc/arsiprs_v1/kunj_v1/C_14_9851_stats_kunj_fisio';
$route['14_9851_stats_kunj_fisio/(.*)'] = 'cp_v14/mvc/arsiprs_v1/kunj_v1/C_14_9851_stats_kunj_fisio/$1';

$route['14_login'] = 'cp_v14/mvc/auth_v1/login_v1/C_14_login';
$route['14_login/(.*)'] = 'cp_v14/mvc/auth_v1/login_v1/C_14_login/$1';

$route['dept_list'] = 'cp_v14/mvc/simrs_v1/erm_v1/C_dept_list';
$route['dept_list/(.*)'] = 'cp_v14/mvc/simrs_v1/erm_v1/C_dept_list/$1';

$route['14_dept'] = 'cp_v14/mvc/simrs_v1/erm_v1/C_dept';
$route['14_dept/(.*)'] = 'cp_v14/mvc/simrs_v1/erm_v1/C_dept/$1';
