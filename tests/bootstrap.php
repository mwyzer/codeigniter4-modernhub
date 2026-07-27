<?php

/**
 * Test bootstrap for ModernHub.
 *
 * This replicates what CI4's vendor/codeigniter4/framework/system/Test/bootstrap.php
 * does, while avoiding conflicts with constants/classes already defined in Docker.
 */

use CodeIgniter\Boot;
use Config\Paths;

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

/*
 * ---------------------------------------------------------------
 * PATH CONSTANTS
 * ---------------------------------------------------------------
 */

defined('HOMEPATH')    || define('HOMEPATH', realpath(rtrim(getcwd(), '\\/ ')) . DIRECTORY_SEPARATOR);
defined('CONFIGPATH')  || define('CONFIGPATH', realpath(HOMEPATH . 'app/Config') . DIRECTORY_SEPARATOR);
defined('PUBLICPATH')  || define('PUBLICPATH', realpath(HOMEPATH . 'public') . DIRECTORY_SEPARATOR);
defined('APPPATH')     || define('APPPATH', realpath(HOMEPATH . 'app') . DIRECTORY_SEPARATOR);
defined('ROOTPATH')    || define('ROOTPATH', realpath(APPPATH . '../') . DIRECTORY_SEPARATOR);
defined('SYSTEMPATH')  || define('SYSTEMPATH', realpath(HOMEPATH . 'vendor/codeigniter4/framework/system') . DIRECTORY_SEPARATOR);
defined('WRITEPATH')   || define('WRITEPATH', realpath(HOMEPATH . 'writable') . DIRECTORY_SEPARATOR);
defined('TESTPATH')    || define('TESTPATH', realpath(HOMEPATH . 'tests') . DIRECTORY_SEPARATOR);
defined('CIPATH')      || define('CIPATH', realpath(SYSTEMPATH . '../') . DIRECTORY_SEPARATOR);
defined('FCPATH')      || define('FCPATH', realpath(PUBLICPATH) . DIRECTORY_SEPARATOR);
defined('SUPPORTPATH') || define('SUPPORTPATH', realpath(TESTPATH . '_support/') . DIRECTORY_SEPARATOR);
defined('VENDORPATH')  || define('VENDORPATH', realpath(HOMEPATH . 'vendor') . DIRECTORY_SEPARATOR);
defined('CI_DEBUG')    || define('CI_DEBUG', true);

// Ensure test environment
$_SERVER['CI_ENVIRONMENT'] = 'testing';
if (!defined('ENVIRONMENT')) {
    define('ENVIRONMENT', 'testing');
}

/*
 * ---------------------------------------------------------------
 * BOOTSTRAP THE APPLICATION
 * ---------------------------------------------------------------
 */

$paths = new Paths();
require $paths->systemDirectory . '/Boot.php';
Boot::bootTest($paths);

/*
 * ---------------------------------------------------------------
 * LOAD ROUTES
 * ---------------------------------------------------------------
 */

service('routes')->loadRoutes();

