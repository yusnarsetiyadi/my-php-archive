<?php
defined('BASEPATH') or exit('No direct access');

$route['11_cron_email_newsletter'] = 'cp_v11/mvc/admin_v1/cron_v1/C_11_cron_email_newsletter';
$route['11_cron_email_newsletter/(:any)'] = 'cp_v11/mvc/admin_v1/cron_v1/C_11_cron_email_newsletter/$1';
$route['11_cron_email_newsletter/(:any)/(:any)/(:any)'] = 'cp_v11/mvc/admin_v1/cron_v1/C_11_cron_email_newsletter/cron_sent_newsletter/$1/$2/$3';
