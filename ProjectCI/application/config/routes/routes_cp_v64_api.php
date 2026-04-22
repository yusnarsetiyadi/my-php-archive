<?php
defined('BASEPATH') or exit('No direct access');

$route['api/64_9804_stats_jadwal_operasi'] = 'cp_v64/api/simrs_v1/erm_v1/C_64_9804_stats_jadwal_operasi';
$route['api/64_9804_stats_jadwal_operasi/(.*)'] = 'cp_v64/api/simrs_v1/erm_v1/C_64_9804_stats_jadwal_operasi/$1';

$route['api/64_cron_email_newsletter'] = 'cp_v64/api/admin_v1/cron_v1/C_64_cron_email_newsletter';
$route['api/64_cron_email_newsletter/(:any)'] = 'cp_v64/api/admin_v1/cron_v1/C_64_cron_email_newsletter/$1';