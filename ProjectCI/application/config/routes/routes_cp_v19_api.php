<?php
defined('BASEPATH') or exit('No direct access');

$route['api/19_9854_stats_kunj_nicu'] = 'cp_v19/api/arsiprs_v1/kunj_v1/C_19_9854_stats_kunj_nicu';
$route['api/19_9854_stats_kunj_nicu/(:any)'] = 'cp_v19/api/arsiprs_v1/kunj_v1/C_19_9854_stats_kunj_nicu/$1';
$route['api/19_9854_stats_kunj_nicu/(:any)/(:any)'] = 'cp_v19/api/arsiprs_v1/kunj_v1/C_19_9854_stats_kunj_nicu/$1/$2';