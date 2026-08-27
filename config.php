<?php 


define('BASE_DIR', dirname(__FILE__, 1));
define('VIEWS', BASE_DIR . '/App/View');


$_ENV['db']['host'] = 'host.docker.internal';
$_ENV['db']['port'] = '3306';
$_ENV['db']['user'] = 'titan_user';
$_ENV['db']['password'] = 'titan@123';
$_ENV['db']['database'] = 'titanerp';