<?php
defined('BASEPATH') or exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;

$db['default'] = array(
	'dsn' => '',
	'hostname' => '152.42.241.207',
	'username' => 'devjfk',
	'password' => 'xHw4t5yh#Fhtrtb',
	'database' => 'dev_freelancers',
	'port'     => '3306',
	'dbdriver' => 'mysqli',
	'dbprefix' => '',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8',
	'dbcollat' => 'utf8_general_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE,
	'ssl_set' => TRUE,
	'connect_timeout' => 300,
);


$db['db_ref'] = array(
	'dsn' => '',
	'hostname' => '152.42.241.207',
	'username' => 'devjfk',
	'password' => 'xHw4t5yh#Fhtrtb',
	'database' => 'dev_freelancers_ref',
	'port'     => '3306',
	'dbdriver' => 'mysqli',
	'dbprefix' => '',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8',
	'dbcollat' => 'utf8_general_ci',
	'swap_pre' => '',
	'encrypt' => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE,
	'ssl_set' => TRUE,
	'connect_timeout' => 300,
);
