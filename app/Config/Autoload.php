<?php

namespace Config;

use CodeIgniter\Config\AutoloadConfig;

class Autoload extends AutoloadConfig
{
    public $psr4 = [
        APP_NAMESPACE => APPPATH,
        'Config'      => APPPATH . 'Config',
    ];

    public $classmap = [];

    public $files = [
        APPPATH . 'Helpers/auth_helper.php',
        APPPATH . 'Helpers/activity_helper.php',
    ];

    public $helpers = ['auth', 'activity'];
}
