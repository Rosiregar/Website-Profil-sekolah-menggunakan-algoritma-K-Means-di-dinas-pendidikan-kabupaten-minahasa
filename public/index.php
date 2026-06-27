<?php
declare(strict_types=1);

// Error reporting for development
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Base paths
define('BASE_PATH', dirname(__DIR__));

// Autoload core
require_once BASE_PATH . '/app/config/config.php';
require_once BASE_PATH . '/app/core/Helpers.php';
require_once BASE_PATH . '/app/core/Controller.php';
require_once BASE_PATH . '/app/core/Database.php';
require_once BASE_PATH . '/app/core/App.php';

use AppCore\App;

session_start();

$app = new App();


