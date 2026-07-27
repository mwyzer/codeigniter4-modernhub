<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Log\Handlers\FileHandler;

class Logger extends BaseConfig
{
    public $threshold = '4';
    public $thresholds = [];
    public $dateFormat = 'Y-m-d H:i:s';
    public $handlers = [
        FileHandler::class => [
            'handles' => ['critical', 'error', 'emergency', 'debug', 'info', 'notice', 'warning'],
        ],
    ];
}
