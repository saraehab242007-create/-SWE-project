<?php

// Development only: remove these two lines before deploying
ini_set('display_errors', '1');
error_reporting(E_ALL);

define('BASE_URL', '/my-app/public');

require_once dirname(__DIR__) . '/config/config_session.php';
require_once dirname(__DIR__) . '/core/App.php';
require_once dirname(__DIR__) . '/core/Controller.php';

$app = new App();