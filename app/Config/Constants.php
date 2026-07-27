<?php

/*
 | --------------------------------------------------------------------
 | App Namespace
 | --------------------------------------------------------------------
 */
defined('APP_NAMESPACE') || define('APP_NAMESPACE', 'App');

/*
 | --------------------------------------------------------------------------
 | Composer Path
 | --------------------------------------------------------------------------
 */
defined('COMPOSER_PATH') || define('COMPOSER_PATH', ROOTPATH . 'vendor/autoload.php');

/*
 |--------------------------------------------------------------------------
 | Timing Constants
 |--------------------------------------------------------------------------
 */
defined('SECOND') || define('SECOND', 1);
defined('MINUTE') || define('MINUTE', 60);
defined('HOUR')   || define('HOUR', 3600);
defined('DAY')    || define('DAY', 86400);
defined('WEEK')   || define('WEEK', 604800);
defined('MONTH')  || define('MONTH', 2_592_000);
defined('YEAR')   || define('YEAR', 31_536_000);
defined('DECADE') || define('DECADE', 315_360_000);

/*
 | --------------------------------------------------------------------------
 | Exit Status Codes
 | --------------------------------------------------------------------------
 */
defined('EXIT_SUCCESS')        || define('EXIT_SUCCESS', 0);
defined('EXIT_ERROR')          || define('EXIT_ERROR', 1);
defined('EXIT_CONFIG')         || define('EXIT_CONFIG', 3);
defined('EXIT_UNKNOWN_FILE')   || define('EXIT_UNKNOWN_FILE', 4);
defined('EXIT_UNKNOWN_CLASS')  || define('EXIT_UNKNOWN_CLASS', 5);
defined('EXIT_UNKNOWN_METHOD') || define('EXIT_UNKNOWN_METHOD', 6);
defined('EXIT_USER_INPUT')     || define('EXIT_USER_INPUT', 7);
defined('EXIT_DATABASE')       || define('EXIT_DATABASE', 8);
defined('EXIT__AUTO_MIN')      || define('EXIT__AUTO_MIN', 9);
defined('EXIT__AUTO_MAX')      || define('EXIT__AUTO_MAX', 125);

// App constants
defined('APP_NAME')     || define('APP_NAME', 'ModernHub');
defined('APP_VERSION')  || define('APP_VERSION', '1.0.0');
defined('APP_TAGLINE')  || define('APP_TAGLINE', 'Modern Project & Task Management');

// Role constants
defined('ROLE_ADMIN')   || define('ROLE_ADMIN', 'admin');
defined('ROLE_MANAGER') || define('ROLE_MANAGER', 'manager');
defined('ROLE_MEMBER')  || define('ROLE_MEMBER', 'member');

// Task status constants
defined('TASK_TODO')        || define('TASK_TODO', 'todo');
defined('TASK_IN_PROGRESS') || define('TASK_IN_PROGRESS', 'in_progress');
defined('TASK_REVIEW')      || define('TASK_REVIEW', 'review');
defined('TASK_DONE')        || define('TASK_DONE', 'done');

// Project status constants
defined('PROJECT_PLANNING')  || define('PROJECT_PLANNING', 'planning');
defined('PROJECT_ACTIVE')    || define('PROJECT_ACTIVE', 'active');
defined('PROJECT_ON_HOLD')   || define('PROJECT_ON_HOLD', 'on_hold');
defined('PROJECT_COMPLETED') || define('PROJECT_COMPLETED', 'completed');
defined('PROJECT_CANCELLED') || define('PROJECT_CANCELLED', 'cancelled');
