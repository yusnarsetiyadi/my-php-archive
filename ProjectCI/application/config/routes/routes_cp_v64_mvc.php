<?php
defined('BASEPATH') or exit('No direct access');
$route['64_9804_stats_jadwal_operasi'] = 'cp_v64/mvc/simrs_v1/erm_v1/C_64_9804_stats_jadwal_operasi';
$route['64_9804_stats_jadwal_operasi/(.*)'] = 'cp_v64/mvc/simrs_v1/erm_v1/C_64_9804_stats_jadwal_operasi/$1';

$route['64_cron_email_newsletter'] = 'cp_v64/mvc/admin_v1/cron_v1/C_64_cron_email_newsletter';
$route['64_cron_email_newsletter/send_email'] = 'cp_v64/mvc/admin_v1/cron_v1/C_64_cron_email_newsletter/send_email';
$route['64_cron_email_newsletter/(:any)'] = 'cp_v64/mvc/admin_v1/cron_v1/C_64_cron_email_newsletter/$1';