<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Pager extends BaseConfig
{
    /**
     * List of templates that can be used with the pager.
     */
    public array $templates = [
        'default_full'   => 'CodeIgniter\Pager\Views\default_full',
        'default_simple' => 'CodeIgniter\Pager\Views\default_simple',
        'default_head'   => 'CodeIgniter\Pager\Views\default_head',
        // Custom Tailwind template
        'tailwind_pagination' => 'App\Views\layouts\tailwind_pagination',
    ];

    public int $perPage = 10;
}
