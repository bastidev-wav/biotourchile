<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{

    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,

        'auth'          => \App\Filters\Autenticacion::class,
        'rol'           => \App\Filters\Rol::class,
        'cabeceras'     => \App\Filters\CabecerasSeguras::class,
        'detectaridioma' => \App\Filters\DetectarIdioma::class,

        'apicors'       => \App\Filters\ApiCors::class,
        'apiauth'       => \App\Filters\ApiAuth::class,
        'apirol'        => \App\Filters\ApiRol::class,
    ];

    public array $required = [
        'before' => [
            'forcehttps',
            'pagecache',
        ],
        'after' => [
            'pagecache',
            'performance',
            'toolbar',
        ],
    ];

    public array $globals = [
        'before' => [
            'csrf' => ['except' => ['api/*', 'planes/pago/webhook']],

        ],
        'after' => [
            'cabeceras',

        ],
    ];

    public array $methods = [];

    public array $filters = [

        'apicors' => [
            'before' => ['api/*'],
            'after'  => ['api/*'],
        ],

        'detectaridioma' => [
            'before' => ['*'],
        ],
    ];
}
