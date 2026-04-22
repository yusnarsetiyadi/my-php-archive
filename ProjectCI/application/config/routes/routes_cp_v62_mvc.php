<?php
defined('BASEPATH') or exit('No direct access');

$route['62_9860_stats_pasien_meninggal'] = 'cp_v62/mvc/simrs_v1/erm_v1/C_62_9860_stats_pasien_meninggal';
$route['62_9860_stats_pasien_meninggal/(.*)'] = 'cp_v62/mvc/simrs_v1/erm_v1/C_62_9860_stats_pasien_meninggal/$1';

$route['62_2401_event_data_peserta'] = 'cp_v62/mvc/sim_v1/event_v1/C_62_2401_event_data_peserta';
$route['62_2401_event_data_peserta/(:any)'] = 'cp_v62/mvc/sim_v1/event_v1/C_62_2401_event_data_peserta/$1';