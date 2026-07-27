<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class ContentSecurityPolicy extends BaseConfig
{
    public $reportOnly = false;
    public $reportURI = '';
    public $defaultSrc = [];
    public $scriptSrc = [];
    public $styleSrc = [];
    public $imageSrc = [];
    public $baseSrc = [];
    public $connectSrc = [];
    public $fontSrc = [];
    public $frameSrc = [];
    public $mediaSrc = [];
    public $objectSrc = [];
    public $manifestSrc = [];
    public $formAction = [];
    public $frameAncestors = [];
    public $upgradeInsecureRequests = false;
}
