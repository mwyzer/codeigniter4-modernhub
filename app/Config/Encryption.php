<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Encryption extends BaseConfig
{
    public $key = '';
    public $driver = 'OpenSSL';
    public $blockSize = 16;
    public $digest = 512;
}
