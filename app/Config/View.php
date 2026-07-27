<?php

namespace Config;

use CodeIgniter\Config\View as BaseView;
use CodeIgniter\View\ViewDecoratorInterface;

class View extends BaseView
{
    public $viewsPath = APPPATH . 'Views';

    public $filters = [];

    public array $decorators = [];
}
