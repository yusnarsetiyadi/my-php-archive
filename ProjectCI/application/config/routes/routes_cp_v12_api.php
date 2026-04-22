<?php
defined('BASEPATH') or exit('No direct access');


$route['api/12_9855_stats_kunj_icu'] = 'cp_v12/api/arsiprs_v1/kunj_v1/C_12_9855_stats_kunj_icu';
$route['api/12_9855_stats_kunj_icu/(.*)'] = 'cp_v12/api/arsiprs_v1/kunj_v1/C_12_9855_stats_kunj_icu/$1';

$route['api/62_2401_event_data_peserta'] = 'cp_v12/api/sim_v1/event_v1/C_62_2401_event_data_peserta';
$route['api/62_2401_event_data_peserta/(:any)'] = 'cp_v12/api/sim_v1/event_v1/C_62_2401_event_data_peserta/$1';