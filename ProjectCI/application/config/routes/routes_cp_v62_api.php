<?php
defined('BASEPATH') or exit('No direct access');

$route['api/62_9860_stats_pasien_meninggal'] = 'cp_v62/api/simrs_v1/erm_v1/C_62_9860_stats_pasien_meninggal';
$route['api/62_9860_stats_pasien_meninggal/(.*)'] = 'cp_v62/api/simrs_v1/erm_v1/C_62_9860_stats_pasien_meninggal/$1';

$route['api/62_2401_event_data_peserta'] = 'cp_v62/api/sim_v1/event_v1/C_62_2401_event_data_peserta';
$route['api/62_2401_event_data_peserta/(:any)'] = 'cp_v62/api/sim_v1/event_v1/C_62_2401_event_data_peserta/$1';
